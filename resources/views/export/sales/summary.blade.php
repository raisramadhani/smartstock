@extends('layouts.export')

@section('title', 'Laporan Ringkasan Penjualan')
@section('report_title', 'Laporan Ringkasan Penjualan')

@section('report_period')
    {{ \Carbon\Carbon::parse($startDate)->translatedFormat('l, d F Y') }} s/d
    {{ \Carbon\Carbon::parse($endDate)->translatedFormat('l, d F Y') }}
@endsection

@section('report_filter_search')
    @if (!empty($search) || !empty($filterTypes))
        <ul style="margin: 0; padding-left: 16px;">
            @if (!empty($search))
                <li><strong>Kata Kunci:</strong> {{ $search }}</li>
            @endif
            @if (!empty($filterTypes))
                <li><strong>Tipe:</strong>
                    {{ implode(', ', array_map('ucfirst', $filterTypes)) }}
                </li>
            @endif
        </ul>
    @endif
@endsection

@section('content')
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
        <h2 class="card-title">Ringkasan Penjualan</h2>
        <table class="table table-bordered">
            <thead class="bg-secondary text-white">
                <tr>
                    <th rowspan="2" class="align-middle text-center" style="width: 12%;">Produk</th>
                    <th rowspan="2" class="align-middle text-center" style="width: 12%;">Varian</th>
                    <th rowspan="2" class="align-middle text-center" style="width: 5%;">Ukuran</th>
                    <th colspan="5" class="text-center" style="width: 30%;">Penjualan</th>
                    <th rowspan="2" class="align-middle text-center" style="width: 7%;">Retur Masuk
                    </th>
                    <th rowspan="2" class="align-middle text-center" style="width: 10%;">Total
                        Penjualan</th>
                    @if (auth()->check() && auth()->user()->role === 'owner')
                        <th rowspan="2" class="align-middle text-center" style="width: 8%;">Total HPP</th>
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
    <div class="table-responsive">
        <h2 class="card-title">Detail Penjualan</h2>
        <table class="table table-bordered">
            <thead class="bg-secondary text-white">
                <tr>
                    <th rowspan="2" class="align-middle text-center" style="width: 12%;">
                        Produk</th>
                    <th rowspan="2" class="align-middle text-center" style="width: 12%;">
                        Varian</th>
                    <th rowspan="2" class="align-middle text-center" style="width: 5%;">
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
                                Rp{{ number_format($item->total_hpp, 0, ',', '.') }}</td>
                            <td class="text-end">
                                Rp{{ number_format($totalKeuntungan, 0, ',', '.') }}</td>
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
@endsection
