<div class="form-group">
    <label class="form-label">Nama Tema *</label>
    <input type="text" name="name" class="form-control @error('name') error @enderror"
           value="{{ old('name', $theme->name ?? '') }}" placeholder="Nama tema" required>
    @error('name')<span class="form-text error">{{ $message }}</span>@enderror
</div>
<div class="form-group">
    <label class="form-label">Deskripsi</label>
    <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi tema">{{ old('description', $theme->description ?? '') }}</textarea>
</div>
<div class="form-group">
    <label class="form-label">Kategori *</label>
    <select name="category" class="form-control" required>
        @foreach(\App\Models\InvitationTheme::CATEGORIES as $cat => $label)
            <option value="{{ $cat }}" {{ old('category', $theme->category ?? '') === $cat ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
</div>
<div class="form-group">
    <label class="form-label">Jenis Acara *</label>
    <select name="event_type" class="form-control" required>
        @foreach(\App\Models\InvitationTheme::EVENT_TYPES as $type => $typeLabel)
            <option value="{{ $type }}" {{ old('event_type', $theme->event_type ?? 'wedding') === $type ? 'selected' : '' }}>{{ $typeLabel }}</option>
        @endforeach
    </select>
</div>
<div class="form-group">
    <label class="form-label">Template Undangan *</label>
    <select name="template_file" class="form-control @error('template_file') error @enderror" required>
        @foreach(\App\Models\InvitationTheme::EVENT_TYPES as $type => $typeLabel)
            <optgroup label="Template {{ $typeLabel }}">
                @foreach(\App\Models\InvitationTheme::availableTemplates($type) as $template)
                    <option value="{{ $template }}" {{ old('template_file', $theme->template_file ?? 'elegant-gold') === $template ? 'selected' : '' }}>
                        {{ ucwords(str_replace('-', ' ', $template)) }}
                    </option>
                @endforeach
            </optgroup>
        @endforeach
    </select>
    <small style="color:var(--gray-500)">Template Blade yang dipakai di undangan live.</small>
    @error('template_file')<span class="form-text error">{{ $message }}</span>@enderror
</div>
<div class="form-group">
    <label class="form-label">Thumbnail Tema</label>
    @if(!empty($theme->thumbnail))
        <div style="margin-bottom:.75rem">
            <img src="{{ asset('assets/img/'.$theme->thumbnail) }}" alt="{{ $theme->name }}" style="width:140px;border-radius:8px">
        </div>
    @endif
    <input type="file" name="thumbnail" class="form-control @error('thumbnail') error @enderror" accept="image/jpeg,image/png,image/webp">
    <small style="color:var(--gray-500)">JPG/PNG/WebP, maks. 2 MB. Kosongkan bila tidak ingin mengganti.</small>
    @error('thumbnail')<span class="form-text error">{{ $message }}</span>@enderror
</div>
<div class="form-group">
    <label class="form-label">Harga (Rp)</label>
    <input type="number" name="price" class="form-control" value="{{ old('price', $theme->price ?? 0) }}" min="0" step="1000">
</div>
<div style="display:flex;gap:2rem;margin-top:1rem">
    <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
        <input type="checkbox" name="is_premium" value="1" {{ old('is_premium', $theme->is_premium ?? false) ? 'checked' : '' }}>
        <span class="form-label" style="margin:0">Premium</span>
    </label>
    <label style="display:flex;align-items:center;gap:.5rem;cursor:pointer">
        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $theme->is_active ?? true) ? 'checked' : '' }}>
        <span class="form-label" style="margin:0">Aktif</span>
    </label>
</div>
