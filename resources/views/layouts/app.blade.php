<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>@yield('title', 'Smart Stock')</title>
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
    {{--
    <link href="{{ asset('tabler/css/tabler.min.css') }}" rel="stylesheet">
    <link href="{{ asset('tabler/css/tabler-flags.min.css') }}" rel="stylesheet">
    <link href="{{ asset('tabler/css/tabler-payments.min.css') }}" rel="stylesheet">
    <link href="{{ asset('tabler/css/tabler-vendors.min.css') }}" rel="stylesheet"> --}}
    <style>
        @import url('https://rsms.me/inter/inter.css');

        :root {
            --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }

        body {
            font-feature-settings: "cv03", "cv04", "cv11";
            font-family: var(--tblr-font-sans-serif);
        }

        th {
            text-align: center !important;
        }
    </style>
    {{--
    <link href="{{ asset('tabler/css/tabler.min.css') }}" rel="stylesheet"> --}}
    {{--
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css"> --}}

    <link rel="stylesheet" href="{{ Vite::asset('resources/css/tabler.css') }}">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Icon Search Custom pada Select2 --}}
    <style>
        .select2-container--default .select2-search--dropdown .select2-search__field {
            padding-left: 1.8rem;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='%23B0B0B0' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='icon icon-tabler icons-tabler-outline icon-tabler-search'%3E%3Cpath stroke='none' d='M0 0h24v24H0z' fill='none'/%3E%3Cpath d='M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0' /%3E%3Cpath d='M21 21l-6 -6' /%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: 0.5rem center;
            background-size: 0.8rem;
        }
    </style>
    {{--
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="manifest" href="/site.webmanifest"> --}}
    <!-- Meta Tags Generated with https://metatags.io -->
</head>

