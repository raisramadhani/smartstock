@extends('layouts.app')

@section('content')
    <div class="container-xl">
        {{-- <h2 class="mb-4">Input Stok Keluar</h2> --}}
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="modal modal-blur fade" id="finishModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form action="{{ route('stockOpname.finish', ['id' => $stockOpname->id]) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Ringkasan Stock Opname</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="datagrid">
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Tanggal Opname</div>
                                    <div class="datagrid-content">
                                        {{ $stockOpname->opname_date->translatedFormat('l, d F Y') }}</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Tanggal Selesai</div>
                                    <div class="datagrid-content">
                                        {{ $stockOpname?->finished_at?->translatedFormat('l, d F Y') ?? '-' }}</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Status Opname</div>
                                    <div class="datagrid-content">
                                        @if ($stockOpname?->finished_at)
                                            <span style="padding: 2px 6px; border-radius:3px; background: #066fd1;color: #fff">Selesai Diopname</span>
                                        @else
                                            <span  style="padding: 2px 6px; border-radius:3px; background: #f76707; color: #fff">Belum Selesai</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Dimulai Oleh</div>
                                    <div class="datagrid-content">
                                        {{ $stockOpname->user->name }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-body">
                            <div class="datagrid">
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Total Perubahan</div>
                                    <div class="datagrid-content">{{ $stockOpname->total_opnamed_products ?? '0' }} produk
                                        disesuaikan</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Total Stok Sistem</div>
                                    <div class="datagrid-content">{{ $stockOpname->total_system_stock ?? '0' }} pcs</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Total Stok Fisik</div>
                                    <div class="datagrid-content">
                                        {{ $stockOpname->details_sum_physical_stock }} pcs</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Total Selisih Stok</div>
                                    <div class="datagrid-content">
                                        {{ $stockOpname->total_deviation ?? '0' }}
                                        pcs
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-body">
                            <div class="datagrid">
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Jumlah Produk Diopname</div>
                                    <div class="datagrid-content">{{ $stockOpname->total_opnamed_products ?? '0' }} diopname
                                    </div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Jumlah Produk Belum Diopname</div>
                                    <div class="datagrid-content">{{ $stockOpname->total_unopnamed_products }} belum
                                        diopname</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Jumlah Produk Disistem</div>
                                    <div class="datagrid-content">{{ $stockOpname->total_products }} produk</div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="#" class="btn btn-link link-secondary btn-3" data-bs-dismiss="modal"> Cancel </a>
                            <button type="button" class="btn btn-primary btn-5 ms-auto" data-bs-dismiss="modal">
                                <!-- Download SVG icon from http://tabler.io/icons/icon/plus -->
                                <svg class="icon icon-2" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-check">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M5 12l5 5l10 -10" />
                                </svg>
                                Selesai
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
                            <div class="mb-3">
                                <label class="form-label">Stock Sistem</label>
                                <input type="text" class="form-control" name="system_stock" placeholder="Stok Sistem"
                                    value="" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Stock Fisik</label>
                                <input type="number" class="form-control" name="physical_stock"
                                    placeholder="Stok Fisik" value="">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Selisih</label>
                                <input type="text" class="form-control" name="stock_difference"
                                    placeholder="Selish Stock" value="" readonly>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="#" class="btn btn-link link-secondary btn-3" data-bs-dismiss="modal"> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary btn-5 ms-auto" data-bs-dismiss="modal">
                                <!-- Download SVG icon from http://tabler.io/icons/icon/plus -->
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" class="icon icon-2">
                                    <path d="M12 5l0 14"></path>
                                    <path d="M5 12l14 0"></path>
                                </svg>
                                Selesai
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Stock Opname</h3>
                <div class="card-actions">
                    <button class="btn btn-primary " type="button" class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#finishModal">
                        <svg class="icon icon-2" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-chart-infographic">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M7 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                            <path d="M7 3v4h4" />
                            <path d="M9 17l0 4" />
                            <path d="M17 14l0 7" />
                            <path d="M13 13l0 8" />
                            <path d="M21 12l0 9" />
                        </svg>
                        Ringkasan
                    </button>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 10px" class="text-center">#</th>
                            <th>Nama Produk</th>
                            <th>Jumlah disistem</th>
                            <th>Jumlah Fisik</th>
                            <th>Selisih</th>
                            <th>Status</th>
                            {{-- <th style="width: 50px;">&nbsp;</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $row)
                            @php
                                $sizeName = $row?->size?->name ?? null;
                                $productName = $row?->productVariant?->product?->name ?? null;
                                $variantName = $row?->productVariant?->variant?->name ?? null;
                                $difference =
                                    $row?->stockOpname?->stock_difference ??
                                    $row?->stockOpname?->system_stock - $row?->stockOpname?->physical_stock;
                            @endphp
                            <tr class="text-center align-middle">
                                <td style="width: 10px" class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ trim("{$productName} {$variantName} {$sizeName}") }}</td>
                                <td>{{ number_format($row?->stockOpname?->system_stock ?? $row->current_stock, thousands_separator: '.') }}
                                </td>
                                <td>{{ number_format($row?->stockOpname?->physical_stock ?? 0, thousands_separator: '.') }}
                                </td>
                                <td @class([
                                    'bg-danger' => $difference != 0,
                                    'text-white' => $difference != 0,
                                ])>
                                    {{ number_format($difference, thousands_separator: '.') }}
                                </td>
                                <td>
                                    @if ($row?->stockOpname)
                                        <span style="padding: 2px 6px; border-radius:3px; background: #066fd1;color: #fff">Selesai Diopname</span>
                                    @else
                                        <span style="padding: 2px 6px; border-radius:3px; background: #f76707; color: #fff">Belum Diopname</span>
                                    @endif
                                </td>
                                {{-- <td class="text-end" style="width: 50px">
                                    <button type="button" class="btn btn-primary btn-sm" onclick="stockOpname(@js($row))">
                                        <svg class="icon icon-2" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-edit">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                            <path d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                            <path d="M16 5l3 3" />
                                        </svg>
                                        Sesuaikan
                                    </button>
                                </td> --}}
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
    <nav class="navbar navbar-expand-lg bg-white fixed-bottom w-full p-4" style="background-color: #fff;">
        <div class="container-xl flex-column justify-content-start align-items-start">
            <div>
                <h3 class="h1 fw-bold">Ringkasan Opname</h3>
            </div>
            <div class="d-flex justify-content-between align-items-center w-full gap-4 align-items-stretch">
                <div class="d-flex gap-4 justify-content-start align-items-center w-full">
                    <h3 class="h3 m-0 text-success">Produk Diopname :</h3>
                    <h3 class="h3 m-0 text-success totalQuantity">{{ $stockOpname->total_opnamed_products ?? '0' }} /
                        {{ $stockOpname->total_products }}</h3>
                </div>
                <div class="d-flex gap-4 justify-content-end align-items-center w-full">
                    <h3 class="h3 m-0 text-primary">Produk Belum diopname :</h3>
                    <h3 class="h3 m-0 text-primary">{{ $stockOpname->total_unopnamed_products ?? '0' }} /
                        {{ $stockOpname->total_products }}</h3>
                </div>
            </div>
        </div>
    </nav>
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
