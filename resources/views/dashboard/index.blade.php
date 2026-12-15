@extends('layouts.dashboard')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
@php
    $main = $mainInvitation;
    $steps = [
        ['icon' => 'fa-envelope-open-text', 'label' => 'Buat undangan pertama', 'done' => $invitations->isNotEmpty(), 'url' => route('dashboard.invitations.create')],
        ['icon' => 'fa-calendar-check', 'label' => 'Lengkapi tanggal & lokasi acara', 'done' => $main && $main->wedding_date && $main->venue_name, 'url' => $main ? route('dashboard.invitations.edit', $main) : route('dashboard.invitations.create')],
        ['icon' => 'fa-camera', 'label' => 'Upload foto cover & galeri', 'done' => $main && $main->cover_photo, 'url' => $main ? route('dashboard.invitations.edit', $main).'#section-foto' : route('dashboard.invitations.create')],
        ['icon' => 'fa-users', 'label' => 'Tambahkan daftar tamu', 'done' => $weddingStats['total_guests'] > 0, 'url' => $main ? route('dashboard.guests.index', $main) : route('dashboard.invitations.create')],
        ['icon' => 'fa-bullhorn', 'label' => 'Publish & bagikan undangan', 'done' => $main && $main->status === 'published', 'url' => $main ? route('dashboard.invitations.edit', $main).'#section-status' : route('dashboard.invitations.create')],
    ];
    $done = collect($steps)->where('done', true)->count();
    $percent = (int) round($done / count($steps) * 100);
@endphp

<div class="page-header">
    <div>
        <h2 class="page-title">Selamat Datang, {{ auth()->user()->name }}! 👋</h2>
        <p class="page-subtitle">Kelola undangan pernikahan dan aqiqah digital Anda</p>
    </div>
    <div style="display:flex;gap:.5rem;flex-wrap:wrap">
        @if($mainInvitation && $mainInvitation->status === 'published')
            @include('dashboard.partials.share', ['invitation' => $mainInvitation, 'compact' => true])
        @endif
        <a href="{{ route('dashboard.aqiqah.index') }}" class="btn btn-outline">
            <i class="fas fa-baby"></i> Undangan Aqiqah
        </a>
        <a href="{{ route('dashboard.invitations.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Buat Undangan
        </a>
    </div>
</div>

{{-- Modul Undangan --}}
<div class="dashboard-grid" style="margin-bottom:1.5rem">
    <div class="card">
        <div class="card-body">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem">
                <h3 class="card-title" style="margin:0"><i class="fas fa-heart text-primary"></i> Undangan Pernikahan</h3>
                <span class="badge badge-primary">{{ $weddingStats['total_invitations'] }} undangan</span>
            </div>
            <div style="display:flex;gap:1.5rem;flex-wrap:wrap;margin-bottom:1rem;font-size:.875rem;color:var(--gray-600)">
                <span><strong>{{ $weddingStats['total_guests'] }}</strong> tamu</span>
                <span><strong>{{ $weddingStats['rsvp_attending'] }}</strong> hadir</span>
                <span><strong>{{ number_format($weddingStats['total_views']) }}</strong> dilihat</span>
            </div>
            <a href="{{ route('dashboard.invitations.index') }}" class="btn btn-sm btn-outline"><i class="fas fa-arrow-right"></i> Kelola Undangan Pernikahan</a>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem">
                <h3 class="card-title" style="margin:0"><i class="fas fa-baby text-primary"></i> Undangan Aqiqah</h3>
                <span class="badge badge-info">{{ $aqiqahStats['total_invitations'] }} undangan</span>
            </div>
            <div style="display:flex;gap:1.5rem;flex-wrap:wrap;margin-bottom:1rem;font-size:.875rem;color:var(--gray-600)">
                <span><strong>{{ $aqiqahStats['total_guests'] }}</strong> tamu</span>
                <span><strong>{{ $aqiqahStats['rsvp_attending'] }}</strong> hadir</span>
                <span><strong>{{ number_format($aqiqahStats['total_views']) }}</strong> dilihat</span>
            </div>
            <a href="{{ route('dashboard.aqiqah.index') }}" class="btn btn-sm btn-outline"><i class="fas fa-arrow-right"></i> Kelola Undangan Aqiqah</a>
        </div>
    </div>
</div>

{{-- Stats --}}
<div class="stats-grid">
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

{{-- Persiapan & RSVP Terbaru --}}
<div class="dashboard-grid">
    <div class="card">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
            <h3 class="card-title">Persiapan Undangan</h3>
            <span style="font-size:.85rem;font-weight:600;color:var(--primary)">{{ $done }}/{{ count($steps) }} selesai</span>
        </div>
        <div class="card-body">
            <div class="progress-track"><div class="progress-fill" style="width:{{ $percent }}%"></div></div>
            <ul class="checklist">
                @foreach($steps as $step)
                    <li class="{{ $step['done'] ? 'done' : '' }}">
                        <span class="checklist-icon"><i class="fas {{ $step['done'] ? 'fa-check' : $step['icon'] }}"></i></span>
                        <div>
                            <div class="checklist-label"><a href="{{ $step['url'] }}">{{ $step['label'] }}</a></div>
                            <div class="checklist-hint">{{ $step['done'] ? 'Selesai' : 'Klik untuk melanjutkan' }}</div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="card">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
            <h3 class="card-title">RSVP Terbaru</h3>
            <a href="{{ route('dashboard.rsvp.index') }}" class="btn btn-sm btn-outline">Lihat Semua</a>
        </div>
        <div class="card-body">
            @forelse($recentRsvps as $guest)
                <div class="rsvp-item">
                    <div>
                        <div style="font-weight:600;font-size:.9rem">{{ $guest->name }}</div>
                        <div style="font-size:.78rem;color:var(--gray-500)">{{ $guest->invitable?->display_title }}</div>
                    </div>
                    <span class="badge badge-{{ $guest->rsvp_badge }}">{{ $guest->rsvp_label }}</span>
                </div>
            @empty
                <p style="color:var(--gray-500);margin:0;font-size:.9rem">Belum ada RSVP masuk. Bagikan undangan agar tamu dapat mengonfirmasi kehadiran.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Invitations List --}}
<div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center">
        <h3 class="card-title">Undangan Pernikahan</h3>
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
                            <td data-label="Mempelai">
                                <div>
                                    <div style="font-weight:600">{{ $inv->bride_name }}</div>
                                    <div style="font-size:.8rem;color:var(--gray-500)">&amp; {{ $inv->groom_name }}</div>
                                </div>
                            </td>
                            <td data-label="Tanggal">{{ $inv->wedding_date_formatted ?? '-' }}</td>
                            <td data-label="Tema">{{ $inv->theme?->name ?? '-' }}</td>
                            <td data-label="Status">
                                <span class="badge badge-{{ $inv->status === 'published' ? 'success' : ($inv->status === 'expired' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($inv->status) }}
                                </span>
                            </td>
                            <td data-label="Tamu">{{ $inv->guests()->count() }}</td>
                            <td data-label="Aksi">
                                <div class="dashboard-guest-actions">
                                    <a href="{{ route('dashboard.invitations.edit', $inv) }}" class="btn btn-sm btn-outline" title="Edit undangan">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="{{ route('dashboard.guests.index', $inv) }}" class="btn btn-sm btn-primary" title="Kelola daftar tamu">
                                        <i class="fas fa-users"></i> Daftar Tamu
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
