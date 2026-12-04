@extends('layouts.dashboard')
@section('title', 'Buat Undangan')
@section('page_title', 'Buat Undangan Baru')

@section('content')
@include('dashboard.partials.editor-nav')

<form id="invitationForm" method="POST" action="{{ route('dashboard.invitations.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="form-grid-2">
        {{-- Mempelai Wanita --}}
        <div class="card" id="section-mempelai">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-female text-primary"></i> Profil Mempelai Wanita</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Nama Mempelai Wanita *</label>
                    <input type="text" name="bride_name" class="form-control @error('bride_name') error @enderror" value="{{ old('bride_name') }}" placeholder="Contoh: Siti Nurhaliza" required>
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
                <div class="form-group">
                    <label class="form-label">Foto Profil Mempelai Wanita</label>
                    <input type="file" name="bride_photo" class="form-control" accept="image/*">
                    <small style="color:var(--gray-500)">Format: JPG, PNG, WEBP. Ditampilkan dalam bingkai lingkaran.</small>
                </div>
                <div class="form-group">
                    <label class="form-label">Instagram Mempelai Wanita</label>
                    <input type="text" name="bride_instagram" class="form-control" value="{{ old('bride_instagram') }}" placeholder="@username (opsional)">
                </div>
            </div>
        </div>

        {{-- Mempelai Pria --}}
        <div class="card">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-male text-primary"></i> Profil Mempelai Pria</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Nama Mempelai Pria *</label>
                    <input type="text" name="groom_name" class="form-control @error('groom_name') error @enderror" value="{{ old('groom_name') }}" placeholder="Contoh: Budi Santoso" required>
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
                <div class="form-group">
                    <label class="form-label">Foto Profil Mempelai Pria</label>
                    <input type="file" name="groom_photo" class="form-control" accept="image/*">
                    <small style="color:var(--gray-500)">Format: JPG, PNG, WEBP. Ditampilkan dalam bingkai lingkaran.</small>
                </div>
                <div class="form-group">
                    <label class="form-label">Instagram Mempelai Pria</label>
                    <input type="text" name="groom_instagram" class="form-control" value="{{ old('groom_instagram') }}" placeholder="@username (opsional)">
                </div>
            </div>
        </div>

        {{-- Detail Acara --}}
        <div class="card" id="section-acara">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-calendar text-primary"></i> Waktu & Tanggal Acara</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Tanggal Resepsi</label>
                    <input type="date" name="wedding_date" class="form-control" value="{{ old('wedding_date') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Waktu Resepsi</label>
                    <input type="time" name="wedding_time" class="form-control" value="{{ old('wedding_time', '11:00') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Akad Nikah</label>
                    <input type="date" name="akad_date" class="form-control" value="{{ old('akad_date') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Waktu Akad</label>
                    <input type="time" name="akad_time" class="form-control" value="{{ old('akad_time', '09:00') }}">
                </div>
            </div>
        </div>

        {{-- Lokasi & Tema --}}
        <div class="card" id="section-lokasi">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-map-marker-alt text-primary"></i> Lokasi & Pilihan Tema</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Nama Gedung / Tempat</label>
                    <input type="text" name="venue_name" class="form-control" value="{{ old('venue_name') }}" placeholder="Contoh: Gedung Graha Sabha Pramana">
                </div>
                <div class="form-group">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="venue_address" class="form-control" rows="2" placeholder="Jl. Raya Utama No. 123...">{{ old('venue_address') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Link Google Maps</label>
                    <input type="url" name="venue_map_link" class="form-control" value="{{ old('venue_map_link') }}" placeholder="https://maps.google.com/...">
                </div>
                <div class="form-group">
                    <label class="form-label">Pilih Tema Undangan</label>
                    <select name="theme_id" class="form-control">
                        <option value="">-- Pilih Desain Tema --</option>
                        @foreach($themes as $theme)
                            <option value="{{ $theme->id }}" {{ old('theme_id', request('theme_id')) == $theme->id ? 'selected' : '' }}>
                                {{ $theme->name }} ({{ ucfirst($theme->category) }}) {{ $theme->is_premium ? '• Premium' : '• Gratis' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Kutipan Pembuka (Opsional)</label>
                    <textarea name="opening_quote" class="form-control" rows="3" placeholder="Kosongkan untuk memakai kutipan default QS. Ar-Rum: 21">{{ old('opening_quote') }}</textarea>
                    <small style="color:var(--gray-500)">Menggantikan kutipan default pada template Ivory Elegance.</small>
                </div>
            </div>
        </div>

        {{-- Foto Sampul, Galeri & Musik --}}
        <div class="card form-grid-span-2" id="section-foto">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-images text-primary"></i> Foto Sampul (Cover), Galeri & Musik Latar</h3></div>
            <div class="card-body form-grid-2">
                <div class="form-group">
                    <label class="form-label">Foto Sampul Utama (Hero Cover / Banner)</label>
                    <input type="file" name="cover_photo" class="form-control" accept="image/*">
                    <small style="color:var(--gray-500)">Foto layar utama saat undangan dibuka.</small>
                </div>
                @include('dashboard.partials.music-field')
                <div class="form-group form-grid-span-2">
                    <label class="form-label">Upload Galeri Foto Pernikahan (Bisa Pilih Banyak Foto)</label>
                    <input type="file" name="gallery_photos[]" class="form-control" accept="image/*" multiple>
                    <small style="color:var(--gray-500)">Pilih beberapa file foto kenangan/prewedding untuk ditampilkan pada album galeri.</small>
                </div>
            </div>
        </div>

        {{-- Amplop Digital & Hadiah --}}
        <div class="card form-grid-span-2" id="section-hadiah">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-gift text-primary"></i> Amplop Digital / Hadiah Pernikahan (Opsional)</h3></div>
            <div class="card-body form-grid-3">
                <div class="form-group">
                    <label class="form-label">Nama Bank / E-Wallet</label>
                    <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name') }}" placeholder="Contoh: BCA / Mandiri / DANA">
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor Rekening</label>
                    <input type="text" name="bank_account_number" class="form-control" value="{{ old('bank_account_number') }}" placeholder="Contoh: 1234567890">
                </div>
                <div class="form-group">
                    <label class="form-label">Atas Nama Rekening</label>
                    <input type="text" name="bank_account_name" class="form-control" value="{{ old('bank_account_name') }}" placeholder="Contoh: Siti Nurhaliza">
                </div>
                <div class="form-group">
                    <label class="form-label">Rekening 2 — Nama Bank / E-Wallet</label>
                    <input type="text" name="bank_name_2" class="form-control" value="{{ old('bank_name_2') }}" placeholder="Opsional, contoh: BSI / DANA">
                </div>
                <div class="form-group">
                    <label class="form-label">Rekening 2 — Nomor Rekening</label>
                    <input type="text" name="bank_account_number_2" class="form-control" value="{{ old('bank_account_number_2') }}" placeholder="Opsional">
                </div>
                <div class="form-group">
                    <label class="form-label">Rekening 2 — Atas Nama</label>
                    <input type="text" name="bank_account_name_2" class="form-control" value="{{ old('bank_account_name_2') }}" placeholder="Opsional">
                </div>
            </div>
        </div>

        {{-- Cerita Cinta --}}
        <div class="card form-grid-span-2" id="section-cerita">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-heart text-primary"></i> Cerita Cinta — Momen Perjalanan Cinta (Zigzag Story)</h3></div>
            <div class="card-body">
                <p style="color:var(--gray-600);margin-bottom:1.5rem;font-size:0.9rem"><i class="fas fa-info-circle"></i> Tambahkan momen-momen spesial perjalanan cinta Anda. Setiap momen akan ditampilkan secara zig-zag dengan foto di undangan.</p>

                <div class="form-group">
                    <label class="form-label">Rangkaian Adat (Opsional)</label>
                    <textarea name="adat_notes" class="form-control" rows="4" placeholder="Contoh: Siraman — 27 Maret 2026, 09.00 WIB">{{ old('adat_notes') }}</textarea>
                    <small style="color:var(--gray-500)">Hanya tampil di template adat jika diisi.</small>
                </div>

                <div id="milestone-list"></div>

                <button type="button" onclick="addMilestone()" style="display:inline-flex;align-items:center;gap:0.5rem;padding:0.6rem 1.5rem;background:var(--primary);color:#fff;border:none;border-radius:8px;cursor:pointer;font-size:0.9rem;margin-bottom:1rem">
                    <i class="fas fa-plus"></i> Tambah Momen
                </button>
                <small style="display:block;color:var(--gray-500)">Bisa dikosongkan — atau isi cerita cinta sekarang untuk langsung ditampilkan di undangan.</small>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('dashboard.invitations.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Undangan</button>
    </div>
</form>

<script>
let milestoneIndex = 0;

function addMilestone() {
    const idx = milestoneIndex++;
    const html = `
    <div class="milestone-item" style="background:#f8f9fa;border:1px solid #e0e0e0;border-radius:10px;padding:1.25rem;margin-bottom:1rem;position:relative">
        <button type="button" onclick="removeMilestone(this)" style="position:absolute;top:0.75rem;right:0.75rem;background:#ef4444;color:#fff;border:none;border-radius:6px;padding:0.3rem 0.7rem;cursor:pointer;font-size:0.8rem"><i class="fas fa-trash"></i> Hapus</button>
        <div class="form-grid-2 milestone-item-grid" style="margin-bottom:0.75rem">
            <div class="form-group" style="margin:0">
                <label class="form-label">Judul Momen</label>
                <input type="text" name="milestones[${idx}][title]" class="form-control" placeholder="Contoh: Pertama Bertemu">
            </div>
            <div class="form-group" style="margin:0">
                <label class="form-label">Tanggal</label>
                <input type="text" name="milestones[${idx}][date]" class="form-control" placeholder="Contoh: Januari 2022">
            </div>
        </div>
        <div class="form-group" style="margin-bottom:0.75rem">
            <label class="form-label">Deskripsi / Keterangan</label>
            <textarea name="milestones[${idx}][description]" class="form-control" rows="2" placeholder="Ceritakan momen ini..."></textarea>
        </div>
        <div class="form-group" style="margin:0">
            <label class="form-label">Foto Momen</label>
            <input type="hidden" name="milestones[${idx}][existing_photo]" value="">
            <input type="file" name="milestones[${idx}][photo]" class="form-control" accept="image/*">
        </div>
    </div>`;
    document.getElementById('milestone-list').insertAdjacentHTML('beforeend', html);
}

function removeMilestone(btn) {
    btn.closest('.milestone-item').remove();
}
</script>
@endsection
