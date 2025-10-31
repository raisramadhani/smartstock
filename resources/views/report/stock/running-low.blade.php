@extends('layouts.app')

@section('content')
    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h1 class="page-title mb-0 d-flex align-items-center gap-2">
                                    Produk Dengan Stok Dibawah Minimum
                                </h1>
                                <h5 class="mb-0 d-flex align-items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" class="icon icon-tabler icon-tabler-clock">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                        <path d="M12 7v5l3 3" />
                                    </svg>
                                    {{ $today }}
                                </h5>

                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <form method="GET" action="{{ route('report.stock.running-low') }}" class="d-flex gap-2">
                                    <div class="position-relative" style="width: 100%;">
                                        <input type="text" name="search" value="{{ request('search') }}"
                                            placeholder="Cari produk/motif..." class="form-control pe-5" />
                                        <span class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icon-tabler-search">
                                                <circle cx="10" cy="10" r="7" />
                                                <line x1="21" y1="21" x2="15" y2="15" />
                                            </svg>
                                        </span>
                                    </div>
                                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                                </form>
                                <a href="{{ route('report.stock.running-low.pdf', request()->query()) }}"
                                    class="btn btn-outline-danger" target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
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
                            @if ($lowStockCount > 0)
                                <div class="alert alert-danger mt-3 d-flex align-items-center" role="alert">
                                    <div class="alert-icon me-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" class="icon alert-icon icon-2">
                                            <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path>
                                            <path d="M12 8v4"></path>
                                            <path d="M12 16h.01"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <strong>Perhatian!</strong> Terdapat {{ $lowStockCount }} produk dengan stok di
                                        bawah minimum. Segera lakukan pengisian ulang stok untuk menghindari
                                        kehabisan barang.
                                    </div>
                                    <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>

                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-body">
            <div class="container-xl">
                <div class="row">
                    @forelse ($lowStocks as $productName => $variants)
                        <div class="card my-2">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h3 class="card-title mb-0"> {{ $loop->iteration }}. {{ $productName }}</h3>
                            </div>
                            <div class="card-body p-0">
                                <table class="table mb-0">
                                    <thead>
                                        <tr>
                                            <th>Varian</th>
                                            <th>Ukuran</th>
                                            <th>Stok Saat Ini</th>
                                            <th>Minimum Stok</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($variants as $item)
                                            <tr>
                                                <td class="text-center">{{ $item->productVariant->variant->name ?? '-' }}
                                                </td>
                                                <td class="text-center">{{ $item->size->name ?? '-' }}</td>
                                                <td class="text-center">{{ $item->current_stock }}</td>
                                                <td class="text-center">{{ $item->minimum_stock }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @empty
                        <div class="alert alert-info">Tidak ada produk dengan stok di bawah minimum.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