<body>
    <script src="{{ asset('tabler/js/demo-theme.min.js') }}"></script>
    <div aria-live="polite" aria-atomic="true" class="position-relative">
        <div class="toast-container top-0 end-0 p-3" id="toastContainer"></div>
    </div>
    <div class="page">
        <!-- Sidebar -->
        <aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu"
                    aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <h1 class="navbar-brand navbar-brand-autodark w-100">
                    <a href="">
                        <div class="flex justify-center">
                            <div
                                style="
                                    background-color: rgba(255, 255, 255, 0.95); 
                                    padding: 0.5rem 1rem; 
                                    border-radius: 0.5rem; 
                                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
                                    backdrop-filter: blur(2px);
                                    transition: background-color 0.3s ease;
                                ">
                                <img src="{{ asset('logo.png') }}" alt="Logo Smart Stock"
                                    style="width: 100px !important;">
                            </div>
                        </div>
                    </a>
                </h1>


                {{-- <div class="text-center">
                    <span class="badge bg-white badge-blink">{{ Auth::user()->peran }}</span>
                </div> --}}
                <div class="collapse navbar-collapse" id="sidebar-menu">
                    <ul class="navbar-nav pt-lg-3">
                        @php
                            $user = Auth::user();
                            $dashboardRouteName = $user->role === 'admin' ? 'admin.dashboard' : 'owner.dashboard';
                        @endphp
                        <li class="nav-item {{ Route::currentRouteName() == $dashboardRouteName ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route($dashboardRouteName) }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <!-- Home Icon -->
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                                        <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                                        <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                                    </svg>
                                </span>
                                <span class="nav-link-title">
                                    Dashboard
                                </span>
                            </a>
                        </li>
                        <li class="nav-item {{ Route::currentRouteName() == 'daster.index' ? 'active' : '' }}">
                            <a class="nav-link @if (Route::currentRouteName() == 'daster.index') active @endif"
                                href="{{ route('daster.index') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-shirt">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M15 4l6 2v5h-3v8a1 1 0 0 1 -1 1h-10a1 1 0 0 1 -1 -1v-8h-3v-5l6 -2a3 3 0 0 0 6 0" />
                                    </svg>
                                </span>
                                <span class="nav-link-title">
                                    Produk
                                </span>
                            </a>
                        </li>
                        <li class="nav-item {{ Route::currentRouteName() == 'current.stock.index' ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('current.stock.index') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-clock">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                        <path d="M12 7v5l3 3" />
                                    </svg>
                                </span>
                                <span class="nav-link-title">
                                    Stok Terkini
                                </span>
                            </a>
                        </li>
                        <li class="nav-item {{ Route::currentRouteName() == 'calculator.index' ? 'active' : '' }}">
                            <a class="nav-link" href="{{ route('calculator.index') }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-calculator">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M4 3m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                        <path
                                            d="M8 7m0 1a1 1 0 0 1 1 -1h6a1 1 0 0 1 1 1v1a1 1 0 0 1 -1 1h-6a1 1 0 0 1 -1 -1z" />
                                        <path d="M8 14l0 .01" />
                                        <path d="M12 14l0 .01" />
                                        <path d="M16 14l0 .01" />
                                        <path d="M8 17l0 .01" />
                                        <path d="M12 17l0 .01" />
                                        <path d="M16 17l0 .01" />
                                    </svg>
                                </span>
                                <span class="nav-link-title">
                                    Kalkulator Marketplace
                                </span>
                            </a>
                        </li>
                        @php
                            $isManajemenStokActive = in_array(Route::currentRouteName(), [
                                'stock-in.index',
                                'stock-out.index',
                                'stockOpname.index',
                            ]);
                        @endphp
                        <li class="nav-item dropdown {{ $isManajemenStokActive ? 'active show' : '' }}">
                            <a class="nav-link dropdown-toggle {{ $isManajemenStokActive ? '' : 'collapsed' }}"
                                href="navbar-base" data-bs-toggle="dropdown" data-bs-auto-close="false"
                                role="button" aria-expanded="{{ $isManajemenStokActive ? 'true' : 'false' }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-package">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5" />
                                        <path d="M12 12l8 -4.5" />
                                        <path d="M12 12l0 9" />
                                        <path d="M12 12l-8 -4.5" />
                                        <path d="M16 5.25l-8 4.5" />
                                    </svg>
                                </span>
                                <span class="nav-link-title">
                                    Manajemen Stok
                                </span>
                            </a>
                            <div class="dropdown-menu">
                                <div class="dropdown-menu-columns">
                                    <div class="dropdown-menu-column">
                                        <a class="dropdown-item {{ Route::currentRouteName() == 'stock-in.index' ? 'active' : '' }}"
                                            href="{{ route('stock-in.index') }}">
                                            Stok Masuk
                                        </a>
                                        <a class="dropdown-item {{ Route::currentRouteName() == 'stock-out.index' ? 'active' : '' }}"
                                            href="{{ route('stock-out.index') }}">
                                            Stok Keluar
                                        </a>
                                        <a class="dropdown-item {{ Route::currentRouteName() == 'stockOpname.index' ? 'active' : '' }}"
                                            href="{{ route('stockOpname.index') }}">
                                            Stok Opname
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>
                        @php
                            $isScanProdukActive = in_array(Route::currentRouteName(), [
                                'barcode.masuk',
                                'barcode.keluar',
                                'barcode.package-deal',
                                'barcode.package-business',
                                'barcode.pre-order',
                            ]);
                        @endphp
                        <li class="nav-item dropdown {{ $isScanProdukActive ? 'active show' : '' }}">
                            <a class="nav-link dropdown-toggle {{ $isScanProdukActive ? '' : 'collapsed' }}"
                                href="navbar-base" data-bs-toggle="dropdown" data-bs-auto-close="false"
                                role="button" aria-expanded="{{ $isScanProdukActive ? 'true' : 'false' }}">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-barcode">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M4 7v-1a2 2 0 0 1 2 -2h2" />
                                        <path d="M4 17v1a2 2 0 0 0 2 2h2" />
                                        <path d="M16 4h2a2 2 0 0 1 2 2v1" />
                                        <path d="M16 20h2a2 2 0 0 0 2 -2v-1" />
                                        <path d="M5 11h1v2h-1z" />
                                        <path d="M10 11l0 2" />
                                        <path d="M14 11h1v2h-1z" />
                                        <path d="M19 11l0 2" />
                                    </svg>
                                </span>
                                <span class="nav-link-title">
                                    Scan Produk
                                </span>
                            </a>
                            <div class="dropdown-menu {{ $isScanProdukActive ? 'show' : '' }}">
                                <div class="dropdown-menu-columns">
                                    <div class="dropdown-menu-column">
                                        <a class="dropdown-item {{ Route::currentRouteName() == 'barcode.masuk' ? 'active' : '' }}"
                                            href="{{ route('barcode.masuk') }}">
                                            Stok Masuk
                                        </a>
                                        <a class="dropdown-item {{ Route::currentRouteName() == 'barcode.keluar' ? 'active' : '' }}"
                                            href="{{ route('barcode.keluar') }}">
                                            Penjualan Normal/Diskon
                                        </a>
                                        <a class="dropdown-item {{ Route::currentRouteName() == 'barcode.package-deal' ? 'active' : '' }}"
                                            href="{{ route('barcode.package-deal') }}">
                                            Penjualan Paket Hemat
                                        </a>
                                        <a class="dropdown-item {{ Route::currentRouteName() == 'barcode.package-business' ? 'active' : '' }}"
                                            href="{{ route('barcode.package-business') }}">
                                            Penjualan Paket Usaha
                                        </a>
                                        <a class="dropdown-item {{ Route::currentRouteName() == 'barcode.pre-order' ? 'active' : '' }}"
                                            href="{{ route('barcode.pre-order') }}">
                                            Penjualan Pre Order
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>

                        @php
                            $isMasterDataActive = in_array(Route::currentRouteName(), [
                                'product.index',
                                'variant.index',
                                'size.index',
                                'master.history.stock.index',
                            ]);
                        @endphp

                        <li class="nav-item dropdown {{ $isMasterDataActive ? 'active show' : '' }}">
                            <a class="nav-link dropdown-toggle {{ $isMasterDataActive ? '' : 'collapsed' }}"
                                href="navbar-base" data-bs-toggle="dropdown" data-bs-auto-close="false"
                                role="button" aria-expanded="{{ $isMasterDataActive ? 'true' : 'false' }}">

                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-building-warehouse">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M3 21v-13l9 -4l9 4v13" />
                                        <path d="M13 13h4v8h-10v-6h6" />
                                        <path d="M13 21v-9a1 1 0 0 0 -1 -1h-2a1 1 0 0 0 -1 1v3" />
                                    </svg>
                                </span>
                                <span class="nav-link-title">
                                    Master Data
                                </span>
                            </a>

                            <div class="dropdown-menu">
                                <div class="dropdown-menu-columns">
                                    <div class="dropdown-menu-column">
                                        <a class="dropdown-item {{ Route::currentRouteName() == 'product.index' ? 'active' : '' }}"
                                            href="{{ route('product.index') }}">
                                            Produk
                                        </a>
                                        <a class="dropdown-item {{ Route::currentRouteName() == 'variant.index' ? 'active' : '' }}"
                                            href="{{ route('variant.index') }}">
                                            Varian/Motif
                                        </a>
                                        <a class="dropdown-item {{ Route::currentRouteName() == 'size.index' ? 'active' : '' }}"
                                            href="{{ route('size.index') }}">
                                            Ukuran
                                        </a>
                                        @if (auth()->check() && auth()->user()->role === 'owner')
                                            <a class="dropdown-item {{ Route::currentRouteName() == 'master.history.stock.index' ? 'active' : '' }}"
                                                href="{{ route('master.history.stock.index') }}">
                                                Edit Riwayat Stok
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </li>
                        @if (auth()->check() && auth()->user()->role === 'owner')
                            @php
                                $isKeuanganActive =
                                    request()->routeIs('expense.*') || request()->routeIs('expense-category.*');
                            @endphp
                            <li class="nav-item dropdown {{ $isKeuanganActive ? 'active show' : '' }}">
                                <a class="nav-link dropdown-toggle {{ $isKeuanganActive ? '' : 'collapsed' }}"
                                    href="#navbar-base" data-bs-toggle="dropdown" data-bs-auto-close="false"
                                    role="button" aria-expanded="{{ $isKeuanganActive ? 'true' : 'false' }}">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-coin">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                            <path
                                                d="M14.8 9a2 2 0 0 0 -1.8 -1h-2a2 2 0 1 0 0 4h2a2 2 0 1 1 0 4h-2a2 2 0 0 1 -1.8 -1" />
                                            <path d="M12 7v10" />
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">
                                        Keuangan
                                    </span>
                                </a>
                                <div class="dropdown-menu">
                                    <div class="dropdown-menu-columns">
                                        <div class="dropdown-menu-column">
                                            <a class="dropdown-item {{ request()->routeIs('expense.index') ? 'active' : '' }}"
                                                href="{{ route('expense.index') }}">
                                                Pengeluaran
                                            </a>
                                            <a class="dropdown-item {{ request()->routeIs('expense-category.index') ? 'active' : '' }}"
                                                href="{{ route('expense-category.index') }}">
                                                Kategori
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="nav-item {{ Route::currentRouteName() == 'asset.index' ? 'active' : '' }}">
                                <a class="nav-link" href="{{ route('asset.index') }}">
                                    <span class="nav-link-icon d-md-none d-lg-inline-block">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-device-desktop-dollar">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path
                                                d="M13 16h-9a1 1 0 0 1 -1 -1v-10a1 1 0 0 1 1 -1h16a1 1 0 0 1 1 1v5.5" />
                                            <path d="M7 20h6.5" />
                                            <path d="M9 16v4" />
                                            <path d="M21 15h-2.5a1.5 1.5 0 0 0 0 3h1a1.5 1.5 0 0 1 0 3h-2.5" />
                                            <path d="M19 21v1m0 -8v1" />
                                        </svg>
                                    </span>
                                    <span class="nav-link-title">
                                        Asset
                                    </span>
                                </a>
                            </li>
                        @endif
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle {{ $lowStockCount > 0 ? 'text-danger' : '' }}"
                                href="#navbar-base" data-bs-toggle="dropdown" data-bs-auto-close="false"
                                role="button" aria-expanded="false">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-report">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M8 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h5.697" />
                                        <path d="M18 14v4h4" />
                                        <path d="M18 11v-4a2 2 0 0 0 -2 -2h-2" />
                                        <path
                                            d="M8 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                        <path d="M18 18m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                        <path d="M8 11h4" />
                                        <path d="M8 15h3" />
                                    </svg>

                                </span>
                                <span class="nav-link-title">
                                    Laporan
                                    @if ($lowStockCount > 0)
                                        <span class="badge-blink"><svg xmlns="http://www.w3.org/2000/svg"
                                                width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-alert-triangle">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M12 9v4" />
                                                <path
                                                    d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z" />
                                                <path d="M12 16h.01" />
                                            </svg></span>
                                    @endif
                                </span>
                            </a>

                            <div class="dropdown-menu">
                                <div class="dropdown-menu-columns">
                                    <div class="dropdown-menu-column">
                                        <a class="dropdown-item" href="{{ route('report.sales.summary') }}">
                                            Ringkasan Penjualan
                                        </a>
                                        <a class="dropdown-item" href="{{ route('report.stock.summary') }}">
                                            Ringkasan Stok
                                        </a>
                                        <a class="dropdown-item" href="{{ route('report.stock.index') }}">
                                            Detail Stok
                                        </a>
                                        <a class="dropdown-item d-flex justify-content-between align-items-center"
                                            href="{{ route('report.stock.running-low') }}">
                                            Stok Minimum
                                            @if ($lowStockCount > 0)
                                                <span
                                                    class="badge bg-red text-red-fg ms-2">{{ $lowStockCount }}</span>
                                            @endif
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>

                    </ul>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="page-wrapper">
            <!-- Header -->
            <header class="navbar navbar-light bg-light">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between w-100">
                        <div>
                            <h1 class="navbar-brand"></h1>
                        </div>
                        {{-- @if (Auth::user()->created_at == Auth::user()->updated_at)
                        <marquee style="color: rgb(11, 169, 11); margin-top: 10px">
                            Silahkan kunjungi halaman profile atau <a href="{{ route('profile.edit') }}"
                                class="alert-link">Klik disini</a> untuk update password Anda!
                        </marquee>
                        @endif --}}

                        <div>
                            <!-- User Profile Dropdown -->
                            <div class="dropdown">
                                <a href="#" class="nav-link d-flex align-items-center"
                                    data-bs-toggle="dropdown">
                                    {{-- <span class="avatar "
                                        style="background-image: url('{{ asset('avatar.png') }}')"></span> --}}
                                    <span class="avatar " style=""><svg xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-user">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                            <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                        </svg></span>
                                    <span class="d-none d-md-block ms-2">{{ Auth::user()->name }}</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="ti ti-user"></i> Profil
                                    </a>
                                    {{-- <a class="dropdown-item" href="#">
                                        <i class="ti ti-settings"></i> Pengaturan
                                    </a> --}}
                                    <div class="dropdown-divider"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="ti ti-logout"></i> Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- Page Content -->
            <div class="page-body">
                @include('sweetalert::alert')
                @if (session('showLowStockModal'))
                    <script>
                        window.addEventListener('DOMContentLoaded', function() {
                            var modal = new bootstrap.Modal(document.getElementById('zeroStockModal'));
                            modal.show();
                        });
                    </script>
                @endif
                {{-- Modal Peringatan Stok Habis --}}
                <div class="modal fade" id="zeroStockModal" tabindex="-1" data-bs-backdrop="static"
                    data-bs-keyboard="false" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
                        <div class="modal-content">
                            <div class="modal-status bg-warning"></div>
                            <div class="modal-body text-center py-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-warning icon-lg"
                                    width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor" fill="none" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M12 8v4" />
                                    <path d="M12 16h.01" />
                                </svg>
                                <h3>Perhatian!</h3>
                                <div class="text-secondary">
                                    Terdapat produk dengan stok di bawah minimum. Segera lakukan pengisian ulang stok
                                    untuk
                                    menghindari
                                    kehabisan barang.
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="w-100">
                                    <div class="row">
                                        <div class="col-6">
                                            <a href="{{ route('report.stock.running-low') }}"
                                                class="btn btn-warning w-100">Lihat</a>
                                        </div>
                                        <div class="col-6">
                                            <a href="#" class="btn btn-outline-secondary w-100"
                                                data-bs-dismiss="modal">Nanti</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                @yield('content')
                @yield('scripts')
                @stack('scripts')
                <!-- Footer -->
            </div>
            <footer class="footer footer-transparent d-print-none" style="font-size: 10px;">
                <div class="container-xl">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-lg-auto ms-lg-auto">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    <!-- Download SVG icon from http://tabler-icons.io/i/heart -->
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="icon text-pink icon-filled icon-inline" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" />
                                    </svg>
                                    <span>
                                        Smart Stock
                                    </span>
                                </li>
                            </ul>
                        </div>
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    Copyright &copy;{{ date('Y') }}
                                    <b> {{ config('app.name') }} </b>
                                </li>
                                <li class="list-inline-item">
                                    v1.0.0
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    {{--
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/js/tabler.min.js"></script> --}}
    <!-- Libs JS -->
    <script src="{{ asset('tabler/libs/apexcharts/dist/apexcharts.min.js') }}" defer></script>
    <script src="{{ asset('tabler/libs/jsvectormap/dist/js/jsvectormap.min.js') }}" defer></script>
    <!-- Tabler Core -->
    <script src="{{ asset('tabler/js/tabler.min.js') }}" defer></script>
    <script src="{{ asset('tabler/js/demo.min.js') }}" defer></script>
    {{--
    <script src="./dist/js/tabler.min.js" defer></script>
    <script src="./dist/js/demo.min.js" defer></script> --}}
    <script src="{{ asset('vendor/sweetalert/sweetalert.all.js') }}"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('input[name="date_range"]').daterangepicker({
                locale: {
                    format: 'YYYY-MM-DD'
                },
                showCustomRangeLabel: false,
                alwaysShowCalendars: true,
                opens: 'left',
                autoUpdateInput: false,
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1,
                        'month').endOf('month')]
                }
            });

            $('input[name="date_range"]').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format(
                    'YYYY-MM-DD'));
            });

            $('input[name="date_range"]').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
            });

            $('.daterange').on('apply.daterangepicker', function(ev, picker) {
                $(this).closest('form').submit();
            });
        });
    </script>
    <script>
        function confirmDelete(form) {
            event.preventDefault();
            Swal.fire({
                title: 'Yakin ingin menghapus?',
                text: "Data akan dihapus permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }

        function confirmPakai(form) {
            event.preventDefault();
            Swal.fire({
                title: 'Gunakan asset ini?',
                text: "Status asset akan berubah menjadi 'Telah Digunakan'.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, pakai!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
    </script>

</body>

</html>
