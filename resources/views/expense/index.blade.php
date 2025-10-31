@extends('layouts.app')

@section('content')
    <div class="container-xl">
        <h2 class="mb-4">Daftar Pengeluaran</h2>
        <a href="{{ route('expense.create') }}" class="btn btn-primary mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="icon icon-tabler icons-tabler-outline icon-tabler-square-rounded-plus">
                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                <path d="M12 3c7.2 0 9 1.8 9 9s-1.8 9 -9 9s-9 -1.8 -9 -9s1.8 -9 9 -9z" />
                <path d="M15 12h-6" />
                <path d="M12 9v6" />
            </svg>
            Tambah Pengeluaran
        </a>
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Filter</h5>

                <form method="GET" action="{{ route('expense.index') }}" class="row g-3 align-items-end">
                    {{-- Kolom Cari --}}
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="search" class="form-label">Cari Pengeluaran</label>
                        <input type="text" name="search" id="search" value="{{ $search ?? '' }}"
                            placeholder="Deskripsi atau nominal..." class="form-control" />
                    </div>

                    {{-- Kolom Rentang Waktu --}}
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="date_range" class="form-label">Rentang Waktu</label>
                        <input type="text" name="date_range" id="date_range"
                            value="{{ $startDate && $endDate ? Carbon\Carbon::parse($startDate)->format('Y-m-d') . ' - ' . Carbon\Carbon::parse($endDate)->format('Y-m-d') : '' }}"
                            class="form-control daterange w-100" placeholder="Pilih rentang waktu" />
                    </div>

                    {{-- Kolom Status --}}
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                            </option>
                        </select>
                    </div>

                    {{-- Kolom Kategori --}}
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select name="category_id" id="category_id" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Baris untuk Tombol --}}
                    <div class="col-12 d-flex justify-content-end gap-2">
                        <a href="{{ route('expense.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icon-tabler-arrow-back-up">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M9 14l-4 -4l4 -4" />
                                <path d="M5 10h11a4 4 0 1 1 0 8h-1" />
                            </svg>
                            Reset
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icon-tabler-search me-1">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                <path d="M21 21l-6 -6" />
                            </svg>
                            Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>


        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($expenses as $expense)
                            <tr>
                                <td>
                                    {{ $expense->formatted_expense_date ? $expense->formatted_expense_date : $expense->formatted_paid_at }}
                                </td>

                                <td>{{ $expense->category->name ?? '-' }}
                                </td>
                                <td>{{ $expense->description }}</td>
                                <td>Rp{{ number_format($expense->amount, 0, ',', '.') }}
                                    @if ($expense->formatted_due_date && !$expense->paid_at)
                                        <small class="text-danger d-block mt-2">Tempo:
                                            {{ $expense->formatted_due_date }}</small>
                                    @endif
                                    @if ($expense->formatted_paid_at)
                                        <small class="text-success d-block mt-2">Terbayar:
                                            {{ $expense->formatted_paid_at }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span
                                        class="badge badge-outline {{ $expense->status == 'lunas' ? 'text-green' : 'text-yellow' }}">
                                        {{ ucfirst($expense->status) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if ($expense->status === 'pending')
                                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#payModal{{ $expense->id }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-credit-card-pay">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path
                                                    d="M12 19h-6a3 3 0 0 1 -3 -3v-8a3 3 0 0 1 3 -3h12a3 3 0 0 1 3 3v4.5" />
                                                <path d="M3 10h18" />
                                                <path d="M16 19h6" />
                                                <path d="M19 16l3 3l-3 3" />
                                                <path d="M7.005 15h.005" />
                                                <path d="M11 15h2" />
                                            </svg> Bayar
                                        </button>
                                    @endif
                                    <a href="{{ route('expense.edit', $expense->id) }}"
                                        class="btn btn-warning btn-sm"><svg xmlns="http://www.w3.org/2000/svg"
                                            width="20" height="20" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round"
                                            class="icon icon-tabler icons-tabler-outline icon-tabler-pencil">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                            <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                                            <path d="M13.5 6.5l4 4" />
                                        </svg> Edit</a>
                                    <form action="{{ route('expense.destroy', $expense->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirmDelete(this)">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm"><svg xmlns="http://www.w3.org/2000/svg"
                                                width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-trash">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M4 7l16 0" />
                                                <path d="M10 11l0 6" />
                                                <path d="M14 11l0 6" />
                                                <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
                                                <path d="M9 7v-3a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v3" />
                                            </svg> Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @if ($expense->status === 'pending')
                                <div class="modal fade" id="payModal{{ $expense->id }}" tabindex="-1"
                                    aria-labelledby="payModalLabel{{ $expense->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('expense.pay', $expense->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="payModalLabel{{ $expense->id }}">
                                                        Pembayaran Tagihan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Tutup"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>Jumlah:</strong>
                                                        Rp{{ number_format($expense->amount, 0, ',', '.') }}</p>
                                                    <p><strong>Jatuh Tempo:</strong>
                                                        {{ $expense->formatted_due_date ?? '-' }}</p>
                                                    <div class="mb-3">
                                                        <label for="paid_at{{ $expense->id }}"
                                                            class="form-label">Tanggal Dibayar</label>
                                                        <input type="date" class="form-control" name="paid_at"
                                                            id="paid_at{{ $expense->id }}" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">Simpan
                                                        Pembayaran</button>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Batal</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif

                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada pengeluaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">
                    {{ $expenses->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>


    </div>
@endsection
