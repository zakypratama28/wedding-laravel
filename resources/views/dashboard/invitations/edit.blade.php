@extends('layouts.dashboard')
@section('title', 'Edit Undangan')
@section('page_title', 'Edit Undangan')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Edit: {{ $invitation->couple_title }}</h2>
        <p class="page-subtitle">Kode: <code>{{ $invitation->invitation_code }}</code></p>
    </div>
    <a href="{{ route('dashboard.invitations.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<form method="POST" action="{{ route('dashboard.invitations.update', $invitation) }}">
    @csrf @method('PUT')
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem">
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-female text-primary"></i> Mempelai Wanita</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Nama *</label>
                    <input type="text" name="bride_name" class="form-control" value="{{ old('bride_name', $invitation->bride_name) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Ayah</label>
                    <input type="text" name="bride_father" class="form-control" value="{{ old('bride_father', $invitation->bride_father) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Ibu</label>
                    <input type="text" name="bride_mother" class="form-control" value="{{ old('bride_mother', $invitation->bride_mother) }}">
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-male text-primary"></i> Mempelai Pria</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Nama *</label>
                    <input type="text" name="groom_name" class="form-control" value="{{ old('groom_name', $invitation->groom_name) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Ayah</label>
                    <input type="text" name="groom_father" class="form-control" value="{{ old('groom_father', $invitation->groom_father) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Ibu</label>
                    <input type="text" name="groom_mother" class="form-control" value="{{ old('groom_mother', $invitation->groom_mother) }}">
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-calendar text-primary"></i> Detail Acara</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Tanggal Pernikahan</label>
                    <input type="date" name="wedding_date" class="form-control" value="{{ old('wedding_date', $invitation->wedding_date?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Waktu</label>
                    <input type="time" name="wedding_time" class="form-control" value="{{ old('wedding_time', $invitation->wedding_time) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Akad</label>
                    <input type="date" name="akad_date" class="form-control" value="{{ old('akad_date', $invitation->akad_date?->format('Y-m-d')) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Waktu Akad</label>
                    <input type="time" name="akad_time" class="form-control" value="{{ old('akad_time', $invitation->akad_time) }}">
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-map-marker-alt text-primary"></i> Lokasi & Tema</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Nama Tempat</label>
                    <input type="text" name="venue_name" class="form-control" value="{{ old('venue_name', $invitation->venue_name) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <textarea name="venue_address" class="form-control" rows="2">{{ old('venue_address', $invitation->venue_address) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Link Google Maps</label>
                    <input type="url" name="venue_map_link" class="form-control" value="{{ old('venue_map_link', $invitation->venue_map_link) }}" placeholder="https://maps.google.com/...">
                </div>
                <div class="form-group">
                    <label class="form-label">Tema</label>
                    <select name="theme_id" class="form-control">
                        <option value="">-- Pilih Tema --</option>
                        @foreach($themes as $theme)
                            <option value="{{ $theme->id }}" {{ old('theme_id', $invitation->theme_id) == $theme->id ? 'selected' : '' }}>
                                {{ $theme->name }} {{ $theme->is_premium ? '(Premium)' : '(Gratis)' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="draft" {{ old('status', $invitation->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $invitation->status) === 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="card" style="grid-column:span 2">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-heart text-primary"></i> Cerita Cinta</h3></div>
            <div class="card-body">
                <div class="form-group" style="margin:0">
                    <textarea name="love_story" class="form-control" rows="5" placeholder="Ceritakan kisah cinta Anda...">{{ old('love_story', $invitation->love_story) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top:1.5rem;display:flex;justify-content:flex-end;gap:1rem">
        <a href="{{ route('dashboard.invitations.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
    </div>
</form>
@endsection
