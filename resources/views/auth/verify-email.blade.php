@extends('layouts.auth')
@section('title', 'Verifikasi Email')

@push('styles')
<style>
    .verify-code {
        text-align: center;
        font-family: 'Courier New', monospace;
        font-size: 1.9rem;
        font-weight: 700;
        letter-spacing: .55rem;
        padding: .9rem .5rem;
    }
    .verify-note {
        margin-top: 1rem;
        font-size: .85rem;
        line-height: 1.6;
        color: var(--gray-500, #6b7280);
        text-align: center;
    }
    .resend-btn:disabled {
        opacity: .55;
        cursor: not-allowed;
    }
</style>
@endpush

@section('content')
@php
    $sentAt = auth()->user()->verification_sent_at;
    $cooldown = $sentAt ? max(0, 60 - (int) $sentAt->diffInSeconds(now())) : 0;
@endphp

<div class="auth-card-header">
    <div class="auth-logo"><img src="{{ asset('assets/img/logo-weddintation.svg') }}" alt="Weddintation"></div>
    <h1>Verifikasi Email</h1>
    <p>Kami mengirim 6 digit kode ke<br><strong>{{ auth()->user()->email }}</strong></p>
</div>

@if(session('success'))
    <div class="alert alert-success animate-fade-in">
        <i class="fas fa-check-circle"></i> <span>{{ session('success') }}</span>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger animate-fade-in">
        <i class="fas fa-exclamation-circle"></i> <span>{{ session('error') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger animate-fade-in">
        <i class="fas fa-exclamation-circle"></i> <span>{{ $errors->first() }}</span>
    </div>
@endif

<form class="auth-form" method="POST" action="{{ route('verification.verify') }}">
    @csrf
    <div class="form-group">
        <label class="form-label" for="code">Kode Verifikasi</label>
        <input type="text" id="code" name="code" class="form-control verify-code @error('code') error @enderror"
               inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code"
               placeholder="000000" value="{{ old('code') }}" required autofocus>
    </div>
    <button type="submit" class="btn btn-primary w-100">
        <i class="fas fa-check-circle"></i> Verifikasi Email
    </button>
</form>

<form method="POST" action="{{ route('verification.resend') }}" style="margin-top:.75rem">
    @csrf
    <button type="submit" id="resendBtn" class="btn btn-outline w-100 resend-btn" @disabled($cooldown > 0)>
        <span id="resendLabel"><i class="fas fa-paper-plane"></i> Kirim Ulang Kode</span>
    </button>
</form>

<p class="verify-note">
    Tidak menemukan email? Cek folder <strong>Spam</strong> atau <strong>Promosi</strong>.<br>
    Kode berlaku selama 10 menit.
</p>

<div class="auth-footer">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-link" style="color:var(--gray-500,#6b7280);text-decoration:underline">
            Keluar / ganti akun
        </button>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const btn = document.getElementById('resendBtn');
    const label = document.getElementById('resendLabel');
    let seconds = {{ $cooldown }};

    if (!btn || seconds <= 0) return;

    function tick() {
        if (seconds <= 0) {
            btn.disabled = false;
            label.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Ulang Kode';
            return;
        }
        btn.disabled = true;
        label.textContent = 'Kirim ulang dalam ' + seconds + ' dtk';
        seconds--;
        setTimeout(tick, 1000);
    }

    tick();
})();
</script>
@endpush
