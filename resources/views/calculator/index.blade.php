@extends('layouts.app')

@section('title', 'Calculator Sebaran Stock Produksi')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4">Calculator Sebaran Stok Produksi Hari Ini</h2>

        <div class="alert alert-info" role="alert">
            Total produksi hari ini <strong>{{ $totalProductionIn }} pcs</strong>
        </div>

        <div class="card mb-5 shadow-sm">
            <div class="card-body">
                <form method="GET" action="{{ route('calculator.index') }}">
                    <div class="row g-3 align-items-center">
                        <div class="col-md-6">
                            <label for="tiktok_percent" class="form-label fw-semibold">TikTok (%)</label>
                            <input type="number" step="1" min="0" max="100" name="tiktok_percent"
                                id="tiktok_percent" class="form-control" value="{{ old('tiktok_percent', $tiktokPercent) }}"
                                required placeholder="Masukkan persentase TikTok">
                        </div>
                        <div class="col-md-6">
                            <label for="shopee_percent" class="form-label fw-semibold">Shopee (%)</label>
                            <input type="number" step="1" min="0" max="100" name="shopee_percent"
                                id="shopee_percent" class="form-control" value="{{ old('shopee_percent', $shopeePercent) }}"
                                required placeholder="Masukkan persentase Shopee">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-calculator me-1"
                                width="20" height="20" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <rect x="7" y="4" width="10" height="16" rx="2" />
                                <line x1="11" y1="8" x2="13" y2="8" />
                                <line x1="11" y1="12" x2="13" y2="12" />
                                <line x1="11" y1="16" x2="13" y2="16" />
                            </svg>
                            Hitung Sebaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
        </form>

        @if ($totalProductionIn > 0)
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    Rincian Produksi Hari Ini (Produk - Variant)
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @foreach ($distribution as $key => $dist)
                            <li class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $key }}</strong><br>
                                        Total: {{ number_format($dist['total']) }} pcs
                                    </div>
                                    <div>
                                        <span class="me-3" style="color: #0d6efd; font-weight: 600;">
                                            TikTok: {{ number_format($dist['tiktok']) }} pcs ({{ $tiktokPercent }}%)
                                        </span>
                                        <span class="me-3" style="color: #fb8627; font-weight: 600;">
                                            Shopee: {{ number_format($dist['shopee']) }} pcs ({{ $shopeePercent }}%)
                                        </span>
                                        <span style="color: #6c757d; font-weight: 600;">
                                            Sisa: {{ number_format($dist['remaining']) }} pcs
                                        </span>

                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header">
                    Hasil Perhitungan Sebaran Total
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            TikTok
                            <span class="" style="color: #0d6efd">{{ number_format($tiktokStock) }} pcs
                                ({{ $tiktokPercent }}%)</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Shopee
                            <span class="" style="color: #fb8627">{{ number_format($shopeeStock) }} pcs
                                ({{ $shopeePercent }}%)</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <strong>Sisa Stock</strong>
                            <span class="">
                                {{ number_format($totalProductionIn - ($tiktokStock + $shopeeStock)) }} pcs
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        @else
            <div class="alert alert-warning" role="alert">
                Belum ada produksi masuk hari ini.
            </div>
        @endif
    </div>
@endsection
