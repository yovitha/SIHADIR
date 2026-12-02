@extends('layouts.dasar')

@section('judul', 'Masuk')

@push('gaya')
<style>
    .login-page-bg {
        position: relative;
        min-height: 100vh;
        width: 100%;
        background-image: url("{{ asset('images/latar-kantor.jpg') }}");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 76px 16px 32px;
        box-sizing: border-box;
    }

    .login-page-bg::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(
            135deg,
            rgba(7, 42, 41, 0.90) 0%,
            rgba(15, 76, 74, 0.82) 55%,
            rgba(5, 31, 30, 0.92) 100%
        );
        z-index: 1;
    }

    .login-topbar {
        position: fixed;
        top: 16px;
        left: 20px;
        right: 20px;
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .login-pill-brand,
    .login-pill-back {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: #ffffff;
        background: rgba(15, 76, 74, 0.88);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 999px;
        padding: 8px 14px;
        backdrop-filter: blur(8px);
        font-size: 13px;
    }

    .login-pill-brand img {
        height: 26px;
        width: auto;
    }

    .login-pill-brand span {
        display: flex;
        flex-direction: column;
        line-height: 1.15;
    }

    .login-pill-brand b {
        font-size: 13px;
        color: #ffffff;
    }

    .login-pill-brand small {
        font-size: 10px;
        color: rgba(255, 255, 255, 0.78);
    }

    .login-card-box {
        position: relative;
        z-index: 5;
        width: 100%;
        max-width: 430px;
        background: #112a22;
        border: 1px solid rgba(255, 255, 255, 0.12);
        border-radius: 14px;
        padding: 28px 26px 20px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
        color: #f4f8f6;
        box-sizing: border-box;
        display: block !important;
        opacity: 1 !important;
        transform: none !important;
    }

    .login-card-head {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 16px;
    }

    .login-card-head img {
        height: 34px;
        width: auto;
    }

    .login-card-box h1 {
        margin: 0 0 6px;
        font-size: 27px;
        line-height: 1.2;
        font-weight: 700;
        color: #ffffff;
    }

    .login-card-desc {
        margin: 0 0 22px;
        font-size: 13.5px;
        color: rgba(232, 242, 237, 0.82);
        line-height: 1.45;
    }

    .login-form-group {
        margin-bottom: 16px;
        display: block;
    }

    .login-form-group label {
        display: block;
        margin-bottom: 7px;
        font-size: 12.5px;
        font-weight: 500;
        color: #ffffff;
    }

    .login-input-wrap {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }

    .login-icon-left {
        position: absolute;
        left: 13px;
        display: inline-flex;
        align-items: center;
        color: rgba(225, 236, 231, 0.65);
        pointer-events: none;
        z-index: 2;
    }

    .login-input-wrap input {
        width: 100%;
        padding: 11px 42px 11px 40px;
        border-radius: 8px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        background: rgba(255, 255, 255, 0.04);
        color: #ffffff;
        font-size: 14px;
        box-sizing: border-box;
        outline: none;
        transition: border-color 0.15s ease, background 0.15s ease;
    }

    .login-input-wrap input::placeholder {
        color: rgba(225, 236, 231, 0.48);
    }

    .login-input-wrap input:focus {
        border-color: #d97724;
        background: rgba(255, 255, 255, 0.06);
    }

    /* Mencegah latar putih saat autofill browser aktif */
    .login-input-wrap input:-webkit-autofill,
    .login-input-wrap input:-webkit-autofill:hover,
    .login-input-wrap input:-webkit-autofill:focus,
    .login-input-wrap input:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 30px #17342b inset !important;
        -webkit-text-fill-color: #ffffff !important;
        caret-color: #ffffff;
        transition: background-color 5000s ease-in-out 0s;
    }

    .login-eye-btn {
        position: absolute;
        right: 12px;
        background: transparent;
        border: none;
        color: rgba(225, 236, 231, 0.72);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        padding: 0;
        z-index: 2;
    }

    .login-eye-btn:hover {
        color: #ffffff;
    }

    .login-check-row {
        display: flex;
        align-items: center;
        margin: 18px 0 20px;
        font-size: 13px;
        color: rgba(235, 244, 240, 0.9);
    }

    .login-check-row label {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        cursor: pointer;
        margin: 0;
    }

    .login-check-row input[type="checkbox"] {
        appearance: none;
        -webkit-appearance: none;
        width: 15px;
        height: 15px;
        border-radius: 3px;
        border: 1px solid rgba(255, 255, 255, 0.45);
        background: transparent;
        cursor: pointer;
        position: relative;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .login-check-row input[type="checkbox"]:checked {
        background: #ffffff;
        border-color: #ffffff;
    }

    .login-check-row input[type="checkbox"]:checked::after {
        content: "✓";
        color: #112a22;
        font-size: 11px;
        font-weight: 800;
        line-height: 1;
    }

    .login-submit-btn {
        width: 100%;
        padding: 12px 16px;
        border-radius: 8px;
        border: none;
        background: #ffffff;
        color: #112a22;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .login-submit-btn:hover {
        background: #f1f5f3;
    }

    .login-error-box {
        background: rgba(220, 38, 38, 0.2);
        border: 1px solid rgba(248, 113, 113, 0.45);
        color: #fecaca;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 13px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .login-foot-note {
        margin-top: 22px;
        padding-top: 12px;
        text-align: center;
        font-size: 10.5px;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: rgba(225, 236, 231, 0.55);
    }
</style>
@endpush

@section('badan')
<div class="login-page-bg">
    <div class="login-topbar">
        <a href="{{ route('beranda') }}" class="login-pill-brand" data-tanpa-tunda>
            <img src="{{ asset('images/logo-tomohon.png') }}" alt="Lambang Kota Tomohon">
            <span>
                <b>SIHADIR</b>
                <small>{{ config('sihadir.instansi') }}</small>
            </span>
        </a>

        <a href="{{ route('beranda') }}" class="login-pill-back">
            <x-icon name="arrow-left" :size="16" /> Beranda
        </a>
    </div>

    <div class="login-card-box">
        <div class="login-card-head">
            <img src="{{ asset('images/logo-tomohon.png') }}" alt="Logo SIHADIR">
            <div>
                <div style="font-size: 13px; font-weight: 700; color: #ffffff; line-height: 1.2;">SIHADIR</div>
                <div style="font-size: 11px; color: rgba(225,236,231,0.78); line-height: 1.2;">{{ config('sihadir.instansi') }}</div>
            </div>
        </div>

        <h1>Selamat datang</h1>
        <p class="login-card-desc">Masuk dengan akun SIHADIR Anda untuk melanjutkan.</p>

        @if ($errors->any())
            <div class="login-error-box" role="alert">
                <x-icon name="alert-triangle" :size="18" />
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <form method="POST" action="{{ route('login.proses') }}" novalidate>
            @csrf

            <div class="login-form-group">
                <label for="email">Email</label>
                <div class="login-input-wrap">
                    <span class="login-icon-left">
                        <x-icon name="mail" :size="18" />
                    </span>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="admin@tomohon.go.id" autocomplete="email" autofocus required>
                </div>
            </div>

            <div class="login-form-group">
                <label for="password">Kata sandi</label>
                <div class="login-input-wrap">
                    <span class="login-icon-left">
                        <x-icon name="lock" :size="18" />
                    </span>
                    <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" autocomplete="new-password" required
                        onfocus="this.removeAttribute('readonly');" readonly>
                    <button type="button" class="login-eye-btn" onclick="sandiLiat()" aria-label="Tampilkan kata sandi">
                        <x-icon name="eye" :size="18" id="ikonMata" />
                    </button>
                </div>
            </div>

            <div class="login-check-row">
                <label>
                    <input type="checkbox" name="ingat" value="1">
                    <span>Ingat saya di perangkat ini</span>
                </label>
            </div>

            <button type="submit" class="login-submit-btn">
                <x-icon name="log-in" :size="18" /> Masuk
            </button>
        </form>

        <div class="login-foot-note">
            &copy; {{ date('Y') }} {{ config('sihadir.pemerintah') }}
        </div>
    </div>
</div>
@endsection

@push('skrip')
<script>
    function sandiLiat() {
        const inputPassword = document.getElementById('password');
        if (inputPassword.type === 'password') {
            inputPassword.type = 'text';
        } else {
            inputPassword.type = 'password';
        }
    }
</script>
@endpush
