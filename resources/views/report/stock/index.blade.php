@extends('layouts.app')

@section('content')
    <div class="container-xl">
        <h1>Laporan Detail Stok</h1>
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Filter</h5>
                <form method="GET" action="{{ route('report.stock.index') }}" class="row g-3">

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
                            <a href="{{ route('report.stock.index') }}" class="btn btn-outline-secondary w-100 w-md-auto"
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
        <div class="card">
            <div class="card-body table-responsive">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Detail Stok</h5>
                    <a href="{{ route('report.stock.index.pdf', request()->query()) }}" class="btn btn-outline-danger"
                        target="_blank">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-file-type-pdf">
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
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 20%;">Produk</th>
                            <th style="width: 10%;">Tipe</th>
                            <th style="width: 5%;">Jumlah</th>
                            <th style="width: 10%;">Harga Normal</th>
                            <th style="width: 10%;">Harga Final</th>
                            <th>Catatan</th>
                            <th style="width: 10%;">Terjual ke</th>
                            <th style="width: 20%;">Waktu</th>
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

                                <td class="text-center">
                                    @php
                                        $direction = App\Helpers\StockMovementHelper::getDirection($item->type);
                                        $label = App\Helpers\StockMovementHelper::getLabel($item->type);
                                        $badgeClass = match ($direction) {
                                            'in' => 'bg-blue-lt',
                                            'out' => 'bg-red-lt',
                                            'adjust' => 'bg-purple-lt',
                                            default => 'bg-secondary-lt',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">
                                        @if ($direction === 'in')
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icon-tabler-arrow-down me-1">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M12 5v14" />
                                                <path d="M18 13l-6 6" />
                                                <path d="M6 13l6 6" />
                                            </svg>
                                        @elseif ($direction === 'out')
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icon-tabler-arrow-up me-1">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M12 19V5" />
                                                <path d="M6 11l6-6" />
                                                <path d="M18 11l-6-6" />
                                            </svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icon-tabler-adjustments-horizontal me-1">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M4 6h16" />
                                                <path d="M10 6v-2" />
                                                <path d="M10 6v2" />
                                                <path d="M4 12h16" />
                                                <path d="M16 12v-2" />
                                                <path d="M16 12v2" />
                                                <path d="M4 18h16" />
                                                <path d="M8 18v-2" />
                                                <path d="M8 18v2" />
                                            </svg>
                                        @endif
                                        {{ $label }}
                                    </span>
                                </td>

                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">Rp{{ number_format($item->original_price, 0, ',', '.') }}</td>
                                <td class="text-end">Rp{{ number_format($item->final_price, 0, ',', '.') }}</td>
                                <td>{{ $item->note }}</td>
                                <td class="text-center">{{ $soldOptions[$item->sold_to] ?? ucfirst($item->sold_to) }}
                                </td>
                                <td>
                                    {{ ($item->movement_at ?? $item->created_at)->translatedFormat('l, j F Y - H.i') }} WIB
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data stok masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{-- <div class="mt-3">
                    {{ $stockMovements->links('pagination::bootstrap-5') }}
                </div> --}}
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
