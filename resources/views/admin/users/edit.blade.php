@extends('layouts.admin')
@section('title', 'Edit User')
@section('page_title', 'Edit User')
@section('content')

<div class="page-header">
    <h2 class="page-title">Edit User</h2>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width:640px;margin:0 auto">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-edit text-primary"></i> Data User</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.users.update', $user) }}">
            @csrf @method('PUT')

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

            <div class="form-group">
                <label class="form-label">Role *</label>
                <select name="role_id" class="form-control @error('role_id') error @enderror" required>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ (string) old('role_id', $user->role_id) === (string) $role->id ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
                @error('role_id')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                    <span class="form-label" style="margin:0">Akun aktif</span>
                </label>
            </div>

            <hr style="margin:1.25rem 0">

            <div class="form-group">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-control @error('password') error @enderror"
                       placeholder="Minimal 8 karakter">
                <small style="color:var(--gray-500)">Kosongkan jika tidak ingin mengganti password.</small>
                @error('password')<div class="form-error">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" class="form-control"
                       placeholder="Ulangi password baru">
            </div>

            <div style="display:flex;gap:1rem;margin-top:1.5rem">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Perbarui User
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection
