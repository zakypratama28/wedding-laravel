@extends('layouts.dashboard')
@section('title', 'Profil Saya')
@section('page_title', 'Profil Saya')

@section('content')
<div class="page-header">
    <h2 class="page-title">Profil Saya</h2>
    <p style="color:var(--gray-500);margin:0">Kelola informasi akun Anda</p>
</div>

{{-- Avatar Initials --}}
<div style="display:flex;justify-content:center;margin-bottom:2rem">
    <div style="width:90px;height:90px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--primary-dark,#c084fc));display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;color:#fff;letter-spacing:1px;box-shadow:0 4px 20px rgba(0,0,0,.15)">
        {{ $user->initials ?? strtoupper(substr($user->name, 0, 2)) }}
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem">

    {{-- Card Edit Info --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-user-edit text-primary"></i> Informasi Akun</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('dashboard.profile.update') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="name" class="form-control @error('name') error @enderror"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control @error('email') error @enderror"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">No. HP</label>
                    <input type="tel" name="phone" class="form-control @error('phone') error @enderror"
                           value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx">
                    @error('phone')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    {{-- Card Ganti Password --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-lock text-primary"></i> Ganti Password</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('dashboard.profile.update') }}">
                @csrf
                @method('PUT')
                {{-- Kirim ulang data lama agar validasi lain tidak gagal --}}
                <input type="hidden" name="name"  value="{{ $user->name }}">
                <input type="hidden" name="email" value="{{ $user->email }}">
                <input type="hidden" name="phone" value="{{ $user->phone }}">

                <div class="form-group">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control @error('password') error @enderror"
                           placeholder="Minimal 8 karakter">
                    @error('password')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control"
                           placeholder="Ulangi password baru">
                </div>

                <p style="font-size:.82rem;color:var(--gray-500);margin-bottom:1rem">
                    <i class="fas fa-info-circle"></i>
                    Kosongkan jika tidak ingin mengganti password.
                </p>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-key"></i> Perbarui Password
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
