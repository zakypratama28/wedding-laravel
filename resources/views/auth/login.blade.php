@extends('layouts.auth')
@section('title', 'Masuk')

@section('content')
<div class="auth-card-header">
    <div class="auth-logo"><img src="{{ asset('assets/img/logo-weddintation.svg') }}" alt="Weddintation"></div>
    <h1>Selamat Datang</h1>
    <p>Masuk untuk mengelola undangan pernikahan dan aqiqah Anda</p>
</div>

@if($errors->any())
    <div class="alert alert-danger animate-fade-in">
        <i class="fas fa-exclamation-circle"></i>
        <span>{{ $errors->first() }}</span>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success animate-fade-in">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif

<form class="auth-form" method="POST" action="{{ route('login') }}">
    @csrf
    <div class="form-group">
        <label class="form-label" for="email">Email</label>
        <div class="input-icon-wrapper">
            <i class="fas fa-envelope input-icon"></i>
            <input type="email" id="email" name="email" class="form-control @error('email') error @enderror"
                   placeholder="nama@email.com" value="{{ old('email') }}" required autofocus>
        </div>
    </div>
    <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div class="input-icon-wrapper">
            <i class="fas fa-lock input-icon"></i>
            <input type="password" id="password" name="password" class="form-control"
                   placeholder="Masukkan password" required>
            <button type="button" class="password-toggle" onclick="togglePassword('password',this)">
                <i class="fas fa-eye"></i>
            </button>
        </div>
    </div>
    <div class="auth-options">
        <label class="remember-me">
            <input type="checkbox" name="remember"> <span>Ingat saya</span>
        </label>
    </div>
    <button type="submit" class="btn btn-primary w-100">
        <i class="fas fa-sign-in-alt"></i> Masuk
    </button>
</form>

<div class="auth-footer">
    <p>Belum punya akun? <a href="{{ route('register', session('theme_id') ? ['theme_id' => session('theme_id')] : []) }}">Daftar sekarang</a></p>
    <p style="margin-top:.5rem"><a href="{{ route('home') }}"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a></p>
</div>

@push('scripts')
<script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const icon  = btn.querySelector('i');
    input.type  = input.type === 'password' ? 'text' : 'password';
    icon.classList.toggle('fa-eye'); icon.classList.toggle('fa-eye-slash');
}
</script>
@endpush
@endsection
