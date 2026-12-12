<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') — Toko Bahan Bangunan</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/css/adminlte.min.css">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <style>
        .dataTables_wrapper .dataTables_filter input {
            border-radius: 6px;
            border: 1px solid #CBD5E1;
            padding: 5px 12px;
            margin-left: 8px;
        }

        .dataTables_wrapper .dataTables_filter input:focus {
            border-color: #2A9D8F;
            outline: none;
            box-shadow: 0 0 0 2px rgba(42, 157, 143, 0.2);
        }

        .dataTables_wrapper .dataTables_length select {
            border-radius: 6px;
            border: 1px solid #CBD5E1;
            padding: 4px 30px 4px 12px !important;
            width: auto !important;
            display: inline-block !important;
            margin: 0 6px !important;
            cursor: pointer;
        }

        .page-item.active .page-link {
            background-color: #2A9D8F !important;
            border-color: #2A9D8F !important;
            color: #fff !important;
        }

        .page-link {
            color: #264653;
        }

        @media screen {

            .app-sidebar,
            .app-sidebar.bg-body-secondary {
                background-color: #264653 !important;
                border-right: none !important;
                position: fixed !important;
                top: 0 !important;
                bottom: 0 !important;
                left: 0 !important;
                width: 250px !important;
                height: 100vh !important;
                z-index: 1038 !important;
                overflow-y: hidden !important;
            }

            .sidebar-brand {
                background-color: #213d49 !important;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
                height: 3.5rem !important;
                display: flex !important;
                align-items: center !important;
                flex-shrink: 0 !important;
            }

            .sidebar-wrapper {
                height: calc(100vh - 3.5rem) !important;
                overflow-y: auto !important;
            }

            .app-main {
                margin-left: 250px !important;
                min-height: 100vh !important;
            }

            .app-header.navbar {
                margin-left: 250px !important;
            }

            .app-footer {
                margin-left: 250px !important;
            }

            @media (max-width: 991.98px) {

                .app-main,
                .app-header.navbar,
                .app-footer {
                    margin-left: 0 !important;
                }

                .sidebar-collapse .app-sidebar {
                    display: none !important;
                }
            }

            .sidebar-brand .brand-text {
                color: #FFFFFF !important;
                font-weight: 700 !important;
                letter-spacing: 0.5px;
            }

            .sidebar-menu .nav-link {
                color: #E2E8F0 !important;
                margin: 2px 10px !important;
                padding: 9px 12px !important;
                transition: all 0.2s ease-in-out;
                font-size: 0.88rem;
            }

            .sidebar-menu .nav-link:hover {
                background-color: rgba(255, 255, 255, 0.08) !important;
                color: #FFFFFF !important;
            }

            .sidebar-menu .nav-link.active {
                background-color: #2A9D8F !important;
                color: #FFFFFF !important;
                font-weight: 600 !important;
            }

            .sidebar-menu .nav-link.active .nav-icon {
                color: #FFFFFF !important;
            }

            .sidebar-menu .nav-icon {
                color: #CBD5E1 !important;
                margin-right: 8px;
                font-size: 1.05rem;
            }

            .sidebar-menu .nav-treeview .nav-link {
                padding-left: 28px !important;
                font-size: 0.84rem;
            }

            .sidebar-menu .nav-treeview .nav-link.active {
                background-color: #21867a !important;
            }

            .app-header.navbar {
                background-color: #FFFFFF !important;
                border-bottom: 1px solid #E2E8F0 !important;
            }
        }

        .form-control[readonly],
        .form-control:disabled,
        .form-select:disabled,
        input[readonly],
        input:disabled,
        select:disabled,
        textarea[readonly],
        textarea:disabled,
        .input-group-text.bg-disabled,
        .input-group-text.bg-light,
        .bg-disabled,
        .form-control.bg-light,
        .form-control.bg-disabled {
            background-color: #E2E8F0 !important;
            color: #475569 !important;
            cursor: not-allowed !important;
            border-color: #CBD5E1 !important;
        }

        button:disabled,
        .btn:disabled,
        .btn.disabled {
            background-color: #E2E8F0 !important;
            color: #94A3B8 !important;
            border-color: #CBD5E1 !important;
            cursor: not-allowed !important;
            opacity: 0.75 !important;
        }

        .print-only {
            display: none;
        }

        @media print {
            .print-only {
                display: block !important;
            }

            html,
            body {
                width: 100% !important;
                height: auto !important;
                min-height: auto !important;
                overflow: visible !important;
                background: #ffffff !important;
                color: #000000 !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .app-wrapper {
                display: block !important;
                grid-template-columns: none !important;
                grid-template-rows: none !important;
                grid-template-areas: none !important;
                width: 100% !important;
                max-width: 100% !important;
                height: auto !important;
                min-height: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                position: static !important;
                overflow: visible !important;
            }

            .app-main {
                display: block !important;
                grid-area: auto !important;
                width: 100% !important;
                max-width: 100% !important;
                height: auto !important;
                min-height: auto !important;
                margin: 0 !important;
                margin-left: 0 !important;
                padding: 0 !important;
                position: static !important;
                overflow: visible !important;
            }

            .app-content,
            .container-fluid,
            .row,
            .col-12,
            .table-responsive {
                display: block !important;
                width: 100% !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                overflow: visible !important;
            }

            .app-sidebar,
            .app-header,
            .app-footer,
            .app-content-header,
            .sidebar-wrapper,
            .sidebar-brand,
            .brand-link,
            .navbar,
            .no-print,
            .d-print-none,
            .btn,
            button,
            form,
            .alert,
            .dataTables_filter,
            .dataTables_length,
            .dataTables_paginate,
            .dataTables_info {
                display: none !important;
                visibility: hidden !important;
                width: 0 !important;
                height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .card {
                border: 1px solid #cbd5e1 !important;
                box-shadow: none !important;
                background: #ffffff !important;
                margin-bottom: 15px !important;
            }

            .card-header {
                background-color: #f1f5f9 !important;
                color: #000000 !important;
                border-bottom: 2px solid #334155 !important;
                padding: 8px 12px !important;
                display: flex !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .card-header * {
                color: #000000 !important;
            }

            .table-responsive {
                display: block !important;
                overflow: visible !important;
                width: 100% !important;
            }

            table {
                width: 100% !important;
                border-collapse: collapse !important;
                font-size: 8.5pt !important;
            }

            table thead th {
                background-color: #f1f5f9 !important;
                color: #000000 !important;
                border: 1px solid #64748b !important;
                padding: 6px 8px !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            table tbody td,
            table tfoot td {
                border: 1px solid #cbd5e1 !important;
                color: #000000 !important;
                padding: 5px 8px !important;
            }

            thead {
                display: table-header-group;
            }

            tr {
                page-break-inside: avoid;
            }

            .badge {
                border: 1px solid #475569 !important;
                background: #ffffff !important;
                color: #000000 !important;
                font-size: 7.5pt !important;
                font-weight: 600 !important;
                padding: 2px 5px !important;
            }

            @page {
                size: auto;
                margin: 10mm 10mm 10mm 10mm;
            }
        }
    </style>

    @stack('styles')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

    <div class="app-wrapper">

        <nav class="app-header navbar navbar-expand bg-body">
            <div class="container-fluid">
                <ul class="navbar-nav">
                </ul>
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item d-none d-sm-flex align-items-center text-dark small me-2">
                        <i class="bi bi-person-circle fs-5 me-1 text-secondary"></i>
                        <span class="fw-semibold">{{ Auth::user()->nama ?? Auth::user()->name }}</span>
                        <span class="badge ms-2 text-capitalize"
                            style="background-color: #EBF5F3; color: #264653;">{{ Auth::user()->role }}</span>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <aside class="app-sidebar bg-body-secondary" data-bs-theme="dark">
            <div class="sidebar-brand py-3">
                <a href="{{ url('/') }}" class="brand-link text-decoration-none">
                    <span class="brand-text d-flex align-items-center">
                        <i class="bi bi-shop fs-4 me-2 text-warning"></i>
                        <span class="fs-6 fw-bold">Toko Bahan Bangunan X</span>
                    </span>
                </a>
            </div>

            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">

                        @can('access-admin')

                            <li class="nav-item">
                                <a href="{{ route('admin.dashboard') }}"
                                    class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-speedometer2"></i>
                                    <p>Dashboard</p>
                                </a>
                            </li>

                            <li class="nav-header">MASTER DATA</li>

                            <li
                                class="nav-item has-treeview {{ (request()->routeIs('admin.produk*', 'admin.kategori*', 'admin.merek*', 'admin.satuan*') || (request()->routeIs('admin.konversi.*') && !request()->routeIs('admin.konversi-produk.*'))) ? 'menu-open' : '' }}">
                                <a href="#"
                                    class="nav-link {{ (request()->routeIs('admin.produk*', 'admin.kategori*', 'admin.merek*', 'admin.satuan*') || (request()->routeIs('admin.konversi.*') && !request()->routeIs('admin.konversi-produk.*'))) ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-box-seam"></i>
                                    <p>Produk & Stok <i class="nav-arrow bi bi-chevron-right"></i></p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.produk.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.produk*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-dot"></i>
                                            <p>Daftar Produk</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.kategori.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.kategori*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-dot"></i>
                                            <p>Kategori</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.merek.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.merek*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-dot"></i>
                                            <p>Merek</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.satuan.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.satuan*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-dot"></i>
                                            <p>Satuan</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.konversi.index') }}"
                                            class="nav-link {{ (request()->routeIs('admin.konversi.*') && !request()->routeIs('admin.konversi-produk.*')) ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-dot"></i>
                                            <p>Rumus Konversi</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.supplier.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.supplier*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-truck"></i>
                                    <p>Supplier</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.customer.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.customer*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-people"></i>
                                    <p>Customer</p>
                                </a>
                            </li>

                            <li class="nav-header">TRANSAKSI & LAPORAN</li>

                            <li
                                class="nav-item has-treeview {{ request()->routeIs('admin.pembelian*', 'admin.pembayaran-hutang*') ? 'menu-open' : '' }}">
                                <a href="#"
                                    class="nav-link {{ request()->routeIs('admin.pembelian*', 'admin.pembayaran-hutang*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-cart-plus"></i>
                                    <p>
                                        Pembelian
                                        <i class="nav-arrow bi bi-chevron-right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.pembelian.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.pembelian.index', 'admin.pembelian.create', 'admin.pembelian.show') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-dot"></i>
                                            <p>Order Pembelian (PO)</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.pembelian.penerimaan.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.pembelian.penerimaan*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-dot"></i>
                                            <p>Penerimaan Barang</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.pembayaran-hutang.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.pembayaran-hutang*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-dot"></i>
                                            <p>Pembayaran Hutang (Tempo)</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <li
                                class="nav-item has-treeview {{ request()->routeIs('admin.penjualan*', 'admin.piutang-customer*') ? 'menu-open' : '' }}">
                                <a href="#"
                                    class="nav-link {{ request()->routeIs('admin.penjualan*', 'admin.piutang-customer*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-cash-coin"></i>
                                    <p>
                                        Penjualan
                                        <i class="nav-arrow bi bi-chevron-right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.penjualan.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.penjualan.index', 'admin.penjualan.create', 'admin.penjualan.show') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-dot"></i>
                                            <p>Order Penjualan (Nota/SO)</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.penjualan.pengiriman.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.penjualan.pengiriman*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-dot"></i>
                                            <p>Pengiriman Barang</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.piutang-customer.index') }}"
                                            class="nav-link {{ request()->routeIs('admin.piutang-customer*') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-dot"></i>
                                            <p>Piutang Pelanggan (Tempo)</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <li
                                class="nav-item has-treeview {{ request()->routeIs('admin.laporan.*') ? 'menu-open' : '' }}">
                                <a href="#" class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-file-earmark-bar-graph"></i>
                                    <p>
                                        Laporan
                                        <i class="nav-arrow bi bi-chevron-right"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('admin.laporan.pembelian') }}"
                                            class="nav-link {{ request()->routeIs('admin.laporan.pembelian') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-dot"></i>
                                            <p>Laporan Pembelian</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.laporan.penjualan') }}"
                                            class="nav-link {{ request()->routeIs('admin.laporan.penjualan') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-dot"></i>
                                            <p>Laporan Penjualan</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('admin.laporan.penilaian') }}"
                                            class="nav-link {{ request()->routeIs('admin.laporan.penilaian') ? 'active' : '' }}">
                                            <i class="nav-icon bi bi-dot"></i>
                                            <p>Laporan Penilaian (Kriteria)</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                            <li class="nav-header">INVENTORI & STOK</li>

                            <li class="nav-item">
                                <a href="{{ route('admin.stok-opname.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.stok-opname*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-clipboard-check"></i>
                                    <p>Stok Opname</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('admin.konversi-produk.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.konversi-produk*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-arrow-repeat"></i>
                                    <p>Konversi Produk</p>
                                </a>
                            </li>

                            <li class="nav-header">SISTEM KEPUTUSAN (SPK)</li>

                            <li class="nav-item">
                                <a href="{{ route('admin.sesi-perhitungan-ahp.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.sesi-perhitungan-ahp*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-diagram-3"></i>
                                    <p>Bobot Penilaian</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('admin.rekomendasi-supplier.index') }}"
                                    class="nav-link {{ request()->routeIs('admin.rekomendasi-supplier*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-trophy"></i>
                                    <p>Rekomendasi Supplier</p>
                                </a>
                            </li>
                        @endcan

                        @can('access-kasir')

                            <li class="nav-item">
                                <a href="{{ route('kasir.dashboard') }}"
                                    class="nav-link {{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-speedometer2"></i>
                                    <p>Dashboard Kasir</p>
                                </a>
                            </li>

                            <li class="nav-header">TRANSAKSI PENJUALAN</li>

                            <li class="nav-item">
                                <a href="{{ route('kasir.penjualan.index') }}"
                                    class="nav-link {{ request()->routeIs('kasir.penjualan.index', 'kasir.penjualan.create', 'kasir.penjualan.show') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-receipt"></i>
                                    <p>Order Penjualan (Nota/SO)</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('kasir.penjualan.pengiriman.index') }}"
                                    class="nav-link {{ request()->routeIs('kasir.penjualan.pengiriman*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-truck"></i>
                                    <p>Pengiriman Barang</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('kasir.piutang-customer.index') }}"
                                    class="nav-link {{ request()->routeIs('kasir.piutang-customer*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-wallet2"></i>
                                    <p>Piutang Pelanggan</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('kasir.customer.index') }}"
                                    class="nav-link {{ request()->routeIs('kasir.customer*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-people"></i>
                                    <p>Data Customer</p>
                                </a>
                            </li>

                            <li class="nav-header">INVENTORI & STOK</li>

                            <li class="nav-item">
                                <a href="{{ route('kasir.stok-opname.index') }}"
                                    class="nav-link {{ request()->routeIs('kasir.stok-opname*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-clipboard-check"></i>
                                    <p>Stok Opname</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('kasir.konversi-produk.index') }}"
                                    class="nav-link {{ request()->routeIs('kasir.konversi-produk*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-arrow-repeat"></i>
                                    <p>Konversi Produk</p>
                                </a>
                            </li>

                        @endcan

                    </ul>
                </nav>
            </div>
        </aside>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">@yield('page_title', 'Dashboard')</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                @yield('breadcrumb')
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="app-content">
                <div class="container-fluid">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    <div id="ajax-flash-container"></div>

                    @yield('content')
                </div>
            </div>
        </main>

        <footer class="app-footer">
            <strong>Sistem Informasi Toko Bahan Bangunan</strong> &copy;
        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-beta3/dist/js/adminlte.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $.extend(true, $.fn.dataTable.defaults, {
            paging: false,
            info: false,
            language: {
                search: "Cari:",
                searchPlaceholder: "Cari data di semua kolom...",
                zeroRecords: "Tidak ada data yang cocok"
            }
        });
    </script>

    <script>
        window.cetakLaporan = function (url) {
            var frame = document.getElementById('iframe-cetak-laporan');
            if (!frame) {
                frame = document.createElement('iframe');
                frame.id = 'iframe-cetak-laporan';
                frame.style.position = 'fixed';
                frame.style.right = '0';
                frame.style.bottom = '0';
                frame.style.width = '0';
                frame.style.height = '0';
                frame.style.border = '0';
                document.body.appendChild(frame);
            }
            frame.onload = function () {
                setTimeout(function () {
                    try {
                        frame.contentWindow.focus();
                        frame.contentWindow.print();
                    } catch (e) {
                        window.open(url, '_blank');
                    }
                }, 200);
            };
            frame.src = url;
        };
    </script>

    <script>
        window.showFlashAlert = function (type, message) {
            const isError = type === 'error';
            const cls = isError ? 'alert-danger' : 'alert-success';
            const icon = isError ? 'bi-exclamation-triangle' : 'bi-check-circle';
            const container = document.getElementById('ajax-flash-container');
            if (container) {
                container.innerHTML = `<div class="alert ${cls} alert-dismissible fade show" role="alert"><i class="bi ${icon} me-2"></i> ${message}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>`;
            }
        };

        document.addEventListener('DOMContentLoaded', function () {
            const successMsg = sessionStorage.getItem('flash_success');
            if (successMsg) {
                window.showFlashAlert('success', successMsg);
                sessionStorage.removeItem('flash_success');
            }
            const errorMsg = sessionStorage.getItem('flash_error');
            if (errorMsg) {
                window.showFlashAlert('error', errorMsg);
                sessionStorage.removeItem('flash_error');
            }
        });
    </script>

    @stack('scripts')
</body>

</html>