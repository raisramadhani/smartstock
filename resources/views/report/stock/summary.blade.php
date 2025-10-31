@extends('layouts.app')

@section('content')

    <div class="container-xl">
        <h1>Laporan Ringkasan Stok</h1>
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Filter</h5>
                <form method="GET" action="{{ route('report.stock.summary') }}" class="row g-3">

                    <div class="col-12 col-md-6 col-lg-8">
                        <div class="position-relative">
                            <label for="search" class="form-label">Cari Produk</label>
                            <input type="text" name="search" id="search" value="{{ $search ?? '' }}"
                                placeholder="Masukkan nama produk, varian, atau SKU..." class="form-control pe-5" />
                        </div>
                    </div>

                    {{-- <div class="col-12 col-md-4 col-lg-4">
                        <label for="type" class="form-label">Filter Berdasarkan Tipe</label>
                        <select name="type[]" id="type" class="form-select select2" multiple>
                            @foreach ($types as $key => $type)
                                <option value="{{ $key }}"
                                    {{ in_array($key, (array) $filterTypes) ? 'selected' : '' }}>
                                    {{ $type['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div> --}}

                    <div class="col-12 col-md-4 col-lg-4">
                        <label for="date_range" class="form-label">Pilih Rentang Waktu</label>
                        <input type="text" name="date_range" id="date_range"
                            value="{{ $startDate && $endDate ? "{$startDate} - {$endDate}" : '' }}"
                            class="form-control daterange w-100" placeholder="Pilih rentang waktu" />
                    </div>

                    <div class="d-flex justify-content-end">
                        <div class="col-12 col-md-auto d-flex gap-3">
                            <a href="{{ route('report.stock.summary') }}" class="btn btn-outline-secondary w-100 w-md-auto"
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
            @if ($stockSummary->count())
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">Ringkasan Stok</h5>
                            <a href="{{ route('report.stock.summary.pdf', request()->query()) }}"
                                class="btn btn-outline-danger" target="_blank">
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

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        {{-- <th>Produk</th> --}}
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
                                    @endphp
                                    @foreach ($stockSummary as $summary)
                                        @if ($currentProduct !== $summary->variantSize->productVariant->product->name)
                                            @if ($currentProduct !== null)
                                                <!-- Display total for the previous product -->
                                                <tr class="fw-bold bg-light">
                                                    <td colspan="2" class="text-end">Total untuk {{ $currentProduct }}:
                                                    </td>
                                                    <td>{{ $totalMasukPerProduct }}</td>
                                                    <td>{{ $totalKeluarPerProduct }}</td>
                                                </tr>
                                            @endif
                                            @php
                                                $currentProduct = $summary->variantSize->productVariant->product->name;
                                                $totalMasukPerProduct = 0;
                                                $totalKeluarPerProduct = 0;
                                            @endphp
                                            <tr class="bg-light">
                                                <td colspan="4" class="fw-bold" style="padding: 5px;">
                                                    {{ $currentProduct }}
                                                </td>
                                            </tr>
                                        @endif
                                        <tr>
                                            <td>{{ $summary->variantSize->productVariant->variant->name ?? '-' }}</td>
                                            <td>{{ $summary->variantSize->size->name ?? '-' }}</td>
                                            <td>{{ $summary->total_in }}</td>
                                            <td>{{ $summary->total_out }}</td>
                                        </tr>
                                        @php
                                            // Update totals for the current product
                                            $totalMasukPerProduct += $summary->total_in;
                                            $totalKeluarPerProduct += $summary->total_out;

                                            // Update overall totals
                                            $totalMasukAll += $summary->total_in;
                                            $totalKeluarAll += $summary->total_out;
                                        @endphp
                                    @endforeach
                                    <!-- Display total for the last product -->
                                    <tr class="fw-bold bg-light">
                                        <td colspan="2" class="text-end">Total untuk {{ $currentProduct }}:</td>
                                        <td>{{ $totalMasukPerProduct }}</td>
                                        <td>{{ $totalKeluarPerProduct }}</td>
                                    </tr>
                                    <!-- Display overall total -->
                                    <tr class="fw-bold bg-dark text-white">
                                        <td colspan="2" class="text-end">Total Keseluruhan:</td>
                                        <td>{{ $totalMasukAll }}</td>
                                        <td>{{ $totalKeluarAll }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Ringkasan Penjualan</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Motif</th>
                                        <th>Size</th>
                                        <th>Total Produksi</th>
                                        <th>Total Penjualan</th>
                                        <th>Total Retur</th>
                                        <th>Biaya Produksi</th>
                                        <th>Total Penjualan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Belum ada data stok masuk.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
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
