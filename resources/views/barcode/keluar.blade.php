@extends('layouts.app')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        const soldToOptions = @js($soldToOptions);
        const defaultSoldTo = @js($defaultSoldTo);

        window.soldToOptions = soldToOptions;
        window.defaultSoldTo = defaultSoldTo;
    </script>
    @vite('resources/js/barcode/keluar.js')
    <audio src="{{ Vite::asset('resources/sounds/in/ready.mp3') }}" id="readyToScan" preload="auto"></audio>
    <audio src="{{ Vite::asset('resources/sounds/in/after-scan.mp3') }}" id="scanned" preload="auto"></audio>

    <div class="modal fade" id="readyModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-status bg-success"></div>
                <div class="modal-body text-center py-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-green icon-lg" width="24"
                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <circle cx="12" cy="12" r="9" />
                        <path d="M9 12l2 2l4 -4" />
                    </svg>
                    <h3>Mulai Scan Produk</h3>
                    <div class="text-secondary">
                        Silahkan klik tombol mulai untuk memulai scan produk melalui scanner, pastikan alat scanner sudah
                        terhubung ke dalam PC.
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="w-100">
                        <div class="row">

                            <div class="col">
                                <a href="#" class="btn btn-success w-100" data-bs-dismiss="modal"
                                    onclick="startScanning()">Mulai</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal" id="scannerLoadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
        data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4">
                <div class="spinner-border text-primary" role="status"></div>
                <p class="mt-3 mb-0">Memproses data dari scanner...</p>
            </div>
        </div>
    </div>

    <div class="modal" id="lostFocusModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static"
        data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-status bg-danger"></div>
                <div class="modal-body text-center py-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24"
                        height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round"
                        class="icon icon-tabler icons-tabler-outline icon-tabler-x">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M18 6l-12 12" />
                        <path d="M6 6l12 12" />
                    </svg>
                    <h3>Fokus berpindah&hellip;</h3>
                    <div class="text-secondary">
                        Silahkan fokuskan cursor ke window saat ini !
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xl d-none position-relative" id="scanningContainer" style="min-height: 100vh;">
        <h2 class="mb-4">Input Stok Keluar</h2>
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="alert alert-danger d-none" role="alert" id="notificationDenied">
            <div class="alert-icon">
                <!-- Download SVG icon from http://tabler.io/icons/icon/alert-circle -->
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon alert-icon icon-2">
                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                    <path d="M12 8v4" />
                    <path d="M12 16h.01" />
                </svg>
            </div>
            <div>
                <h4 class="alert-heading">Notifikasi Tidak Diberikan&hellip;</h4>
                <div class="alert-description">
                    Silahkan berikan akses ke notifikasi secara manual demi kelancaran.
                </div>
            </div>
        </div>

        <div class="alert alert-danger d-none" role="alert" id="notificationNotFocus">
            <div class="alert-icon">
                <!-- Download SVG icon from http://tabler.io/icons/icon/alert-circle -->
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="icon alert-icon icon-2">
                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                    <path d="M12 8v4" />
                    <path d="M12 16h.01" />
                </svg>
            </div>
            <div>
                <h4 class="alert-heading">Fokus berpindah&hellip;</h4>
                <div class="alert-description">
                    Silahkan fokuskan cursor ke window saat ini !
                </div>
            </div>
        </div>

        {{-- <div class="card card-md sticky-top mb-4">
            <div class="card-stamp card-stamp-lg">
                <div class="card-stamp-icon bg-primary">
                    <!-- Download SVG icon from http://tabler.io/icons/icon/ghost -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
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
                </div>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-10">
                        <h3 class="h1">Scan Barang keluar</h3>
                        <div class="markdown text-secondary">
                            Setiap kali scan produk, maka akan dianggap barang keluar sebanyak 1 (satu) pcs, yang menambah
                            stok produk sekarang sebanyak 1 (satu)
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

        <nav class="navbar navbar-expand-lg bg-white fixed-bottom w-full p-4">
            <div class="d-flex justify-content-between align-items-center w-full gap-4">
                <div class="d-flex justify-content-between align-items-center w-full">
                    <h3 class="h3 m-0 text-success">Total Quantity :</h3>
                    <h3 class="h3 m-0 text-success totalQuantity">0</h3>
                </div>
                {{-- <div class="d-flex justify-content-between align-items-center w-full">
                    <h3 class="h3 m-0 text-primary">Total :</h3>
                    <h3 class="h3 m-0 text-primary">200pcs</h3>
                </div> --}}
            </div>
        </nav>

        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Overview</h3>
                <div class="card-actions">
                    <button class="btn btn-link p-0 toggle-collapse" type="button" data-bs-toggle="collapse"
                        data-bs-target="#cards-details" aria-expanded="true" aria-controls="cards-details">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icon-tabler-chevron-compact-up icon-collapse-up">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M4 13l8 -3l8 3"></path>
                        </svg>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icon-tabler-chevron-compact-down icon-collapse-down d-none">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M4 11l8 3l8 -3"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="collapse show stock-collapse" id="cards-details">
                <div class="card-body">
                    <div class="datagrid" id="perProductsOverview">
                        <div class="datagrid-item">
                            <div class="datagrid-title">Total Barang Keluar</div>
                            <div class="datagrid-content totalQuantity">0</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- <h4>Riwayat Stok Keluar</h4> --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar barang keluar</h3>
                <div class="card-actions">
                    <button class="btn btn-danger" type="button" onclick="clearAll()">
                        <svg class="icon icon-2" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-x">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M18 6l-12 12" />
                            <path d="M6 6l12 12" />
                        </svg>
                        Bersihkan
                    </button>
                    <button class="btn btn-success" type="button" onclick="send()">
                        <svg class="icon icon-2" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-send">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M10 14l11 -11" />
                            <path d="M21 3l-6.5 18a.55 .55 0 0 1 -1 0l-3.5 -7l-7 -3.5a.55 .55 0 0 1 0 -1l18 -6.5" />
                        </svg>
                        Simpan
                    </button>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered" id="stokKeluarTable">
                    <thead>
                        <tr>
                            <th style="width: auto;">Produk</th>
                            <th style="width: auto;">Tipe</th>
                            <th style="width: auto;">Jumlah</th>
                            <th>Harga Awal</th>
                            <th>Harga Jual</th>
                            <th style="width: auto;">Waktu</th>
                            <th>Terjual Ke</th>
                            <th style="width: auto;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr id="emptyRow">
                            <td colspan="5" class="text-center">Belum ada data stok keluar.</td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('#variant_size_id').select2({
                placeholder: '-- Pilih Produk --',
                allowClear: true,
                width: '100%'
            });

            $('.soldOptions').select2({
                placeholder: '-- Pilih Tujuan --',
                allowClear: true,
                width: '100%'
            });
        });
    </script>
@endsection
