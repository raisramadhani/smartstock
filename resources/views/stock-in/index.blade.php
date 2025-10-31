@extends('layouts.app')

@section('content')
    <div class="container-xl">
        <h2 class="mb-4">Input Stok Masuk</h2>
        <div class="card mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('stock-in.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="date" class="form-label">Tanggal & Waktu</label>
                                <input type="datetime-local" name="movement_at" class="form-control"
                                    value="{{ old('date', now()->format('Y-m-d\TH:i')) }}" required>
                                @error('date')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="variant_size_id" class="form-label">Pilih Produk</label>
                                <select name="variant_size_id" id="variant_size_id" class="form-control select2" required>
                                    <option value=""></option>
                                    @foreach ($variants as $variant)
                                        <option value="{{ $variant->id }}">
                                            {{ $variant->product_name }} - {{ $variant->variant_name }} -
                                            {{ $variant->size->name ?? '-' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('variant_size_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="type" class="form-label">Tipe Stok</label>
                                <select name="type" id="type" class="form-select" required>
                                    <option value="" disabled selected>-- Pilih Tipe --</option>
                                    @foreach ($inTypes as $key => $type)
                                        <option value="{{ $key }}">{{ $type['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="quantity" class="form-label">Jumlah Masuk</label>
                                <div class="input-group">
                                    <input type="number" name="quantity" class="form-control" required min="1">
                                    <span class="input-group-text">pcs</span>
                                </div>
                                @error('quantity')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>


                            <div class="mb-3">
                                <label for="note" class="form-label">Catatan</label>
                                <textarea name="note" class="form-control" rows="5"></textarea>
                                @error('note')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="d-flex">
                        <button type="submit" class="btn btn-primary ms-auto"><svg xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                class="icon icon-tabler icons-tabler-outline icon-tabler-checks">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M7 12l5 5l10 -10" />
                                <path d="M2 12l5 5m5 -5l5 -5" />
                            </svg>Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <h4>Riwayat Stok Masuk</h4>
        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 20%;">Produk</th>
                            <th style="width: 20%;">Tipe</th>
                            <th style="width: 20%;">Jumlah</th>
                            {{-- <th>Catatan</th> --}}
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
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-down">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M12 5l0 14" />
                                            <path d="M18 13l-6 6" />
                                            <path d="M6 13l6 6" />
                                        </svg>{{ $label }}
                                    </span>
                                </td>

                                <td class="text-center">{{ $item->quantity }}</td>
                                {{-- <td>{{ $item->note }}</td> --}}
                                <td>
                                    {{ optional($item->movement_at ?? $item->created_at)->translatedFormat('l, j F Y - H.i') }}
                                    WIB
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada data stok masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $stockMovements->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#variant_size_id').select2({
                    placeholder: '-- Pilih Produk --',
                    allowClear: true,
                    width: '100%'
                });
            });
        </script>
    @endpush
@endsection
