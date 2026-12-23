@extends('dashboard.layouts_dashboard.default_dashboard')

@section('title')
    User Settings
@endsection

@section('styles')
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/select2/select2.css" />
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/@form-validation/form-validation.css" />
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/animate-css/animate.css" />
    <link rel="stylesheet" href="{{url('dashboard')}}/assets/vendor/libs/sweetalert2/sweetalert2.css" />
@endsection

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-xl-12">
                <div class="nav-align-top">
                    <ul class="nav nav-pills mb-4" role="tablist">
                        <li class="nav-item">
                            <button
                                type="button"
                                class="nav-link active"
                                role="tab"
                                data-bs-toggle="tab"
                                data-bs-target="#navs-pills-top-profile"
                                aria-controls="navs-pills-top-profile"
                                aria-selected="true">
                                Profile
                            </button>
                        </li>
                        <li class="nav-item">
                            <button
                                type="button"
                                class="nav-link"
                                role="tab"
                                data-bs-toggle="tab"
                                data-bs-target="#navs-pills-top-password"
                                aria-controls="navs-pills-top-password"
                                aria-selected="false">
                                Password
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="navs-pills-top-profile" role="tabpanel">
                            <form action="{{ route('user.settings.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="card-body">
                                    <div class="d-flex align-items-start align-items-sm-center gap-6">
                                        <img
                                            src="{{ !empty($user_affiliator->img_affiliator)
                                                ? asset('storage/' . $user_affiliator->img_affiliator)
                                                : asset('dashboard/assets/img/avatars/1.png') }}"
                                            alt="user-avatar"
                                            class="d-block w-px-100 h-px-100 rounded"
                                            id="uploadedAvatar">
                                        <div class="button-wrapper">
                                            <label for="upload" class="btn btn-primary me-3 mb-4" tabindex="0">
                                                <span class="d-none d-sm-block">Upload new photo</span>
                                                <i class="icon-base ti tabler-upload d-block d-sm-none"></i>
                                                <input
                                                    type="file"
                                                    id="upload"
                                                    name="img_affiliator"
                                                    class="account-file-input"
                                                    hidden
                                                    accept="image/png, image/jpeg" />
                                            </label>
                                            <button type="button" class="btn btn-label-secondary account-image-reset mb-4">
                                                <i class="icon-base ti tabler-reset d-block d-sm-none"></i>
                                                <span class="d-none d-sm-block">Reset</span>
                                            </button>
                                            <div>Allowed JPG, GIF or PNG. Max size of 800K</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body pt-4">
                                    <div class="row gy-4 gx-6 mb-6">
                                        <div class="col-md-6 form-control-validation">
                                            <label for="firstName" class="form-label">Nama Lengkap</label>
                                            <input type="text" id="nama_lengkap" name="nama_affiliator" class="form-control" placeholder="Masukan Nama Lengkap" value="{{ old('nama_affiliator', $user_affiliator->nama_affiliator ?? '') }}"">
                                        </div>
                                        <div class="col-md-6 form-control-validation">
                                            <label for="lastName" class="form-label">Username</label>
                                            <input type="text" id="username" name="kode_affiliator" class="form-control" placeholder="Masukan Username" autocomplete="off" value="{{ old('kode_affiliator', $user_affiliator->kode_affiliator ?? '') }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="email" class="form-label">E-mail</label>
                                            <input class="form-control" type="text" id="email" name="email" placeholder="john.doe@example.com" value="{{ old('email', $user_affiliator->email ?? '') }}" readonly/>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="phoneNumber">Phone Number</label>
                                            <input type="text" id="no_hp" name="no_hp" class="form-control prefix-mask" placeholder="Masukan No Handphone" autocomplete="off" value="{{ old('no_hp', $user_affiliator->no_hp ?? '') }}">
                                        </div>
                                        <hr>
                                        <div class="col-md-6 form-control-validation">
                                            <label for="firstName" class="form-label">Nama Bank</label>
                                            <input type="text" id="nama_bank" name="nama_bank" class="form-control" placeholder="Masukan Nama Bank" value="{{ old('nama_bank', $user_affiliator->nama_bank ?? '') }}">
                                        </div>
                                        <div class="col-md-6 form-control-validation">
                                            <label for="firstName" class="form-label">No Rekening</label>
                                            <input type="text" id="no_rekening" name="no_rekening" class="form-control" placeholder="Masukan No Rekening" value="{{ old('no_rekening', $user_affiliator->no_rekening ?? '') }}">
                                        </div>
                                    </div>
                                    <div class="mt-2">
                                        <button type="reset" class="btn btn-label-secondary me-3">Cancel</button>
                                        <button type="submit" class="btn btn-primary">Save changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="navs-pills-top-password" role="tabpanel">
                            <!-- Change Password -->
                            <h5 class="card-header">Ubah Password</h5>
                            <div class="card-body pt-1">
                                <form action="{{ route('user.password.update') }}" method="POST" id="changePasswordForm">
                                    @csrf
                                    @if(!empty(Auth::user()->password))
                                        <div class="row mb-sm-6 mb-2">
                                            <div class="col-md-6 form-password-toggle form-control-validation">
                                                <label class="form-label" for="currentPassword">Password Saat Ini</label>
                                                <div class="input-group input-group-merge">
                                                    <input
                                                        class="form-control"
                                                        type="password"
                                                        name="currentPassword"
                                                        id="currentPassword"
                                                        placeholder="••••••••••••"
                                                        autocomplete="current-password"
                                                        required />
                                                    <span class="input-group-text cursor-pointer">
                                                        <i class="icon-base ti tabler-eye-off icon-xs"></i>
                                                    </span>
                                                </div>
                                                {{-- Status pengecekan password --}}
                                                <div id="currentPasswordStatus" class="mt-2 small"></div>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="row gy-sm-6 gy-2 mb-sm-0 mb-2">
                                        <div class="mb-6 col-md-6 form-password-toggle form-control-validation">
                                            <label class="form-label" for="newPassword">Password Baru</label>
                                            <div class="input-group input-group-merge">
                                            <input
                                                class="form-control"
                                                type="password"
                                                id="newPassword"
                                                name="newPassword"
                                                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                            <span class="input-group-text cursor-pointer"
                                                ><i class="icon-base ti tabler-eye-off icon-xs"></i
                                            ></span>
                                            </div>
                                        </div>

                                        <div class="mb-6 col-md-6 form-password-toggle form-control-validation">
                                            <label class="form-label" for="confirmPassword">Konfirmasi Password Baru</label>
                                            <div class="input-group input-group-merge">
                                            <input
                                                class="form-control"
                                                type="password"
                                                name="confirmPassword"
                                                id="confirmPassword"
                                                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
                                            <span class="input-group-text cursor-pointer"
                                                ><i class="icon-base ti tabler-eye-off icon-xs"></i
                                            ></span>
                                            </div>
                                        </div>
                                    </div>
                                    <h6 class="text-body">Password Requirements:</h6>
                                    <ul class="ps-4 mb-0">
                                        <li class="mb-4">Minimum 8 characters long - the more, the better</li>
                                    </ul>
                                    <div class="mt-6">
                                        <button type="reset" class="btn btn-label-secondary me-3">Reset</button>
                                        <button type="submit" class="btn btn-primary">Save changes</button>
                                    </div>
                                </form>
                            </div>
                            <!--/ Change Password -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Vendors JS -->
    <script src="{{url('dashboard')}}/assets/vendor/libs/select2/select2.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/@form-validation/popular.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/@form-validation/bootstrap5.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/@form-validation/auto-focus.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/cleave-zen/cleave-zen.js"></script>
    <script src="{{url('dashboard')}}/assets/vendor/libs/sweetalert2/sweetalert2.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const upload = document.getElementById('upload');
            const uploadedAvatar = document.getElementById('uploadedAvatar');
            const resetButton = document.querySelector('.account-image-reset');
            const originalAvatar = uploadedAvatar.src;

            upload.addEventListener('change', function (event) {
                const file = event.target.files[0];
                if (!file) {
                    return;
                }
                if (!['image/jpeg', 'image/png'].includes(file.type)) {
                    alert('Format foto harus JPG, JPEG, atau PNG.');
                    upload.value = '';
                    return;
                }
                if (file.size > 800 * 1024) {
                    alert('Ukuran foto maksimal 800 KB.');
                    upload.value = '';
                    return;
                }
                const reader = new FileReader();
                reader.onload = function (e) {
                    uploadedAvatar.src = e.target.result;
                };

                reader.readAsDataURL(file);
            });

            resetButton.addEventListener('click', function () {
                upload.value = '';
                uploadedAvatar.src = originalAvatar;
            });

        });
    </script>

    <script>
        'use strict';

        document.addEventListener('DOMContentLoaded', function () {
            const prefixMask = document.querySelector('.prefix-mask');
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

                // Ambil value dari database / old()
                const initialValue = prefixMask.value;

                // Format value yang sudah ada
                prefixMask.value = formatGeneral(initialValue, prefixOption);

                prefixMask.addEventListener('input', function (event) {
                    event.target.value = formatGeneral(
                        event.target.value,
                        prefixOption
                    );
                });
            }

        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toastElement = document.getElementById('appToast');
            const toastTitle = document.getElementById('toastTitle');
            const toastMessage = document.getElementById('toastMessage');

            @if(session('success'))
                toastElement.classList.remove('bg-danger', 'bg-warning', 'bg-info');
                toastElement.classList.add('bg-success');
                toastTitle.textContent = 'Success';
                toastMessage.textContent = @json(session('success'));

                const toast = new bootstrap.Toast(toastElement, {
                    delay: 3000
                });

                toast.show();
            @elseif(session('error'))
                toastElement.classList.remove('bg-success', 'bg-warning', 'bg-info');
                toastElement.classList.add('bg-danger');
                toastTitle.textContent = 'Error';
                toastMessage.textContent = @json(session('error'));

                const toast = new bootstrap.Toast(toastElement, {
                    delay: 5000
                });

                toast.show();

            @elseif(session('warning'))
                toastElement.classList.remove('bg-success', 'bg-danger', 'bg-info');
                toastElement.classList.add('bg-warning');
                toastTitle.textContent = 'Warning';
                toastMessage.textContent = @json(session('warning'));

                const toast = new bootstrap.Toast(toastElement, {
                    delay: 4000
                });

                toast.show();

            @elseif(session('info'))
                toastElement.classList.remove('bg-success', 'bg-danger', 'bg-warning');
                toastElement.classList.add('bg-info');
                toastTitle.textContent = 'Info';
                toastMessage.textContent = @json(session('info'));

                const toast = new bootstrap.Toast(toastElement, {
                    delay: 4000
                });

                toast.show();

            @endif

        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const currentPassword = document.getElementById('currentPassword');
            const status = document.getElementById('currentPasswordStatus');

            let timeout = null;
            currentPassword.addEventListener('input', function () {
                clearTimeout(timeout);
                const password = this.value;
                status.innerHTML = '';
                if (password.length === 0) {
                    return;
                }
                if (password.length < 8) {
                    status.innerHTML = `
                        <span class="text-warning">
                            Password minimal 8 karakter.
                        </span>
                    `;

                    return;
                }
                // Delay 500ms setelah user berhenti mengetik
                timeout = setTimeout(function () {
                    fetch("{{ route('user.password.check') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            currentPassword: password
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            status.innerHTML = `
                                <span class="text-success">
                                    <i class="ti tabler-check"></i>
                                    Password benar
                                </span>
                            `;
                        } else {
                            status.innerHTML = `
                                <span class="text-danger">
                                    <i class="ti tabler-x"></i>
                                    Password saat ini salah
                                </span>
                            `;
                        }
                    })
                    .catch(error => {
                        console.error(error);
                        status.innerHTML = `
                            <span class="text-danger">
                                Gagal mengecek password.
                            </span>
                        `;
                    });
                }, 500);
            });

        });
    </script>

@endsection