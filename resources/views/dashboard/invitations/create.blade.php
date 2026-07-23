@extends('layouts.dashboard')
@section('title', 'Buat Undangan')
@section('page_title', 'Buat Undangan Baru')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Buat Undangan Baru</h2>
        <p class="page-subtitle">Isi data undangan pernikahan Anda</p>
    </div>
    <a href="{{ route('dashboard.invitations.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<form method="POST" action="{{ route('dashboard.invitations.store') }}">
    @csrf
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem">
        {{-- Mempelai Wanita --}}
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-female text-primary"></i> Mempelai Wanita</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Nama Mempelai Wanita *</label>
                    <input type="text" name="bride_name" class="form-control @error('bride_name') error @enderror" value="{{ old('bride_name') }}" placeholder="Nama lengkap" required>
                    @error('bride_name')<span class="form-text error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Ayah</label>
                    <input type="text" name="bride_father" class="form-control" value="{{ old('bride_father') }}" placeholder="Nama ayah">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Ibu</label>
                    <input type="text" name="bride_mother" class="form-control" value="{{ old('bride_mother') }}" placeholder="Nama ibu">
                </div>
            </div>
        </div>

        {{-- Mempelai Pria --}}
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-male text-primary"></i> Mempelai Pria</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Nama Mempelai Pria *</label>
                    <input type="text" name="groom_name" class="form-control @error('groom_name') error @enderror" value="{{ old('groom_name') }}" placeholder="Nama lengkap" required>
                    @error('groom_name')<span class="form-text error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Ayah</label>
                    <input type="text" name="groom_father" class="form-control" value="{{ old('groom_father') }}" placeholder="Nama ayah">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Ibu</label>
                    <input type="text" name="groom_mother" class="form-control" value="{{ old('groom_mother') }}" placeholder="Nama ibu">
                </div>
            </div>
        </div>

        {{-- Acara --}}
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-calendar text-primary"></i> Detail Acara</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Tanggal Pernikahan</label>
                    <input type="date" name="wedding_date" class="form-control" value="{{ old('wedding_date') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Waktu Pernikahan</label>
                    <input type="time" name="wedding_time" class="form-control" value="{{ old('wedding_time') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Akad Nikah</label>
                    <input type="date" name="akad_date" class="form-control" value="{{ old('akad_date') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Waktu Akad</label>
                    <input type="time" name="akad_time" class="form-control" value="{{ old('akad_time') }}">
                </div>
            </div>
        </div>

        {{-- Lokasi & Tema --}}
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-map-marker-alt text-primary"></i> Lokasi & Tema</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Nama Tempat</label>
                    <input type="text" name="venue_name" class="form-control" value="{{ old('venue_name') }}" placeholder="Nama gedung/tempat">
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <textarea name="venue_address" class="form-control" rows="2" placeholder="Alamat lengkap">{{ old('venue_address') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Tema Undangan</label>
                    <select name="theme_id" class="form-control">
                        <option value="">-- Pilih Tema --</option>
                        @foreach($themes as $theme)
                            <option value="{{ $theme->id }}" {{ old('theme_id') == $theme->id ? 'selected' : '' }}>
                                {{ $theme->name }} {{ $theme->is_premium ? '(Premium)' : '(Gratis)' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top:1.5rem;display:flex;justify-content:flex-end;gap:1rem">
        <a href="{{ route('dashboard.invitations.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Undangan</button>
    </div>
</form>
@endsection
