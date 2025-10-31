@extends('layouts.app')

@section('content')
    <div class="container-xl">
        <div class="row row-deck row-cards">
            <h2 class="">Selamat Datang, {{ Auth::user()->name }} sebagai {{ Auth::user()->role }}!</h2>
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">Filter Data</h5>
                    <form method="GET" class="row g-3 align-items-end">
                        <div class="col-12 col-md-8">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
                                <div>
                                    <label class="form-label">Periode</label>
                                    <h2>
                                        {{ $startDateFormatted }} - {{ $endDateFormatted }}
                                    </h2>
                                </div>

                                <div style="max-width: 100%; max-width: 300px;">
                                    <label for="date_range" class="form-label">Pilih Periode</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-calendar-event" viewBox="0 0 16 16">
                                                <path
                                                    d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h.5A1.5 1.5 0 0 1 15 2.5V14a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V2.5A1.5 1.5 0 0 1 2.5 1H3v-.5a.5.5 0 0 1 .5-.5ZM14 5H2v9a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1V5Zm-3 2.5a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-1 0v-1a.5.5 0 0 1 .5-.5Z" />
                                            </svg>
                                        </span>
                                        <input type="text" name="date_range" class="form-control daterange"
                                            id="date_range" placeholder="Contoh: 01/05/2025 - 13/05/2025"
                                            value="{{ request('date_range') }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4 d-flex gap-2 flex-column flex-md-row">
                            <a href="{{ route('owner.dashboard') }}" class="btn btn-outline-secondary" title="Reset Filter">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-arrow-back-up">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M9 14l-4 -4l4 -4" />
                                    <path d="M5 10h11a4 4 0 1 1 0 8h-1" />
                                </svg>
                            </a>

                            <button type="submit" class="btn btn-primary w-md-auto">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="icon icon-tabler icons-tabler-outline icon-tabler-filter">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M4 4h16v2.172a2 2 0 0 1 -.586 1.414l-4.414 4.414v7l-6 2v-8.5l-4.48 -4.928a2 2 0 0 1 -.52 -1.345v-2.227z" />
                                </svg> Filter
                            </button>
                        </div>

                    </form>
                </div>

            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Produk Terjual</div>
                            @php
                                $growth = $penjualanGrowth;
                                $growthClass = $growth > 0 ? 'text-green' : ($growth < 0 ? 'text-red' : 'text-yellow');
                                $growthSymbol = $growth > 0 ? '+' : '';
                                $growthIcon = $growth > 0 ? 'arrow-up' : ($growth < 0 ? 'arrow-down' : 'minus');
                            @endphp
                            <div class="ms-auto lh-1">
                                <span class="{{ $growthClass }} d-inline-flex align-items-center lh-1">
                                    {{ $growthSymbol }}{{ $growth }}%
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        @if ($growth > 0)
                                            <path d="M3 17l6 -6l4 4l8 -8" />
                                            <path d="M14 7l7 0l0 7" />
                                        @elseif ($growth < 0)
                                            <path d="M3 7l6 6l4 -4l8 8" />
                                            <path d="M14 17l7 0l0 -7" />
                                        @else
                                            <path d="M12 5v14" />
                                        @endif
                                    </svg>
                                </span>
                            </div>

                        </div>
                        <div class="h1 mb-0">{{ $totalPenjualan }}</div>
                        <small class="text-muted">Barang terjual</small>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Omzet</div>
                            @php
                                $growth = $omzetGrowth;
                                $growthClass = $growth > 0 ? 'text-green' : ($growth < 0 ? 'text-red' : 'text-yellow');
                                $growthSymbol = $growth > 0 ? '+' : '';
                                $growthIcon = $growth > 0 ? 'arrow-up' : ($growth < 0 ? 'arrow-down' : 'minus');
                            @endphp
                            <div class="ms-auto lh-1">
                                <span class="{{ $growthClass }} d-inline-flex align-items-center lh-1">
                                    {{ $growthSymbol }}{{ $growth }}%
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        @if ($growth > 0)
                                            <path d="M3 17l6 -6l4 4l8 -8" />
                                            <path d="M14 7l7 0l0 7" />
                                        @elseif ($growth < 0)
                                            <path d="M3 7l6 6l4 -4l8 8" />
                                            <path d="M14 17l7 0l0 -7" />
                                        @else
                                            <path d="M12 5v14" />
                                        @endif
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0">Rp{{ number_format($totalOmzet, 0, ',', '.') }}</div>
                        <small class="text-muted">Omzet</small>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Profit</div>
                            @php
                                $growth = $profitGrowth;
                                $growthClass = $growth > 0 ? 'text-green' : ($growth < 0 ? 'text-red' : 'text-yellow');
                                $growthSymbol = $growth > 0 ? '+' : '';
                                $growthIcon = $growth > 0 ? 'arrow-up' : ($growth < 0 ? 'arrow-down' : 'minus');
                            @endphp
                            <div class="ms-auto lh-1">
                                <span class="{{ $growthClass }} d-inline-flex align-items-center lh-1">
                                    {{ $growthSymbol }}{{ $growth }}%
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        @if ($growth > 0)
                                            <path d="M3 17l6 -6l4 4l8 -8" />
                                            <path d="M14 7l7 0l0 7" />
                                        @elseif ($growth < 0)
                                            <path d="M3 7l6 6l4 -4l8 8" />
                                            <path d="M14 17l7 0l0 -7" />
                                        @else
                                            <path d="M12 5v14" />
                                        @endif
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0">Rp{{ number_format($totalProfit, 0, ',', '.') }}</div>
                        <small class="text-muted">Profit</small>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">HPP</div>
                            @php
                                $growth = $productionCostGrowth;
                                $growthClass = $growth > 0 ? 'text-green' : ($growth < 0 ? 'text-red' : 'text-yellow');
                                $growthSymbol = $growth > 0 ? '+' : '';
                                $growthIcon = $growth > 0 ? 'arrow-up' : ($growth < 0 ? 'arrow-down' : 'minus');
                            @endphp
                            <div class="ms-auto lh-1">
                                <span class="{{ $growthClass }} d-inline-flex align-items-center lh-1">
                                    {{ $growthSymbol }}{{ $growth }}%
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        @if ($growth > 0)
                                            <path d="M3 17l6 -6l4 4l8 -8" />
                                            <path d="M14 7l7 0l0 7" />
                                        @elseif ($growth < 0)
                                            <path d="M3 7l6 6l4 -4l8 8" />
                                            <path d="M14 17l7 0l0 -7" />
                                        @else
                                            <path d="M12 5v14" />
                                        @endif
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0">Rp{{ number_format($totalProductionCost, 0, ',', '.') }}</div>
                        <small class="text-muted">Status: Lunas</small>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Biaya Non Produksi</div>
                            @php
                                $growth = $pengeluaranGrowth;
                                $growthClass = $growth > 0 ? 'text-green' : ($growth < 0 ? 'text-red' : 'text-yellow');
                                $growthSymbol = $growth > 0 ? '+' : '';
                                $growthIcon = $growth > 0 ? 'arrow-up' : ($growth < 0 ? 'arrow-down' : 'minus');
                            @endphp
                            <div class="ms-auto lh-1">
                                <span class="{{ $growthClass }} d-inline-flex align-items-center lh-1">
                                    {{ $growthSymbol }}{{ $growth }}%
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        @if ($growth > 0)
                                            <path d="M3 17l6 -6l4 4l8 -8" />
                                            <path d="M14 7l7 0l0 7" />
                                        @elseif ($growth < 0)
                                            <path d="M3 7l6 6l4 -4l8 8" />
                                            <path d="M14 17l7 0l0 -7" />
                                        @else
                                            <path d="M12 5v14" />
                                        @endif
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0">Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
                        <small class="text-muted">Status: Lunas</small>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Tagihan Terdekat</div>
                            @php
                                $growth = $tagihanGrowth;
                                $growthClass = $growth > 0 ? 'text-green' : ($growth < 0 ? 'text-red' : 'text-yellow');
                                $growthSymbol = $growth > 0 ? '+' : '';
                                $growthIcon = $growth > 0 ? 'arrow-up' : ($growth < 0 ? 'arrow-down' : 'minus');
                            @endphp
                            <div class="ms-auto lh-1">
                                <span class="{{ $growthClass }} d-inline-flex align-items-center lh-1">
                                    {{ $growthSymbol }}{{ $growth }}%
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        @if ($growth > 0)
                                            <path d="M3 17l6 -6l4 4l8 -8" />
                                            <path d="M14 7l7 0l0 7" />
                                        @elseif ($growth < 0)
                                            <path d="M3 7l6 6l4 -4l8 8" />
                                            <path d="M14 17l7 0l0 -7" />
                                        @else
                                            <path d="M12 5v14" />
                                        @endif
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0">Rp{{ number_format($totalTagihan, 0, ',', '.') }}</div>
                        <small class="text-muted">Status: Pending</small>
                    </div>
                </div>
            </div>
            {{-- <div class="col-sm-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Aset</div>
                            @php
                                $growth = $assetGrowth;
                                $growthClass = $growth > 0 ? 'text-green' : ($growth < 0 ? 'text-red' : 'text-yellow');
                                $growthSymbol = $growth > 0 ? '+' : '';
                                $growthIcon = $growth > 0 ? 'arrow-up' : ($growth < 0 ? 'arrow-down' : 'minus');
                            @endphp
                            <div class="ms-auto lh-1">
                                <span class="{{ $growthClass }} d-inline-flex align-items-center lh-1">
                                    {{ $growthSymbol }}{{ $growth }}%
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        @if ($growth > 0)
                                            <path d="M3 17l6 -6l4 4l8 -8" />
                                            <path d="M14 7l7 0l0 7" />
                                        @elseif ($growth < 0)
                                            <path d="M3 7l6 6l4 -4l8 8" />
                                            <path d="M14 17l7 0l0 -7" />
                                        @else
                                            <path d="M12 5v14" />
                                        @endif
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0">{{ $totalAsset }}</div>
                        <small class="text-muted">Jumlah aset siap digunakan</small>
                    </div>
                </div>
            </div> --}}

            <div class="col-sm-6 col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Nilai Aset</div>
                            @php
                                $growth = $amountAssetGrowth;
                                $growthClass = $growth > 0 ? 'text-green' : ($growth < 0 ? 'text-red' : 'text-yellow');
                                $growthSymbol = $growth > 0 ? '+' : '';
                                $growthIcon = $growth > 0 ? 'arrow-up' : ($growth < 0 ? 'arrow-down' : 'minus');
                            @endphp
                            <div class="ms-auto lh-1">
                                <span class="{{ $growthClass }} d-inline-flex align-items-center lh-1">
                                    {{ $growthSymbol }}{{ $growth }}%
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon ms-1" width="24"
                                        height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                        fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        @if ($growth > 0)
                                            <path d="M3 17l6 -6l4 4l8 -8" />
                                            <path d="M14 7l7 0l0 7" />
                                        @elseif ($growth < 0)
                                            <path d="M3 7l6 6l4 -4l8 8" />
                                            <path d="M14 17l7 0l0 -7" />
                                        @else
                                            <path d="M12 5v14" />
                                        @endif
                                    </svg>
                                </span>
                            </div>
                        </div>
                        <div class="h1 mb-0">Rp{{ number_format($amountAsset, 0, ',', '.') }}</div>
                        <small class="text-muted">Total nilai aset siap digunakan</small>
                    </div>
                </div>
            </div>

        </div>
        <div class="row mt-2">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">Produk Terjual</h3>
                        <div id="chart-penjualan" class="chart-lg"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">Omzet</h3>
                        <div id="chart-omzet" class="chart-lg"></div>
                    </div>
                </div>
            </div>

        </div>
        <div class="row mt-2">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">Total Omzet per Bulan</h3>
                        <div id="chart-omzet-bulanan" class="chart-lg"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">Total Omzet per Tahun</h3>
                        <div id="chart-omzet-tahunan" class="chart-lg"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        /**
         * Fungsi format Rupiah yang sudah dimodifikasi untuk menyingkat angka besar.
         * - Di bawah 1 juta: format standar (e.g., 950.000)
         * - Jutaan: disingkat "jt" (e.g., 7.2 jt)
         * - Miliaran: disingkat "M" (e.g., 1.5 M)
         * @param {number} value Angka yang akan diformat
         * @returns {string} String dalam format Rupiah yang disingkat
         */
        function formatRupiah(value) {
            // Handle null, undefined, atau non-numeric values
            if (value == null || isNaN(value)) {
                return 'Rp 0';
            }

            const val = Number(value);
            let prefix = 'Rp ';
            if (val < 0) {
                prefix = '-Rp ';
            }
            const absVal = Math.abs(val);

            // Abbreviate for billions (Miliar)
            if (absVal >= 1000000000) {
                // Bagi dengan 1 miliar, format 1 desimal, ubah ke Number() untuk hapus .0, lalu tambah ' M'
                return prefix + Number((absVal / 1000000000).toFixed(1)) + ' M';
            }
            // Abbreviate for millions (Juta)
            if (absVal >= 1000000) {
                // Bagi dengan 1 juta, format 1 desimal, ubah ke Number() untuk hapus .0, lalu tambah ' jt'
                return prefix + Number((absVal / 1000000).toFixed(1)) + ' jt';
            }

            // Untuk nilai di bawah 1 juta, gunakan format lokal Indonesia
            return prefix + absVal.toLocaleString('id-ID');
        }

        document.addEventListener("DOMContentLoaded", function() {
            // GRAFIK 1: Produk Terjual (Harian) - Tidak ada perubahan
            const penjualanChart = new ApexCharts(document.querySelector("#chart-penjualan"), {
                chart: {
                    type: "area",
                    height: 240,
                    toolbar: {
                        show: false
                    },
                    animations: {
                        enabled: false
                    },
                    fontFamily: 'inherit'
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                series: [{
                    name: "Produk Terjual",
                    data: {!! json_encode($penjualanValues) !!}
                }],
                xaxis: {
                    categories: {!! json_encode($penjualanLabels) !!},
                    labels: {
                        rotate: -45
                    },
                    title: {
                        text: 'Tanggal',
                        style: {
                            fontSize: '12px',
                            fontWeight: 600
                        }
                    }
                },
                yaxis: {
                    title: {
                        text: 'Jumlah Terjual (pcs)',
                        style: {
                            fontSize: '12px',
                            fontWeight: 600
                        }
                    }
                },
                colors: [tabler.getColor("blue")],
                grid: {
                    strokeDashArray: 4
                },
                tooltip: {
                    theme: "dark",
                    y: {
                        formatter: function(val) {
                            return val + " pcs";
                        }
                    }
                }
            });
            penjualanChart.render();

            // GRAFIK 2: Omzet (Harian) - yaxis dan tooltip diperbarui
            const omzetChart = new ApexCharts(document.querySelector("#chart-omzet"), {
                chart: {
                    type: "area",
                    height: 240,
                    toolbar: {
                        show: false
                    },
                    animations: {
                        enabled: false
                    },
                    fontFamily: 'inherit'
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                series: [{
                    name: "Omzet",
                    data: {!! json_encode($omzetValues) !!}
                }],
                xaxis: {
                    categories: {!! json_encode($omzetLabels) !!},
                    labels: {
                        rotate: -45
                    },
                    title: {
                        text: 'Tanggal',
                        style: {
                            fontSize: '12px',
                            fontWeight: 600
                        }
                    }
                },
                yaxis: {
                    labels: {
                        formatter: function(val) {
                            // Menggunakan format baru, hapus 'Rp ' agar lebih bersih di sumbu
                            return formatRupiah(val).replace('Rp ', '');
                        }
                    },
                    title: {
                        text: 'Total Omzet (Rp)',
                        style: {
                            fontSize: '12px',
                            fontWeight: 600
                        }
                    }
                },
                colors: [tabler.getColor("yellow")],
                grid: {
                    strokeDashArray: 4
                },
                tooltip: {
                    theme: "dark",
                    y: {
                        formatter: function(value) {
                            return formatRupiah(value);
                        }
                    }
                }
            });
            omzetChart.render();

            // GRAFIK 3: Omzet per Bulan - yaxis dan tooltip diperbarui
            const omzetBulananChart = new ApexCharts(document.querySelector("#chart-omzet-bulanan"), {
                chart: {
                    type: "area",
                    height: 240,
                    toolbar: {
                        show: false
                    },
                    animations: {
                        enabled: true
                    },
                    fontFamily: 'inherit'
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth',
                    width: 3
                },
                series: [{
                    name: "Total Omzet",
                    data: {!! json_encode($omzetBulananValues) !!}
                }],
                xaxis: {
                    categories: {!! json_encode($omzetBulananLabels) !!},
                    labels: {
                        rotate: -45
                    },
                    title: {
                        text: 'Bulan',
                        style: {
                            fontSize: '12px',
                            fontWeight: 600
                        }
                    }
                },
                yaxis: {
                    labels: {
                        formatter: function(val) {
                            return formatRupiah(val).replace('Rp ', '');
                        }
                    },
                    title: {
                        text: 'Total Omzet (Rp)',
                        style: {
                            fontSize: '12px',
                            fontWeight: 600
                        }
                    }
                },
                colors: [tabler.getColor("green")],
                grid: {
                    strokeDashArray: 4
                },
                tooltip: {
                    theme: "dark",
                    y: {
                        formatter: function(value) {
                            return formatRupiah(value);
                        }
                    }
                }
            });
            omzetBulananChart.render();

            // GRAFIK 4: Omzet per Tahun - yaxis dan tooltip diperbarui
            const omzetTahunanChart = new ApexCharts(document.querySelector("#chart-omzet-tahunan"), {
                chart: {
                    type: "bar",
                    height: 240,
                    toolbar: {
                        show: false
                    },
                    animations: {
                        enabled: true
                    },
                    fontFamily: 'inherit'
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        borderRadius: 4
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                series: [{
                    name: 'Total Omzet',
                    data: {!! json_encode($omzetTahunanValues) !!}
                }],
                xaxis: {
                    categories: {!! json_encode($omzetTahunanLabels) !!},
                    title: {
                        text: 'Tahun',
                        style: {
                            fontSize: '12px',
                            fontWeight: 600
                        }
                    }
                },
                yaxis: {
                    labels: {
                        formatter: function(val) {
                            return formatRupiah(val).replace('Rp ', '');
                        }
                    },
                    title: {
                        text: 'Total Omzet (Rp)',
                        style: {
                            fontSize: '12px',
                            fontWeight: 600
                        }
                    }
                },
                fill: {
                    opacity: 1
                },
                colors: [tabler.getColor("purple")],
                grid: {
                    strokeDashArray: 4
                },
                tooltip: {
                    theme: "dark",
                    y: {
                        formatter: function(value) {
                            return formatRupiah(value);
                        }
                    }
                }
            });
            omzetTahunanChart.render();
        });
    </script>
@endsection
