@extends('layouts.adminlte')

@section('title', 'Dashboard Kasir')
@section('page_title', 'Dashboard Kasir')

@section('content')

    <div class="row mb-4">
        <div class="col-12">
            <div class="card" style="background-color: #EBF5F3;">
                <div class="card-body py-3 px-4 d-flex align-items-center">
                    <div>
                        <h5 class="mb-0 fw-bold" style="color: #264653;">
                            Selamat Datang di Sistem Informasi Toko Bahan Bangunan X
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-3 g-3 mb-4">

        <div class="col">
            <div class="card h-100" style="background: #ffffff;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge p-2 me-2" style="background-color: #E0F2FE; color: #0284C7;">
                            <i class="bi bi-cash-stack fs-5"></i>
                        </span>
                        <span class="text-muted small fw-semibold">Penjualan Bulan Ini</span>
                    </div>
                    <h5 class="fw-bold mb-1 text-dark">Rp {{ number_format($totalPenjualanBulanIni, 0, ',', '.') }}</h5>
                    <small class="text-muted">{{ $jumlahPenjualanBulanIni }} Transaksi</small>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100" style="background: #ffffff;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge p-2 me-2" style="background-color: #DCFCE7; color: #16A34A;">
                            <i class="bi bi-wallet2 fs-5"></i>
                        </span>
                        <span class="text-muted small fw-semibold">Piutang Pelanggan</span>
                    </div>
                    <h5 class="fw-bold mb-1 text-dark">Rp {{ number_format($totalPiutangBelumLunas, 0, ',', '.') }}</h5>
                    <span class="badge px-2 py-1"
                        style="background-color: #DCFCE7; color: #166534; font-size: 0.75rem;">{{ $piutangBelumLunas->count() }}
                        Tagihan</span>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100" style="background: #ffffff;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge p-2 me-2" style="background-color: #FEF3C7; color: #D97706;">
                            <i class="bi bi-truck fs-5"></i>
                        </span>
                        <span class="text-muted small fw-semibold">Menunggu Pengiriman</span>
                    </div>
                    <h5 class="fw-bold mb-1 text-dark">{{ $jumlahBelumDikirim }} Pesanan</h5>
                    <span class="badge px-2 py-1"
                        style="background-color: #FEF3C7; color: #92400E; font-size: 0.75rem;">Perlu Dikirim</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">

        <div class="col-lg-6 mb-3">
            <div class="card h-100">
                <div class="card-header bg-white py-3 border-0 d-flex align-items-center justify-content-between">
                    <h5 class="card-title fw-bold text-dark mb-0 fs-6">
                        Pengiriman Barang Pelanggan
                    </h5>
                    <span class="badge" style="background-color: #FEF3C7; color: #B45309; font-size: 0.75rem;">Antrean
                        Kirim</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-sm mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">No Nota</th>
                                    <th>Pelanggan</th>
                                    <th>Tanggal</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center pe-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pengirimanPending as $kirim)
                                    <tr>
                                        <td class="ps-3 fw-bold text-dark">{{ $kirim->no_nota }}</td>
                                        <td class="text-dark">{{ $kirim->customer->nama_customer ?? 'Pelanggan Umum' }}</td>
                                        <td class="text-secondary">
                                            {{ $kirim->tanggal ? \Carbon\Carbon::parse($kirim->tanggal)->format('d/m/Y') : '-' }}
                                        </td>
                                        <td class="text-center">
                                            @if($kirim->status_pengiriman == 'dikirim_sebagian')
                                                <span class="badge"
                                                    style="background-color: #FEF3C7; color: #B45309; font-weight: 600;">Sebagian</span>
                                            @else
                                                <span class="badge"
                                                    style="background-color: #FEE2E2; color: #B91C1C; font-weight: 600;">Belum
                                                    Dikirim</span>
                                            @endif
                                        </td>
                                        <td class="text-center pe-3">
                                            <a href="{{ route('kasir.penjualan.kirim.create', $kirim->id) }}" class="btn btn-sm"
                                                style="background-color: #E0F2FE; color: #0369A1; font-weight: 500; font-size: 0.75rem; padding: 2px 8px;">
                                                Kirim
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-3 text-muted">
                                            <i class="bi bi-check-circle me-1" style="color: #2A9D8F;"></i> Semua pesanan
                                            pelanggan telah terkirim.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-3">
            <div class="card h-100">
                <div class="card-header bg-white py-3 border-0 d-flex align-items-center justify-content-between">
                    <h5 class="card-title fw-bold text-dark mb-0 fs-6">
                        Piutang Penjualan Pelanggan
                    </h5>
                    <span class="badge" style="background-color: #DCFCE7; color: #166534; font-size: 0.75rem;">Piutang
                        Usaha</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-sm mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">No Nota</th>
                                    <th>Pelanggan</th>
                                    <th>Tanggal</th>
                                    <th class="text-end">Sisa Piutang</th>
                                    <th class="text-center pe-3">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($piutangBelumLunas as $jual)
                                    <tr>
                                        <td class="ps-3 fw-bold text-dark">{{ $jual->no_nota }}</td>
                                        <td class="text-dark">{{ $jual->customer->nama_customer ?? 'Pelanggan Umum' }}</td>
                                        <td class="text-secondary">
                                            @if($jual->tanggal)
                                                @php
                                                    $tglJual = \Carbon\Carbon::parse($jual->tanggal)->startOfDay();
                                                    $umurHari = $tglJual->diffInDays(\Carbon\Carbon::now()->startOfDay());
                                                @endphp
                                                {{ $tglJual->format('d/m/Y') }}
                                                <br><small class="text-muted fw-semibold">{{ $umurHari > 0 ? 'Sudah ' . $umurHari . ' hari' : 'Hari ini' }}</small>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="text-end fw-bold" style="color: #2A9D8F;">
                                            Rp {{ number_format($jual->sisa_piutang, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center pe-3">
                                            @if($jual->status_pembayaran == 'sebagian')
                                                <span class="badge"
                                                    style="background-color: #FEF3C7; color: #B45309; font-weight: 600;">Sebagian</span>
                                            @else
                                                <span class="badge"
                                                    style="background-color: #FEE2E2; color: #B91C1C; font-weight: 600;">Belum
                                                    Lunas</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-3 text-muted">
                                            <i class="bi bi-check-circle me-1" style="color: #2A9D8F;"></i> Semua penjualan
                                            tempo pelanggan telah lunas.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection