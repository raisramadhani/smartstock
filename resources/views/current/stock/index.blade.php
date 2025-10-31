@extends('layouts.app')

@section('title', 'Stok Saat Ini')

@section('content')

    <div class="page-wrapper">
        <div class="page-header d-print-none">
            <div class="container-xl">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                            <div>
                                <h1 class="page-title mb-0 d-flex align-items-center gap-2">
                                    Ketersediaan Stok Terkini
                                    <a href="{{ route('current.stock.index') }}" class="btn btn-link p-0 text-primary"
                                        title="Muat Ulang Halaman">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icon-tabler-refresh">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -4v4h4" />
                                            <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 4v-4h-4" />
                                        </svg>
                                    </a>
                                </h1>
                                <h5 class="mb-0 d-flex align-items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icon-tabler-clock">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                        <path d="M12 7v5l3 3" />
                                    </svg>
                                    {{ $today }}
                                </h5>

                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <form method="GET" action="{{ route('current.stock.index') }}" class="d-flex gap-2">
                                    <div class="position-relative" style="width: 100%;">
                                        <input type="text" name="search" value="{{ $search ?? '' }}"
                                            placeholder="Cari produk/motif/sku..." class="form-control pe-5" />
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
                            </div>
                        </div>
                        <small class="text-muted d-block">
                            <em>Tekan <a href="{{ route('current.stock.index') }}"
                                    class="text-primary text-decoration-none">refresh</a> untuk memperbarui
                                rekapitulasi stok produk.</em>
                        </small>
                    </div>
                </div>
            </div>
        </div>

        @php
            use Illuminate\Support\Str;
        @endphp

        <div class="page-body">
            <div class="container-xl">
                <div class="mb-3 d-flex justify-content-end gap-2">
                    <button id="expand-all" class="btn btn-outline-primary btn-sm">
                        Expand Semua
                    </button>
                    <button id="collapse-all" class="btn btn-outline-secondary btn-sm">
                        Collapse Semua
                    </button>
                </div>

                <div class="row">
                    @forelse($grouped as $productName => $data)
                        @php
                            $collapseIdNew = 'collapse-new-' . Str::slug($productName, '-');
                            $collapseIdOld = 'collapse-old-' . Str::slug($productName, '-');
                            $totalVariants = 0;
                            $totalSizes = 0;
                            $totalStock = 0;
                            foreach (['new', 'old'] as $type) {
                                if (isset($data[$type])) {
                                    $totalVariants += $data[$type]['total_variants'] ?? 0;
                                    $totalSizes += $data[$type]['total_sizes'] ?? 0;
                                    $totalStock += $data[$type]['total_stock'] ?? 0;
                                }
                            }
                        @endphp
                        <div class="card my-2">
                            <div class="card-header">
                                <div>
                                    <h2 class="card-title mb-0">{{ $loop->iteration }}. {{ $productName }}</h2>
                                    <div class="text-muted small">
                                        Total Motif: {{ $totalVariants }} |
                                        Total Ukuran: {{ $totalSizes }} |
                                        Total Stok: {{ $totalStock }}
                                    </div>
                                </div>
                            </div>

                            {{-- Bagian Motif Baru --}}
                            @if (isset($data['new']))
                                <div class="card-header d-flex justify-content-between align-items-center bg-light">
                                    <div><strong>Motif Baru</strong>
                                        <div class="text-muted small">
                                            Total Motif: {{ $data['new']['total_variants'] ?? 0 }} |
                                            Total Size: {{ $data['new']['total_sizes'] ?? 0 }} |
                                            Total Stok: {{ $data['new']['total_stock'] ?? 0 }} pcs
                                        </div>
                                    </div>
                                    <button class="btn btn-link p-0 toggle-collapse" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#{{ $collapseIdNew }}"
                                        aria-expanded="false" aria-controls="{{ $collapseIdNew }}">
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
                                <div class="collapse show stock-collapse" id="{{ $collapseIdNew }}">
                                    <div class="card-body">

                                        <div class="table-responsive">
                                            <table class="table table-bordered text-center">
                                                <thead class="bg-dark text-white">
                                                    <tr>
                                                        <th class="text-start">Motif</th>
                                                        @foreach (array_keys($data['new']['sizes']) as $size)
                                                            <th>{{ $size }}</th>
                                                        @endforeach
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data['new']['all_variants'] as $variant)
                                                        <tr>
                                                            <td class="text-start fw-bold">{{ $variant }}</td>
                                                            @foreach (array_keys($data['new']['sizes']) as $size)
                                                                @php
                                                                    $stock =
                                                                        $data['new']['sizes'][$size][$variant][
                                                                            'stock'
                                                                        ] ?? null;
                                                                    $minimumStock =
                                                                        $data['new']['sizes'][$size][$variant][
                                                                            'minimum_stock'
                                                                        ] ?? null;
                                                                @endphp
                                                                <td>
                                                                    @if ($stock !== null)
                                                                        @php
                                                                            $textColor = '';
                                                                            $tooltipText = '';
                                                                            if ($stock <= 0) {
                                                                                $textColor = '#dc3545';
                                                                                $tooltipText = 'Stok Habis';
                                                                            } elseif ($stock < $minimumStock) {
                                                                                $textColor = '#ffc107';
                                                                                $tooltipText = 'Stok Dibawah Minimum';
                                                                            } else {
                                                                                $textColor = '#198754';
                                                                                $tooltipText = 'Stok Diatas Minimum';
                                                                            }
                                                                        @endphp
                                                                        <span style="color: {{ $textColor }};"
                                                                            data-bs-toggle="tooltip"
                                                                            data-bs-placement="top"
                                                                            title="{{ $tooltipText }}">
                                                                            {{ $stock }}
                                                                        </span>
                                                                    @else
                                                                        <span style="color: #6c757d;">-</span>
                                                                    @endif
                                                                </td>
                                                            @endforeach
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Bagian Motif Lama --}}
                            @if (isset($data['old']))
                                <div class="card-header d-flex justify-content-between align-items-center bg-light">
                                    <div><strong>Motif Lama</strong>
                                        <div class="text-muted small">
                                            Total Motif: {{ $data['old']['total_variants'] ?? 0 }} |
                                            Total Size: {{ $data['old']['total_sizes'] ?? 0 }} |
                                            Total Stok: {{ $data['old']['total_stock'] ?? 0 }} pcs
                                        </div>
                                    </div>
                                    <button class="btn btn-link p-0 toggle-collapse" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#{{ $collapseIdOld }}"
                                        aria-expanded="true" aria-controls="{{ $collapseIdOld }}">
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
                                <div class="collapse show stock-collapse" id="{{ $collapseIdOld }}">
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered text-center">
                                                <thead class="bg-dark text-white">
                                                    <tr>
                                                        <th class="text-start">Motif</th>
                                                        @foreach (array_keys($data['old']['sizes']) as $size)
                                                            <th>{{ $size }}</th>
                                                        @endforeach
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($data['old']['all_variants'] as $variant)
                                                        <tr>
                                                            <td class="text-start fw-bold">{{ $variant }}</td>
                                                            @foreach (array_keys($data['old']['sizes']) as $size)
                                                                @php
                                                                    $stock =
                                                                        $data['old']['sizes'][$size][$variant][
                                                                            'stock'
                                                                        ] ?? null;
                                                                    $minimumStock =
                                                                        $data['old']['sizes'][$size][$variant][
                                                                            'minimum_stock'
                                                                        ] ?? null;
                                                                @endphp
                                                                <td>
                                                                    @if ($stock !== null)
                                                                        @php
                                                                            $textColor = '';
                                                                            $tooltipText = '';
                                                                            if ($stock <= 0) {
                                                                                $textColor = '#dc3545';
                                                                                $tooltipText = 'Stok Habis';
                                                                            } elseif ($stock < $minimumStock) {
                                                                                $textColor = '#ffc107';
                                                                                $tooltipText = 'Stok Dibawah Minimum';
                                                                            } else {
                                                                                $textColor = '#198754';
                                                                                $tooltipText = 'Stok Diatas Minimum';
                                                                            }
                                                                        @endphp
                                                                        <span style="color: {{ $textColor }};"
                                                                            data-bs-toggle="tooltip"
                                                                            data-bs-placement="top"
                                                                            title="{{ $tooltipText }}">
                                                                            {{ $stock }}
                                                                        </span>
                                                                    @else
                                                                        <span style="color: #6c757d;">-</span>
                                                                    @endif
                                                                </td>
                                                            @endforeach
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-center my-5">Data kosong</p>
                    @endforelse

                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                        return new bootstrap.Tooltip(tooltipTriggerEl);
                    });

                    const allCollapseElements = document.querySelectorAll('.stock-collapse');

                    allCollapseElements.forEach(collapse => {
                        /
                        const triggerBtn = document.querySelector(`[data-bs-target="#${collapse.id}"]`);

                        collapse.classList.remove('show');

                        if (triggerBtn) {

                            triggerBtn.setAttribute('aria-expanded', 'false');

                            const upIcon = triggerBtn.querySelector('.icon-collapse-up');
                            const downIcon = triggerBtn.querySelector('.icon-collapse-down');
                            if (upIcon) upIcon.classList.add('d-none');
                            if (downIcon) downIcon.classList.remove('d-none');
                        }
                    });


                    document.querySelectorAll('.toggle-collapse').forEach(button => {
                        button.addEventListener('click', function() {
                            const upIcon = this.querySelector('.icon-collapse-up');
                            const downIcon = this.querySelector('.icon-collapse-down');
                            const isExpanded = this.getAttribute('aria-expanded') === 'true';

                            upIcon.classList.toggle('d-none', isExpanded);
                            downIcon.classList.toggle('d-none', !isExpanded);
                        });
                    });


                    const collapseAllBtn = document.getElementById('collapse-all');
                    const expandAllBtn = document.getElementById('expand-all');

                    if (collapseAllBtn) {
                        collapseAllBtn.addEventListener('click', function() {
                            allCollapseElements.forEach(collapse => {

                                new bootstrap.Collapse(collapse, {
                                    toggle: false
                                }).hide();

                                const triggerBtn = document.querySelector(
                                    `[data-bs-target="#${collapse.id}"]`);
                                if (triggerBtn) {
                                    triggerBtn.querySelector('.icon-collapse-up')?.classList.add('d-none');
                                    triggerBtn.querySelector('.icon-collapse-down')?.classList.remove(
                                        'd-none');
                                }
                            });
                        });
                    }

                    if (expandAllBtn) {
                        expandAllBtn.addEventListener('click', function() {
                            allCollapseElements.forEach(collapse => {

                                new bootstrap.Collapse(collapse, {
                                    toggle: false
                                }).show();

                                const triggerBtn = document.querySelector(
                                    `[data-bs-target="#${collapse.id}"]`);
                                if (triggerBtn) {
                                    triggerBtn.querySelector('.icon-collapse-up')?.classList.remove(
                                        'd-none');
                                    triggerBtn.querySelector('.icon-collapse-down')?.classList.add(
                                        'd-none');
                                }
                            });
                        });
                    }
                });
            </script>
        @endpush

    </div>
@endsection
