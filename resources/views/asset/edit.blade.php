@extends('layouts.app')

@section('content')
    <div class="container-xl">
        <h2 class="mb-4">Edit Asset</h2>
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan saat menyimpan data:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('asset.update', $asset->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-8 mb-4">
                    <div class="card border">
                        <div class="card-body">
                            <h5 class="card-title">Informasi Umum</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Nama Asset</label>
                                    <input type="text" name="name" id="name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        value="{{ old('name', $asset->name) }}">
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="asset_code" class="form-label">Kode Asset</label>
                                    <input type="text" name="asset_code" id="asset_code"
                                        class="form-control @error('asset_code') is-invalid @enderror"
                                        value="{{ old('asset_code', $asset->asset_code) }}">
                                    @error('asset_code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Kode asset bisa disesuaikan jika diperlukan.</small>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="quantity" class="form-label">Quantity</label>
                                    <input type="number" name="quantity" id="quantity"
                                        class="form-control @error('quantity') is-invalid @enderror"
                                        value="{{ old('quantity', $asset->quantity) }}">
                                    @error('quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="unit" class="form-label">Satuan</label>
                                    <select name="unit" id="unit"
                                        class="form-select @error('unit') is-invalid @enderror" required>
                                        <option value="" disabled>-- Pilih Satuan --</option>
                                        @foreach ($units as $key => $label)
                                            <option value="{{ $key }}" @selected(old('unit', $asset->unit) == $key)>
                                                {{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('unit')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="description" class="form-label">Deskripsi</label>
                                    <textarea name="description" id="description" rows="3"
                                        class="form-control @error('description') is-invalid @enderror">{{ old('description', $asset->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card border">
                        <div class="card-body">
                            <h5 class="card-title">Informasi Pembelian</h5>
                            <div class="mb-3">
                                <label for="purchase_date" class="form-label">Tanggal Pembelian</label>
                                <input type="date" name="purchase_date" id="purchase_date"
                                    class="form-control @error('purchase_date') is-invalid @enderror"
                                    value="{{ old('purchase_date', $asset->purchase_date->format('Y-m-d')) }}">
                                @error('purchase_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="supplier" class="form-label">Supplier</label>
                                <input type="text" name="supplier" id="supplier"
                                    class="form-control @error('supplier') is-invalid @enderror"
                                    value="{{ old('supplier', $asset->supplier) }}">
                                @error('supplier')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="purchase_price" class="form-label">Harga Pembelian</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="purchase_price" id="purchase_price"
                                        class="form-control @error('purchase_price') is-invalid @enderror"
                                        value="{{ old('purchase_price', $asset->purchase_price) }}" min="0"
                                        step="0.01">
                                </div>
                                @error('purchase_price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="total_purchase_price" class="form-label">Total Harga Pembelian</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="total_purchase_price" id="total_purchase_price"
                                        class="form-control @error('total_purchase_price') is-invalid @enderror"
                                        value="{{ old('purchase_price', $asset->total_purchase_price) }}" min="0"
                                        step="0.01">
                                </div>
                                @error('total_purchase_price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Diisi manual atau akan dihitung otomatis dari Quantity × Harga
                                    Pembelian.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex">
                <a href="{{ route('asset.index') }}" class="btn btn-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"
                        class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-narrow-left">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M5 12l14 0" />
                        <path d="M5 12l4 4" />
                        <path d="M5 12l4 -4" />
                    </svg>Kembali
                </a>
                <button type="submit" class="btn btn-success ms-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-checks">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M7 12l5 5l10 -10" />
                        <path d="M2 12l5 5m5 -5l5 -5" />
                    </svg>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quantityInput = document.getElementById('quantity');
            const purchasePriceInput = document.getElementById('purchase_price');
            const totalPriceInput = document.getElementById('total_purchase_price');

            function updateTotalPrice() {
                const quantity = parseFloat(quantityInput.value);
                const price = parseFloat(purchasePriceInput.value);
                if (!isNaN(quantity) && !isNaN(price)) {
                    totalPriceInput.value = Math.round(quantity * price);
                }
            }

            function updateUnitPrice() {
                const quantity = parseFloat(quantityInput.value);
                const total = parseFloat(totalPriceInput.value);
                if (!isNaN(quantity) && !isNaN(total) && quantity !== 0) {
                    purchasePriceInput.value = Math.round(total / quantity);
                }
            }

            quantityInput.addEventListener('input', () => {
                if (purchasePriceInput.value) {
                    updateTotalPrice();
                } else if (totalPriceInput.value) {
                    updateUnitPrice();
                }
            });

            purchasePriceInput.addEventListener('input', updateTotalPrice);
            totalPriceInput.addEventListener('input', updateUnitPrice);
        });
    </script>

@endsection
