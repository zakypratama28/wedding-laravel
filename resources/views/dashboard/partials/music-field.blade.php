@php
    $musicValue = old('custom_music', isset($invitation) ? $invitation->custom_music : null);
    $musicPreview = null;

    if ($musicValue) {
        if (str_starts_with($musicValue, 'http')) {
            $musicPreview = $musicValue;
        } elseif (str_starts_with($musicValue, 'music/') || str_starts_with($musicValue, 'storage/')) {
            $musicPreview = asset($musicValue);
        } else {
            $musicPreview = asset('storage/'.$musicValue);
        }
    }
@endphp

<div class="form-group">
    <label class="form-label" for="customMusicUrl">Lagu / Musik Latar (URL MP3 / M4A)</label>
    <input type="text" id="customMusicUrl" name="custom_music"
           class="form-control @error('custom_music') error @enderror"
           value="{{ $musicValue }}" placeholder="https://... (opsional)">

    <div style="margin-top:.6rem">
        <label class="form-label" for="musicFile" style="font-size:.85rem">Atau upload file musik (MP3 / M4A, maks. 10 MB)</label>
        <input type="file" id="musicFile" name="music_file"
               class="form-control @error('music_file') error @enderror"
               accept=".mp3,.m4a,audio/mpeg,audio/mp4">
    </div>

    <div style="display:flex;gap:.5rem;align-items:center;flex-wrap:wrap;margin-top:.65rem">
        <button type="button" id="useDefaultMusic" class="btn btn-sm btn-outline">
            <i class="fas fa-undo"></i> Gunakan Musik Bawaan
        </button>
        <span id="musicStatus" style="font-size:.8rem;color:var(--gray-500)">
            {{ $musicPreview ? 'Musik khusus aktif' : 'Memakai musik bawaan tema' }}
        </span>
    </div>

    <input type="hidden" name="remove_music" id="removeMusic" value="{{ old('remove_music', 0) }}">

    <audio id="currentMusicPreview" controls preload="none" style="width:100%;margin-top:.75rem"
           @if($musicPreview) src="{{ $musicPreview }}" @else hidden @endif></audio>

    @error('custom_music')<span class="form-text error">{{ $message }}</span>@enderror
    @error('music_file')<span class="form-text error">{{ $message }}</span>@enderror

    <small style="color:var(--gray-500)">
        Kosongkan atau klik tombol di atas untuk memakai lagu bawaan tema. Musik berputar setelah tamu klik Buka Undangan.
    </small>
</div>

@once
@push('scripts')
<script>
(function () {
    const urlInput = document.getElementById('customMusicUrl');
    const fileInput = document.getElementById('musicFile');
    const removeInput = document.getElementById('removeMusic');
    const defaultButton = document.getElementById('useDefaultMusic');
    const status = document.getElementById('musicStatus');
    const audio = document.getElementById('currentMusicPreview');

    if (!urlInput || !fileInput || !defaultButton) return;

    fileInput.addEventListener('change', function () {
        const file = fileInput.files && fileInput.files[0];
        if (!file) return;

        urlInput.value = '';
        if (removeInput) removeInput.value = '0';
        if (status) status.textContent = 'File musik baru siap disimpan';

        if (audio) {
            audio.src = URL.createObjectURL(file);
            audio.hidden = false;
        }
    });

    defaultButton.addEventListener('click', function () {
        urlInput.value = '';
        fileInput.value = '';
        if (removeInput) removeInput.value = '1';
        if (status) status.textContent = 'Akan memakai musik bawaan tema';

        if (audio) {
            audio.pause();
            audio.removeAttribute('src');
            audio.hidden = true;
        }
    });
})();
</script>
@endpush
@endonce
