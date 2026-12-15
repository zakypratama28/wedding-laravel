@extends('layouts.dashboard')
@section('title', 'Undangan Pernikahan')
@section('page_title', 'Undangan Pernikahan')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Undangan Pernikahan</h2>
        <p class="page-subtitle">Kelola semua undangan pernikahan Anda</p>
    </div>
    <a href="{{ route('dashboard.invitations.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Buat Undangan Pernikahan
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($invitations->isEmpty())
            <div class="empty-state">
                <i class="fas fa-envelope-open-text"></i>
                <h4>Belum Ada Undangan</h4>
                <p>Mulai buat undangan pernikahan digital pertama Anda!</p>
                <a href="{{ route('dashboard.invitations.create') }}" class="btn btn-primary">Buat Sekarang</a>
            </div>
        @else
            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode</th><th>Mempelai</th><th>Tanggal</th><th>Tema</th><th>Status</th><th>Views</th><th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invitations as $inv)
                        <tr>
                            <td data-label="Kode"><code style="background:var(--gray-100);padding:.2rem .5rem;border-radius:4px">{{ $inv->invitation_code }}</code></td>
                            <td data-label="Mempelai">
                                <div style="font-weight:600">{{ $inv->couple_title }}</div>
                            </td>
                            <td data-label="Tanggal">{{ $inv->wedding_date?->format('d M Y') ?? '-' }}</td>
                            <td data-label="Tema">{{ $inv->theme?->name ?? '-' }}</td>
                            <td data-label="Status">
                                <span class="badge badge-{{ $inv->status === 'published' ? 'success' : ($inv->status === 'expired' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($inv->status) }}
                                </span>
                            </td>
                            <td data-label="Views">{{ number_format($inv->views_count) }}</td>
                            <td data-label="Aksi">
                                <div class="invitation-actions">
                                    <a href="{{ route('invitation.show', $inv->invitation_code) }}" target="_blank" class="btn btn-sm btn-primary" title="Lihat Live Undangan"><i class="fas fa-eye"></i><span class="action-label-mobile">Lihat</span></a>
                                    @include('dashboard.partials.share', ['invitation' => $inv, 'compact' => true])
                                    <a href="{{ route('dashboard.invitations.edit', $inv) }}" class="btn btn-sm btn-outline" title="Edit"><i class="fas fa-edit"></i><span class="action-label-mobile">Edit</span></a>
                                    <a href="{{ route('dashboard.guests.index', $inv) }}" class="btn btn-sm btn-outline" title="Tamu"><i class="fas fa-users"></i><span class="action-label-mobile">Tamu</span></a>
                                    <form method="POST" action="{{ route('dashboard.invitations.destroy', $inv) }}" onsubmit="return confirm('Hapus undangan ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm" style="background:var(--danger);color:#fff" title="Hapus"><i class="fas fa-trash"></i><span class="action-label-mobile">Hapus</span></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="padding:1rem">{{ $invitations->links() }}</div>
        @endif
    </div>
</div>
@endsection
