@extends('layouts.adminlte')

@section('title', 'Detail Stok Opname')
@section('page_title', 'Bukti Hasil Penyesuaian Stok Opname')

@section('content')
    <div class="container-fluid">

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center text-white"
                style="background-color: #264653;">
                <h5 class="card-title fw-bold m-0"><i class="bi bi-info-circle me-2"></i>Informasi Opname</h5>
                <a href="{{ route('admin.stok-opname.index') }}" class="btn btn-sm text-white"
                    style="background-color: rgba(255,255,255,0.2);">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <p class="mb-1 text-muted">Tanggal Opname:</p>
                        <h6 class="fw-bold">{{ \Carbon\Carbon::parse($opname->tanggal)->format('d F Y - H:i') }}</h6>
                    </div>
                    <div class="col-md-3">
                        <p class="mb-1 text-muted">Petugas:</p>
                        <h6 class="fw-bold">{{ $opname->user->name ?? '-' }}</h6>
                    </div>
                    <div class="col-md-3">
                        <p class="mb-1 text-muted">Catatan:</p>
                        <h6 class="fw-bold">{{ $opname->catatan ?? '-' }}</h6>
                    </div>
                    <div class="col-md-3">
                        <p class="mb-1 text-muted">Status Penyesuaian:</p>
                        @if(($opname->status ?? 'menunggu_persetujuan') === 'disesuaikan')
                            <span class="badge fs-6" style="background-color: #D1FAE5; color: #065F46;"><i
                                    class="bi bi-check-circle me-1"></i> Disesuaikan ke Gudang</span>
                        @else
                            <span class="badge fs-6" style="background-color: #FEF3C7; color: #B45309;"><i
                                    class="bi bi-hourglass-split me-1"></i> Menunggu Persetujuan</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header text-white" style="background-color: #264653;">
                <h6 class="card-title fw-bold m-0"><i class="bi bi-box-seam me-2"></i>Rincian Selisih Stok</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle m-0 text-center">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th class="text-start">Kode & Nama Produk</th>
                                <th>Stok dalam Sistem</th>
                                <th>Stok Asli di Gudang</th>
                                <th>Selisih Penyesuaian</th>
                                <th>Satuan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($opname->detailStokOpname as $idx => $d)
                                <tr>
                                    <td>{{ $idx + 1 }}</td>
                                    <td class="text-start">
                                        <span
                                            class="badge bg-secondary font-monospace me-1">{{ $d->produk->kode_produk }}</span>
                                        <strong>{{ $d->produk->nama_produk }}</strong>
                                    </td>
                                    <td class="font-monospace">{{ (float) $d->stok_sistem }}</td>
                                    <td class="font-monospace fw-bold">{{ (float) $d->stok_fisik }}</td>
                                    <td
                                        class="font-monospace fw-bold {{ $d->selisih < 0 ? 'text-danger' : ($d->selisih > 0 ? 'text-success' : 'text-muted') }}">
                                        {{ $d->selisih > 0 ? '+' : '' }}{{ (float) $d->selisih }}
                                    </td>
                                    <td>{{ $d->produk->satuanDasar->nama_satuan ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            @if(($opname->status ?? 'menunggu_persetujuan') !== 'disesuaikan')
                <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                    <span class="text-muted">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>
                        @if(Auth::user()->role === 'admin')
                            Stok produk di master data belum disesuaikan. Klik tombol di samping untuk menyetujui penyesuaian fisik.
                        @else
                            Menunggu persetujuan pemilik toko (Admin) untuk penyesuaian stok master produk.
                        @endif
                    </span>
                    @if(Auth::user()->role === 'admin')
                        <form action="{{ route('admin.stok-opname.reconcile', $opname->id) }}" method="POST"
                            onsubmit="return confirm('Apakah Anda yakin ingin menyetujui dan menyesuaikan stok master produk di database sesuai hasil fisik nyata di gudang?')">
                            @csrf
                            <button type="submit" class="btn btn-success fw-bold">
                                <i class="bi bi-check2-all me-1"></i> Setujui & Terapkan Penyesuaian Stok
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection