@extends('layouts.app')

@section('content')
    <div class="container-xl">
        <h1>Master Edit Riwayat Stok</h1>
        <div class="alert alert-warning alert-dismissible" role="alert">
            <div class="alert-icon">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon alert-icon icon-2">
                    <path d="M12 9v4"></path>
                    <path
                        d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z">
                    </path>
                    <path d="M12 16h.01"></path>
                </svg>
            </div>
            <div>
                <h4 class="alert-heading">Perhatian!</h4>
                <div class="alert-description">
                    Harap berhati-hati. Semua perubahan dan penghapusan data riwayat stok <strong>tidak dapat
                        dikembalikan</strong>.
                </div>
            </div>
            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
        </div>
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Filter</h5>
                <form method="GET" action="{{ route('master.history.stock.index') }}" class="row g-3">

                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="position-relative">
                            <label for="search" class="form-label">Cari Produk</label>
                            <input type="text" name="search" id="search" value="{{ $search ?? '' }}"
                                placeholder="Masukkan nama produk, varian, atau SKU..." class="form-control pe-5" />
                        </div>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4"> {{-- Adjusted width --}}
                        <label for="type" class="form-label">Filter Berdasarkan Tipe</label>
                        <select name="type[]" id="type" class="form-select select2" multiple>
                            @foreach ($types as $key => $type)
                                <option value="{{ $key }}"
                                    {{ in_array($key, (array) ($filterTypes ?? [])) ? 'selected' : '' }}>
                                    {{ $type['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4"> {{-- Adjusted width --}}
                        <label for="date_range" class="form-label">Pilih Rentang Waktu</label>
                        <input type="text" name="date_range" id="date_range"
                            value="{{ $startDate && $endDate ? "{$startDate} - {$endDate}" : '' }}"
                            class="form-control daterange w-100" placeholder="Pilih rentang waktu" />
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <label for="sort_by" class="form-label">Urutkan Berdasarkan</label>
                        <select name="sort_by" id="sort_by" class="form-select">
                            <option value="" disabled selected>Pilih Kolom</option>
                            <option value="movement_at" {{ ($sortBy ?? '') == 'movement_at' ? 'selected' : '' }}>Tanggal
                            </option>
                            <option value="production_cost" {{ ($sortBy ?? '') == 'production_cost' ? 'selected' : '' }}>
                                HPP</option>
                            <option value="original_price" {{ ($sortBy ?? '') == 'original_price' ? 'selected' : '' }}>Harga
                                Normal</option>
                            <option value="final_price" {{ ($sortBy ?? '') == 'final_price' ? 'selected' : '' }}>Harga
                                Final</option>

                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <label for="sort_direction" class="form-label">Arah Urutan</label>
                        <select name="sort_direction" id="sort_direction" class="form-select">
                            <option value="asc" {{ ($sortDirection ?? 'asc') == 'asc' ? 'selected' : '' }}>Menaik (ASC)
                            </option>
                            <option value="desc" {{ ($sortDirection ?? 'asc') == 'desc' ? 'selected' : '' }}>Menurun
                                (DESC)</option>
                        </select>
                    </div>
                    {{-- End New Sorting Fields --}}


                    <div class="col-12 mt-3"> {{-- Ensure buttons are on a new line or adjust layout as needed --}}
                        <div class="d-flex justify-content-end">
                            <div class="d-flex gap-3">
                                {{-- The Reset link should ideally go to the same route without query parameters --}}
                                <a href="{{ route('master.history.stock.index') }}"
                                    class="btn btn-outline-secondary w-100 w-md-auto" title="Reset Filter">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icon-tabler-arrow-back-up">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M9 14l-4 -4l4 -4" />
                                        <path d="M5 10h11a4 4 0 1 1 0 8h-1" />
                                    </svg>
                                    Reset
                                </a>

                                <button type="submit" class="btn btn-primary w-100 w-md-auto">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="icon icon-tabler icons-tabler-outline icon-tabler-search">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                        <path d="M21 21l-6 -6" />
                                    </svg>
                                    Cari
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card">
            <div class="card-body table-responsive">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Daftar Stok</h5>
                </div>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 5%;">ID</th>
                            <th style="width: 10%;">Nama</th>
                            <th style="width: 10%;">Tipe</th>
                            <th style="width: 5%;">Jumlah</th>
                            <th style="width: 10%;">HPP</th>
                            <th style="width: 10%;">Harga Normal</th>
                            <th style="width: 10%;">Harga Final</th>
                            <th style="width: 10%;">Catatan</th>
                            <th style="width: 10%;">Terjual ke</th>
                            <th style="width: 20%;">Waktu</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stockMovements as $item)
                            <tr>
                                <td class="text-center">
                                    {{ $loop->iteration }}
                                </td>
                                <td class="text-center">
                                    {{ $item->id }}
                                </td>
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
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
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
                                <td class="text-end">Rp{{ number_format($item->production_cost, 0, ',', '.') }}</td>
                                <td class="text-end">Rp{{ number_format($item->original_price, 0, ',', '.') }}</td>
                                <td class="text-end">Rp{{ number_format($item->final_price, 0, ',', '.') }}</td>
                                <td>{{ $item->note }}</td>
                                <td class="text-center">{{ $soldOptions[$item->sold_to] ?? ucfirst($item->sold_to) }}
                                </td>
                                <td>
                                    {{ ($item->movement_at ?? $item->created_at)->translatedFormat('l, j F Y - H.i') }} WIB
                                </td>
                                @php
                                    $direction = App\Helpers\StockMovementHelper::getDirection($item->type);
                                @endphp

                                <td class="text-center">
                                    @if ($direction !== 'adjust')
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#editModal" d data-id="{{ $item->id }}"
                                            data-type="{{ $item->type }}" data-quantity="{{ $item->quantity }}"
                                            data-production_cost="{{ $item->production_cost }}"
                                            data-original_price="{{ $item->original_price }}"
                                            data-final_price="{{ $item->final_price }}" data-note="{{ $item->note }}"
                                            data-sold_to="{{ $item->sold_to }}"
                                            data-product_name="{{ $item->variantSize->productVariant->product->name ?? '-' }}"
                                            data-variant_name="{{ $item->variantSize->productVariant->variant->name ?? '-' }}"
                                            data-size_name="{{ $item->variantSize->size->name ?? '-' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-pencil">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                                                <path d="M13.5 6.5l4 4" />
                                            </svg>Edit
                                        </button>

                                        <form action="{{ route('master.history.stock.destroy', $item->id) }}"
                                            method="POST" style="display: inline;"
                                            onsubmit="return confirmDelete(this);">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" type="submit">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                    <path d="M4 7l16 0" />
                                                    <path d="M10 11l0 6" />
                                                    <path d="M14 11l0 6" />
                                                    <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                    <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                                </svg> Hapus
                                            </button>
                                        </form>
                                    @endif
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center">Belum ada data stok masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <!-- Modal Edit -->
                <div class="modal modal-blur fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <form method="POST" action="{{ route('master.history.stock.update') }}">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="id" id="edit-id">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editModalLabel">
                                        Edit Stok: <span id="modal-product-info"></span>
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row mb-3">
                                        <div class="col">
                                            <label for="edit-quantity" class="form-label">Jumlah</label>
                                            <div class="input-group">
                                                <input type="number" name="quantity" id="edit-quantity"
                                                    class="form-control" required>
                                                <span class="input-group-text">pcs</span>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <label for="edit-sold_to" class="form-label">Terjual ke</label>
                                            <select name="sold_to" id="edit-sold_to" class="form-control">
                                                <option value="" disabled selected>-- Pilih Marketplace --</option>
                                                @foreach ($soldOptions as $key => $label)
                                                    <option value="{{ $key }}">{{ $label }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row mb-3">

                                        <label for="edit-production_cost" class="form-label">HPP</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" name="production_cost" id="edit-production_cost"
                                                class="form-control" required>
                                        </div>

                                    </div>
                                    <div class="row mb-3">
                                        <div class="col">
                                            <label for="edit-original_price" class="form-label">Harga Normal</label>
                                            <div class="input-group">
                                                <span class="input-group-text">Rp</span>
                                                <input type="number" name="original_price" id="edit-original_price"
                                                    class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <label for="edit-final_price" class="form-label">Harga Final</label>
                                            <div class="input-group">
                                                <span class="input-group-text">Rp</span>
                                                <input type="number" name="final_price" id="edit-final_price"
                                                    class="form-control" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="edit-note" class="form-label">Catatan</label>
                                        <textarea name="note" id="edit-note" class="form-control" rows="2"></textarea>
                                    </div>
                                    <p class="text-muted small"><span class="text-danger">*Abaikan kolom yang
                                            tidak ingin diubah</span> </p>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success"><svg
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-checks">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M7 12l5 5l10 -10" />
                                            <path d="M2 12l5 5m5 -5l5 -5" />
                                        </svg>Simpan Perubahan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="deleteForm" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Apakah Anda yakin ingin menghapus item ini?
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>


                <div class="mt-3">
                    {{ $stockMovements->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            const deleteModal = document.getElementById('deleteModal');
            deleteModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const itemId = button.getAttribute('data-id');

                const form = document.getElementById('deleteForm');
                form.action = `/your-delete-route/${itemId}`;
            });
        </script>

        <script>
            const editModal = document.getElementById('editModal');
            editModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                document.getElementById('edit-id').value = button.getAttribute('data-id');
                document.getElementById('edit-quantity').value = button.getAttribute('data-quantity');
                document.getElementById('edit-production_cost').value = button.getAttribute('data-production_cost');
                document.getElementById('edit-original_price').value = button.getAttribute('data-original_price');
                document.getElementById('edit-final_price').value = button.getAttribute('data-final_price');
                document.getElementById('edit-note').value = button.getAttribute('data-note');
                document.getElementById('edit-sold_to').value = button.getAttribute('data-sold_to');

                // Set judul produk di modal
                const productName = button.getAttribute('data-product_name');
                const variantName = button.getAttribute('data-variant_name');
                const sizeName = button.getAttribute('data-size_name');
                const type = button.getAttribute('data-type');

                document.getElementById('modal-product-info').textContent =
                    `${productName} - ${variantName} - ${sizeName} - ${type}`;
            });
        </script>
    @endpush

    <script>
        $(document).ready(function() {
            $('.select2').select2({
                placeholder: "Filter tipe stok",
                width: '100%'
            });
        });
    </script>
@endsection
