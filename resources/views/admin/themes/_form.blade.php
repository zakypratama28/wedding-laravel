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
        @foreach(['elegant','minimalist','rustic','modern','traditional','floral'] as $cat)
            <option value="{{ $cat }}" {{ old('category', $theme->category ?? '') === $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
        @endforeach
    </select>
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
