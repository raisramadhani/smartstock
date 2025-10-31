@extends('layouts.export')

@section('title', 'Laporan Ringkasan Stok')

@section('report_title', 'Laporan Ringkasan Stok')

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
    <table>
        <thead>
            <tr>
                <th>Motif</th>
                <th>Size</th>
                <th>Total Masuk</th>
                <th>Total Keluar</th>
            </tr>
        </thead>
        <tbody>
            @php
                $currentProduct = null;
                $totalMasukPerProduct = 0;
                $totalKeluarPerProduct = 0;
                $totalMasukAll = 0;
                $totalKeluarAll = 0;
                $no = 1;
            @endphp
            @foreach ($stockSummary as $summary)
                @php
                    $productName = $summary->variantSize->productVariant->product->name ?? '-';
                @endphp

                @if ($currentProduct !== $productName)
                    @if ($currentProduct !== null)
                        <tr class="fw-bold bg-light">
                            <td colspan="2" class="text-end">Total untuk {{ $currentProduct }}:</td>
                            <td>{{ $totalMasukPerProduct }}</td>
                            <td>{{ $totalKeluarPerProduct }}</td>
                        </tr>
                    @endif
                    @php
                        $currentProduct = $productName;
                        $totalMasukPerProduct = 0;
                        $totalKeluarPerProduct = 0;
                    @endphp
                    <tr class="bg-light fw-bold">
                        <td colspan="4">{{ $no++ }}. {{ $currentProduct }}</td>
                    </tr>
                @endif

                <tr>
                    <td>{{ $summary->variantSize->productVariant->variant->name ?? '-' }}</td>
                    <td>{{ $summary->variantSize->size->name ?? '-' }}</td>
                    <td>{{ $summary->total_in }}</td>
                    <td>{{ $summary->total_out }}</td>
                </tr>

                @php
                    $totalMasukPerProduct += $summary->total_in;
                    $totalKeluarPerProduct += $summary->total_out;
                    $totalMasukAll += $summary->total_in;
                    $totalKeluarAll += $summary->total_out;
                @endphp
            @endforeach

            @if ($currentProduct !== null)
                <tr class="fw-bold bg-light">
                    <td colspan="2" class="text-end">Total untuk {{ $currentProduct }}:</td>
                    <td>{{ $totalMasukPerProduct }}</td>
                    <td>{{ $totalKeluarPerProduct }}</td>
                </tr>
            @endif

            <tr class="fw-bold bg-light">
                <td colspan="2" class="text-end">Total Keseluruhan:</td>
                <td>{{ $totalMasukAll }}</td>
                <td>{{ $totalKeluarAll }}</td>
            </tr>
        </tbody>
    </table>
@endsection
