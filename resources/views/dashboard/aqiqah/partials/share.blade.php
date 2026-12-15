@php
    $compact = $compact ?? false;
    $shareUrl = route('aqiqah.show', $aqiqah->invitation_code);
    $waShareUrl = 'https://wa.me/?text='.rawurlencode($aqiqah->whatsappMessage());
@endphp

@if($aqiqah->status === 'published')
    @if($compact)
        <a href="{{ $waShareUrl }}" target="_blank" rel="noopener" class="btn btn-sm" style="background:#25d366;color:#fff" title="Bagikan ke WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
        <button type="button" class="btn btn-sm btn-outline js-copy-aqiqah-link" data-link="{{ $shareUrl }}" title="Salin Link Undangan">
            <i class="fas fa-link"></i>
        </button>
    @else
        <a href="{{ $waShareUrl }}" target="_blank" rel="noopener" class="btn btn-sm" style="background:#25d366;color:#fff">
            <i class="fab fa-whatsapp"></i> Bagikan ke WhatsApp
        </a>
        <button type="button" class="btn btn-sm btn-outline js-copy-aqiqah-link" data-link="{{ $shareUrl }}">
            <i class="fas fa-link"></i> Salin Link
        </button>
    @endif
@elseif(! $compact)
    <span class="badge badge-warning" style="white-space:nowrap">Publish dulu untuk membagikan</span>
@endif

@once
@push('scripts')
<script>
document.addEventListener('click', function (event) {
    const button = event.target.closest('.js-copy-aqiqah-link');
    if (!button) return;
    navigator.clipboard.writeText(button.dataset.link);
    button.innerHTML = '<i class="fas fa-check"></i> Tersalin';
});
</script>
@endpush
@endonce
