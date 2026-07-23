@extends('layouts.dashboard')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Selamat Datang, {{ auth()->user()->name }}! 👋</h2>
        <p class="page-subtitle">Kelola undangan pernikahan digital Anda</p>
    </div>
    <a href="{{ route('dashboard.invitations.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Buat Undangan
    </a>
</div>

{{-- Stats --}}
<div class="stats-grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1.5rem;margin-bottom:2rem">
    @foreach([
        ['fas fa-envelope-open-text', 'primary', $stats['total_invitations'], 'Total Undangan'],
        ['fas fa-users',              'info',    $stats['total_guests'],       'Total Tamu'],
        ['fas fa-check-circle',       'success', $stats['rsvp_attending'],     'Konfirmasi Hadir'],
        ['fas fa-clock',              'warning', $stats['rsvp_pending'],       'Menunggu Konfirmasi'],
        ['fas fa-eye',                'accent',  $stats['total_views'],        'Total Dilihat'],
    ] as [$icon, $color, $value, $label])
    <div class="stat-card">
        <div class="stat-card-icon {{ $color }}"><i class="{{ $icon }}"></i></div>
        <div class="stat-card-body">
            <div class="stat-card-value">{{ number_format($value) }}</div>
            <div class="stat-card-label">{{ $label }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- Invitations List --}}
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
        <h3 class="card-title">Undangan Saya</h3>
        <a href="{{ route('dashboard.invitations.create') }}" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Buat Baru</a>
    </div>
    <div class="card-body p-0">
        @if($invitations->isEmpty())
            <div class="empty-state">
                <i class="fas fa-envelope-open-text"></i>
                <h4>Belum Ada Undangan</h4>
                <p>Mulai buat undangan pernikahan digital pertama Anda sekarang!</p>
                <a href="{{ route('dashboard.invitations.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Buat Undangan Sekarang
                </a>
            </div>
        @else
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Mempelai</th>
                            <th>Tanggal</th>
                            <th>Tema</th>
                            <th>Status</th>
                            <th>Tamu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invitations as $inv)
                        <tr>
                            <td>
                                <div style="font-weight:600">{{ $inv->bride_name }}</div>
                                <div style="font-size:.8rem;color:var(--gray-500)">&amp; {{ $inv->groom_name }}</div>
                            </td>
                            <td>{{ $inv->wedding_date_formatted ?? '-' }}</td>
                            <td>{{ $inv->theme?->name ?? '-' }}</td>
                            <td>
                                <span class="badge badge-{{ $inv->status === 'published' ? 'success' : ($inv->status === 'expired' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($inv->status) }}
                                </span>
                            </td>
                            <td>{{ $inv->guests()->count() }}</td>
                            <td>
                                <div style="display:flex;gap:.5rem">
                                    <a href="{{ route('dashboard.invitations.edit', $inv) }}" class="btn btn-sm btn-outline" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="{{ route('dashboard.guests.index', $inv) }}" class="btn btn-sm btn-outline" title="Tamu">
                                        <i class="fas fa-users"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
