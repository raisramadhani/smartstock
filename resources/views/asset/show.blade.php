@extends('layouts.app')

@section('content')
    <div class="container-xl">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Detail Riwayat Aset</h2>
            <a href="{{ route('asset.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Informasi Aset</h3>
                {{-- Status Badge --}}
                @php
                    $status = $asset->status;
                    $badgeClass = match ($status) {
                        'siap_digunakan' => 'badge bg-blue text-blue-fg',
                        'habis' => 'badge bg-orange text-orange-fg',
                        'telah_digunakan' => 'badge bg-green text-green-fg',
                        'dikembalikan' => 'badge bg-red text-red-fg',
                        default => 'badge bg-dark text-dark-fg',
                    };

                    $statusLabel =
                        \App\Helpers\AssetHelper::statusOptions()[$status]['label'] ??
                        str_replace('_', ' ', Str::title($status));
                @endphp
                <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
            </div>
            <div class="card-body">
                {{-- Detail Utama --}}
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="mb-1">{{ $asset->name }}</h4>
                        <p class="text-muted card-subtitle mb-2">Kode: {{ $asset->asset_code }}</p>
                        <p class="mt-3">{{ $asset->description ?? 'Tidak ada deskripsi untuk aset ini.' }}</p>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="display-6 fw-bold">{{ $asset->quantity }}</div>
                        {{-- Mengambil nama unit dari AssetHelper --}}
                        <div class="text-muted">{{ \App\Helpers\AssetHelper::unitOptions()[$asset->unit] ?? $asset->unit }}
                            Tersedia</div>
                    </div>
                </div>

                <hr class="my-4">

                {{-- Detail Pembelian --}}
                <div class="row">
                    <div class="col-md-4 col-sm-6 mb-3">
                        <div class="d-flex align-items-center">
                            {{-- Icon (Tabler Icons) --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-building-store me-2"
                                width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M3 21l18 0" />
                                <path
                                    d="M3 7v1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1m0 1a3 3 0 0 0 6 0v-1h-18l2 -4h14l2 4" />
                                <path d="M5 21l0 -10.15" />
                                <path d="M19 21l0 -10.15" />
                                <path d="M9 21v-4a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v4" />
                            </svg>
                            <div>
                                <small class="text-muted">Supplier</small>
                                <div class="fw-medium">{{ $asset->supplier ?? 'N/A' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 mb-3">
                        <div class="d-flex align-items-center">
                            {{-- Icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-calendar-event me-2"
                                width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M4 5m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z" />
                                <path d="M16 3l0 4" />
                                <path d="M8 3l0 4" />
                                <path d="M4 11l16 0" />
                                <path d="M8 15h2v2h-2z" />
                            </svg>
                            <div>
                                <small class="text-muted">Tanggal Beli</small>
                                <div class="fw-medium">{{ \Carbon\Carbon::parse($asset->purchase_date)->format('d F Y') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 mb-3">
                        <div class="d-flex align-items-center">
                            {{-- Icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-tag me-2"
                                width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path
                                    d="M3.504 10.496l6.996 -6.996a2.475 2.475 0 0 1 3.5 0l6.5 6.5a2.475 2.475 0 0 1 0 3.5l-6.996 6.996a2.475 2.475 0 0 1 -3.5 0l-6.5 -6.5a2.475 2.475 0 0 1 0 -3.5" />
                                <path d="M7.5 7.5m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" />
                            </svg>
                            <div>
                                <small class="text-muted">Harga Satuan</small>
                                <div class="fw-medium">Rp{{ number_format($asset->purchase_price, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 mb-3">
                        <div class="d-flex align-items-center">
                            {{-- Icon --}}
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-receipt-2 me-2"
                                width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                fill="none" stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M5 21v-16a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v16l-3 -2l-2 2l-2 -2l-2 2l-2 -2l-3 2" />
                                <path d="M14 8h-2.5a1.5 1.5 0 0 0 0 3h1a1.5 1.5 0 0 1 0 3h-2.5" />
                                <path d="M12 14v1" />
                                <path d="M12 7v1" />
                            </svg>
                            <div>
                                <small class="text-muted">Total Harga Beli</small>
                                <div class="fw-medium">Rp{{ number_format($asset->total_purchase_price, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL RIWAYAT PERGERAKAN --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Riwayat Penggunaan Aset</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($asset->details as $movement)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ \Carbon\Carbon::parse($movement->movement_at)->format('d F Y') }}</td>
                                    <td class="text-center">

                                        @if ($movement->type == 'in')
                                            <span class="badge bg-success-lt">Masuk</span>
                                        @elseif ($movement->type == 'out')
                                            <span class="badge bg-danger-lt">Keluar</span>
                                        @else
                                            <span class="badge bg-secondary-lt">{{ ucfirst($movement->type) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $movement->quantity }} {{ $asset->unit }}</td>
                                    <td>{{ $movement->note ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada riwayat pergerakan untuk aset ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
