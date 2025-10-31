@extends('layouts.app')

@section('content')
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="mb-1">Edit Massal: {{ $product->name }}</h2>
                <p class="text-muted">Perbarui HPP dan Harga Jual untuk semua varian dan ukuran.</p>
            </div>
            <a href="{{ session('daster_return_url', route('daster.index')) }}" class="btn btn-outline-secondary">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-left">
                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                    <path d="M5 12l14 0" />
                    <path d="M5 12l6 6" />
                    <path d="M5 12l6 -6" />
                </svg>
                Kembali
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Formulir Update Harga Massal</h3>
            </div>
            <form action="{{ route('daster.updateMassal', $product->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-6 col-lg-3">
                            <label for="variant_id" class="form-label">1. Pilih Motif (Varian)</label>
                            <select name="variant_id" id="variant_id" class="form-select">
                                <option value="all">Semua Motif</option>
                                @foreach ($variants as $variant)
                                    <option value="{{ $variant->id }}"
                                        {{ old('variant_id') == $variant->id ? 'selected' : '' }}>{{ $variant->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="form-hint">Pilih Motif</small>
                        </div>

                        <div class="col-md-6 col-lg-3">
                            <label for="size_id" class="form-label">2. Pilih Ukuran</label>
                            <select name="size_id" id="size_id" class="form-select">
                                <option value="all">Semua Ukuran</option>
                                @foreach ($sizes as $size)
                                    <option value="{{ $size->id }}"
                                        {{ old('size_id') == $size->id ? 'selected' : '' }}>{{ $size->name }}</option>
                                @endforeach
                            </select>
                            <small class="form-hint">Pilih Ukuran</small>
                        </div>

                        @if (auth()->check() && auth()->user()->role === 'owner')
                            <div class="col-md-6 col-lg-3">
                                <label for="production_cost" class="form-label">3. Atur HPP Baru</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="production_cost" class="form-control" placeholder="Isi HPP"
                                        value="{{ old('production_cost') }}">
                                </div>
                                <small class="form-hint">Kosongkan jika tidak ingin mengubah HPP.</small>
                            </div>
                        @endif

                        <div class="col-md-6 col-lg-3">
                            <label for="selling_price" class="form-label">
                                @if (auth()->check() && auth()->user()->role === 'owner')
                                    4.
                                @else
                                    3.
                                @endif Atur Harga Jual Baru
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="selling_price" class="form-control" placeholder="Isi Harga Jual"
                                    value="{{ old('selling_price') }}">
                            </div>
                            <small class="form-hint">Kosongkan jika tidak ingin mengubah harga jual.</small>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end">
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-wand">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M6 21l15 -15l-3 -3l-15 15l3 3" />
                            <path d="M15 6l3 3" />
                            <path d="M21 3l-4.5 4.5" />
                        </svg>
                        Terapkan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Harga Saat Ini</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Motif / Varian</th>
                            <th>Ukuran</th>
                            @if (auth()->check() && auth()->user()->role === 'owner')
                                <th class="text-end">HPP</th>
                            @endif
                            <th class="text-end">Harga Jual</th>
                            <th>SKU</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($product->productVariants as $pv)
                            @foreach ($pv->variantSizes as $vs)
                                <tr>
                                    <td><strong>{{ $pv->variant->name }}</strong></td>
                                    <td class="text-center">{{ $vs->size->name ?? '-' }}</td>
                                    @if (auth()->check() && auth()->user()->role === 'owner')
                                        <td class="text-end">Rp{{ number_format($vs->production_cost, 0, ',', '.') }}</td>
                                    @endif
                                    <td class="text-end">Rp{{ number_format($vs->selling_price, 0, ',', '.') }}</td>
                                    <td class="text-center">{{ $vs->sku ?? '-' }}</td>
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">Tidak ada varian atau ukuran yang bisa diedit
                                    untuk produk ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
