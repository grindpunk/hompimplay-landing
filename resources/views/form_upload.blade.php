@extends('layouts.default')

@section('title')
    Form Upload
@endsection

@section('styles')
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style type="text/css">
        @media only screen and (max-width: 992px) {
            #logo-footer{
                width: 70%;
            }
        }

        #main-wrapper{
            background-image: none !important;
            background-color: white;
        }

        .header-photography .header-mainmenu .mainmenu-nav .mainmenu > li > a{
            color: black;
        }

        .header-photography .header-right .header-action .mobile-menu-bar .hamberger-button{
            color: black;
        }

        .icon-54{
            color: black!important;
        }

        .edu-footer{
            display: none;
        }

    </style>
@endsection

@section('content')
    <div class="container py-5" style="margin-top: 100px;">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <div class="row justify-content-center">
            <div class="col-md-6">
                
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">
                        
                        <h4 class="text-center mb-4">Upload File</h4>

                        <form action="{{url('/upload/store')}}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <!-- Input File Multiple -->
                            <div class="mb-3">
                                <label class="form-label">Pilih File</label>
                                <input type="file" name="files[]" class="form-control" multiple required>
                                <div class="form-text">Bisa upload lebih dari satu file</div>
                            </div>

                            <!-- Preview List -->
                            <ul id="file-list" class="list-group mb-3 d-none"></ul>

                            <!-- Submit -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary rounded-3">
                                    Upload
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Preview File -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const input = document.querySelector('input[type="file"]');
            const fileList = document.getElementById('file-list');

            input.addEventListener('change', function () {
                fileList.innerHTML = "";

                if (this.files && this.files.length > 0) {
                    fileList.classList.remove('d-none');

                    for (let i = 0; i < this.files.length; i++) {
                        const file = this.files[i];

                        const li = document.createElement('li');
                        li.className = "list-group-item d-flex justify-content-between align-items-center";

                        li.innerHTML = `
                            <span>${file.name}</span>
                            <span class="badge bg-primary">${(file.size / 1024).toFixed(1)} KB</span>
                        `;

                        fileList.appendChild(li);
                    }
                } else {
                    fileList.classList.add('d-none');
                }
            });
        });
    </script>
@endsection