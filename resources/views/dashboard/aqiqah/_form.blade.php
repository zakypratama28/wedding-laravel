@php
    $isEdit = isset($aqiqah);
    $selectedTheme = old('theme_id', $isEdit ? $aqiqah->theme_id : request('theme_id'));
    $val = fn ($field, $default = '') => old($field, $isEdit ? $aqiqah->{$field} : $default);
@endphp

<form id="aqiqahForm" method="POST" action="{{ $isEdit ? route('dashboard.aqiqah.update', $aqiqah) : route('dashboard.aqiqah.store') }}" enctype="multipart/form-data">
    @csrf
    @if($isEdit) @method('PUT') @endif

    <div class="form-grid-2">
        {{-- Buah Hati --}}
        <div class="card form-grid-span-2" id="section-bayi">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-baby text-primary"></i> Profil Buah Hati</h3></div>
            <div class="card-body form-grid-2">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap Anak *</label>
                    <input type="text" name="baby_name" class="form-control @error('baby_name') error @enderror" value="{{ $val('baby_name') }}" placeholder="Contoh: Muhammad Rayyan" required>
                    @error('baby_name')<span class="form-text error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Panggilan</label>
                    <input type="text" name="baby_nickname" class="form-control" value="{{ $val('baby_nickname') }}" placeholder="Contoh: Rayyan">
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="baby_gender" class="form-control">
                        <option value="">Tidak disebutkan</option>
                        <option value="L" {{ $val('baby_gender') === 'L' ? 'selected' : '' }}>Laki-laki (Putra)</option>
                        <option value="P" {{ $val('baby_gender') === 'P' ? 'selected' : '' }}>Perempuan (Putri)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Anak Ke-</label>
                    <select name="child_order" class="form-control">
                        <option value="">Tidak disebutkan</option>
                        @for($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" {{ (string) $val('child_order') === (string) $i ? 'selected' : '' }}>Anak ke-{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="baby_birth_date" class="form-control" value="{{ old('baby_birth_date', $isEdit ? $aqiqah->baby_birth_date?->format('Y-m-d') : '') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="baby_birth_place" class="form-control" value="{{ $val('baby_birth_place') }}" placeholder="Contoh: Bandung">
                </div>
                <div class="form-group form-grid-span-2">
                    <label class="form-label">Foto Buah Hati (opsional)</label>
                    @if($isEdit && $aqiqah->baby_photo_url)
                        <div style="margin-bottom:.75rem">
                            <img src="{{ $aqiqah->baby_photo_url }}" alt="Foto {{ $aqiqah->baby_name }}" style="width:120px;height:150px;object-fit:cover;border-radius:10px;border:1px solid #ddd">
                        </div>
                    @endif
                    <input type="file" name="baby_photo" class="form-control" accept="image/*">
                    <small style="color:var(--gray-500)">Opsional. Undangan tetap rapi tanpa foto buah hati.</small>
                </div>
            </div>
        </div>

        {{-- Orang Tua & Doa --}}
        <div class="card form-grid-span-2" id="section-orangtua">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-heart text-primary"></i> Orang Tua, Arti Nama & Harapan</h3></div>
            <div class="card-body form-grid-2">
                <div class="form-group">
                    <label class="form-label">Nama Ayah</label>
                    <input type="text" name="father_name" class="form-control" value="{{ $val('father_name') }}" placeholder="Contoh: Ardi Pratama">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Ibu</label>
                    <input type="text" name="mother_name" class="form-control" value="{{ $val('mother_name') }}" placeholder="Contoh: Salsabila Putri">
                </div>
                <div class="form-group form-grid-span-2">
                    <label class="form-label">Arti Nama Anak (opsional)</label>
                    <textarea name="name_meaning" class="form-control" rows="3" placeholder="Contoh: Rayyan berarti pemberani yang membawa kebaikan...">{{ $val('name_meaning') }}</textarea>
                </div>
                <div class="form-group form-grid-span-2">
                    <label class="form-label">Doa & Harapan Orang Tua (opsional)</label>
                    <textarea name="parents_message" class="form-control" rows="3" placeholder="Tuliskan doa dan harapan untuk si kecil...">{{ $val('parents_message') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Acara --}}
        <div class="card form-grid-span-2" id="section-acara">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-calendar-alt text-primary"></i> Detail Tasyakuran Aqiqah</h3></div>
            <div class="card-body form-grid-2">
                <div class="form-group">
                    <label class="form-label">Judul Acara</label>
                    <input type="text" name="event_title" class="form-control" value="{{ $val('event_title', 'Tasyakuran Aqiqah') }}" placeholder="Tasyakuran Aqiqah / Akikah / Tasmiyah">
                    <small style="color:var(--gray-500)">Bebas memakai istilah aqiqah, akikah, atau tasmiyah.</small>
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Acara</label>
                    <input type="date" name="event_date" class="form-control" value="{{ old('event_date', $isEdit ? $aqiqah->event_date?->format('Y-m-d') : '') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Waktu Acara</label>
                    <input type="time" name="event_time" class="form-control" value="{{ old('event_time', $isEdit ? substr((string) $aqiqah->event_time, 0, 5) : '10:00') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Tempat</label>
                    <input type="text" name="venue_name" class="form-control" value="{{ $val('venue_name') }}" placeholder="Contoh: Masjid Al-Falah / Rumah">
                </div>
                <div class="form-group form-grid-span-2">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="venue_address" class="form-control" rows="2" placeholder="Alamat lokasi acara">{{ $val('venue_address') }}</textarea>
                </div>
                <div class="form-group form-grid-span-2">
                    <label class="form-label">Link Google Maps (opsional)</label>
                    <input type="url" name="venue_map_link" class="form-control" value="{{ $val('venue_map_link') }}" placeholder="https://maps.google.com/...">
                </div>
                <div class="form-group form-grid-span-2">
                    <label class="form-label">Rangkaian Acara (opsional)</label>
                    <textarea name="event_notes" class="form-control" rows="4" placeholder="Contoh:&#10;09.00 — Penyembelihan & pembagian daging aqiqah&#10;10.00 — Tasyakuran & doa bersama">{{ $val('event_notes') }}</textarea>
                    <small style="color:var(--gray-500)">Satu baris satu agenda. Hanya tampil jika diisi.</small>
                </div>
            </div>
        </div>

        {{-- Tema & Quotes --}}
        <div class="card form-grid-span-2" id="section-tema">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-palette text-primary"></i> Tema & Ayat Pembuka</h3></div>
            <div class="card-body form-grid-2">
                <div class="form-group">
                    <label class="form-label">Tema Undangan Aqiqah</label>
                    <select name="theme_id" class="form-control">
                        <option value="">Pilih tema</option>
                        @foreach($themes as $theme)
                            <option value="{{ $theme->id }}" {{ (string) $selectedTheme === (string) $theme->id ? 'selected' : '' }}>{{ $theme->name }}</option>
                        @endforeach
                    </select>
                    @if($themes->isEmpty())
                        <small style="color:var(--danger)">Belum ada tema aqiqah aktif.</small>
                    @endif
                </div>
                <div class="form-group">
                    <label class="form-label">Ayat / Kutipan Pembuka (opsional)</label>
                    <textarea name="opening_quote" class="form-control" rows="3" placeholder="Kosongkan untuk memakai ayat bawaan template">{{ $val('opening_quote') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Foto & Musik --}}
        <div class="card form-grid-span-2" id="section-foto">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-images text-primary"></i> Foto Cover, Galeri & Musik</h3></div>
            <div class="card-body form-grid-2">
                <div class="form-group">
                    <label class="form-label">Foto Cover (opsional)</label>
                    @if($isEdit && $aqiqah->cover_photo_url)
                        <div style="margin-bottom:.75rem">
                            <img src="{{ $aqiqah->cover_photo_url }}" alt="Cover" style="width:100%;height:130px;object-fit:cover;border-radius:8px;border:1px solid #ddd">
                        </div>
                    @endif
                    <input type="file" name="cover_photo" class="form-control" accept="image/*">
                    <small style="color:var(--gray-500)">Dipakai sebagai latar cover bila disediakan.</small>
                </div>
                <div class="form-group">
                    <label class="form-label">Galeri Foto (opsional, maks. 8 foto per upload)</label>
                    @if($isEdit && count($aqiqah->gallery_photo_urls) > 0)
                        <div style="display:flex;gap:.6rem;flex-wrap:wrap;margin-bottom:.75rem">
                            @foreach($aqiqah->gallery_photo_urls as $imgUrl)
                                <img src="{{ $imgUrl }}" style="width:72px;height:72px;object-fit:cover;border-radius:8px;border:2px solid #ddd">
                            @endforeach
                        </div>
                    @endif
                    <input type="file" name="gallery_photos[]" class="form-control" accept="image/*" multiple>
                    <small style="color:var(--gray-500)">Pilih beberapa foto baru untuk ditambahkan ke galeri.</small>
                </div>
                <div class="form-group form-grid-span-2">
                    @include('dashboard.partials.music-field', ['invitation' => $isEdit ? $aqiqah : null])
                </div>
            </div>
        </div>

        {{-- Kado --}}
        <div class="card form-grid-span-2" id="section-hadiah">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-gift text-primary"></i> Kado / Amplop Digital (Opsional)</h3></div>
            <div class="card-body form-grid-3">
                <div class="form-group">
                    <label class="form-label">Nama Bank / E-Wallet</label>
                    <input type="text" name="bank_name" class="form-control" value="{{ $val('bank_name') }}" placeholder="Contoh: BCA / DANA">
                </div>
                <div class="form-group">
                    <label class="form-label">Nomor Rekening</label>
                    <input type="text" name="bank_account_number" class="form-control" value="{{ $val('bank_account_number') }}" placeholder="Contoh: 1234567890">
                </div>
                <div class="form-group">
                    <label class="form-label">Atas Nama</label>
                    <input type="text" name="bank_account_name" class="form-control" value="{{ $val('bank_account_name') }}" placeholder="Contoh: Salsabila Putri">
                </div>
            </div>
        </div>

        @if($isEdit)
            <div class="card form-grid-span-2" id="section-status">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-bullhorn text-primary"></i> Publikasi</h3></div>
                <div class="card-body">
                    <div class="form-group" style="max-width:320px">
                        <label class="form-label">Status Undangan</label>
                        <select name="status" class="form-control">
                            <option value="draft" {{ old('status', $aqiqah->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status', $aqiqah->status) === 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                        <small style="color:var(--gray-500)">Publish agar undangan bisa dibuka tamu dan link bisa dibagikan.</small>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="form-actions">
        <a href="{{ route('dashboard.aqiqah.index') }}" class="btn btn-outline">Batal</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan & Lanjutkan' }}</button>
    </div>
</form>
