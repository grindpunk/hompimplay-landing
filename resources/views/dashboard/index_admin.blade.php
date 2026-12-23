@extends('dashboard.layouts_dashboard.default_dashboard')

@section('title')
    Dashboard Admin
@endsection

@section('styles')
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css" />
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css" />
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css" />
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/flatpickr/flatpickr.css" />
    <!-- Row Group CSS -->
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/datatables-rowgroup-bs5/rowgroup.bootstrap5.css" />
    <!-- Form Validation -->
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/@form-validation/form-validation.css" />

    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/css/pages/page-misc.css" />

    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/sweetalert2/sweetalert2.css" />
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/notyf/notyf.css" />
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/animate-css/animate.css" />

    <style type="text/css">
        .dt-layout-row{
            padding: 0px 10px;
        }
    </style>
@endsection

@section('content')
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">

        <!-- ══════════════════════════════════════════════════════════
             ADMIN DASHBOARD: Global Statistics + All Affiliators
        ════════════════════════════════════════════════════════════ -->

        <!-- Page heading -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="mb-1">Admin Dashboard</h4>
                <p class="text-muted mb-0">Overview semua affiliator &amp; performa platform</p>
            </div>
            <span class="badge bg-label-danger fs-6 px-3 py-2">
                <i class="ti tabler-shield-lock me-1"></i> Admin
            </span>
        </div>

        <!-- ── Global KPI Cards ─────────────────────────────────── -->
        <div class="row g-4 mb-4">
            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="badge rounded bg-label-primary p-2 me-3">
                                <i class="icon-base ti tabler-chart-pie-2 icon-lg"></i>
                            </div>
                            <small class="text-muted">Total Revenue</small>
                        </div>
                        <h3 class="mb-0 text-primary">{{ formatRupiahSingkat($total_rev) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="badge rounded bg-label-info p-2 me-3">
                                <i class="icon-base ti tabler-users icon-lg"></i>
                            </div>
                            <small class="text-muted">Total Customers</small>
                        </div>
                        <h3 class="mb-0 text-info">{{ number_format($total_cust) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="badge rounded bg-label-warning p-2 me-3">
                                <i class="icon-base ti tabler-currency-dollar icon-lg"></i>
                            </div>
                            <small class="text-muted">Total Komisi (Unclaimed)</small>
                        </div>
                        <h3 class="mb-0 text-warning">{{ formatRupiahSingkat($total_uncoms) }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="badge rounded bg-label-success p-2 me-3">
                                <i class="icon-base ti tabler-checks icon-lg"></i>
                            </div>
                            <small class="text-muted">Komisi Dicairkan</small>
                        </div>
                        <h3 class="mb-0 text-success">{{ formatRupiahSingkat($total_coms_done) }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── Charts row ───────────────────────────────────────── -->
        <div class="row g-4 mb-4">
            <div class="col-xl-4 col-md-6">
                <div class="card h-100">
                    <div class="card-header pb-0">
                        <h5 class="card-title mb-1">Trend Komisi</h5>
                        <p class="card-subtitle">Bulan lalu vs Bulan ini</p>
                    </div>
                    <div class="card-body">
                        <div id="profitLastMonth"></div>
                        <div class="d-flex justify-content-between align-items-center mt-3 gap-3">
                            <div>
                                <small class="text-muted d-block">Selisih</small>
                                <h4 class="mb-0 {{ $selisih_komisi >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ formatRupiahSingkat($selisih_komisi) }}
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="card h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div class="d-flex flex-column">
                            <div class="card-title mb-auto">
                                <h5 class="mb-0 text-nowrap">Customer</h5>
                                <p class="mb-0">Monthly Report</p>
                            </div>
                            <div class="chart-statistics mt-3">
                                <h3 class="card-title mb-0">{{ number_format($leads_bulan_ini) }}</h3>
                                <p class="{{ $persentase_leads >= 0 ? 'text-success' : 'text-danger' }} text-nowrap mb-0">
                                    <i class="icon-base ti {{ $persentase_leads >= 0 ? 'tabler-chevron-up' : 'tabler-chevron-down' }} me-1"></i>
                                    {{ number_format(abs($persentase_leads), 1) }}%
                                </p>
                            </div>
                        </div>
                        <div id="generatedLeadsChart"></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Ringkasan Komisi</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Total Komisi</span>
                            <strong>{{ formatRupiahSingkat($total_coms) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Belum Dicairkan</span>
                            <strong class="text-warning">{{ formatRupiahSingkat($total_uncoms) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Sudah Dicairkan</span>
                            <strong class="text-success">{{ formatRupiahSingkat($total_coms_done) }}</strong>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Affiliator</span>
                            <strong>{{ count($all_affiliators) }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── All UserAffiliator ───────────────────────────────── -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="ti tabler-users me-2"></i>Daftar Semua Affiliator
                </h5>
                <span class="badge bg-label-primary">{{ count($all_affiliators) }} affiliator</span>
            </div>
            <div class="table-responsive">
                <table id="tableAffiliators" class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Foto</th>
                            <th>Nama Affiliator</th>
                            <th>Kode / Username</th>
                            <th>No HP</th>
                            <th>Bank</th>
                            <th>No Rekening</th>
                            <th>Status</th>
                            <th>Bergabung</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($all_affiliators as $i => $af)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    <img src="{{ !empty($af->img_affiliator)
                                            ? asset('storage/' . $af->img_affiliator)
                                            : asset('dashboard/assets/img/avatars/1.png') }}"
                                         width="36" height="36"
                                         class="rounded-circle" alt="{{ $af->nama_affiliator }}">
                                </td>
                                <td>
                                    <strong>{{ $af->nama_affiliator }}</strong>
                                    <div><small class="text-muted">{{ $af->email }}</small></div>
                                </td>
                                <td><span class="badge bg-label-danger">{{ $af->kode_affiliator }}</span></td>
                                <td>{{ $af->no_hp ?? '-' }}</td>
                                <td>{{ $af->nama_bank ?? '-' }}</td>
                                <td>{{ $af->no_rekening ?? '-' }}</td>
                                <td>
                                    @if($af->status == 1)
                                        <span class="badge bg-label-success">Aktif</span>
                                    @elseif($af->status == 0)
                                        <span class="badge bg-label-warning">Pending</span>
                                    @else
                                        <span class="badge bg-label-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($af->created_at)->format('j M Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted py-4">Belum ada affiliator terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ── All DataAffiliate ────────────────────────────────── -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="ti tabler-report-analytics me-2"></i>Semua Data Affiliate (Transaksi)
                </h5>
                <span class="badge bg-label-info">{{ count($all_data_affiliate) }} transaksi</span>
            </div>
            <div class="table-responsive text-nowrap">
                <table id="tableAllData" class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Affiliator</th>
                            <th>Kode</th>
                            <th>Nama Customer</th>
                            <th>Jml Customer</th>
                            <th>Revenue</th>
                            <th>Komisi</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($all_data_affiliate as $i => $da)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $da->nama_affiliator }}</td>
                                <td><span class="badge bg-label-danger">{{ $da->kode_affiliator }}</span></td>
                                <td>{{ $da->nama_customer }}</td>
                                <td>{{ number_format($da->jumlah_customer) }}</td>
                                <td>Rp {{ number_format($da->jumlah_revenue, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($da->jumlah_komisi, 0, ',', '.') }}</td>
                                <td>{{ \Carbon\Carbon::parse($da->created_at)->format('j M Y') }}</td>
                                <td>
                                    @if($da->status == 1)
                                        <span class="badge bg-label-warning">Unclaimed</span>
                                    @elseif($da->status == 0)
                                        <span class="badge bg-label-success">Claimed</span>
                                    @else
                                        <span class="badge bg-label-secondary">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ── Per-Affiliator Revenue & Commission Leaderboard ──── -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ti tabler-trophy me-2"></i>Leaderboard Revenue &amp; Komisi per Affiliator
                </h5>
            </div>
            <div class="table-responsive text-nowrap">
                <table id="tableLeaderboard" class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Affiliator</th>
                            <th>Kode</th>
                            <th>Total Customer</th>
                            <th>Total Revenue</th>
                            <th>Total Komisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($affiliator_summary as $i => $af)
                            <tr>
                                <td>
                                    @if($i === 0)
                                        <span class="badge bg-warning text-dark">🥇 1</span>
                                    @elseif($i === 1)
                                        <span class="badge bg-secondary">🥈 2</span>
                                    @elseif($i === 2)
                                        <span class="badge bg-label-warning">🥉 3</span>
                                    @else
                                        {{ $i + 1 }}
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ !empty($af->img_affiliator)
                                                ? asset('storage/' . $af->img_affiliator)
                                                : asset('dashboard/assets/img/avatars/1.png') }}"
                                             width="30" height="30"
                                             class="rounded-circle me-2" alt="">
                                        {{ $af->nama_affiliator }}
                                    </div>
                                </td>
                                <td><span class="badge bg-label-danger">{{ $af->kode_affiliator }}</span></td>
                                <td>{{ number_format($af->sum_customer) }}</td>
                                <td><strong>{{ formatRupiahSingkat($af->sum_revenue) }}</strong></td>
                                <td><strong class="text-warning">{{ formatRupiahSingkat($af->sum_komisi) }}</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <!-- / Content -->

    <!-- Modal Affiliator -->
    <div class="modal fade" id="modalAffiliator" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form id="formAffiliator" action="{{ url('store-member') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <div>
                            <h5 class="modal-title mb-1"> Daftar Affiliator</h5>
                            <small>Lengkapi data diri kamu untuk menjadi affiliator kami.</small>
                        </div>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        {{-- Nama Lengkap --}}
                        <div class="col mb-4">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap <small class="icon-base ti tabler-info-circle" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-custom-class="tooltip-secondary" title="Nama lengkap harus sesuai dengan nama pada rekening bank"></small> <span class="text-danger">*</span></label>
                            <input type="text" id="nama_lengkap" name="nama_affiliator" class="form-control" placeholder="Masukan Nama Lengkap" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- Username --}}
                        <div class="col mb-4">
                            <label for="username" class="form-label">Username <small class="icon-base ti tabler-info-circle" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-custom-class="tooltip-secondary" title="Username akan digunakan juga sebagai kode affiliator"></small> <span class="text-danger">*</span></label>
                            <input type="text" id="username" name="username" class="form-control" placeholder="Masukan Username" autocomplete="off" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- No HP --}}
                        <div class="col mb-4">
                            <label for="no_hp" class="form-label">No Handphone</label>
                            <input type="text" id="no_hp" name="no_hp" class="form-control prefix-mask" placeholder="Masukan No Handphone" autocomplete="off" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        <hr>

                        {{-- Bank --}}
                        <div class="col mb-4">
                            <label for="nama_bank" class="form-label">Nama Bank</label>
                            <input type="text" id="nama_bank" name="nama_bank" class="form-control" placeholder="Masukan Nama Bank" required>
                            <div class="invalid-feedback"></div>
                        </div>

                        {{-- No Rekening --}}
                        <div class="col mb-4">
                            <label for="no_rekening" class="form-label">No Rekening</label>
                            <input type="text" id="no_rekening" name="no_rekening" class="form-control" placeholder="Masukan No Rekening" required>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" id="btnSubmitAffiliator" class="btn btn-primary" disabled>Daftar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($user_affiliator != null)
        <div class="modal fade" id="modalClaim" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="formClaim" action="{{ url('claim-commission') }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <div>
                                <h5 class="modal-title mb-1">Pengajuan Klaim Komisi</h5>
                                <small>Data pada rekening penarikan harus sesuai dengan data yang terdaftar</small>
                            </div>

                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="col mb-4">
                                <label for="jumlah_komisi" class="form-label">Jumlah Komisi</label>
                                <input type="text" id="jumlah_komisi" class="form-control" value="Rp {{ number_format($total_uncoms, 0, ',', '.') }}" readonly disabled>
                                <input type="hidden" name="jumlah_komisi" value="{{ $total_uncoms }}">
                                <div class="invalid-feedback"></div>
                            </div>

                            {{-- Bank --}}
                            <div class="col mb-4">
                                <label for="nama_bank" class="form-label">Nama Bank</label>
                                <input type="text" id="nama_bank" name="nama_bank" class="form-control" placeholder="Masukan Nama Bank" value="{{ $user_affiliator->nama_bank }}" required>
                                <div class="invalid-feedback"></div>
                            </div>

                            {{-- No Rekening --}}
                            <div class="col mb-4">
                                <label for="no_rekening" class="form-label">No Rekening</label>
                                <input type="text" id="no_rekening" name="no_rekening" class="form-control" placeholder="Masukan No Rekening" value="{{ $user_affiliator->no_rekening }}" required>
                                <div class="invalid-feedback"></div>
                            </div>
                            
                            {{-- Nama Rekening --}}
                            <div class="col mb-4">
                                <label for="nama_rekening" class="form-label">Nama Lengkap <small class="icon-base ti tabler-info-circle" data-bs-toggle="tooltip" data-bs-placement="right" data-bs-custom-class="tooltip-secondary" title="Nama Lengkap harus sesuai dengan nama pada rekening bank"></small> <span class="text-danger">*</span></label>
                                <input type="text" id="nama_rekening" name="nama_rekening" class="form-control" placeholder="Masukan Nama Lengkap" value="{{ $user_affiliator->nama_rekening }}" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Keluar</button>
                            @if($total_uncoms < 100000)
                                <button type="button" class="btn btn-primary" disabled>Ajukan Klaim</button>
                            @else
                                <button type="submit" id="btnSubmitClaim" class="btn btn-primary">Ajukan Klaim</button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
    <script src="{{url('dashboard')}}/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/sweetalert2/sweetalert2.js"></script>

    <script>
        $(document).ready(function () {
            const dtOptions = {
                pageLength: 10,
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
                searching: true,
                paging: true,
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_',
                    info: '_START_–_END_ dari _TOTAL_ data',
                    paginate: { previous: '‹', next: '›' }
                }
            };

            $('#tableAffiliators').DataTable(dtOptions);
            $('#tableAllData').DataTable(dtOptions);
            $('#tableLeaderboard').DataTable({ ...dtOptions, paging: false, info: false });
        });
    </script>

    <script type="text/javascript">
        /**
         * Admin Dashboard Charts
         */
        'use strict';

        document.addEventListener('DOMContentLoaded', function (e) {
            const cardColor   = config.colors.cardColor;
            const borderColor = config.colors.borderColor;
            const headingColor = config.colors.headingColor;
            const fontFamily  = config.fontFamily;

            const chartColors = {
                donut: {
                    series1: '#24B364',
                    series2: '#53D28C',
                    series3: '#7EDDA9',
                    series4: '#A9E9C5'
                }
            };

            // Trend Komisi Line Chart
            const profitLastMonthEl = document.querySelector('#profitLastMonth');
            if (profitLastMonthEl) {
                const profitLastMonthConfig = {
                    chart: { height: 110, type: 'line', parentHeightOffset: 0, toolbar: { show: false } },
                    grid: {
                        borderColor: borderColor, strokeDashArray: 6,
                        xaxis: { lines: { show: true } }, yaxis: { lines: { show: false } },
                        padding: { top: -18, left: -4, right: 7, bottom: -10 }
                    },
                    colors: [config.colors.info],
                    stroke: { width: 2 },
                    series: [{ data: @json($komisi_perbulan) }],
                    xaxis: { labels: { show: false }, axisTicks: { show: false }, axisBorder: { show: false } },
                    yaxis: { labels: { show: false } },
                    tooltip: { enabled: false },
                    markers: {
                        size: 3.5, fillColor: config.colors.info,
                        strokeColors: 'transparent', strokeWidth: 3.2, offsetX: -1,
                        hover: { size: 5.5 }
                    }
                };
                new ApexCharts(profitLastMonthEl, profitLastMonthConfig).render();
            }

            // Customer Donut Chart
            const generatedLeadsChartEl = document.querySelector('#generatedLeadsChart');
            if (generatedLeadsChartEl) {
                const generatedLeadsChartConfig = {
                    chart: { height: 125, width: 120, parentHeightOffset: 0, type: 'donut' },
                    labels: ['Bulan Sebelumnya', 'Bulan Ini'],
                    series: [{{ $leads_bulan_sebelumnya }}, {{ $leads_bulan_ini }}],
                    colors: [chartColors.donut.series1, chartColors.donut.series2],
                    stroke: { width: 0 },
                    dataLabels: { enabled: false },
                    legend: { show: false },
                    tooltip: { theme: false },
                    grid: { padding: { top: 15, right: -20, left: -20 } },
                    states: { hover: { filter: { type: 'none' } } },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '70%',
                                labels: {
                                    show: true,
                                    value: {
                                        fontSize: '1.5rem', fontFamily: fontFamily,
                                        color: headingColor, fontWeight: 500, offsetY: -15,
                                        formatter: function (val) { return parseInt(val); }
                                    },
                                    name: { offsetY: 20, fontFamily: fontFamily },
                                    total: {
                                        show: true, showAlways: true,
                                        color: config.colors.success,
                                        fontSize: '.8125rem', label: 'Bulan Ini',
                                        fontFamily: fontFamily,
                                        formatter: function () { return '{{ number_format($leads_bulan_ini) }}'; }
                                    }
                                }
                            }
                        }
                    },
                    responsive: [
                        { breakpoint: 1025, options: { chart: { height: 172, width: 160 } } },
                        { breakpoint: 769,  options: { chart: { height: 178 } } },
                        { breakpoint: 426,  options: { chart: { height: 147 } } }
                    ]
                };
                new ApexCharts(generatedLeadsChartEl, generatedLeadsChartConfig).render();
            }
        });
    </script>

    @php
        function formatRupiahSingkat($nominal)
        {
            if ($nominal >= 1000000000) {
                return 'Rp ' . rtrim(rtrim(number_format($nominal / 1000000000, 1, ',', '.'), '0'), ',') . 'M';
            }

            if ($nominal >= 1000000) {
                return 'Rp ' . rtrim(rtrim(number_format($nominal / 1000000, 1, ',', '.'), '0'), ',') . 'jt';
            }

            if ($nominal >= 1000) {
                return 'Rp ' . rtrim(rtrim(number_format($nominal / 1000, 1, ',', '.'), '0'), ',') . 'rb';
            }

            return 'Rp ' . number_format($nominal, 0, ',', '.');
        }
    @endphp
@endsection
