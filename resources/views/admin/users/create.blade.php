@extends('layouts.admin')
@section('title', 'Tambah User Baru')
@section('page_title', 'Tambah User Baru')
@section('content')

<div class="page-header">
    <h2 class="page-title">Tambah User Baru</h2>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width:640px;margin:0 auto">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-plus text-primary"></i> Data User</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf

            <div class="form-group">
                <label class="form-label">Nama Lengkap *</label>
                <input type="text" name="name" class="form-control @error('name') error @enderror"
                       value="{{ old('name') }}" required placeholder="Nama lengkap user">
                @error('name')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Email *</label>
                <input type="email" name="email" class="form-control @error('email') error @enderror"
                       value="{{ old('email') }}" required placeholder="email@contoh.com">
                @error('email')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">No. HP</label>
                <input type="tel" name="phone" class="form-control @error('phone') error @enderror"
                       value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                @error('phone')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Password *</label>
                <input type="password" name="password" class="form-control @error('password') error @enderror"
                       required placeholder="Minimal 8 karakter">
                @error('password')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Konfirmasi Password *</label>
                <input type="password" name="password_confirmation" class="form-control"
                       required placeholder="Ulangi password">
            </div>

            <div style="display:flex;gap:1rem;margin-top:1.5rem">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan User
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection
