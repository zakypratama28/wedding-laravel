@extends('layouts.admin')
@section('title','Kelola Undangan')
@section('page_title','Kelola Undangan')
@section('content')
<div class="page-header"><h2 class="page-title">Semua Undangan</h2></div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" style="display:flex;gap:1rem;align-items:center">
            <label class="form-label" style="margin:0;white-space:nowrap">Filter Status:</label>
            <select name="status" class="form-control" style="width:auto" onchange="this.form.submit()">
                <option value="">Semua</option>
                @foreach(['draft','published','expired'] as $s)
                    <option value="{{ $s }}" {{ $status===$s?'selected':'' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            @if($status)<a href="{{ route('admin.invitations.index') }}" class="btn btn-outline">Reset</a>@endif
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="data-table">
            <thead><tr><th>Kode</th><th>Mempelai</th><th>Pengguna</th><th>Tanggal</th><th>Status</th><th>Tamu</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($invitations as $inv)
                <tr>
                    <td><code style="font-size:.8rem">{{ $inv->invitation_code }}</code></td>
                    <td style="font-weight:600">{{ $inv->couple_title }}</td>
                    <td style="font-size:.875rem;color:var(--gray-500)">{{ $inv->user?->name }}</td>
                    <td style="font-size:.875rem">{{ $inv->wedding_date?->format('d M Y') ?? '-' }}</td>
                    <td><span class="badge badge-{{ $inv->status==='published'?'success':($inv->status==='expired'?'danger':'warning') }}">{{ ucfirst($inv->status) }}</span></td>
                    <td>{{ $inv->guests_count }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.invitations.destroy', $inv) }}" onsubmit="return confirm('Hapus undangan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm" style="background:var(--danger);color:#fff"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:2rem;color:var(--gray-400)">Tidak ada undangan</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="padding:1rem">{{ $invitations->links() }}</div>
    </div>
</div>
@endsection
