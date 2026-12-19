<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Penjualan;
use App\Models\Pembelian;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (auth()->user()->role == 'admin') {
            $bulanIni = Carbon::now()->month;
            $tahunIni = Carbon::now()->year;

            $totalPenjualanBulanIni = Penjualan::where('status', '!=', 'batal')
                ->whereMonth('tanggal', $bulanIni)
                ->whereYear('tanggal', $tahunIni)
                ->sum('total');
            $jumlahPenjualanBulanIni = Penjualan::where('status', '!=', 'batal')
                ->whereMonth('tanggal', $bulanIni)
                ->whereYear('tanggal', $tahunIni)
                ->count();

            $totalPembelianBulanIni = Pembelian::where('status', '!=', 'batal')
                ->whereMonth('tanggal', $bulanIni)
                ->whereYear('tanggal', $tahunIni)
                ->sum('total');
            $jumlahPembelianBulanIni = Pembelian::where('status', '!=', 'batal')
                ->whereMonth('tanggal', $bulanIni)
                ->whereYear('tanggal', $tahunIni)
                ->count();

            $produkStokMenipis = Produk::with('satuanDasar')
                ->whereColumn('stok', '<=', 'stok_minimum')
                ->orderBy('stok', 'asc')
                ->get();

            $daftarHutang = Pembelian::with(['supplier', 'pembayaranHutang'])
                ->where('status', '!=', 'batal')
                ->where('status_pembayaran', '!=', 'lunas')
                ->orderBy('tanggal_jatuh_tempo', 'asc')
                ->get();

            $totalHutangBelumLunas = $daftarHutang->sum(function ($p) {
                return $p->sisa_hutang;
            });
            $jumlahHutangBelumLunas = $daftarHutang->count();
            $batasJatuhTempo = Carbon::now()->addDays(7)->endOfDay();
            $hutangJatuhTempo = $daftarHutang->filter(function ($p) use ($batasJatuhTempo) {
                return $p->tanggal_jatuh_tempo && Carbon::parse($p->tanggal_jatuh_tempo)->lte($batasJatuhTempo);
            })->values();

            $daftarPiutang = Penjualan::with(['customer', 'pembayaranPiutang'])
                ->where('status', '!=', 'batal')
                ->where('status_pembayaran', '!=', 'lunas')
                ->orderBy('tanggal', 'asc')
                ->get();

            $totalPiutangBelumLunas = $daftarPiutang->sum(function ($p) {
                return $p->sisa_piutang;
            });
            $piutangBelumLunas = $daftarPiutang;

            return view('admin.dashboard', compact(
                'totalPenjualanBulanIni',
                'jumlahPenjualanBulanIni',
                'totalPembelianBulanIni',
                'jumlahPembelianBulanIni',
                'produkStokMenipis',
                'totalHutangBelumLunas',
                'jumlahHutangBelumLunas',
                'hutangJatuhTempo',
                'totalPiutangBelumLunas',
                'piutangBelumLunas'
            ));
        }

        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $totalPenjualanBulanIni = Penjualan::where('status', '!=', 'batal')
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->sum('total');
        $jumlahPenjualanBulanIni = Penjualan::where('status', '!=', 'batal')
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->count();

        $daftarPiutang = Penjualan::with(['customer', 'pembayaranPiutang'])
            ->where('status', '!=', 'batal')
            ->where('status_pembayaran', '!=', 'lunas')
            ->orderBy('tanggal', 'asc')
            ->get();

        $totalPiutangBelumLunas = $daftarPiutang->sum(function ($p) {
            return $p->sisa_piutang;
        });
        $piutangBelumLunas = $daftarPiutang;

        $daftarPengiriman = Penjualan::with('customer')
            ->where('status', '!=', 'batal')
            ->where('status_pengiriman', '!=', 'seluruh')
            ->orderBy('tanggal', 'asc')
            ->get();

        $jumlahBelumDikirim = $daftarPengiriman->count();
        $pengirimanPending = $daftarPengiriman->take(5);

        return view('kasir.dashboard', compact(
            'totalPenjualanBulanIni',
            'jumlahPenjualanBulanIni',
            'totalPiutangBelumLunas',
            'piutangBelumLunas',
            'jumlahBelumDikirim',
            'pengirimanPending'
        ));
    }
}
