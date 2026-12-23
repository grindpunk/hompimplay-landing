@extends('layouts.default')

@section('title')
    Login | Hompim Play
@endsection

@section('styles')
    <style type="text/css">
        footer{
            display: none !important;
        }

        #main-wrapper{
            background-image: none !important;
            background-color: white;
        }

        .coming-soon-page-area {
            background: none;
        }

        #buy-ticket{
            display: none;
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

        .contact-form.form-style-2 .form-group select{
            background-color: transparent;
            border-bottom: 1px solid var(--color-border);
            border-radius: 0;
            padding: 20px 0 10px;
            height: 60px;
        }

        .button-google:hover{
            transform: scale(1.1);
            transition: 0.2s;
        }

        .button-akun:hover{
            transform: scale(1.1);
            transition: 0.2s;
        }

        .container-login{
            display:flex;
            min-height:100vh;
        }

        /* LEFT SIDE */
        .left{
            flex:1;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:40px;
            background:#ffffff;
        }

        .left img{
            width:100%;
            max-width:650px;
            object-fit:contain;
        }

        /* RIGHT SIDE */
        .right{
            width:420px;
            background:#f5f5f5;
            display:flex;
            align-items:center;
            justify-content:center;
            position:relative;
            padding:40px;
            box-shadow:-5px 0 20px rgba(0,0,0,0.03);
        }

        .theme-btn{
            position:absolute;
            top:25px;
            right:25px;
            width:40px;
            height:40px;
            border-radius:50%;
            border:none;
            background:#f5f5f5;
            cursor:pointer;
            font-size:18px;
        }

        .login-box{
            width:100%;
        }

        .logo{
            text-align:center;
        }

        .logo img{
            width:140px;
        }

        .title{
            text-align:center;
            margin-bottom:10px;
            font-size:32px;
            font-weight:600;
            color:#111;
        }

        .subtitle{
            text-align:center;
            font-size:14px;
            color:#8a8a8a;
            line-height:1.6;
            margin-bottom:35px;
        }

        .form-group{
            margin-bottom:22px;
        }

        .form-group label{
            display:block;
            margin-bottom:10px;
            font-size:14px;
            font-weight:600;
            color:#111;
        }

        .input-box{
            position:relative;
        }

        .input-box input{
            width:100%;
            height:52px;
            border:1px solid #ddd;
            border-radius:8px;
            padding:0 16px;
            font-size:14px;
            outline:none;
            transition:0.3s;
        }

        .input-box input:focus{
            border-color:#5b3df5;
            box-shadow:0 0 0 4px rgba(91,61,245,0.1);
        }

        .password-icon{
            position:absolute;
            right:15px;
            top:50%;
            transform:translateY(-50%);
            color:#999;
            cursor:pointer;
        }

        .login-btn{
            width:100%;
            height:52px;
            border:none;
            border-radius:8px;
            background:#4f2df5;
            color:white;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
            transition:0.3s;
        }

        .login-btn:hover{
            background:#4324df;
        }

        .password-icon{
            position:absolute;
            right:15px;
            top:50%;
            transform:translateY(-50%);
            cursor:pointer;
            user-select:none;
            font-size:18px;
        }

        /* RESPONSIVE */
        @media(max-width:900px){
            .left{
                display:none;
            }

            .right{
                width:100%;
            }
        }

    </style>
@endsection

@section('content')
    <div class="container-login">

    <!-- LEFT -->
    <div class="left">
        <img src="{{url('assets')}}/home/bg-logo-login.webp" alt="logo">
    </div>

    <!-- RIGHT -->
    <div class="right">

      <div class="login-box">

        <div class="logo" style="margin-bottom: 20px;">
          <img src="{{url('assets')}}/home/logo-color.png" alt="Logo">
        </div>

        <p class="subtitle">
          Wisata Keluarga & Playground Terbesar<br>
          di Kota Bandung.
        </p>

        <a href="{{url('/auth/google')}}" class="button-google" style="
            display:flex;
            align-items:center;
            justify-content:center;
            gap:10px;
            width:100%;
            height:52px;
            border:1px solid #ddd;
            border-radius:8px;
            background:#fff;
            color:#333;
            font-size:14px;
            font-weight:600;
            text-decoration:none;
            transition:0.3s;">
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" width="20" height="20" alt="Google">
            Login dengan Google
        </a>

        <div class="divider" style="text-align:center; margin:20px 0; color:#999; font-size:13px;">
            atau masuk dengan
        </div>

        <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <!-- Username -->
            <div class="form-group">
                <label>Username</label>
                <div class="input-box">
                    <input 
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukan Username"
                        autocomplete="off"
                        required
                    >
                </div>
                @error('username')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-box">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        autocomplete="off" 
                        placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                        required/>

                    <span class="password-icon" id="togglePassword">
                        <i class="fa-regular fa-eye"></i>
                    </span>
                </div>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button type="submit" class="login-btn">
                Login
            </button>

        </form>

      </div>

    </div>

  </div>
@endsection

@section('scripts')
@endsection