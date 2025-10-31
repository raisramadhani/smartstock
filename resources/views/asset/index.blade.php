@extends('layouts.app')

@section('content')
    <div class="container-xl">
        <h2 class="mb-4">Daftar Aset</h2>
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <a href="{{ route('asset.create') }}" class="btn btn-primary mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-square-rounded-plus">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                    <path d="M15 12h-6" />
                    <path d="M12 9v6" />
                </svg>
                Tambah Asset
            </a>

            <form method="GET" action="{{ route('asset.index') }}" class="d-flex gap-2 mb-3" style="width: 300px;">
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control"
                    placeholder="Cari asset..." />
                <button type="submit" class="btn btn-outline-primary">Cari</button>
            </form>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Aset</th>
                                <th>Nama Aset</th>
                                <th>Tersedia</th>
                                <th>Status</th>
                                <th>Supplier</th>
                                <th>Total Harga Beli</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($assets as $asset)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration + $assets->firstItem() - 1 }}</td>
                                    <td>{{ $asset->asset_code }}</td>
                                    <td>{{ $asset->name }}</td>
                                    <td class="text-center">
                                        {{ $asset->quantity }}
                                        {{ \App\Helpers\AssetHelper::unitOptions()[$asset->unit] ?? $asset->unit }}</td>
                                    <td class="text-center">
                                        @php
                                            $statusLabels = \App\Helpers\AssetHelper::statusOptions();
                                            $status = $asset->status;
                                            $badgeClass = match ($status) {
                                                'siap_digunakan' => 'badge bg-blue-lt',
                                                'habis' => 'badge bg-orange-lt',
                                                'telah_digunakan' => 'badge bg-green-lt',
                                                'dikembalikan' => 'badge bg-red-lt',
                                                default => 'badge bg-dark-lt',
                                            };
                                        @endphp
                                        <span class="{{ $badgeClass }}">
                                            {{ $statusLabels[$status]['label'] ?? ucfirst($status) }}
                                        </span>
                                    </td>
                                    <td>{{ $asset->supplier ?? 'N/A' }}</td>
                                    <td class="text-end">Rp{{ number_format($asset->total_purchase_price, 0, ',', '.') }}
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            {{-- TOMBOL LIHAT DITAMBAHKAN DI SINI --}}
                                            <a href="{{ route('asset.show', $asset->id) }}" class="btn btn-info btn-sm"
                                                title="Lihat Riwayat">
                                                Lihat
                                            </a>

                                            @if ($asset->quantity > 0)
                                                <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#useAssetModal" data-id="{{ $asset->id }}"
                                                    data-unit="{{ $asset->unit }}" data-max="{{ $asset->quantity }}">
                                                    Pakai
                                                </button>
                                            @endif

                                            <a href="{{ route('asset.edit', $asset->id) }}" class="btn btn-warning btn-sm"
                                                title="Edit">
                                                Edit
                                            </a>

                                            <form action="{{ route('asset.destroy', $asset->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus aset ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">Belum ada data asset.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $assets->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Pakai Asset -->
    <div class="modal fade" id="useAssetModal" tabindex="-1" aria-labelledby="useAssetModalLabel" aria-hidden="true">
        {{-- Konten modal tidak berubah --}}
        <div class="modal-dialog">
            <form method="POST" id="useAssetForm">
                @csrf
                @method('PATCH')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Pakai Asset</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="asset_id" id="modalAssetId">
                        <div class="mb-3">
                            <label for="movement_at" class="form-label">Tanggal Pakai</label>
                            <input type="date" class="form-control" name="movement_at" id="modalMovementAt" required>
                        </div>
                        <div class="mb-3">
                            <label for="quantity" class="form-label">Jumlah yang dipakai</label>
                            <div class="input-group">
                                <input type="number" class="form-control" name="quantity" id="modalUsedQuantity"
                                    min="1" required>
                                <span class="input-group-text" id="modalAssetUnit"></span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="note" class="form-label">Catatan</label>
                            <textarea class="form-control" name="note" id="modalNote" rows="3" placeholder="Opsional"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Pakai</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const useAssetModal = document.getElementById('useAssetModal');
        if (useAssetModal) {
            useAssetModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const assetId = button.getAttribute('data-id');
                const maxQty = button.getAttribute('data-max');
                const assetUnit = button.getAttribute('data-unit');

                const form = useAssetModal.querySelector('#useAssetForm');
                const actionUrl = `/assets/${assetId}/use`;
                form.action = actionUrl;

                useAssetModal.querySelector('#modalAssetId').value = assetId;
                useAssetModal.querySelector('#modalUsedQuantity').value = 1;
                useAssetModal.querySelector('#modalUsedQuantity').max = maxQty;
                useAssetModal.querySelector('#modalAssetUnit').textContent = assetUnit;

                const today = new Date().toISOString().split('T')[0];
                useAssetModal.querySelector('#modalMovementAt').value = today;

                useAssetModal.querySelector('#modalNote').value = '';
            });
        }
    </script>
@endpush
