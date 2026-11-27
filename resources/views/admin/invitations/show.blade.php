@extends('layouts.admin')
@section('title','Detail Undangan')
@section('page_title','Detail Undangan')

@section('content')
<div class="page-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem">
    <h2 class="page-title">{{ $invitation->couple_title }}</h2>
    <div style="display:flex;gap:.75rem">
        <a href="{{ route('admin.invitations.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
        <form method="POST" action="{{ route('admin.invitations.destroy', $invitation) }}" onsubmit="return confirm('Hapus undangan ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm" style="background:var(--danger);color:#fff"><i class="fas fa-trash"></i> Hapus</button>
        </form>
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem">

    <div style="display:flex;flex-direction:column;gap:1.5rem">

        <div class="card">
            <div class="card-body">
                <h3 style="font-size:1rem;font-weight:600;margin:0 0 1rem;border-bottom:1px solid var(--gray-200,#e5e7eb);padding-bottom:.75rem">
                    <i class="fas fa-heart" style="color:var(--gold,#d4af37);margin-right:.5rem"></i>Informasi Mempelai
                </h3>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
                    <div>
                        <div style="font-size:.75rem;color:var(--gray-400,#9ca3af);text-transform:uppercase;letter-spacing:.05em;margin-bottom:.25rem">Mempelai Wanita</div>
                        <div style="font-weight:600">{{ $invitation->bride_name }}</div>
                        @if($invitation->bride_father || $invitation->bride_mother)
                        <div style="font-size:.875rem;color:var(--gray-500)">
                            Putri dari {{ $invitation->bride_father ?? '—' }}
                            @if($invitation->bride_mother) &amp; {{ $invitation->bride_mother }}@endif
                        </div>
                        @endif
                    </div>
                    <div>
                        <div style="font-size:.75rem;color:var(--gray-400,#9ca3af);text-transform:uppercase;letter-spacing:.05em;margin-bottom:.25rem">Mempelai Pria</div>
                        <div style="font-weight:600">{{ $invitation->groom_name }}</div>
                        @if($invitation->groom_father || $invitation->groom_mother)
                        <div style="font-size:.875rem;color:var(--gray-500)">
                            Putra dari {{ $invitation->groom_father ?? '—' }}
                            @if($invitation->groom_mother) &amp; {{ $invitation->groom_mother }}@endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h3 style="font-size:1rem;font-weight:600;margin:0 0 1rem;border-bottom:1px solid var(--gray-200,#e5e7eb);padding-bottom:.75rem">
                    <i class="fas fa-calendar-alt" style="color:var(--gold,#d4af37);margin-right:.5rem"></i>Tanggal &amp; Venue
                </h3>
                <div style="display:flex;flex-direction:column;gap:.75rem">
                    @if($invitation->akad_date)
                    <div style="display:flex;gap:1rem">
                        <div style="width:100px;color:var(--gray-400,#9ca3af);font-size:.875rem">Akad Nikah</div>
                        <div>{{ $invitation->akad_date->format('d M Y') }} {{ $invitation->akad_time ? '— '.substr($invitation->akad_time,0,5) : '' }}</div>
                    </div>
                    @endif
                    @if($invitation->wedding_date)
                    <div style="display:flex;gap:1rem">
                        <div style="width:100px;color:var(--gray-400,#9ca3af);font-size:.875rem">Resepsi</div>
                        <div>{{ $invitation->wedding_date->format('d M Y') }} {{ $invitation->wedding_time ? '— '.substr($invitation->wedding_time,0,5) : '' }}</div>
                    </div>
                    @endif
                    @if($invitation->venue_name)
                    <div style="display:flex;gap:1rem">
                        <div style="width:100px;color:var(--gray-400,#9ca3af);font-size:.875rem">Venue</div>
                        <div>
                            {{ $invitation->venue_name }}
                            @if($invitation->venue_address)<div style="font-size:.875rem;color:var(--gray-500)">{{ $invitation->venue_address }}</div>@endif
                            @if($invitation->venue_map_link)<a href="{{ Str::startsWith($invitation->venue_map_link, ['http://', 'https://']) ? $invitation->venue_map_link : '#' }}" target="_blank" style="font-size:.8rem">Lihat Maps</a>@endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        @if($invitation->guests->count())
        <div class="card">
            <div class="card-body p-0">
                <div style="padding:1rem;border-bottom:1px solid var(--gray-200,#e5e7eb)">
                    <h3 style="font-size:1rem;font-weight:600;margin:0">
                        <i class="fas fa-users" style="color:var(--gold,#d4af37);margin-right:.5rem"></i>Tamu ({{ $invitation->guests->count() }})
                    </h3>
                </div>
                <table class="data-table">
                    <thead>
                        <tr><th>Nama</th><th>Telepon</th><th>RSVP</th><th>Hadir</th></tr>
                    </thead>
                    <tbody>
                        @foreach($invitation->guests as $guest)
                        <tr>
                            <td>{{ $guest->name }}</td>
                            <td style="font-size:.875rem">{{ $guest->phone ?? '-' }}</td>
                            <td><span class="badge badge-{{ $guest->rsvp_badge }}">{{ $guest->rsvp_label }}</span></td>
                            <td>{{ $guest->attending_count }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

    </div>

    <div style="display:flex;flex-direction:column;gap:1.5rem">

        <div class="card">
            <div class="card-body">
                <h3 style="font-size:1rem;font-weight:600;margin:0 0 1rem">Info Undangan</h3>
                <div style="display:flex;flex-direction:column;gap:.75rem;font-size:.9rem">
                    <div>
                        <div style="font-size:.75rem;color:var(--gray-400);margin-bottom:.2rem">Kode Undangan</div>
                        <code style="font-size:.9rem;font-weight:600">{{ $invitation->invitation_code }}</code>
                    </div>
                    <div>
                        <div style="font-size:.75rem;color:var(--gray-400);margin-bottom:.2rem">Status</div>
                        <span class="badge badge-{{ $invitation->status === 'published' ? 'success' : 'warning' }}">{{ ucfirst($invitation->status) }}</span>
                    </div>
                    <div>
                        <div style="font-size:.75rem;color:var(--gray-400);margin-bottom:.2rem">Pengguna</div>
                        <div>{{ $invitation->user?->name ?? '-' }}</div>
                        <div style="font-size:.8rem;color:var(--gray-400)">{{ $invitation->user?->email }}</div>
                    </div>
                    <div>
                        <div style="font-size:.75rem;color:var(--gray-400);margin-bottom:.2rem">Tema</div>
                        <div>{{ $invitation->theme?->name ?? 'Tidak ada tema' }}</div>
                    </div>
                    <div>
                        <div style="font-size:.75rem;color:var(--gray-400);margin-bottom:.2rem">Total Dilihat</div>
                        <div>{{ number_format($invitation->views_count) }} kali</div>
                    </div>
                    <div>
                        <div style="font-size:.75rem;color:var(--gray-400);margin-bottom:.2rem">Dibuat</div>
                        <div>{{ $invitation->created_at->format('d M Y H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if($invitation->guests->count())
        <div class="card">
            <div class="card-body">
                <h3 style="font-size:1rem;font-weight:600;margin:0 0 1rem">Statistik RSVP</h3>
                @php
                    $total        = $invitation->guests->count();
                    $attending    = $invitation->guests->where('rsvp_status','attending')->count();
                    $notAttending = $invitation->guests->where('rsvp_status','not_attending')->count();
                    $maybe        = $invitation->guests->where('rsvp_status','maybe')->count();
                    $pending      = $invitation->guests->where('rsvp_status','pending')->count();
                @endphp
                <div style="display:flex;flex-direction:column;gap:.5rem;font-size:.9rem">
                    <div style="display:flex;justify-content:space-between"><span>Total Tamu</span><strong>{{ $total }}</strong></div>
                    <div style="display:flex;justify-content:space-between"><span style="color:#15803d">Hadir</span><strong>{{ $attending }}</strong></div>
                    <div style="display:flex;justify-content:space-between"><span style="color:#b91c1c">Tidak Hadir</span><strong>{{ $notAttending }}</strong></div>
                    <div style="display:flex;justify-content:space-between"><span style="color:#d97706">Mungkin Hadir</span><strong>{{ $maybe }}</strong></div>
                    <div style="display:flex;justify-content:space-between"><span style="color:var(--gray-400)">Menunggu</span><strong>{{ $pending }}</strong></div>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
