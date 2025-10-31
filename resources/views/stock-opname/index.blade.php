@extends('layouts.app')

@section('content')
    <div class="container-xl">
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($notFinished)
            <div class="modal modal-blur fade" data-bs-backdrop="static" data-bs-keyboard="false" id="notFinishedModal"
                tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
                    <div class="modal-content">
                        <div class="modal-status bg-info"></div>
                        <div class="modal-body text-center py-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-green icon-lg" width="24"
                                height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <circle cx="12" cy="12" r="9" />
                                <path d="M9 12l2 2l4 -4" />
                            </svg>
                            <h3>Masih Ada Stock Opname</h3>
                            <div class="text-secondary">
                                Kamu masih memiliki stock opname yang masih berjalan, silahkan lanjutkan terlebih dahulu.
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="w-100">
                                <div class="row">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="#" class="btn btn-link link-secondary btn-3" data-bs-dismiss="modal">
                                            Batalkan
                                        </a>
                                        <a href="{{ route('stockOpname.edit', [
                                            'id' => $notFinished->id,
                                        ]) }}"
                                            class="btn btn-primary btn-5 ms-auto">
                                            <!-- Download SVG icon from http://tabler.io/icons/icon/plus -->
                                            <svg class="icon icon-2" xmlns="http://www.w3.org/2000/svg" width="24"
                                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-forward-up">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M15 14l4 -4l-4 -4" />
                                                <path d="M19 10h-11a4 4 0 1 0 0 8h1" />
                                            </svg>
                                            Lanjutkan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="modal modal-blur fade" data-bs-backdrop="static" data-bs-keyboard="false" id="tambahModal"
            tabindex="-1" role="dialog" aria-hidden="true">
            <form action="" method="POST">
                @csrf
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Stock Opname baru</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Tanggal</label>
                                <input type="date" class="form-control" name="date" placeholder="Tanggal Stok Opname"
                                    value="{{ now()->format('Y-m-d') }}">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <a href="#" class="btn btn-link link-secondary btn-3" data-bs-dismiss="modal"> Cancel </a>
                            <button type="submit" class="btn btn-primary btn-5 ms-auto" data-bs-dismiss="modal">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-player-play">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M7 4v16l13 -8z" />
                                </svg>
                                </svg>Mulai Opname Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Riwayat Stock Opname</h3>
                <div class="card-actions">
                    <button class="btn btn-primary " type="button" class="btn btn-primary" data-bs-toggle="modal"
                        data-bs-target="#tambahModal">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="icon icon-tabler icons-tabler-outline icon-tabler-pencil-check">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                            <path d="M4 20h4l10.5 -10.5a2.828 2.828 0 1 0 -4 -4l-10.5 10.5v4" />
                            <path d="M13.5 6.5l4 4" />
                            <path d="M15 19l2 2l4 -4" />
                        </svg>
                        Mulai Opname
                    </button>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th style="width: 10px" class="text-center">No</th>
                            <th>Tanggal</th>
                            <th>Oleh</th>
                            <th>Status</th>
                            <th>Total Perubahan</th>
                            <th>&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stockOpnames as $row)
                            <tr>
                                <td style="width: 10px" class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $row->opname_date->translatedFormat('l, d F Y') }}</td>
                                <td>{{ $row->user->name }}</td>
                                <td class="text-center">
                                    @if ($row->finished_at)
                                        <span style="padding: 2px 6px; border-radius:3px; background: #2fb344;color: #fff;">Selesai</span>
                                    @else
                                        <span  style="padding: 2px 6px; border-radius:3px; background: #f76707; color: #fff">Belum Selesai</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $row->total_deviation }}</td>
                                <td class="text-center">
                                    @if (!$row->finished_at)
                                        <a href="{{ route('stockOpname.edit', [
                                            'id' => $row->id,
                                        ]) }}"
                                            class="btn btn-primary btn-sm">
                                            <svg class="icon icon-2" xmlns="http://www.w3.org/2000/svg" width="24"
                                                height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-edit">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M7 7h-1a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-1" />
                                                <path
                                                    d="M20.385 6.585a2.1 2.1 0 0 0 -2.97 -2.97l-8.415 8.385v3h3l8.385 -8.415z" />
                                                <path d="M16 5l3 3" />
                                            </svg>
                                            Lanjutkan
                                        </a>
                                    @else
                                        <a href="{{ route('stockOpname.show', [
                                            'id' => $row->id,
                                        ]) }}"
                                            class="btn btn-purple btn-sm">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                <path
                                                    d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                            </svg>
                                            Lihat
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada data stok opname saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">
                    {{ $stockOpnames->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const notFinishedEl = document.getElementById('notFinishedModal');
            if (notFinishedEl) {
                const notFinishedModal = new bootstrap.Modal(notFinishedEl)
                notFinishedModal.show();
            }
        })
    </script>
@endsection
