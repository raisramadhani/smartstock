@extends('layouts.app')

@section('content')
    <nav class="navbar navbar-expand-lg bg-white fixed-bottom w-full p-4" style="background-color: #fff;">
        <div class="container-xl flex-column justify-content-start align-items-start">
            <div>
                <h3 class="h1 fw-bold">Ringkasan Opname</h3>
            </div>
            <div class="d-flex justify-content-between align-items-center w-full gap-4 align-items-stretch">
                <div class="d-flex gap-4 justify-content-start align-items-center w-full">
                    <h3 class="h3 m-0 text-success">Produk Diopname :</h3>
                    <h3 class="h3 m-0 text-success totalQuantity">{{ $stockOpname->details_count ?? '0' }} /
                        {{ $products->count() ?? '0' }}</h3>
                </div>
                <div class="d-flex gap-4 justify-content-end align-items-center w-full">
                    <h3 class="h3 m-0 text-red">Produk Belum diopname :</h3>
                    <h3 class="h3 m-0 text-red">{{ $products->count() - $stockOpname->details_count ?? '0' }} /
                        {{ $products->count() ?? '0' }}</h3>
                </div>
            </div>
        </div>
    </nav>
    <div class="container-xl">
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="modal modal-blur fade" data-bs-backdrop="static" data-bs-keyboard="false" id="finishModal"
            tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form action="{{ route('stockOpname.finish', ['id' => $stockOpname->id]) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Ringkasan Stock Opname</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <h3 class="mb-3">Informasi Umum</h3>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item px-0 py-1 d-flex justify-content-between">
                                            <strong>Status Opname</strong>
                                            <span>
                                                @if ($stockOpname?->finished_at)
                                                    <span
                                                        style="padding: 2px 6px; border-radius:3px; background: #066fd1;color: #fff">Selesai
                                                        Diopname</span>
                                                @else
                                                    <span
                                                        style="padding: 2px 6px; border-radius:3px; background: #f76707; color: #fff">Belum
                                                        Selesai</span>
                                                @endif
                                            </span>
                                        </li>
                                        <li class="list-group-item px-0 py-1 d-flex justify-content-between">
                                            <strong>Tanggal Opname</strong>
                                            <span>{{ $stockOpname->opname_date->translatedFormat('l, d F Y') }}</span>
                                        </li>
                                        <li class="list-group-item px-0 py-1 d-flex justify-content-between">
                                            <strong>Tanggal Selesai</strong>
                                            <span>{{ $stockOpname?->finished_at?->translatedFormat('l, d F Y') ?? '-' }}</span>
                                        </li>
                                        <li class="list-group-item px-0 py-1 d-flex justify-content-between">
                                            <strong>Dimulai Oleh</strong>
                                            <span>{{ $stockOpname->user->name }}</span>
                                        </li>
                                    </ul>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <div class="card shadow-sm border rounded">
                                        <div class="card-body">
                                            <h3 class="mb-3">Ringkasan Opname</h3>
                                            <ul class="list-group list-group-flush">
                                                <li
                                                    class="list-group-item px-0 py-1 d-flex justify-content-between border-0">
                                                    <span>Total Produk</span>
                                                    <span>{{ $products->count() ?? '0' }} produk</span>
                                                </li>
                                                <li
                                                    class="list-group-item px-0 py-1 d-flex justify-content-between border-0 text-success">
                                                    <span>Sudah Opname</span>
                                                    <span>{{ $stockOpname->details_count ?? '0' }} produk</span>
                                                </li>
                                                <li
                                                    class="list-group-item px-0 py-1 d-flex justify-content-between border-0 text-warning">
                                                    <span>Belum Opname</span>
                                                    <span>{{ $products->count() - $stockOpname->details_count ?? '0' }}
                                                        produk</span>
                                                </li>
                                                <li
                                                    class="list-group-item px-0 py-1 d-flex justify-content-between border-0 text-primary">
                                                    <span>Total Stok Fisik</span>
                                                    <span>{{ $products->sum('stockOpname.physical_stock') ?? '0' }} pcs</span>
                                                </li>
                                                <li
                                                    class="list-group-item px-0 py-1 d-flex justify-content-between border-0 text-info">
                                                    <span>Total Stok Sebelum Opname</span>
                                                    <span>{{ (int) $products->sum('current_stock') }}
                                                        pcs</span>
                                                </li>
                                                <li
                                                    class="list-group-item px-0 py-1 d-flex justify-content-between border-0 text-danger">
                                                    <span>Total Stok Setelah Opname</span>
                                                    <span>{{ ((int) $products->sum('current_stock')) - ((int) $products->sum('stockOpname.physical_stock') ?? '0') }}
                                                        pcs</span>
                                                </li>
                                                <li
                                                    class="list-group-item px-0 py-1 d-flex justify-content-between border-0 text-success">
                                                    <span>Selisih Stok</span>
                                                    <span>{{ (int) $stockOpname->total_deviation }}
                                                        pcs</span>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-warning alert-dismissible mt-4" role="alert">
                                <div>
                                    <h4 class="alert-heading text-warning">Perhatian!</h4>
                                    <div class="alert-description text-warning">
                                        Menutup opname akan mengubah statusnya menjadi tidak aktif. Anda tidak dapat
                                        melakukan opname pada sesi ini lagi.
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="modal-footer">
                            <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">Batal</a>
                            <button type="submit" class="btn btn-red" data-bs-dismiss="modal">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="currentColor"
                                    class="icon icon-tabler icons-tabler-filled icon-tabler-circle-check">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M17 3.34a10 10 0 1 1 -14.995 8.984l-.005 -.324l.005 -.324a10 10 0 0 1 14.995 -8.336zm-1.293 5.953a1 1 0 0 0 -1.32 -.083l-.094 .083l-3.293 3.292l-1.293 -1.292l-.094 -.083a1 1 0 0 0 -1.403 1.403l.083 .094l2 2l.094 .083a1 1 0 0 0 1.226 0l.094 -.083l4 -4l.083 -.094a1 1 0 0 0 -.083 -1.32z" />
                                </svg>
                                Tutup Opname
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal modal-blur fade" data-bs-backdrop="static" data-bs-keyboard="false" id="stockOpnameModal"
            tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form action="{{ route('stockOpname.updateStock', ['id' => $stockOpname->id]) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Stock Opname</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Produk</label>
                                <input type="hidden" name="variant_size_id">
                                <input type="text" class="form-control" name="product_name" placeholder="Nama Produk"
                                    value="" readonly>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Stok Sistem</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="system_stock"
                                            placeholder="Stok Sistem" value="" readonly>
                                        <span class="input-group-text">pcs</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Selisih</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" name="stock_difference"
                                            placeholder="Selisih Stock" value="" readonly>
                                        <span class="input-group-text">pcs</span>
                                    </div>
                                </div>
                            </div>

                            <div class="">
                                <label class="form-label fw-bold text-primary">Stok Fisik <span
                                        class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="number"
                                        class="form-control border-primary bg-warning-subtle fw-semibold text-dark"
                                        name="physical_stock" placeholder="Isi jumlah stok fisik..." value=""
                                        required>
                                    <span class="input-group-text">pcs</span>
                                </div>
                                <small class="text-muted">Harap isi jumlah stok fisik sesuai hasil pengecekan di
                                    gudang.</small>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icon-tabler-arrow-narrow-left">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l14 0" />
                                    <path d="M5 12l4 4" />
                                    <path d="M5 12l4 -4" />
                                </svg>
                                Kembali
                            </button>
                            <button type="submit" class="btn btn-success ms-auto" data-bs-dismiss="modal">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icon-tabler-checks">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M7 12l5 5l10 -10" />
                                    <path d="M2 12l5 5m5 -5l5 -5" />
                                </svg>
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="container-xl">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Stock Opname</h2>
                <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#finishModal">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon icon-tabler icon-tabler-clipboard-check me-1">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                        <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                        <path d="M9 14l2 2l4 -4" />
                    </svg>
                    Laporan
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="row g-2">
                    <form method="GET" class="col-12">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" placeholder="Cari produk..."
                                    value="{{ request('search') }}">
                            </div>
                            <div class="col-md-4">
                                <select name="status" class="form-select">
                                    <option value="">-- Semua Status --</option>
                                    <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Selesai
                                        Diopname</option>
                                    <option value="not_done" {{ request('status') == 'not_done' ? 'selected' : '' }}>Belum
                                        Diopname</option>
                                </select>
                            </div>
                            <div class="col-md-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="{{ route('stockOpname.edit', $stockOpname->id) }}"
                                    class="btn btn-secondary">Reset</a>
                            </div>
                        </div>
                    </form>

                    @if (request('search') || request('status'))
                        <div class="col-12 mt-2">
                            <div class="alert alert-info mb-0">
                                Menampilkan hasil untuk:
                                @if (request('search'))
                                    <strong>"{{ request('search') }}"</strong>
                                @endif
                                @if (request('status'))
                                    <strong>{{ request('status') == 'done' ? 'Selesai Diopname' : 'Belum Diopname' }}</strong>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 10px" class="text-center">No</th>
                            <th>Nama Produk</th>
                            <th>Jumlah disistem</th>
                            <th>Jumlah Fisik</th>
                            <th>Selisih</th>
                            <th>Status</th>
                            <th style="width: 50px;">&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $row)
                            @php
                                $sizeName = $row?->size?->name ?? null;
                                $productName = $row?->productVariant?->product?->name ?? null;
                                $variantName = $row?->productVariant?->variant?->name ?? null;
                                $difference =
                                    $row?->$stockOpname?->current_stock ??
                                    $row->current_stock - ($row?->stockOpname?->physical_stock ?? 0);
                            @endphp
                            <tr class="text-center align-middle">
                                <td style="width: 10px" class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ trim("{$productName} - {$variantName} ({$sizeName})") }}</td>
                                <td>{{ number_format($row->current_stock, thousands_separator: '.') }}</td>
                                <td>{{ number_format($row?->stockOpname?->physical_stock ?? 0, thousands_separator: '.') }}
                                </td>
                                <td>
                                    {{ number_format($difference, thousands_separator: '.') }}
                                </td>
                                <td>
                                    @if ($row?->stockOpname)
                                        <span
                                            style="padding: 2px 6px; border-radius:3px; background: #2fb344; color: #fff">Selesai
                                            Diopname</span>
                                    @else
                                        <span
                                            style="padding: 2px 6px; border-radius:3px; background: #f76707; color: #fff">Belum
                                            Diopname</span>
                                    @endif
                                </td>
                                <td class="text-end" style="width: 50px">
                                    <button type="button" class="btn btn-primary btn-sm"
                                        onclick="stockOpname(@js($row))">
                                        <svg class="icon icon-2" xmlns="http://www.w3.org/2000/svg" width="24"
                                            height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-edit">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                            <path
                                                d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                            <path d="M16 5l3 3" />
                                        </svg>
                                        Sesuaikan
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data stok opname.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{-- {{ $stockMovements->links('pagination::bootstrap-5') }} --}}
                </div>
            </div>
        </div>
    </div>
    <script>
        function stockOpname(product) {
            console.log(product);
            const stockOpnameModal = new bootstrap.Modal(document.getElementById('stockOpnameModal'))
            stockOpnameModal.show();
            const name =
                `${product?.product_variant?.product?.name} ${product?.product_variant?.variant?.name} ${product?.size?.name}`
            document.querySelector('input[name="variant_size_id"]').value = (product.id)
            document.querySelector('input[name="product_name"]').value = (name);
            document.querySelector('input[name="system_stock"]').value = (product.current_stock);
            document.querySelector('input[name="stock_difference"]').value = (product?.stock_opname?.stock_difference ??
                product.current_stock)
            document.querySelector('input[name="physical_stock"]').value = product?.stock_opname?.physical_stock ?? 0;
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelector('input[name="physical_stock"]')?.addEventListener('input', function() {
                const systemStock = parseInt(document.querySelector('input[name="system_stock"]').value ??
                    '0') || 0;
                const physicalStock = parseInt(this.value) || 0;
                const difference = physicalStock - systemStock;

                console.log(systemStock, physicalStock, difference)

                document.querySelector('input[name="stock_difference"]').value = (difference);
            });
        })
    </script>
@endsection
