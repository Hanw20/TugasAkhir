<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 11pt; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 18px; }
        th, td { border: 1px solid #333333; padding: 5px 8px; }
        th { background-color: #264653; color: #ffffff; font-weight: bold; text-align: center; }
        .subhead { background-color: #E2E8F0; font-weight: bold; }
        .num { text-align: right; }
        .center { text-align: center; }
        .info-table td { border: none; padding: 3px 6px; }
    </style>
</head>
<body>
    <h3>LAPORAN HASIL REKOMENDASI SUPPLIER (AHP-SAW)</h3>

    <table class="info-table">
        <tr>
            <td style="width: 200px;"><strong>Produk</strong></td>
            <td>: [{{ $selectedProduk->kode_produk }}] {{ $selectedProduk->nama_produk }}</td>
        </tr>
        <tr>
            <td><strong>Sesi Pembobotan AHP</strong></td>
            <td>: {{ $sesiDipilih->nama_sesi ?? '-' }} (CR: {{ number_format($ahpDetail['cr'] ?? 0, 4) }})</td>
        </tr>
        <tr>
            <td><strong>Periode Data</strong></td>
            <td>:
                @if ($tanggalMulai || $tanggalSelesai)
                    {{ $tanggalMulai ? \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') : 'Awal' }}
                    s/d
                    {{ $tanggalSelesai ? \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') : 'Sekarang' }}
                @else
                    Semua Periode
                @endif
            </td>
        </tr>
        @if (isset($supplierDikecualikan) && count($supplierDikecualikan) > 0)
            <tr>
                <td><strong>Supplier Dikecualikan</strong></td>
                <td>: {{ collect($supplierDikecualikan)->pluck('nama_supplier')->implode(', ') }}</td>
            </tr>
        @endif
    </table>

    <h4>1. Bobot Prioritas Kriteria (AHP)</h4>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Kriteria</th>
                <th>Jenis</th>
                <th>Bobot Prioritas</th>
                <th>Persentase</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kriteriaList as $k)
                @php $w = $bobotAHP[$k->kode_kriteria] ?? 0; @endphp
                <tr>
                    <td class="center">{{ $k->kode_kriteria }}</td>
                    <td>{{ $k->nama_kriteria }}</td>
                    <td class="center">{{ strtoupper($k->jenis_kriteria) }}</td>
                    <td class="num">{{ number_format($w, 4) }}</td>
                    <td class="num">{{ number_format($w * 100, 2) }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4>2. Matriks Keputusan Awal (X)</h4>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Supplier</th>
                @foreach ($kriteriaList as $k)
                    <th>{{ $k->kode_kriteria }} - {{ $k->nama_kriteria }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($alternatif as $sup)
                <tr>
                    <td class="center">{{ $sup->kode_supplier }}</td>
                    <td>{{ $sup->nama_supplier }}</td>
                    @foreach ($kriteriaList as $k)
                        <td class="num">{{ number_format($matriksKeputusan[$sup->id][$k->kode_kriteria] ?? 0, 2) }}</td>
                    @endforeach
                </tr>
            @endforeach
            @if (count($minMax) > 0)
                <tr class="subhead">
                    <td colspan="2">Nilai Maksimum (Max)</td>
                    @foreach ($kriteriaList as $k)
                        <td class="num">{{ number_format($minMax[$k->kode_kriteria]['max'] ?? 0, 2) }}</td>
                    @endforeach
                </tr>
                <tr class="subhead">
                    <td colspan="2">Nilai Minimum (Min)</td>
                    @foreach ($kriteriaList as $k)
                        <td class="num">{{ number_format($minMax[$k->kode_kriteria]['min'] ?? 0, 2) }}</td>
                    @endforeach
                </tr>
            @endif
        </tbody>
    </table>

    <h4>3. Matriks Normalisasi SAW (R)</h4>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Supplier</th>
                @foreach ($kriteriaList as $k)
                    <th>{{ $k->kode_kriteria }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($alternatif as $sup)
                <tr>
                    <td class="center">{{ $sup->kode_supplier }}</td>
                    <td>{{ $sup->nama_supplier }}</td>
                    @foreach ($kriteriaList as $k)
                        <td class="num">{{ number_format($matriksNormalisasi[$sup->id][$k->kode_kriteria] ?? 0, 4) }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4>4. Perbandingan Peringkat Akhir</h4>
    <table>
        <thead>
            <tr>
                <th>Peringkat</th>
                <th>AHP-SAW (Metode Utama)</th>
                <th>Skor AHP-SAW</th>
                <th>SAW Murni</th>
                <th>Skor SAW</th>
                <th>AHP Murni</th>
                <th>Skor AHP</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ranking as $idx => $rHybrid)
                @php
                    $rSaw = $rankingSawMurni[$idx] ?? null;
                    $rAhp = $rankingAhpMurni[$idx] ?? null;
                @endphp
                <tr>
                    <td class="center">#{{ $idx + 1 }}</td>
                    <td>{{ $rHybrid['supplier']->nama_supplier }}</td>
                    <td class="num">{{ number_format($rHybrid['skor_preferensi'], 4) }}</td>
                    <td>{{ $rSaw ? $rSaw['supplier']->nama_supplier : '-' }}</td>
                    <td class="num">{{ $rSaw ? number_format($rSaw['skor_preferensi'], 4) : '-' }}</td>
                    <td>{{ $rAhp ? $rAhp['supplier']->nama_supplier : '-' }}</td>
                    <td class="num">{{ $rAhp ? number_format($rAhp['skor_preferensi'], 4) : '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
