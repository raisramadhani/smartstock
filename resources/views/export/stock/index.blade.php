@extends('layouts.export')

@section('title', 'Laporan Detail Stok')
@section('report_title', 'Laporan Detail Stok')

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
                <th style="width: 25%; text-align: center;">Produk</th>
                <th style="width: 12%; text-align: center;">Tipe</th>
                <th style="width: 8%; text-align: center;">Jumlah</th>
                <th style="width: 35%; text-align: center;">Catatan</th>
                <th style="width: 15%; text-align: center;">Terjual ke</th>
                <th style="width: 25%; text-align: center;">Waktu</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($stockMovements as $item)
                <tr>
                    <td>
                        {{ $item->variantSize->productVariant->product->name ?? '-' }} -
                        {{ $item->variantSize->productVariant->variant->name ?? '-' }} -
                        {{ $item->variantSize->size->name ?? '-' }}
                    </td>
                    <td style="text-align: center;">
                        @php
                            $direction = App\Helpers\StockMovementHelper::getDirection($item->type);
                            $label = App\Helpers\StockMovementHelper::getLabel($item->type);
                        @endphp
                        {{ $label }}
                    </td>
                    <td style="text-align: center;">
                        {{ $item->quantity }}
                    </td>
                    <td>{{ $item->note }}</td>
                    <td>{{ $soldOptions[$item->sold_to] ?? ucfirst($item->sold_to) }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('l, j F Y - H.i') }} WIB</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada data stok.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
