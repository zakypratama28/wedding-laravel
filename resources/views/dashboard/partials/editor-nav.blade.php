@php
    $isEdit = isset($invitation);
    $statusClass = $isEdit
        ? ($invitation->status === 'published' ? 'success' : ($invitation->status === 'expired' ? 'danger' : 'warning'))
        : 'warning';

    $tabs = [
        ['mempelai', 'Mempelai', 'fa-heart'],
        ['acara', 'Acara', 'fa-calendar-alt'],
        ['lokasi', 'Lokasi & Tema', 'fa-map-marker-alt'],
        ['foto', 'Foto & Musik', 'fa-images'],
        ['hadiah', 'Hadiah', 'fa-gift'],
        ['cerita', 'Cerita', 'fa-book-open'],
    ];

    if ($isEdit) {
        $tabs[] = ['status', 'Publikasi', 'fa-bullhorn'];
    }
@endphp

<div class="editor-bar">
    <div class="editor-bar-main">
        <a href="{{ route('dashboard.invitations.index') }}" class="editor-back" title="Kembali ke daftar undangan">
            <i class="fas fa-arrow-left"></i>
        </a>

        <div class="editor-heading">
            <span class="editor-kicker">{{ $isEdit ? 'Editor Undangan' : 'Undangan Baru' }}</span>
            <div class="editor-heading-row">
                <strong>{{ $isEdit ? $invitation->couple_title : 'Lengkapi data pernikahan Anda' }}</strong>
                @if($isEdit)
                    <span class="badge badge-{{ $statusClass }}">{{ ucfirst($invitation->status) }}</span>
                @endif
            </div>
        </div>

        <div class="editor-actions">
            @if($isEdit)
                <a href="{{ route('invitation.show', $invitation->invitation_code) }}" target="_blank" class="btn btn-sm btn-outline" title="Preview undangan">
                    <i class="fas fa-eye"></i> Preview
                </a>
                @include('dashboard.partials.share', ['invitation' => $invitation, 'compact' => true])
            @endif

            <button type="submit" form="invitationForm" class="btn btn-sm btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>

            @if($isEdit && $invitation->status !== 'published')
                <button type="submit" form="invitationForm" data-publish class="btn btn-sm btn-publish">
                    <i class="fas fa-rocket"></i> Publish
                </button>
            @endif
        </div>
    </div>

    <nav class="editor-tabs" aria-label="Bagian editor undangan">
        @foreach($tabs as [$id, $label, $icon])
            <a href="#section-{{ $id }}" class="editor-tab">
                <i class="fas {{ $icon }}"></i> {{ $label }}
            </a>
        @endforeach
    </nav>
</div>

@push('scripts')
<script>
(function () {
    const tabs = Array.from(document.querySelectorAll('.editor-tab'));
    const sections = tabs
        .map(tab => document.querySelector(tab.getAttribute('href')))
        .filter(Boolean);

    if ('IntersectionObserver' in window && sections.length) {
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                tabs.forEach(tab => {
                    tab.classList.toggle('active', tab.getAttribute('href') === '#' + entry.target.id);
                });
            });
        }, { rootMargin: '-180px 0px -55% 0px', threshold: 0 });

        sections.forEach(section => observer.observe(section));
    }

    document.querySelectorAll('input[type=file][accept*="image"]').forEach(input => {
        input.addEventListener('change', () => {
            const file = input.files && input.files[0];
            if (!file || !file.type.startsWith('image/')) return;

            let preview = input.parentElement.querySelector('img.upload-preview');
            if (!preview) {
                preview = document.createElement('img');
                preview.className = 'upload-preview';
                preview.alt = 'Pratinjau foto';
                input.insertAdjacentElement('afterend', preview);
            }
            preview.src = URL.createObjectURL(file);
        });
    });

    document.querySelectorAll('[data-publish]').forEach(button => {
        button.addEventListener('click', () => {
            const status = document.querySelector('select[name="status"]');
            if (status) status.value = 'published';
        });
    });
})();
</script>
@endpush
