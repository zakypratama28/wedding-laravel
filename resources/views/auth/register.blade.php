@extends('layouts.auth')
@section('title', 'Daftar Akun')

@section('content')
<div class="auth-card-header">
    <div class="auth-logo"><img src="{{ asset('assets/img/logo-weddintation.svg') }}" alt="Weddintation"></div>
    <h1>Buat Akun Baru</h1>
    <p>Mulai buat undangan pernikahan atau aqiqah digital Anda</p>
</div>

@if($errors->any())
    <div class="alert alert-danger animate-fade-in">
        <i class="fas fa-exclamation-circle"></i>
        <ul style="margin:0;padding-left:1rem">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form class="auth-form" method="POST" action="{{ route('register') }}">
    @csrf
    <div class="form-group">
        <label class="form-label" for="name">Nama Lengkap</label>
        <div class="input-icon-wrapper">
            <i class="fas fa-user input-icon"></i>
            <input type="text" id="name" name="name" class="form-control @error('name') error @enderror"
                   placeholder="Nama lengkap Anda" value="{{ old('name') }}" required autofocus>
        </div>
    </div>
    <div class="form-group">
        <label class="form-label" for="email">Email</label>
        <div class="input-icon-wrapper">
            <i class="fas fa-envelope input-icon"></i>
            <input type="email" id="email" name="email" class="form-control @error('email') error @enderror"
                   placeholder="nama@email.com" value="{{ old('email') }}" required>
        </div>
    </div>
    <div class="form-group">
        <label class="form-label" for="phone">Nomor HP (opsional)</label>
        <div class="input-icon-wrapper">
            <i class="fas fa-phone input-icon"></i>
            <input type="tel" id="phone" name="phone" class="form-control"
                   placeholder="08xxxxxxxxxx" value="{{ old('phone') }}">
        </div>
    </div>
    <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div class="input-icon-wrapper">
            <i class="fas fa-lock input-icon"></i>
            <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 karakter" required>
            <button type="button" class="password-toggle" onclick="togglePassword('password',this)">
                <i class="fas fa-eye"></i>
            </button>
        </div>
    </div>
    <div class="form-group">
        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
        <div class="input-icon-wrapper">
            <i class="fas fa-lock input-icon"></i>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   class="form-control" placeholder="Ulangi password" required>
        </div>
    </div>
    <button type="submit" class="btn btn-primary w-100">
        <i class="fas fa-user-plus"></i> Daftar Sekarang
    </button>
</form>

<div class="auth-footer">
    <p>Sudah punya akun? <a href="{{ route('login', session('theme_id') ? ['theme_id' => session('theme_id')] : []) }}">Masuk di sini</a></p>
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
