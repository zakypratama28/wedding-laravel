@extends('layouts.admin')
@section('title','Admin Dashboard')
@section('page_title','Dashboard Admin')

@section('content')
<div class="page-header">
    <h2 class="page-title">Overview Platform</h2>
</div>

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:1.5rem;margin-bottom:2rem">
    @foreach([
        ['fas fa-users','primary',$stats['total_users'],'Total Pengguna'],
        ['fas fa-user-plus','success',$stats['new_users_today'],'User Baru Hari Ini'],
        ['fas fa-envelope-open-text','info',$stats['total_invitations'],'Total Undangan'],
        ['fas fa-check-circle','accent',$stats['published_invitations'],'Undangan Aktif'],
        ['fas fa-palette','warning',$stats['total_themes'],'Tema Tersedia'],
        ['fas fa-user-friends','secondary',$stats['total_guests'],'Total Tamu'],
    ] as [$icon,$color,$val,$label])
    <div class="stat-card">
        <div class="stat-card-icon {{ $color }}"><i class="{{ $icon }}"></i></div>
        <div class="stat-card-body">
            <div class="stat-card-value">{{ number_format($val) }}</div>
            <div class="stat-card-label">{{ $label }}</div>
        </div>
    </div>
    @endforeach
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem">
    {{-- Recent Users --}}
    <div class="card">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
            <h3 class="card-title">Pengguna Terbaru</h3>
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline">Lihat Semua</a>
        </div>
        <div class="card-body p-0">
            <table class="data-table">
                <thead><tr><th>Nama</th><th>Email</th><th>Bergabung</th></tr></thead>
                <tbody>
                    @forelse($recentUsers as $u)
                    <tr>
                        <td><div style="font-weight:600">{{ $u->name }}</div></td>
                        <td style="font-size:.875rem;color:var(--gray-500)">{{ $u->email }}</td>
                        <td style="font-size:.8rem;color:var(--gray-400)">{{ $u->created_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center;padding:2rem;color:var(--gray-400)">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Invitations --}}
    <div class="card">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
            <h3 class="card-title">Undangan Terbaru</h3>
            <a href="{{ route('admin.invitations.index') }}" class="btn btn-sm btn-outline">Lihat Semua</a>
        </div>
        <div class="card-body p-0">
            <table class="data-table">
                <thead><tr><th>Mempelai</th><th>Pengguna</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($recentInvitations as $inv)
                    <tr>
                        <td><div style="font-weight:600;font-size:.9rem">{{ $inv->couple_title }}</div></td>
                        <td style="font-size:.8rem;color:var(--gray-500)">{{ $inv->user?->name }}</td>
                        <td><span class="badge badge-{{ $inv->status==='published'?'success':($inv->status==='expired'?'danger':'warning') }}">{{ ucfirst($inv->status) }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align:center;padding:2rem;color:var(--gray-400)">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
