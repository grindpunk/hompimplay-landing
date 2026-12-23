@extends('dashboard.layouts_dashboard.default_dashboard')

@section('title')
    Dashboard Affiliate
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
    @if($account_type == 3 && $user_affiliator != null && $user_affiliator->status == 1)
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
            <!-- Dashboard -->
            <div class="row g-6">
                <!-- View sales -->
                <div class="col-xl-4">
                    <div class="card">
                        <div class="d-flex align-items-end row">
                            <div class="col-7">
                                <div class="card-body text-nowrap">
                                    <h5 class="card-title mb-0">{{ $user_affiliator->nama_affiliator }} 🎉</h5>
                                    <p class="mb-2">Total komisi yang diperoleh</p>
                                    <h4 class="text-primary mb-1">{{ formatRupiahSingkat($total_uncoms) }}</h4>
                                    <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalClaim">
                                        Klaim Komisi
                                    </button>
                                </div>
                            </div>
                            <div class="col-5 text-center text-sm-left">
                                <div class="card-body pb-0 px-0 px-md-4">
                                    <img
                                    class="img-fluid rounded mb-4"
                                    src="{{ !empty($user_affiliator->img_affiliator)
                                        ? asset('storage/' . $user_affiliator->img_affiliator)
                                        : asset('dashboard/assets/img/avatars/1.png') }}"
                                    height="120"
                                    width="120"
                                    alt="view sales" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- View sales -->

                <!-- Statistics -->
                <div class="col-xl-8 col-md-12">
                    <div class="card h-100">
                        <div class="card-header d-flex justify-content-between">
                            <h5 class="card-title mb-0">Statistik Pendapatan</h5>
                            {{-- <small class="text-body-secondary">Updated 1 month ago</small> --}}
                        </div>
                        <div class="card-body d-flex align-items-end">
                            <div class="w-100">
                                <div class="row gy-3">
                                    <div class="col-md-3 col-6">
                                        <div class="d-flex align-items-center">
                                            <div class="badge rounded bg-label-primary me-4 p-2">
                                                <i class="icon-base ti tabler-chart-pie-2 icon-lg"></i>
                                            </div>
                                            <div class="card-info">
                                                <h5 class="mb-0">{{ formatRupiahSingkat($total_rev) }}</h5>
                                                <small>Revenue</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="d-flex align-items-center">
                                            <div class="badge rounded bg-label-info me-4 p-2">
                                                <i class="icon-base ti tabler-users icon-lg"></i>
                                            </div>
                                            <div class="card-info">
                                                <h5 class="mb-0">{{ $total_cust }}</h5>
                                                <small>Customers</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="d-flex align-items-center">
                                            <div class="badge rounded bg-label-warning me-4 p-2">
                                                <i class="icon-base ti tabler-currency-dollar icon-lg"></i>
                                            </div>
                                            <div class="card-info">
                                                <h5 class="mb-0">{{ formatRupiahSingkat($total_coms) }}</h5>
                                                <small>Total Commisions</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="d-flex align-items-center">
                                            <div class="badge rounded bg-label-success me-4 p-2">
                                                <i class="icon-base ti tabler-currency-dollar icon-lg"></i>
                                            </div>
                                            <div class="card-info">
                                                <h5 class="mb-0">{{ formatRupiahSingkat($total_coms_done) }}</h5>
                                                <small>Redeemed</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--/ Statistics -->

                <div class="col-xxl-4 col-12">
                    <div class="row g-6">
                    <!-- Profit last month -->
                    <div class="col-xl-12 col-sm-12">
                        <div class="card h-100">
                            <div class="card-header pb-0">
                                <h5 class="card-title mb-1">Profit</h5>
                                <p class="card-subtitle">Last Month</p>
                            </div>
                            <div class="card-body">
                                <div id="profitLastMonth"></div>
                                <div class="d-flex justify-content-between align-items-center mt-3 gap-3">
                                    <h4 class="mb-0">{{ formatRupiahSingkat($selisih_komisi) }}</h4>
                                    <small class="text-success">+8.24%</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--/ Profit last month -->

                    <!-- Generated Leads -->
                    <div class="col-xl-12">
                        <div class="card h-100">
                            <div class="card-body d-flex justify-content-between">
                                <div class="d-flex flex-column">
                                    <div class="card-title mb-auto">
                                        <h5 class="mb-0 text-nowrap">Customer</h5>
                                        <p class="mb-0">Monthly Report</p>
                                    </div>
                                    <div class="chart-statistics">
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
                    <!--/ Generated Leads -->
                    </div>
                </div>

                <!-- Invoice table -->
                <div class="col-xxl-8">
                    <div class="card">
                        <h5 class="card-header" style="padding-bottom: 5px;">Daftar Performa</h5>

                        <div class="table-responsive text-nowrap">
                            <table id="tableBasic" class="table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Referral</th>
                                        <th>Nama Customer</th>
                                        <th>Revenue</th>
                                        <th>Komisi</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                        {{-- <th>Actions</th> --}}
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($data_affiliate as $key => $value)
                                        <tr>
                                            <td>{{ $key+1}}</td>
                                            <td>{{ $value->nama_affiliator }}</td>
                                            <td><span class="badge bg-label-danger me-1">{{ $value->kode_affiliator }}</span></td>
                                            <td>{{ $value->nama_customer }}</td>
                                            <td>Rp {{ number_format($value->jumlah_revenue, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format($value->jumlah_komisi, 0, ',', '.') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($value->created_at)->format('j F Y') }}</td>
                                            <td>
                                                @if($value->status == 1)
                                                    <span class="badge bg-label-warning me-1">Unclaimed</span>
                                                @else
                                                    <span class="badge bg-label-success me-1">Claimed</span>
                                                @endif
                                            </td>
                                            {{-- <td>
                                                <div class="dropdown">
                                                    <button
                                                        type="button"
                                                        class="btn p-0 dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown"
                                                    >
                                                        <i class="icon-base ti tabler-dots-vertical"></i>
                                                    </button>

                                                    <div class="dropdown-menu">
                                                        <a
                                                            class="dropdown-item"
                                                            href="javascript:void(0);"
                                                        >
                                                            <i class="icon-base ti tabler-address-book me-1"></i>
                                                            Detail
                                                        </a>
                                                    </div>
                                                </div>
                                            </td> --}}
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
                <!-- /Invoice table -->
            </div>
            <!--/ Dashboard -->
        </div>
        <!-- / Content -->
    @else
        <!--Under Maintenance -->
        <div class="container-xxl container-p-y text-center">
            <div class="misc-wrapper">
                <h4 class="mb-2 mx-2">Under Maintenance! 🚧</h4>
                <p class="mb-6 mx-2">Sorry for the inconvenience but we're performing some maintenance at the moment</p>
                <div class="row">
                    @if($user_affiliator != null)
                        @if($user_affiliator->status == 0)
                            <button type="button" class="btn btn-primary mb-3" id="typeInfo">
                                Become Affiliator
                            </button>
                        @else
                            <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalAffiliator">
                                Become Affiliator
                            </button>
                        @endif
                    @else
                        <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalAffiliator">
                            Become Affiliator
                        </button>
                    @endif
                    <form action="{{url('logout')}}" method="POST" style="padding: 0px;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger d-flex w-100">
                            Logout
                        </button>
                    </form>
                </div>
                <div class="mt-12">
                    <img
                        src="{{url('dashboard')}}/assets/img/illustrations/page-misc-under-maintenance.png"
                        alt="page-misc-under-maintenance"
                        width="550"
                        class="img-fluid" />
                </div>
            </div>
        </div>
        <div class="container-fluid misc-bg-wrapper misc-under-maintenance-bg-wrapper">
            <img
                src="{{url('dashboard')}}/assets/img/illustrations/bg-shape-image-light.png"
                height="355"
                alt="page-misc-under-maintenance"
                data-app-light-img="illustrations/bg-shape-image-light.png"
                data-app-dark-img="illustrations/bg-shape-image-dark.png" />
        </div>
        <!-- /Under Maintenance -->

    @endif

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
    <!-- Flat Picker -->
    <script src="{{url('dashboard')}}/assets/vendor/libs/moment/moment.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/flatpickr/flatpickr.js"></script>
    <!-- Form Validation -->
    <script src="{{url('dashboard')}}/assets/vendor/libs/@form-validation/popular.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/@form-validation/bootstrap5.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/@form-validation/auto-focus.js"></script>

    <!-- Vendors JS -->
    <script src="{{url('dashboard')}}/assets/vendor/libs/cleave-zen/cleave-zen.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/jquery-repeater/jquery-repeater.js"></script>

    <script src="{{url('dashboard')}}/assets/vendor/libs/sweetalert2/sweetalert2.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/notyf/notyf.js"></script>

    <script>
        document.getElementById('typeInfo').onclick = function() {
            Swal.fire({
                text: 'Data anda sedang dalam proses verifikasi. Silahkan tunggu konfirmasi dari admin.',
                icon: 'info',
                customClass: {
                    confirmButton: 'btn btn-primary waves-effect waves-light'
                },
                buttonsStyling: false
            });
        };
    </script>

    <script>
        $(document).ready(function () {
            let usernameTimer;
            let noHpTimer;
            let usernameValid = false;
            let noHpValid = false;

            // ==========================================
            // TOAST
            // ==========================================
            function showToast(type, title, message, redirect = false) {
                const toastElement = document.getElementById('appToast');

                $('#toastTitle').text(title || '');
                $('#toastMessage').text(message || '');

                // Reset warna toast
                $('#appToast')
                    .removeClass(
                        'text-bg-success text-bg-danger text-bg-warning text-bg-info'
                    );

                // Warna berdasarkan type
                if (type === 'success') {
                    $('#appToast').addClass('text-bg-success');
                } else if (type === 'error') {
                    $('#appToast').addClass('text-bg-danger');
                } else if (type === 'warning') {
                    $('#appToast').addClass('text-bg-warning');
                } else {
                    $('#appToast').addClass('text-bg-info');
                }

                const toast = bootstrap.Toast.getOrCreateInstance(toastElement, {
                    delay: 3000
                });

                toast.show();

                // Redirect setelah toast selesai
                if (redirect) {
                    setTimeout(function () {
                        window.location.href = "{{ url('/member') }}";
                    }, 3000);
                }
            }

            function updateSubmitButton() {
                if (usernameValid && noHpValid) {
                    $('#btnSubmitAffiliator')
                        .prop('disabled', false);
                } else {
                    $('#btnSubmitAffiliator')
                        .prop('disabled', true);
                }
            }

            function checkField(field, value, input) {
                value = value.trim();

                if (value === '') {
                    $(input)
                        .removeClass('is-valid is-invalid');

                    $(input)
                        .siblings('.invalid-feedback')
                        .text('');

                    if (field === 'username') {
                        usernameValid = false;
                    }

                    if (field === 'no_hp') {
                        noHpValid = false;
                    }

                    updateSubmitButton();
                    return;
                }

                $.ajax({
                    url: "{{ route('check.affiliator.field') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        field: field,
                        value: value
                    },

                    success: function (response) {
                        console.log(
                            'CHECK ' + field + ':',
                            response
                        );

                        if (response.status === false) {
                            $(input)
                                .removeClass('is-valid')
                                .addClass('is-invalid');

                            $(input)
                                .siblings('.invalid-feedback')
                                .text(response.message);

                            if (field === 'username') {
                                usernameValid = false;
                            }

                            if (field === 'no_hp') {
                                noHpValid = false;
                            }

                            updateSubmitButton();
                            return;
                        }

                        $(input)
                            .removeClass('is-invalid')
                            .addClass('is-valid');

                        $(input)
                            .siblings('.invalid-feedback')
                            .text(response.message);

                        if (field === 'username') {
                            usernameValid = true;
                        }

                        if (field === 'no_hp') {
                            noHpValid = true;
                        }

                        updateSubmitButton();
                    },

                    error: function (xhr) {
                        console.log('CHECK AJAX ERROR');
                        console.log('STATUS:', xhr.status);
                        console.log('RESPONSE:', xhr.responseText);

                        $(input)
                            .removeClass('is-valid')
                            .addClass('is-invalid');

                        $(input)
                            .siblings('.invalid-feedback')
                            .text(
                                'Gagal melakukan pengecekan.'
                            );
                        if (field === 'username') {
                            usernameValid = false;
                        }
                        if (field === 'no_hp') {
                            noHpValid = false;
                        }

                        updateSubmitButton();
                    }
                });
            }

            $('#username').on('input', function () {
                let input = this;
                let value = $(this).val();

                usernameValid = false;
                updateSubmitButton();

                clearTimeout(usernameTimer);
                usernameTimer = setTimeout(function () {
                    checkField(
                        'username',
                        value,
                        input
                    );
                }, 500);
            });

            $('#no_hp').on('input', function () {
                let input = this;
                let value = $(this).val();

                noHpValid = false;
                updateSubmitButton();

                clearTimeout(noHpTimer);
                noHpTimer = setTimeout(function () {
                    checkField(
                        'no_hp',
                        value,
                        input
                    );
                }, 500);
            });

            $('#formAffiliator').on('submit', function (e) {
                e.preventDefault();

                if (!usernameValid || !noHpValid) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Data belum valid',
                        text: 'Pastikan username dan nomor handphone tersedia.',
                        confirmButtonText: 'OK'
                    });

                    return;
                }

                let form = this;
                let btn = $('#btnSubmitAffiliator');
                let originalText = btn.html();
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

                $.ajax({
                    url: $(form).attr('action'),
                    type: 'POST',
                    data: $(form).serialize(),
                    success: function (response) {
                        console.log(
                            'SUBMIT SUCCESS:',
                            response
                        );

                        if (response.status) {
                            const modalElement =
                                document.getElementById(
                                    'modalAffiliator'
                                );
                            const modalInstance =
                                bootstrap.Modal.getInstance(
                                    modalElement
                                );
                            const showSuccess = function () {
                                showToast(
                                    'success',
                                    response.title || 'Berhasil!',
                                    response.message || 'Data anda sudah tersimpan, silahkan tunggu konfirmasi dari admin.',
                                    true
                                );
                            };

                            if (modalInstance) {
                                $('#modalAffiliator')
                                    .one('hidden.bs.modal',
                                        function () {
                                            showSuccess();
                                        }
                                    );
                                modalInstance.hide();
                            } else {
                                showSuccess();
                            }

                            return;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message || 'Data gagal disimpan.',
                            confirmButtonText: 'OK'
                        });

                        btn.prop('disabled', false)
                            .html(originalText);
                    },
                    error: function (xhr) {
                        console.log('SUBMIT ERROR:', xhr.status);
                        console.log('RESPONSE:', xhr.responseText);

                        if (xhr.status === 422) {
                            let response = xhr.responseJSON;
                            if (response && response.errors) {

                                if (
                                    response.errors.username
                                ) {
                                    usernameValid = false;

                                    $('#username')
                                        .removeClass('is-valid')
                                        .addClass('is-invalid');

                                    $('#username')
                                        .siblings('.invalid-feedback')
                                        .text(
                                            response.errors
                                                .username[0]
                                        );
                                }

                                if (
                                    response.errors.no_hp
                                ) {
                                    noHpValid = false;

                                    $('#no_hp')
                                        .removeClass('is-valid')
                                        .addClass('is-invalid');

                                    $('#no_hp')
                                        .siblings('.invalid-feedback')
                                        .text(
                                            response.errors
                                                .no_hp[0]
                                        );
                                }

                                if (
                                    response.errors.nama_affiliator
                                ) {
                                    $('#nama_lengkap')
                                        .removeClass('is-valid')
                                        .addClass('is-invalid');

                                    $('#nama_lengkap')
                                        .siblings('.invalid-feedback')
                                        .text(
                                            response.errors
                                                .nama_affiliator[0]
                                        );
                                }

                                if (
                                    response.errors.no_rekening
                                ) {
                                    $('#no_rekening')
                                        .removeClass('is-valid')
                                        .addClass('is-invalid');

                                    $('#no_rekening')
                                        .siblings('.invalid-feedback')
                                        .text(
                                            response.errors
                                                .no_rekening[0]
                                        );
                                }

                                if (
                                    response.errors.nama_bank
                                ) {
                                    $('#nama_bank')
                                        .removeClass('is-valid')
                                        .addClass('is-invalid');

                                    $('#nama_bank')
                                        .siblings('.invalid-feedback')
                                        .text(
                                            response.errors
                                                .nama_bank[0]
                                        );
                                }

                                updateSubmitButton();

                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Periksa kembali data',
                                    text: 'Ada data yang belum benar.',
                                    confirmButtonText: 'OK'
                                });
                            }
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                text: 'Data gagal disimpan. Silakan coba lagi.',
                                confirmButtonText: 'OK'
                            });
                        }

                        btn.prop('disabled', false)
                            .html(originalText);
                    }
                });
            });

            updateSubmitButton();

        });
    </script>

    <script>
        $(document).ready(function () {
            $('#formClaim').on('submit', function (e) {
                e.preventDefault();

                const form = $(this);
                const button = $('#btnSubmitClaim');
                const modal = $('#modalClaim');
                

                // Bersihkan error sebelumnya
                form.find('.is-invalid').removeClass('is-invalid');
                form.find('.invalid-feedback').text('');

                // Tutup modal terlebih dahulu
                modal.modal('hide');

                Swal.fire({
                    title: 'Ajukan Klaim Komisi?',
                    text: 'Pastikan data rekening Anda sudah benar.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Ajukan',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (!result.isConfirmed) {
                        return;
                    }
                    button.prop('disabled', true);
                    button.html(`
                        <span class="spinner-border spinner-border-sm me-1"></span>
                        Memproses...
                    `);
                    // console.log('Data:', form.serialize());
                    $.ajax({
                        url: form.attr('action'),
                        type: 'POST',
                        data: form.serialize(),

                        success: function (response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload();
                            });
                        },

                        error: function (xhr) {
                            if (xhr.status === 422) {
                                const errors = xhr.responseJSON.errors;
                                $.each(errors, function (field, messages) {
                                    const input = $(`[name="${field}"]`);
                                    input.addClass('is-invalid');
                                    input
                                        .siblings('.invalid-feedback')
                                        .text(messages[0]);
                                });
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Data Tidak Valid',
                                    text: 'Silakan periksa kembali data rekening Anda.'
                                });
                            } else {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Gagal!',
                                    text: xhr.responseJSON?.message ??
                                        'Terjadi kesalahan saat mengajukan klaim.'
                                });
                            }
                        },

                        complete: function () {
                            button.prop('disabled', false);
                            button.html('Ajukan Klaim');
                        }
                    });
                });
            });
        });
    </script>

    <script>
        $(document).ready(function () {
            $('#tableBasic').DataTable({
                pageLength: 10,

                lengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],

                searching: true,
                paging: true,

                language: {
                    search: 'Search:',
                    lengthMenu: 'Show _MENU_',
                    info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                    paginate: {
                        previous: 'Previous',
                        next: 'Next'
                    }
                }
            });
        });
    </script>

    <script>
        /**
        * Form Extras
        */

        'use strict';
        document.addEventListener('DOMContentLoaded', function (e) {
        const prefixMask = document.querySelector('.prefix-mask');

        // Cleave Zen Input Mask
        // --------------------------------------------------------------------

        // Prefix
        if (prefixMask) {
            const prefixOption = {
                prefix: '+62',
                blocks: [3, 3, 4, 6],
                delimiter: ' '
            };
            registerCursorTracker({
                input: prefixMask,
                delimiter: ' '
            });
            prefixMask.value = formatGeneral('', prefixOption);
            prefixMask.addEventListener('input', event => {
                prefixMask.value = formatGeneral(event.target.value, prefixOption);
            });
        }

        
        });
    </script>


    <script type="text/javascript">
        /**
         * Dashboard Affiliator
         */

        'use strict';

        document.addEventListener('DOMContentLoaded', function (e) {
            let cardColor, labelColor, headingColor, borderColor, legendColor, fontFamily;

            cardColor = config.colors.cardColor;
            labelColor = config.colors.textMuted;
            legendColor = config.colors.bodyColor;
            headingColor = config.colors.headingColor;
            borderColor = config.colors.borderColor;
            fontFamily = config.fontFamily;

            // Donut Chart Colors
            const chartColors = {
                donut: {
                series1: '#24B364',
                series2: '#53D28C',
                series3: '#7EDDA9',
                series4: '#A9E9C5'
                }
            };

            // Profit last month Line Chart
            // --------------------------------------------------------------------
            const profitLastMonthEl = document.querySelector('#profitLastMonth'),
                profitLastMonthConfig = {
                chart: {
                    height: 110,
                    type: 'line',
                    parentHeightOffset: 0,
                    toolbar: {
                    show: false
                    }
                },
                grid: {
                    borderColor: borderColor,
                    strokeDashArray: 6,
                    xaxis: {
                    lines: {
                        show: true,
                        colors: '#000'
                    }
                    },
                    yaxis: {
                    lines: {
                        show: false
                    }
                    },
                    padding: {
                    top: -18,
                    left: -4,
                    right: 7,
                    bottom: -10
                    }
                },
                colors: [config.colors.info],
                stroke: {
                    width: 2
                },
                series: [
                    {
                    data: @json($komisi_perbulan)
                    }
                ],
                tooltip: {
                    shared: false,
                    intersect: true,
                    x: {
                    show: false
                    }
                },
                xaxis: {
                    labels: {
                    show: false
                    },
                    axisTicks: {
                    show: false
                    },
                    axisBorder: {
                    show: false
                    }
                },
                yaxis: {
                    labels: {
                    show: false
                    }
                },
                tooltip: {
                    enabled: false
                },
                markers: {
                    size: 3.5,
                    fillColor: config.colors.info,
                    strokeColors: 'transparent',
                    strokeWidth: 3.2,
                    offsetX: -1,
                    discrete: [
                    {
                        seriesIndex: 0,
                        dataPointIndex: 5,
                        fillColor: cardColor,
                        strokeColor: config.colors.info,
                        size: 4.5,
                        shape: 'circle'
                    }
                    ],
                    hover: {
                    size: 5.5
                    }
                },
                responsive: [
                    {
                    breakpoint: 768,
                    options: {
                        chart: {
                        height: 110
                        }
                    }
                    }
                ]
                };
            if (typeof profitLastMonthEl !== undefined && profitLastMonthEl !== null) {
                const profitLastMonth = new ApexCharts(profitLastMonthEl, profitLastMonthConfig);
                profitLastMonth.render();
            }

            // Generated Leads Chart
            // --------------------------------------------------------------------
            const generatedLeadsChartEl = document.querySelector('#generatedLeadsChart'),
                generatedLeadsChartConfig = {
                chart: {
                    height: 125,
                    width: 120,
                    parentHeightOffset: 0,
                    type: 'donut'
                },
                labels: ['Bulan Sebelumnya', 'Bulan Ini'],
                series: [{{ $leads_bulan_sebelumnya }}, {{ $leads_bulan_ini }}],
                colors: [
                    chartColors.donut.series1,
                    chartColors.donut.series2,
                    chartColors.donut.series3,
                    chartColors.donut.series4
                ],
                stroke: {
                    width: 0
                },
                dataLabels: {
                    enabled: false,
                    formatter: function (val, opt) {
                    return parseInt(val) + '%';
                    }
                },
                legend: {
                    show: false
                },
                tooltip: {
                    theme: false
                },
                grid: {
                    padding: {
                    top: 15,
                    right: -20,
                    left: -20
                    }
                },
                states: {
                    hover: {
                    filter: {
                        type: 'none'
                    }
                    }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '70%',
                            labels: {
                                show: true,
                                value: {
                                    fontSize: '1.5rem',
                                    fontFamily: 'fontFamily',
                                    color: headingColor,
                                    fontWeight: 500,
                                    offsetY: -15,
                                    formatter: function (val) {
                                    return parseInt(val) + '%';
                                    }
                                },
                                name: {
                                    offsetY: 20,
                                    fontFamily: 'fontFamily'
                                },
                                total: {
                                    show: true,
                                    showAlways: true,
                                    color: config.colors.success,
                                    fontSize: '.8125rem',
                                    label: 'Bulan Ini',
                                    fontFamily: 'fontFamily',
                                    formatter: function (w) {
                                        return '{{ number_format($leads_bulan_ini) }}';
                                    }
                                }
                            }
                        }
                    }
                },
                responsive: [
                    {
                    breakpoint: 1025,
                    options: {
                        chart: {
                        height: 172,
                        width: 160
                        }
                    }
                    },
                    {
                    breakpoint: 769,
                    options: {
                        chart: {
                        height: 178
                        }
                    }
                    },
                    {
                    breakpoint: 426,
                    options: {
                        chart: {
                        height: 147
                        }
                    }
                    }
                ]
            };
            if (typeof generatedLeadsChartEl !== undefined && generatedLeadsChartEl !== null) {
                const generatedLeadsChart = new ApexCharts(generatedLeadsChartEl, generatedLeadsChartConfig);
                generatedLeadsChart.render();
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