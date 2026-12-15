@php
    $isEdit = isset($aqiqah);
    $statusClass = $isEdit
        ? ($aqiqah->status === 'published' ? 'success' : ($aqiqah->status === 'expired' ? 'danger' : 'warning'))
        : 'warning';

    $tabs = [
        ['bayi', 'Buah Hati', 'fa-baby'],
        ['orangtua', 'Orang Tua', 'fa-heart'],
        ['acara', 'Acara', 'fa-calendar-alt'],
        ['tema', 'Tema & Quotes', 'fa-palette'],
        ['foto', 'Foto & Musik', 'fa-images'],
        ['hadiah', 'Kado', 'fa-gift'],
    ];

    if ($isEdit) {
        $tabs[] = ['status', 'Publikasi', 'fa-bullhorn'];
    }
@endphp

<div class="editor-bar">
    <div class="editor-bar-main">
        <a href="{{ route('dashboard.aqiqah.index') }}" class="editor-back" title="Kembali ke daftar undangan aqiqah">
            <i class="fas fa-arrow-left"></i>
        </a>

        <div class="editor-heading">
            <span class="editor-kicker">{{ $isEdit ? 'Editor Undangan Aqiqah' : 'Undangan Aqiqah Baru' }}</span>
            <div class="editor-heading-row">
                <strong>{{ $isEdit ? $aqiqah->baby_name : 'Lengkapi data buah hati Anda' }}</strong>
                @if($isEdit)
                    <span class="badge badge-{{ $statusClass }}">{{ ucfirst($aqiqah->status) }}</span>
                @endif
            </div>
        </div>

        <div class="editor-actions">
            @if($isEdit)
                <a href="{{ route('aqiqah.show', $aqiqah->invitation_code) }}" target="_blank" class="btn btn-sm btn-outline" title="Preview undangan">
                    <i class="fas fa-eye"></i> Preview
                </a>
                @include('dashboard.aqiqah.partials.share', ['aqiqah' => $aqiqah, 'compact' => true])
            @endif

            <button type="submit" form="aqiqahForm" class="btn btn-sm btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>

            @if($isEdit && $aqiqah->status !== 'published')
                <button type="submit" form="aqiqahForm" data-publish class="btn btn-sm btn-publish">
                    <i class="fas fa-rocket"></i> Publish
                </button>
            @endif
        </div>
    </div>

    <nav class="editor-tabs" aria-label="Bagian editor undangan aqiqah">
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
