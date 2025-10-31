@extends('layouts.export')

@section('title', 'Laporan Produk Dengan Stok Dibawah Minimum')
@section('report_title', 'Laporan Produk Dengan Stok Dibawah Minimum')

@section('report_period')
    {{ $today }}
@endsection

@section('report_filter_search')
    @if (!empty($search))
        <ul style="margin: 0; padding-left: 16px;">
            <li><strong>Kata Kunci:</strong> {{ $search }}</li>
        </ul>
    @endif
@endsection

@section('content')
    @forelse ($lowStocks as $productName => $variants)
        <h3 style="margin-bottom: 4px;">{{ $loop->iteration }}. {{ $productName }}</h3>
        <table>
            <thead>
                <tr>
                    <th style="width: 25%; text-align: center;">Varian</th>
                    <th style="width: 20%; text-align: center;">Ukuran</th>
                    <th style="width: 20%; text-align: center;">Stok Saat Ini</th>
                    <th style="width: 20%; text-align: center;">Minimum Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($variants as $item)
                    <tr>
                        <td style="text-align: center;">
                            {{ $item->productVariant->variant->name ?? '-' }}
                        </td>
                        <td style="text-align: center;">
                            {{ $item->size->name ?? '-' }}
                        </td>
                        <td style="text-align: center;">
                            {{ $item->current_stock }}
                        </td>
                        <td style="text-align: center;">
                            {{ $item->minimum_stock }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <br />
    @empty
        <p>Tidak ada produk dengan stok di bawah minimum.</p>
    @endforelse
@endsection
