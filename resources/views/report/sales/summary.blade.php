@extends('layouts.app')

@section('content')
    <div class="container-xl">
        <h1>Laporan Ringkasan Penjualan</h1>
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Filter</h5>
                <form method="GET" action="{{ route('report.sales.summary') }}" class="row g-3">
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="position-relative">
                            <label for="search" class="form-label">Cari Produk</label>
                            <input type="text" name="search" id="search" value="{{ $search ?? '' }}"
                                placeholder="Masukkan nama produk, varian, atau SKU..." class="form-control pe-5" />
                        </div>
                    </div>

                    <div class="col-12 col-md-4 col-lg-4">
                        <label for="type" class="form-label">Filter Berdasarkan Tipe</label>
                        <select name="type[]" id="type" class="form-select select2" multiple>
                            @foreach ($types as $key => $type)
                                <option value="{{ $key }}"
                                    {{ in_array($key, (array) $filterTypes) ? 'selected' : '' }}>
                                    {{ $type['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-4 col-lg-4">
                        <label for="date_range" class="form-label">Pilih Rentang Waktu</label>
                        <input type="text" name="date_range" id="date_range"
                            value="{{ $startDate && $endDate ? "{$startDate} - {$endDate}" : '' }}"
                            class="form-control daterange w-100" placeholder="Pilih rentang waktu" />
                    </div>

                    <div class="d-flex justify-content-end">
                        <div class="col-12 col-md-auto d-flex gap-3">
                            <a href="{{ route('report.sales.summary') }}" class="btn btn-outline-secondary w-100 w-md-auto"
                                title="Reset Filter">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="icon icon-tabler icon-tabler-arrow-back-up">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M9 14l-4 -4l4 -4" />
                                    <path d="M5 10h11a4 4 0 1 1 0 8h-1" />
                                </svg>
                                Reset
                            </a>

                            <button type="submit" class="btn btn-primary w-100 w-md-auto">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-search">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                    <path d="M21 21l-6 -6" />
                                </svg>
                                Cari
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="row">
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0">Ringkasan Penjualan</h5>
                        <a href="{{ route('report.sales.summary.pdf', request()->query()) }}" class="btn btn-outline-danger"
                            target="_blank">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-file-type-pdf">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                <path d="M5 12v-7a2 2 0 0 1 2 -2h7l5 5v4" />
                                <path d="M5 18h1.5a1.5 1.5 0 0 0 0 -3h-1.5v6" />
                                <path d="M17 18h2" />
                                <path d="M20 15h-3v6" />
                                <path d="M11 15v6h1a2 2 0 0 0 2 -2v-2a2 2 0 0 0 -2 -2h-1z" />
                            </svg>
                            Export
                        </a>
                    </div>
                    @php
                        $totalSold = $stockSummary->sum('total_sold');
                        $totalSoldByDiscount = $stockSummary->sum('total_sold_by_discount');
                        $totalSoldByPackageDeal = $stockSummary->sum('total_sold_by_package_deal');
                        $totalSoldByPreOrder = $stockSummary->sum('total_sold_by_pre_order');
                        $totalSoldByPackageBusiness = $stockSummary->sum('total_sold_by_package_business');
                        $totalReturnIn = $stockSummary->sum('total_return_in');
                        $totalOmzet = $stockSummary->sum('total_omzet');
                        $totalHpp = $stockSummary->sum('total_hpp');
                        $totalProfit = $totalOmzet - $totalHpp;
                    @endphp

                    <div class="table-responsive mb-4">
                        <table class="table table-bordered">
                            <thead class="bg-secondary text-white">
                                <tr>
                                    <th rowspan="2" class="align-middle text-center" style="width: 15%;">Produk</th>
                                    <th rowspan="2" class="align-middle text-center" style="width: 15%;">Varian</th>
                                    <th rowspan="2" class="align-middle text-center" style="width: 10%;">Ukuran</th>
                                    <th colspan="5" class="text-center" style="width: 30%;">Penjualan</th>
                                    <th rowspan="2" class="align-middle text-center" style="width: 7%;">Retur Masuk
                                    </th>
                                    <th rowspan="2" class="align-middle text-center" style="width: 10%;">Total
                                        Penjualan</th>
                                    @if (auth()->check() && auth()->user()->role === 'owner')
                                        <th rowspan="2" class="align-middle text-center" style="width: 8%;">Total HPP
                                        </th>
                                        <th rowspan="2" class="align-middle text-center" style="width: 8%;">Total
                                            Keuntungan</th>
                                    @endif
                                </tr>
                                <tr>
                                    <th style="width: 6%;">Normal</th>
                                    <th style="width: 6%;">Diskon</th>
                                    <th style="width: 6%;">P. Hemat</th>
                                    <th style="width: 6%;">P. Order</th>
                                    <th style="width: 6%;">P. Usaha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $totalSold = $stockSummary->sum('total_sold');
                                    $totalSoldByDiscount = $stockSummary->sum('total_sold_by_discount');
                                    $totalSoldByPackageDeal = $stockSummary->sum('total_sold_by_package_deal');
                                    $totalSoldByPreOrder = $stockSummary->sum('total_sold_by_pre_order');
                                    $totalSoldByPackageBusiness = $stockSummary->sum('total_sold_by_package_business');
                                    $totalReturnIn = $stockSummary->sum('total_return_in');
                                    $totalOmzet = $stockSummary->sum('total_omzet');
                                    $totalHpp = $stockSummary->sum('total_hpp');
                                    $totalProfit = $totalOmzet - $totalHpp;
                                @endphp

                                <tr class="table-primary fw-bold">
                                    <td colspan="3" class="text-center">Total Keseluruhan</td>
                                    <td class="text-center">{{ $totalSold }}</td>
                                    <td class="text-center">{{ $totalSoldByDiscount }}</td>
                                    <td class="text-center">{{ $totalSoldByPackageDeal }}</td>
                                    <td class="text-center">{{ $totalSoldByPreOrder }}</td>
                                    <td class="text-center">{{ $totalSoldByPackageBusiness }}</td>
                                    <td class="text-center">{{ $totalReturnIn }}</td>
                                    <td class="text-end">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</td>
                                    @if (auth()->check() && auth()->user()->role === 'owner')
                                        <td class="text-end">Rp{{ number_format($totalHpp, 0, ',', '.') }}</td>
                                        <td class="text-end">Rp{{ number_format($totalProfit, 0, ',', '.') }}</td>
                                    @endif
                                </tr>
                                </thead>
                            </tbody>
                        </table>
                    </div>
                    <h5 class="card-title mb-2">Detail Penjualan</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="bg-secondary text-white">
                                <tr>
                                    <th rowspan="2" class="align-middle text-center" style="width: 15%;">
                                        Produk</th>
                                    <th rowspan="2" class="align-middle text-center" style="width: 15%;">
                                        Varian</th>
                                    <th rowspan="2" class="align-middle text-center" style="width: 10%;">
                                        Ukuran</th>
                                    <th colspan="5" class="text-center" style="width: 30%;">Penjualan</th>
                                    <th rowspan="2" class="align-middle text-center" style="width: 7%;">
                                        Retur Masuk
                                    </th>
                                    <th rowspan="2" class="align-middle text-center" style="width: 10%;">
                                        Total
                                        Penjualan</th>
                                    @if (auth()->check() && auth()->user()->role === 'owner')
                                        <th rowspan="2" class="align-middle text-center" style="width: 8%;">
                                            Total HPP</th>
                                        <th rowspan="2" class="align-middle text-center" style="width: 8%;">
                                            Total
                                            Keuntungan</th>
                                    @endif
                                </tr>
                                <tr>
                                    <th style="width: 6%;">Normal</th>
                                    <th style="width: 6%;">Diskon</th>
                                    <th style="width: 6%;">P. Hemat</th>
                                    <th style="width: 6%;">P. Order</th>
                                    <th style="width: 6%;">P. Usaha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($stockSummary as $item)
                                    @php
                                        $variantSize = $item->variantSize;
                                        $product = $variantSize->productVariant->product ?? null;
                                        $variant = $variantSize->productVariant->variant ?? null;
                                        $size = $variantSize->size ?? null;

                                        $totalKeuntungan = $item->total_omzet - $item->total_hpp;
                                    @endphp
                                    <tr>
                                        <td>{{ $product ? $product->name : '-' }}</td>
                                        <td>{{ $variant ? $variant->name : '-' }}</td>
                                        <td>{{ $size ? $size->name : '-' }}</td>

                                        <td class="text-center">{{ $item->total_sold }}</td>
                                        <td class="text-center">{{ $item->total_sold_by_discount }}</td>
                                        <td class="text-center">{{ $item->total_sold_by_package_deal }}</td>
                                        <td class="text-center">{{ $item->total_sold_by_pre_order }}</td>
                                        <td class="text-center">{{ $item->total_sold_by_package_business }}
                                        </td>

                                        <td class="text-center">{{ $item->total_return_in }}</td>
                                        <td class="text-end">
                                            Rp{{ number_format($item->total_omzet, 0, ',', '.') }}</td>
                                        @if (auth()->check() && auth()->user()->role === 'owner')
                                            <td class="text-end">
                                                Rp{{ number_format($item->total_hpp, 0, ',', '.') }}
                                            </td>
                                            <td class="text-end">
                                                Rp{{ number_format($totalKeuntungan, 0, ',', '.') }}
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12" class="text-center">Tidak ada data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Filter tipe stok",
                width: '100%'
            });
        });
    </script>
@endsection
