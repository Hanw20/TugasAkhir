<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Supplier;
use App\Models\KriteriaSupplier;
use App\Models\SesiPerhitunganAhp;
use App\Models\DetailPembelian;
use App\Models\RiwayatPenilaianSupplier;
use App\Models\SawNormalisasi;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RekomendasiSupplierController extends Controller
{

    public function index(Request $request)
    {
        $daftarProduk = Produk::with(['satuanDasar', 'supplier'])->orderBy('nama_produk', 'asc')->get();
        $produkSuppliers = [];
        foreach ($daftarProduk as $p) {
            $produkSuppliers[$p->id] = $p->supplier->map(function ($s) {
                return ['id' => $s->id, 'nama' => $s->nama_supplier, 'kode' => $s->kode_supplier];
            })->values()->toArray();
        }
        $selectedProdukId = $request->input('produk_id');
        $selectedProduk = null;
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');
        $filterSupplier = $request->boolean('filter_supplier');
        $includedIds = array_map('intval', (array) $request->input('include_suppliers', []));
        $supplierDikecualikan = [];

        $daftarSesiAhp = SesiPerhitunganAhp::orderBy('tanggal_hitung', 'desc')->get();
        $selectedSesiId = $request->input('sesi_id');

        if ($selectedSesiId) {
            $sesiDipilih = SesiPerhitunganAhp::with('perbandingan')->find($selectedSesiId);
        } else {
            $sesiDipilih = SesiPerhitunganAhp::with('perbandingan')->latest('tanggal_hitung')->first();
        }

        $kriteriaList = KriteriaSupplier::orderBy('id', 'asc')->get();

        $bobotAHP = $this->hitungBobotDariSesi($sesiDipilih, $kriteriaList);

        $alternatif = [];
        $matriksKeputusan = [];
        $matriksNormalisasi = [];
        $minMax = [];
        $ranking = [];
        $rankingSawMurni = [];
        $rankingAhpMurni = [];
        $supplierBelumLengkap = [];

        if ($request->has('analisis') && $selectedProdukId) {
            $selectedProduk = Produk::with(['kategori', 'merek', 'satuanDasar'])->find($selectedProdukId);

            if ($selectedProduk) {
                $supplierList = Supplier::whereHas('produk', function ($q) use ($selectedProdukId) {
                    $q->where('produk.id', $selectedProdukId);
                })->get();

                if ($supplierList->count() > 0) {
                    $pivotMap = DB::table('produk_supplier')
                        ->where('produk_id', $selectedProdukId)
                        ->pluck('id', 'supplier_id')
                        ->toArray();

                    foreach ($supplierList as $sup) {
                        if ($filterSupplier && !in_array($sup->id, $includedIds)) {
                            $supplierDikecualikan[] = $sup;
                            continue;
                        }

                        $nilai = [
                            'K1' => $this->getHargaTerakhir($sup->id, $selectedProduk, $tanggalMulai, $tanggalSelesai),
                            'K2' => $this->getNilaiKualitas($sup->id, $tanggalMulai, $tanggalSelesai),
                            'K3' => $this->getNilaiRespon($sup->id, $tanggalMulai, $tanggalSelesai),
                            'K4' => $this->getNilaiGaransi($sup->id, $tanggalMulai, $tanggalSelesai),
                            'K5' => $this->getWaktuPengiriman($sup->id, $tanggalMulai, $tanggalSelesai),
                            'K6' => $this->getTempoPembayaran($sup->id, $tanggalMulai, $tanggalSelesai),
                        ];

                        $kosong = [];
                        foreach ($kriteriaList as $k) {
                            if (is_null($nilai[$k->kode_kriteria])) {
                                $kosong[] = $k->kode_kriteria . ' (' . $k->nama_kriteria . ')';
                            }
                        }

                        if (count($kosong) > 0) {
                            $supplierBelumLengkap[] = [
                                'supplier' => $sup,
                                'kriteria_kosong' => $kosong,
                            ];
                            continue;
                        }

                        $alternatif[$sup->id] = $sup;
                        $matriksKeputusan[$sup->id] = $nilai;
                    }

                    if (count($matriksKeputusan) > 0) {
                        $minMax = [];
                        foreach ($kriteriaList as $k) {
                            $kode = $k->kode_kriteria;
                            $columnValues = array_column($matriksKeputusan, $kode);
                            $minMax[$kode] = [
                                'max' => count($columnValues) > 0 ? max($columnValues) : 1,
                                'min' => count($columnValues) > 0 ? min($columnValues) : 1,
                            ];
                        }

                        foreach ($matriksKeputusan as $supId => $nilaiKriteria) {
                            $matriksNormalisasi[$supId] = [];
                            $produkSupplierId = $pivotMap[$supId] ?? null;

                            foreach ($kriteriaList as $k) {
                                $kode = $k->kode_kriteria;
                                $tipe = strtolower($k->jenis_kriteria);
                                $x = $nilaiKriteria[$kode];
                                $r = 0.0;

                                if ($tipe === 'benefit') {
                                    $maxVal = $minMax[$kode]['max'];
                                    $r = $maxVal > 0 ? ($x / $maxVal) : 0;
                                } else {
                                    $minVal = $minMax[$kode]['min'];
                                    $r = $x > 0 ? ($minVal / $x) : 0;
                                }

                                $matriksNormalisasi[$supId][$kode] = (float) $r;

                                if ($produkSupplierId && $k->id) {
                                    SawNormalisasi::updateOrCreate(
                                        [
                                            'produk_supplier_id' => $produkSupplierId,
                                            'kriteria_supplier_id' => $k->id,
                                        ],
                                        [
                                            'nilai_asli' => (float) $x,
                                            'nilai_normalisasi' => (float) $r,
                                        ]
                                    );
                                }
                            }
                        }

                        $bobotRata = 1.0 / count($kriteriaList);

                        foreach ($matriksKeputusan as $supId => $nilaiKriteria) {
                            $skorHybrid = 0.0;
                            $skorSawMurni = 0.0;

                            foreach ($kriteriaList as $k) {
                                $kode = $k->kode_kriteria;
                                $r = $matriksNormalisasi[$supId][$kode];
                                $wAhp = $bobotAHP[$kode] ?? $bobotRata;

                                $skorHybrid += ($r * $wAhp);
                                $skorSawMurni += ($r * $bobotRata);
                            }

                            $dataItem = [
                                'supplier_id' => $supId,
                                'supplier' => $alternatif[$supId],
                                'nilai_keputusan' => $nilaiKriteria,
                                'nilai_normalisasi' => $matriksNormalisasi[$supId],
                            ];

                            $ranking[] = array_merge($dataItem, ['skor_preferensi' => round($skorHybrid, 4)]);
                            $rankingSawMurni[] = array_merge($dataItem, ['skor_preferensi' => round($skorSawMurni, 4)]);
                        }

                        usort($ranking, fn($a, $b) => $b['skor_preferensi'] <=> $a['skor_preferensi']);
                        usort($rankingSawMurni, fn($a, $b) => $b['skor_preferensi'] <=> $a['skor_preferensi']);

                        $ahpLocalScores = [];
                        foreach ($kriteriaList as $k) {
                            $kode = $k->kode_kriteria;
                            $colSum = 0.0;
                            foreach ($alternatif as $sup) {
                                $rawVal = (float) $matriksKeputusan[$sup->id][$kode];
                                $val = ($k->jenis_kriteria === 'cost') ? (1.0 / ($rawVal > 0 ? $rawVal : 1.0)) : $rawVal;
                                $colSum += $val;
                            }
                            foreach ($alternatif as $sup) {
                                $rawVal = (float) $matriksKeputusan[$sup->id][$kode];
                                $val = ($k->jenis_kriteria === 'cost') ? (1.0 / ($rawVal > 0 ? $rawVal : 1.0)) : $rawVal;
                                $ahpLocalScores[$sup->id][$kode] = $colSum > 0 ? ($val / $colSum) : 0;
                            }
                        }

                        foreach ($alternatif as $sup) {
                            $skorAhp = 0.0;
                            foreach ($kriteriaList as $k) {
                                $kode = $k->kode_kriteria;
                                $wAhp = $bobotAHP[$kode] ?? (1.0 / count($kriteriaList));
                                $skorAhp += ($ahpLocalScores[$sup->id][$kode] * $wAhp);
                            }
                            $rankingAhpMurni[] = [
                                'supplier' => $sup,
                                'skor_preferensi' => round($skorAhp, 4),
                            ];
                        }
                        usort($rankingAhpMurni, fn($a, $b) => $b['skor_preferensi'] <=> $a['skor_preferensi']);
                    }
                }
            }
        }

        return view('admin.rekomendasi_supplier.index', compact(
            'daftarProduk',
            'selectedProduk',
            'daftarSesiAhp',
            'sesiDipilih',
            'kriteriaList',
            'bobotAHP',
            'matriksKeputusan',
            'matriksNormalisasi',
            'ranking',
            'rankingSawMurni',
            'rankingAhpMurni',
            'minMax',
            'alternatif',
            'supplierBelumLengkap',
            'tanggalMulai',
            'tanggalSelesai',
            'filterSupplier',
            'includedIds',
            'supplierDikecualikan',
            'produkSuppliers'
        ));
    }


    private function hitungBobotDariSesi($sesi, $kriteriaList)
    {
        $n = count($kriteriaList);
        if (!$sesi || $n == 0) {
            return [];
        }

        $matrixValues = [];
        foreach ($sesi->perbandingan as $p) {
            $matrixValues[$p->kriteria_a_id][$p->kriteria_b_id] = (float) $p->nilai_perbandingan;
        }

        $kriteriaIds = $kriteriaList->pluck('id')->toArray();
        $matrix = [];
        for ($i = 0; $i < $n; $i++) {
            $idA = $kriteriaIds[$i];
            for ($j = 0; $j < $n; $j++) {
                $idB = $kriteriaIds[$j];
                $matrix[$i][$j] = $matrixValues[$idA][$idB] ?? ($i == $j ? 1.0 : 1.0);
            }
        }

        $colSums = array_fill(0, $n, 0.0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $colSums[$j] += $matrix[$i][$j];
            }
        }

        $bobot = [];
        for ($i = 0; $i < $n; $i++) {
            $rowSum = 0.0;
            for ($j = 0; $j < $n; $j++) {
                $rowSum += ($colSums[$j] > 0) ? ($matrix[$i][$j] / $colSums[$j]) : 0;
            }
            $bobot[$kriteriaList[$i]->kode_kriteria] = round($rowSum / $n, 4);
        }

        return $bobot;
    }

    private function getHargaTerakhir($supplierId, $produk, $tanggalMulai = null, $tanggalSelesai = null)
    {
        $lastPurchase = DetailPembelian::whereHas('pembelian', function ($q) use ($supplierId, $tanggalMulai, $tanggalSelesai) {
            $q->where('supplier_id', $supplierId)
                ->when($tanggalMulai, fn($query) => $query->whereDate('tanggal', '>=', $tanggalMulai))
                ->when($tanggalSelesai, fn($query) => $query->whereDate('tanggal', '<=', $tanggalSelesai));
        })->where('produk_id', $produk->id)->latest()->first();

        return $lastPurchase ? (float) $lastPurchase->harga_satuan : null;
    }

    private function getNilaiKualitas($supplierId, $tanggalMulai = null, $tanggalSelesai = null)
    {
        $avg = RiwayatPenilaianSupplier::where('supplier_id', $supplierId)
            ->when($tanggalMulai, fn($q) => $q->whereDate('tanggal_penilaian', '>=', $tanggalMulai))
            ->when($tanggalSelesai, fn($q) => $q->whereDate('tanggal_penilaian', '<=', $tanggalSelesai))
            ->whereHas('kriteria', function ($q) {
                $q->where('kode_kriteria', 'K2');
            })->avg('nilai');

        return $avg ? (float) $avg : null;
    }

    private function getNilaiRespon($supplierId, $tanggalMulai = null, $tanggalSelesai = null)
    {
        $avg = RiwayatPenilaianSupplier::where('supplier_id', $supplierId)
            ->when($tanggalMulai, fn($q) => $q->whereDate('tanggal_penilaian', '>=', $tanggalMulai))
            ->when($tanggalSelesai, fn($q) => $q->whereDate('tanggal_penilaian', '<=', $tanggalSelesai))
            ->whereHas('kriteria', function ($q) {
                $q->where('kode_kriteria', 'K3');
            })->avg('nilai');

        return $avg ? (float) $avg : null;
    }

    private function getNilaiGaransi($supplierId, $tanggalMulai = null, $tanggalSelesai = null)
    {
        $avg = RiwayatPenilaianSupplier::where('supplier_id', $supplierId)
            ->when($tanggalMulai, fn($q) => $q->whereDate('tanggal_penilaian', '>=', $tanggalMulai))
            ->when($tanggalSelesai, fn($q) => $q->whereDate('tanggal_penilaian', '<=', $tanggalSelesai))
            ->whereHas('kriteria', function ($q) {
                $q->where('kode_kriteria', 'K4');
            })->avg('nilai');

        return $avg ? (float) $avg : null;
    }

    private function getWaktuPengiriman($supplierId, $tanggalMulai = null, $tanggalSelesai = null)
    {
        $avg = RiwayatPenilaianSupplier::where('supplier_id', $supplierId)
            ->when($tanggalMulai, fn($q) => $q->whereDate('tanggal_penilaian', '>=', $tanggalMulai))
            ->when($tanggalSelesai, fn($q) => $q->whereDate('tanggal_penilaian', '<=', $tanggalSelesai))
            ->whereHas('kriteria', function ($q) {
                $q->where('kode_kriteria', 'K5');
            })->avg('nilai');

        return $avg ? (float) $avg : null;
    }

    private function getTempoPembayaran($supplierId, $tanggalMulai = null, $tanggalSelesai = null)
    {
        $avg = RiwayatPenilaianSupplier::where('supplier_id', $supplierId)
            ->when($tanggalMulai, fn($q) => $q->whereDate('tanggal_penilaian', '>=', $tanggalMulai))
            ->when($tanggalSelesai, fn($q) => $q->whereDate('tanggal_penilaian', '<=', $tanggalSelesai))
            ->whereHas('kriteria', function ($q) {
                $q->where('kode_kriteria', 'K6');
            })->avg('nilai');

        return $avg ? (float) $avg : null;
    }



    public function show($id, Request $request)
    {
        $selectedProdukId = $id;
        $selectedProduk = Produk::with(['kategori', 'merek', 'satuanDasar'])->findOrFail($selectedProdukId);
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');
        $filterSupplier = $request->boolean('filter_supplier');
        $includedIds = array_map('intval', (array) $request->input('include_suppliers', []));
        $supplierDikecualikan = [];

        $daftarSesiAhp = SesiPerhitunganAhp::orderBy('tanggal_hitung', 'desc')->get();
        $selectedSesiId = $request->input('sesi_id');

        if ($selectedSesiId) {
            $sesiDipilih = SesiPerhitunganAhp::with('perbandingan')->find($selectedSesiId);
        } else {
            $sesiDipilih = SesiPerhitunganAhp::with('perbandingan')->latest('tanggal_hitung')->first();
        }

        $kriteriaList = KriteriaSupplier::orderBy('id', 'asc')->get();
        $bobotAHP = $this->hitungBobotDariSesi($sesiDipilih, $kriteriaList);

        $alternatif = [];
        $matriksKeputusan = [];
        $matriksNormalisasi = [];
        $minMax = [];
        $ranking = [];
        $rankingSawMurni = [];
        $rankingAhpMurni = [];
        $supplierBelumLengkap = [];

        $supplierList = Supplier::whereHas('produk', function ($q) use ($selectedProdukId) {
            $q->where('produk.id', $selectedProdukId);
        })->get();

        if ($supplierList->count() > 0) {
            foreach ($supplierList as $sup) {
                if ($filterSupplier && !in_array($sup->id, $includedIds)) {
                    $supplierDikecualikan[] = $sup;
                    continue;
                }

                $nilai = [
                    'K1' => $this->getHargaTerakhir($sup->id, $selectedProduk, $tanggalMulai, $tanggalSelesai),
                    'K2' => $this->getNilaiKualitas($sup->id, $tanggalMulai, $tanggalSelesai),
                    'K3' => $this->getNilaiRespon($sup->id, $tanggalMulai, $tanggalSelesai),
                    'K4' => $this->getNilaiGaransi($sup->id, $tanggalMulai, $tanggalSelesai),
                    'K5' => $this->getWaktuPengiriman($sup->id, $tanggalMulai, $tanggalSelesai),
                    'K6' => $this->getTempoPembayaran($sup->id, $tanggalMulai, $tanggalSelesai),
                ];

                $kosong = [];
                foreach ($kriteriaList as $k) {
                    if (is_null($nilai[$k->kode_kriteria])) {
                        $kosong[] = $k->kode_kriteria . ' (' . $k->nama_kriteria . ')';
                    }
                }

                if (count($kosong) > 0) {
                    $supplierBelumLengkap[] = [
                        'supplier' => $sup,
                        'kriteria_kosong' => $kosong,
                    ];
                    continue;
                }

                $alternatif[$sup->id] = $sup;
                $matriksKeputusan[$sup->id] = $nilai;
            }

            if (count($matriksKeputusan) > 0) {
                foreach ($kriteriaList as $k) {
                    $kode = $k->kode_kriteria;
                    $columnValues = array_column($matriksKeputusan, $kode);
                    $minMax[$kode] = [
                        'max' => count($columnValues) > 0 ? max($columnValues) : 1,
                        'min' => count($columnValues) > 0 ? min($columnValues) : 1,
                    ];
                }

                foreach ($alternatif as $sup) {
                    $supId = $sup->id;
                    $matriksNormalisasi[$supId] = [];
                    foreach ($kriteriaList as $k) {
                        $kode = $k->kode_kriteria;
                        $val = $matriksKeputusan[$supId][$kode];
                        if ($k->jenis_kriteria === 'benefit') {
                            $max = $minMax[$kode]['max'];
                            $matriksNormalisasi[$supId][$kode] = ($max > 0) ? ($val / $max) : 0;
                        } else {
                            $min = $minMax[$kode]['min'];
                            $matriksNormalisasi[$supId][$kode] = ($val > 0) ? ($min / $val) : 0;
                        }
                    }
                }

                $bobotRata = 1.0 / count($kriteriaList);
                foreach ($matriksKeputusan as $supId => $nilaiKriteria) {
                    $skorHybrid = 0.0;
                    $skorSawMurni = 0.0;
                    $perkalianDetail = [];

                    foreach ($kriteriaList as $k) {
                        $kode = $k->kode_kriteria;
                        $r = $matriksNormalisasi[$supId][$kode];
                        $wAhp = $bobotAHP[$kode] ?? $bobotRata;

                        $kali = $r * $wAhp;
                        $skorHybrid += $kali;
                        $skorSawMurni += ($r * $bobotRata);
                        $perkalianDetail[$kode] = [
                            'r' => $r,
                            'w' => $wAhp,
                            'kali' => $kali
                        ];
                    }

                    $dataItem = [
                        'supplier_id' => $supId,
                        'supplier' => $alternatif[$supId],
                        'nilai_keputusan' => $nilaiKriteria,
                        'nilai_normalisasi' => $matriksNormalisasi[$supId],
                        'perkalian_detail' => $perkalianDetail,
                    ];

                    $ranking[] = array_merge($dataItem, ['skor_preferensi' => round($skorHybrid, 4)]);
                    $rankingSawMurni[] = array_merge($dataItem, ['skor_preferensi' => round($skorSawMurni, 4)]);
                }

                usort($ranking, fn($a, $b) => $b['skor_preferensi'] <=> $a['skor_preferensi']);
                usort($rankingSawMurni, fn($a, $b) => $b['skor_preferensi'] <=> $a['skor_preferensi']);

                $ahpLocalScores = [];
                foreach ($kriteriaList as $k) {
                    $kode = $k->kode_kriteria;
                    $colSum = 0.0;
                    foreach ($alternatif as $sup) {
                        $rawVal = (float) $matriksKeputusan[$sup->id][$kode];
                        $val = ($k->jenis_kriteria === 'cost') ? (1.0 / ($rawVal > 0 ? $rawVal : 1.0)) : $rawVal;
                        $colSum += $val;
                    }
                    foreach ($alternatif as $sup) {
                        $rawVal = (float) $matriksKeputusan[$sup->id][$kode];
                        $val = ($k->jenis_kriteria === 'cost') ? (1.0 / ($rawVal > 0 ? $rawVal : 1.0)) : $rawVal;
                        $ahpLocalScores[$sup->id][$kode] = $colSum > 0 ? ($val / $colSum) : 0;
                    }
                }

                foreach ($alternatif as $sup) {
                    $skorAhp = 0.0;
                    foreach ($kriteriaList as $k) {
                        $kode = $k->kode_kriteria;
                        $wAhp = $bobotAHP[$kode] ?? (1.0 / count($kriteriaList));
                        $skorAhp += ($ahpLocalScores[$sup->id][$kode] * $wAhp);
                    }
                    $rankingAhpMurni[] = [
                        'supplier' => $sup,
                        'skor_preferensi' => round($skorAhp, 4),
                    ];
                }
                usort($rankingAhpMurni, fn($a, $b) => $b['skor_preferensi'] <=> $a['skor_preferensi']);
            }
        }

        $ahpDetail = null;
        if ($sesiDipilih) {
            $n = count($kriteriaList);
            $kriteriaIds = $kriteriaList->pluck('id')->toArray();
            $matrixValues = [];
            foreach ($sesiDipilih->perbandingan as $p) {
                $matrixValues[$p->kriteria_a_id][$p->kriteria_b_id] = (float) $p->nilai_perbandingan;
            }

            $ahpMatrix = [];
            for ($i = 0; $i < $n; $i++) {
                $idA = $kriteriaIds[$i];
                for ($j = 0; $j < $n; $j++) {
                    $idB = $kriteriaIds[$j];
                    $ahpMatrix[$i][$j] = $matrixValues[$idA][$idB] ?? ($i == $j ? 1.0 : 1.0);
                }
            }

            $ahpColSums = array_fill(0, $n, 0.0);
            for ($j = 0; $j < $n; $j++) {
                for ($i = 0; $i < $n; $i++) {
                    $ahpColSums[$j] += $ahpMatrix[$i][$j];
                }
            }

            $ahpNormalized = [];
            $ahpEigenVector = array_fill(0, $n, 0.0);
            for ($i = 0; $i < $n; $i++) {
                $ahpNormalized[$i] = [];
                for ($j = 0; $j < $n; $j++) {
                    $norm = ($ahpColSums[$j] > 0) ? ($ahpMatrix[$i][$j] / $ahpColSums[$j]) : 0;
                    $ahpNormalized[$i][$j] = $norm;
                    $ahpEigenVector[$i] += $norm;
                }
                $ahpEigenVector[$i] /= $n;
            }

            $ahpLambdaMax = 0.0;
            for ($i = 0; $i < $n; $i++) {
                $ahpLambdaMax += $ahpColSums[$i] * $ahpEigenVector[$i];
            }

            $ahpCI = ($ahpLambdaMax - $n) / ($n - 1);
            $riTable = [1 => 0.0, 2 => 0.0, 3 => 0.58, 4 => 0.90, 5 => 1.12, 6 => 1.24, 7 => 1.32, 8 => 1.41, 9 => 1.45, 10 => 1.49];
            $ahpRI = $riTable[$n] ?? 1.24;
            $ahpCR = $ahpRI > 0 ? ($ahpCI / $ahpRI) : 0.0;

            $ahpDetail = [
                'matrix' => $ahpMatrix,
                'colSums' => $ahpColSums,
                'normalized' => $ahpNormalized,
                'eigenVector' => $ahpEigenVector,
                'lambdaMax' => $ahpLambdaMax,
                'ci' => $ahpCI,
                'ri' => $ahpRI,
                'cr' => $ahpCR,
                'isConsistent' => ($ahpCR <= 0.1)
            ];
        }

        return view('admin.rekomendasi_supplier.show', compact(
            'selectedProduk',
            'daftarSesiAhp',
            'sesiDipilih',
            'kriteriaList',
            'bobotAHP',
            'matriksKeputusan',
            'matriksNormalisasi',
            'alternatif',
            'minMax',
            'ahpDetail',
            'ranking',
            'rankingSawMurni',
            'rankingAhpMurni',
            'supplierBelumLengkap',
            'tanggalMulai',
            'tanggalSelesai',
            'filterSupplier',
            'includedIds',
            'supplierDikecualikan'
        ));
    }
}
