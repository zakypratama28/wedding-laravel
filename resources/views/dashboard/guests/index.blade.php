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
                        <tr>
                            <td>
                                <div style="font-weight:600">{{ $guest->name }}</div>
                                <div style="font-size:.8rem;color:var(--gray-500)">{{ $guest->email }}</div>
                            </td>
                            <td>
                                @if($guest->phone)
                                    <a href="{{ $guest->whatsapp_link }}" target="_blank" class="btn btn-sm" style="background:#25d366;color:#fff;padding:.25rem .6rem">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>
                                @else
                                    <span style="color:var(--gray-400)">-</span>
                                @endif
                            </td>
                            <td><span class="badge badge-{{ $guest->rsvp_badge }}">{{ $guest->rsvp_label }}</span></td>
                            <td>{{ $guest->attending_count }} orang</td>
                            <td>
                                <form method="POST" action="{{ route('dashboard.guests.destroy', $guest) }}" onsubmit="return confirm('Hapus tamu ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="background:var(--danger);color:#fff"><i class="fas fa-trash"></i></button>
                                </form>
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
@endsection
