@extends('layouts.dashboard')
@section('title','RSVP Tracker')
@section('page_title','RSVP Tracker')

@section('content')
<div class="page-header">
    <h2 class="page-title">RSVP Tracker</h2>
</div>

<div style="display:flex;gap:.5rem;margin-bottom:1.25rem;flex-wrap:wrap">
    <a href="{{ route('dashboard.rsvp.index', ['type' => 'wedding']) }}" class="btn btn-sm {{ ($type ?? 'wedding') === 'wedding' ? 'btn-primary' : 'btn-outline' }}">
        <i class="fas fa-heart"></i> Pernikahan
    </a>
    <a href="{{ route('dashboard.rsvp.index', ['type' => 'aqiqah']) }}" class="btn btn-sm {{ ($type ?? 'wedding') === 'aqiqah' ? 'btn-primary' : 'btn-outline' }}">
        <i class="fas fa-baby"></i> Aqiqah
    </a>
</div>

@if($invitations->isEmpty())
    <div class="card"><div class="empty-state">
        <i class="fas fa-envelope"></i>
        <h4>Belum Ada Undangan {{ ($type ?? 'wedding') === 'aqiqah' ? 'Aqiqah' : 'Pernikahan' }}</h4>
        <a href="{{ ($type ?? 'wedding') === 'aqiqah' ? route('dashboard.aqiqah.create') : route('dashboard.invitations.create') }}" class="btn btn-primary">
            {{ ($type ?? 'wedding') === 'aqiqah' ? 'Buat Undangan Aqiqah' : 'Buat Undangan' }}
        </a>
    </div></div>
@else
{{-- Pilih Undangan --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET">
            <div style="display:flex;gap:1rem;align-items:center">
                <label class="form-label" style="margin:0;white-space:nowrap">Pilih Undangan:</label>
                <select name="invitation_id" class="form-control" onchange="this.form.submit()">
                    @foreach($invitations as $inv)
                        <option value="{{ $inv->id }}" {{ $invitation?->id == $inv->id ? 'selected' : '' }}>
                            {{ $inv->display_title }} — {{ (($type ?? 'wedding') === 'aqiqah' ? $inv->event_date : $inv->wedding_date)?->format('d M Y') ?? 'Tanggal belum diset' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>
</div>

@if($invitation)
{{-- Stats RSVP --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem">
    @foreach([
        ['Jumlah Tamu',   $stats['total'],         'fas fa-users',        'primary'],
        ['Hadir',         $stats['attending'],      'fas fa-check-circle', 'success'],
        ['Tidak Hadir',   $stats['not_attending'],  'fas fa-times-circle', 'danger'],
        ['Menunggu',      $stats['pending'],         'fas fa-clock',        'warning'],
    ] as [$label, $val, $icon, $color])
    <div class="stat-card">
        <div class="stat-card-icon {{ $color }}"><i class="{{ $icon }}"></i></div>
        <div class="stat-card-body">
            <div class="stat-card-value">{{ $val }}</div>
            <div class="stat-card-label">{{ $label }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="card">
    <div class="card-body p-0">
        @if($guests->isEmpty())
            <div class="empty-state"><i class="fas fa-users"></i><h4>Belum Ada Tamu</h4></div>
        @else
        <div class="table-wrapper">
            <table class="data-table">
                <thead><tr><th>Nama Tamu</th><th>Status RSVP</th><th>Jml Hadir</th><th>Diperbarui</th><th>Ubah Status</th></tr></thead>
                <tbody>
                    @foreach($guests as $guest)
                    <tr>
                        <td data-label="Nama Tamu">
                            <div>
                                <div style="font-weight:600">{{ $guest->name }}</div>
                                <div style="font-size:.8rem;color:var(--gray-500)">{{ $guest->phone }}</div>
                            </div>
                        </td>
                        <td data-label="Status RSVP"><span class="badge badge-{{ $guest->rsvp_badge }}">{{ $guest->rsvp_label }}</span></td>
                        <td data-label="Jml Hadir">{{ $guest->attending_count }} orang</td>
                        <td data-label="Diperbarui">{{ $guest->responded_at?->format('d M Y') ?? '-' }}</td>
                        <td data-label="Ubah Status">
                            <form method="POST" action="{{ route('dashboard.rsvp.update', $guest) }}" style="display:flex;gap:.5rem">
                                @csrf @method('PUT')
                                <select name="rsvp_status" class="form-control form-control-sm" style="width:auto;font-size:.875rem;padding:.375rem .75rem">
                                    <option value="pending"       {{ $guest->rsvp_status==='pending'       ?'selected':'' }}>Menunggu</option>
                                    <option value="attending"     {{ $guest->rsvp_status==='attending'     ?'selected':'' }}>Hadir</option>
                                    <option value="not_attending" {{ $guest->rsvp_status==='not_attending' ?'selected':'' }}>Tidak Hadir</option>
                                    <option value="maybe"         {{ $guest->rsvp_status==='maybe'         ?'selected':'' }}>Mungkin</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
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
@endif
@endif
@endsection
