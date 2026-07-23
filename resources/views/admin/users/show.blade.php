@extends('layouts.admin')
@section('title','Detail Pengguna')
@section('page_title','Detail Pengguna')
@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">{{ $user->name }}</h2>
        <p class="page-subtitle">{{ $user->email }}</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div style="display:grid;grid-template-columns:1fr 2fr;gap:1.5rem">
    <div class="card">
        <div class="card-body" style="text-align:center">
            <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--primary-dark));display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:700;color:#fff;margin:0 auto 1rem">{{ $user->initials }}</div>
            <h3 style="margin-bottom:.25rem">{{ $user->name }}</h3>
            <p style="color:var(--gray-500);font-size:.875rem">{{ $user->email }}</p>
            <span class="badge badge-{{ $user->is_active ? 'success' : 'danger' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>
            <hr style="margin:1rem 0">
            <div style="text-align:left;font-size:.875rem">
                <p><strong>HP:</strong> {{ $user->phone ?? '-' }}</p>
                <p><strong>Bergabung:</strong> {{ $user->created_at->format('d M Y') }}</p>
                <p><strong>Role:</strong> {{ $user->role?->name }}</p>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title">Undangan Milik Pengguna ({{ $user->invitations->count() }})</h3></div>
        <div class="card-body p-0">
            @if($user->invitations->isEmpty())
                <div class="empty-state" style="padding:2rem"><i class="fas fa-envelope"></i><p>Belum ada undangan</p></div>
            @else
            <table class="data-table">
                <thead><tr><th>Kode</th><th>Mempelai</th><th>Tanggal</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($user->invitations as $inv)
                    <tr>
                        <td><code style="font-size:.8rem">{{ $inv->invitation_code }}</code></td>
                        <td style="font-weight:600">{{ $inv->couple_title }}</td>
                        <td style="font-size:.875rem">{{ $inv->wedding_date?->format('d M Y') ?? '-' }}</td>
                        <td><span class="badge badge-{{ $inv->status==='published'?'success':($inv->status==='expired'?'danger':'warning') }}">{{ ucfirst($inv->status) }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
        </div>
    </div>
</div>
@endsection
