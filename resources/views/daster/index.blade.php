@extends('layouts.app')

@section('content')
    <style>
        .card-header {
            padding-top: 0.375rem;
            padding-bottom: 0.375rem;
        }

        .card-header.collapsed-header h2,
        .card-header.collapsed-header .badge,
        .card-header.collapsed-header .btn:not(.toggle-collapse) {
            /* display: none !important; */
        }

        .card-header.collapsed-header {
            padding-top: 0.25rem;
            padding-bottom: 0.25rem;
        }
    </style>
    <div class="container-xl">
        <h2 class="mb-4">Daftar Produk</h2>

        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <a href="{{ route('daster.create') }}" class="btn btn-primary"><svg xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-square-rounded-plus">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                    <path d="M15 12h-6" />
                    <path d="M12 9v6" />
                </svg>Tambah Produk</a>
            <div class="mb-3">
                <form method="GET" action="{{ route('daster.index') }}" class="d-flex gap-2">
                    <div class="position-relative" style="width: 100%;">
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama produk..."
                            class="form-control pe-5" />
                        <span class="position-absolute top-50 end-0 translate-middle-y me-3 text-muted">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icon-tabler-search">
                                <circle cx="10" cy="10" r="7" />
                                <line x1="21" y1="21" x2="15" y2="15" />
                            </svg>
                        </span>
                    </div>
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                </form>
            </div>
        </div>
        <div class="mb-3 d-flex justify-content-end gap-2">
            <button id="expandAll" class="btn btn-outline-primary btn-sm">
                Expand Semua
            </button>
            <button id="collapseAll" class="btn btn-outline-secondary btn-sm">
                Collapse Semua
            </button>
        </div>
        @if ($products->isEmpty())
            <div class="alert alert-info">Tidak ada produk yang ditemukan.</div>
        @else
            @foreach ($products as $product)
                @php $collapseId = 'collapse-' . $product->id; @endphp

                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <h2 class="mb-0">{{ $product->name }}</h2>
                            <span class="badge badge-sm bg-indigo text-indigo-fg">
                                {{ count($product->productVariants) }} Motif
                            </span>
                            <span class="badge badge-sm bg-azure text-azure-fg">
                                {{ $product->productVariants->sum(fn($pv) => $pv->variantSizes->count()) }} Ukuran
                            </span>
                        </div>


                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('daster.editMassal', $product->id) }}" class="btn btn-info btn-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-edit-circle">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 15l8.385 -8.415a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3z" />
                                    <path d="M16 5l3 3" />
                                    <path d="M9 7.07a7 7 0 0 0 1 13.93a7 7 0 0 0 6.929 -6" />
                                </svg>
                                Edit Massal
                            </a>
                            <a href="{{ route('daster.edit', $product->id) }}" class="btn btn-warning btn-sm"><svg
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-pencil">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                                    <path d="M13.5 6.5l4 4" />
                                </svg>Edit</a>
                            <a target="_blank" href="{{ route('barcode.product', $product->id) }}"
                                class="btn btn-primary btn-sm"><svg xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-file-download">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                    <path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" />
                                    <path d="M12 17v-6" />
                                    <path d="M9.5 14.5l2.5 2.5l2.5 -2.5" />
                                </svg>
                                Barcode</a>
                            <button class="btn btn-link toggle-collapse" type="button" data-bs-toggle="collapse"
                                data-bs-target="#{{ $collapseId }}" aria-expanded="true"
                                aria-controls="{{ $collapseId }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icon-tabler-chevron-compact-up icon-collapse-up">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M4 13l8 -3l8 3" />
                                </svg>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"
                                    class="icon icon-tabler icon-tabler-chevron-compact-down icon-collapse-down d-none">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M4 11l8 3l8 -3" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div id="{{ $collapseId }}" class="collapse show">
                        <div class="card-body table-responsive">
                            <table class="table table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 20%;">Ukuran</th>
                                        @if (auth()->check() && auth()->user()->role === 'owner')
                                            <th style="width: 20%;">HPP</th>
                                        @endif
                                        <th style="width: 20%;">Harga Jual</th>
                                        <th style="width: 20%;">Min Stok</th>
                                        <th style="width: auto;">SKU</th>
                                        <th style="width: auto;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $groupedVariants = $product->productVariants->groupBy('variant_id');
                                        $hasData = false;
                                    @endphp

                                    @foreach ($groupedVariants as $variantId => $variantGroup)
                                        @php
                                            $variantName = $variantGroup->first()->variant->name;
                                        @endphp
                                        <tr class="table-secondary">
                                            <td colspan="6" style="padding: 5px;">
                                                <strong>{{ $variantName }}</strong>
                                            </td>
                                        </tr>

                                        @foreach ($variantGroup as $pv)
                                            @foreach ($pv->variantSizes as $vs)
                                                @php $hasData = true; @endphp
                                                <tr>
                                                    <td>{{ $vs->size->name ?? '-' }}</td>
                                                    @if (auth()->check() && auth()->user()->role === 'owner')
                                                        <td>Rp{{ number_format($vs->production_cost) }}</td>
                                                    @endif
                                                    <td>Rp{{ number_format($vs->selling_price) }}</td>
                                                    <td class="text-center">{{ $vs->minimum_stock }} Pcs</td>
                                                    <td>{{ $vs->sku ?? '-' }}</td>
                                                    <td>
                                                        <a target="_blank"
                                                            href="{{ route('barcode.single-product', $vs->id) }}"
                                                            class="btn btn-primary"><svg
                                                                xmlns="http://www.w3.org/2000/svg" width="24"
                                                                height="24" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2"
                                                                stroke-linecap="round" stroke-linejoin="round"
                                                                class="icon icon-tabler icons-tabler-outline icon-tabler-download">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                                                <path d="M7 11l5 5l5 -5" />
                                                                <path d="M12 4l0 12" />
                                                            </svg>
                                                            Barcode</a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endforeach
                                    @endforeach
                                    @if (!$hasData)
                                        <tr>
                                            <td colspan="6" class="text-center">Tidak ada produk</td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const buttons = document.querySelectorAll('.toggle-collapse');
                const collapseElements = document.querySelectorAll('.collapse');

                // Inisialisasi: sembunyikan semua collapse
                collapseElements.forEach(el => {
                    new bootstrap.Collapse(el, {
                        toggle: false // agar tidak auto-toggle
                    });
                    el.classList.remove('show');
                });

                buttons.forEach(button => {
                    const collapseTarget = document.querySelector(button.dataset.bsTarget);
                    const upIcon = button.querySelector('.icon-collapse-up');
                    const downIcon = button.querySelector('.icon-collapse-down');

                    collapseTarget.addEventListener('show.bs.collapse', () => {
                        upIcon.classList.remove('d-none');
                        downIcon.classList.add('d-none');
                        button.closest('.card-header').classList.remove('collapsed-header');

                        // Cari semua tombol yang ingin diubah ukuran di dalam card-header
                        // Misal: semua tombol dengan class btn-sm
                        const btns = button.closest('.card-header').querySelectorAll('a.btn-sm');
                        btns.forEach(btn => {
                            btn.classList.remove('btn-sm');
                            btn.classList.add('btn-md');
                        });
                    });

                    collapseTarget.addEventListener('hide.bs.collapse', () => {
                        upIcon.classList.add('d-none');
                        downIcon.classList.remove('d-none');
                        button.closest('.card-header').classList.add('collapsed-header');

                        // Kembalikan ukuran tombol ke btn-sm
                        const btns = button.closest('.card-header').querySelectorAll('a.btn-md');
                        btns.forEach(btn => {
                            btn.classList.remove('btn-md');
                            btn.classList.add('btn-sm');
                        });
                    });
                });

                // Expand All
                document.getElementById('expandAll').addEventListener('click', () => {
                    collapseElements.forEach(el => {
                        const collapse = new bootstrap.Collapse(el, {
                            toggle: false
                        });
                        collapse.show();
                        // Juga ubah ukuran tombol ke btn-md
                        const header = el
                            .previousElementSibling; // asumsi card-header ada sebelum collapse
                        if (header) {
                            const btns = header.querySelectorAll('a.btn-sm');
                            btns.forEach(btn => {
                                btn.classList.remove('btn-sm');
                                btn.classList.add('btn-md');
                            });
                        }
                    });
                });

                // Collapse All
                document.getElementById('collapseAll').addEventListener('click', () => {
                    collapseElements.forEach(el => {
                        const collapse = new bootstrap.Collapse(el, {
                            toggle: false
                        });
                        collapse.hide();
                        // Kembalikan ukuran tombol ke btn-sm
                        const header = el.previousElementSibling;
                        if (header) {
                            const btns = header.querySelectorAll('a.btn-md');
                            btns.forEach(btn => {
                                btn.classList.remove('btn-md');
                                btn.classList.add('btn-sm');
                            });
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
