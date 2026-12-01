@extends('layouts.dashboard')
@section('title', 'Daftar Tamu')
@section('page_title', 'Daftar Tamu')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Daftar Tamu</h2>
        <p class="page-subtitle">Undangan: <strong>{{ $invitation->couple_title }}</strong></p>
    </div>
    <a href="{{ route('dashboard.invitations.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

{{-- Add Guest Form --}}
<div class="card mb-4">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-user-plus text-primary"></i> Tambah Tamu</h3></div>
    <div class="card-body">
        <form method="POST" action="{{ route('dashboard.guests.store', $invitation) }}">
            @csrf
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1rem;align-items:end">
                <div class="form-group" style="margin:0">
                    <label class="form-label">Nama *</label>
                    <input type="text" name="name" class="form-control @error('name') error @enderror" placeholder="Nama tamu" value="{{ old('name') }}" required>
                </div>
                <div class="form-group" style="margin:0">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="Email tamu" value="{{ old('email') }}">
                </div>
                <div class="form-group" style="margin:0">
                    <label class="form-label">No. HP</label>
                    <input type="tel" name="phone" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}">
                </div>
                <div class="form-group" style="margin:0">
                    <label class="form-label">Jumlah Hadir</label>
                    <input type="number" name="attending_count" class="form-control" value="{{ old('attending_count', 1) }}" min="1" max="20">
                </div>
                <div style="margin:0">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus"></i> Tambah</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Guest Table --}}
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
        <h3 class="card-title">{{ $guests->total() }} Tamu Terdaftar</h3>
    </div>
    <div class="card-body p-0">
        @if($guests->isEmpty())
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <h4>Belum Ada Tamu</h4>
                <p>Tambahkan tamu undangan menggunakan form di atas.</p>
            </div>
        @else
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr><th>Nama</th><th>HP</th><th>RSVP</th><th>Hadir</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach($guests as $guest)
                        @php
                            $personalUrl = route('invitation.show', ['code' => $invitation->invitation_code, 'to' => $guest->name]);
                            $waMessage = rawurlencode("Halo {$guest->name},\n\nTanpa mengurangi rasa hormat, kami mengundang Anda untuk dapat menghadiri acara pernikahan kami:\n\n*{$invitation->couple_title}*\n\nDetail acara & lokasi dapat diakses melalui link undangan berikut:\n{$personalUrl}\n\nMerupakan suatu kebahagiaan bagi kami apabila Anda berkenan hadir dan memberikan doa restu. Terima kasih. 🙏💕");
                            $phoneClean = preg_replace('/[^0-9]/', '', $guest->phone ?? '');
                            if (str_starts_with($phoneClean, '0')) { $phoneClean = '62' . substr($phoneClean, 1); }
                            $waLink = $phoneClean ? "https://wa.me/{$phoneClean}?text={$waMessage}" : '#';
                        @endphp
                        <tr>
                            <td data-label="Nama">
                                <div>
                                    <div style="font-weight:600">{{ $guest->name }}</div>
                                    <div style="font-size:.8rem;color:var(--gray-500)">{{ $guest->email }}</div>
                                </div>
                            </td>
                            <td data-label="HP">
                                <div style="display:flex;gap:.3rem;align-items:center;flex-wrap:wrap">
                                    @if($guest->phone)
                                        <a href="{{ $waLink }}" target="_blank" class="btn btn-sm" style="background:#25d366;color:#fff;padding:.25rem .6rem;border-radius:4px" title="Kirim Undangan WhatsApp">
                                            <i class="fab fa-whatsapp"></i> Kirim WA
                                        </a>
                                    @else
                                        <span style="color:var(--gray-400)">-</span>
                                    @endif
                                    <button type="button" class="btn btn-sm btn-outline" onclick="navigator.clipboard.writeText('{{ $personalUrl }}');alert('Link undangan untuk {{ $guest->name }} berhasil disalin!')" title="Salin Link Undangan">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </td>
                            <td data-label="RSVP"><span class="badge badge-{{ $guest->rsvp_badge }}">{{ $guest->rsvp_label }}</span></td>
                            <td data-label="Hadir">{{ $guest->attending_count }} orang</td>
                            <td data-label="Aksi">
                                <div style="display:flex;gap:.4rem;flex-wrap:wrap">
                                    <form method="POST" action="{{ route('dashboard.guests.destroy', $guest) }}" onsubmit="return confirm('Hapus tamu ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm" style="background:var(--danger);color:#fff" title="Hapus"><i class="fas fa-trash"></i></button>
                                    </form>
                                    <button type="button" class="btn btn-sm btn-outline" title="Edit"
                                        onclick="openEditModal({
                                            id: {{ $guest->id }},
                                            name: {{ json_encode($guest->name) }},
                                            email: {{ json_encode($guest->email ?? '') }},
                                            phone: {{ json_encode($guest->phone ?? '') }},
                                            attending_count: {{ $guest->attending_count ?? 1 }},
                                            url: {{ json_encode(route('dashboard.guests.update', [$invitation, $guest])) }}
                                        })">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="padding:1rem">{{ $guests->links() }}</div>
        @endif
    </div>
</div>

{{-- Edit Guest Modal --}}
<div id="editGuestModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(0,0,0,.55);align-items:center;justify-content:center">
    <div style="background:#fff;border-radius:12px;padding:2rem;width:100%;max-width:480px;margin:1rem;box-shadow:0 20px 60px rgba(0,0,0,.3)">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
            <h3 style="margin:0;font-size:1.1rem;font-weight:600"><i class="fas fa-user-edit" style="color:var(--primary)"></i> Edit Tamu</h3>
            <button onclick="closeEditModal()" style="background:none;border:none;font-size:1.3rem;cursor:pointer;color:var(--gray-500)">&times;</button>
        </div>

        <form id="editGuestForm" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Nama *</label>
                <input type="text" id="edit_name" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email</label>
                <input type="email" id="edit_email" name="email" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">No. HP</label>
                <input type="tel" id="edit_phone" name="phone" class="form-control" placeholder="08xxxxxxxxxx">
            </div>
            <div class="form-group">
                <label class="form-label">Jumlah Hadir</label>
                <input type="number" id="edit_attending_count" name="attending_count" class="form-control" min="1" max="20">
            </div>

            <div style="display:flex;gap:1rem;margin-top:1.5rem">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <button type="button" onclick="closeEditModal()" class="btn btn-outline">Batal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEditModal(guest) {
    document.getElementById('edit_name').value           = guest.name;
    document.getElementById('edit_email').value          = guest.email;
    document.getElementById('edit_phone').value          = guest.phone;
    document.getElementById('edit_attending_count').value = guest.attending_count;
    document.getElementById('editGuestForm').action      = guest.url;
    const modal = document.getElementById('editGuestModal');
    modal.style.display = 'flex';
}
function closeEditModal() {
    document.getElementById('editGuestModal').style.display = 'none';
}
document.getElementById('editGuestModal').addEventListener('click', function(e) {
    if (e.target === this) closeEditModal();
});
</script>
@endpush
@endsection
