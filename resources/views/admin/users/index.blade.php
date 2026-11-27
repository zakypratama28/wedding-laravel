@extends('layouts.admin')
@section('title','Kelola Pengguna')
@section('page_title','Kelola Pengguna')
@section('content')
<div class="page-header">
    <h2 class="page-title">Pengguna</h2>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
        <i class="fas fa-user-plus"></i> Tambah User
    </a>
</div>
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" style="display:flex;gap:1rem">
            <input type="text" name="search" class="form-control" placeholder="Cari nama / email..." value="{{ $search }}">
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
            @if($search)<a href="{{ route('admin.users.index') }}" class="btn btn-outline">Reset</a>@endif
        </form>
    </div>
</div>
<div class="card">
    <div class="card-body p-0">
        <table class="data-table">
            <thead><tr><th>Nama</th><th>Email</th><th>HP</th><th>Undangan</th><th>Status</th><th>Bergabung</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td style="font-weight:600">{{ $user->name }}</td>
                    <td style="font-size:.875rem">{{ $user->email }}</td>
                    <td style="font-size:.875rem">{{ $user->phone ?? '-' }}</td>
                    <td>{{ $user->invitations_count }}</td>
                    <td><span class="badge badge-{{ $user->is_active ? 'success' : 'danger' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td style="font-size:.8rem;color:var(--gray-500)">{{ $user->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex;gap:.5rem">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline" title="Detail"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline" title="Edit"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Hapus user ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background:var(--danger);color:#fff"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:2rem;color:var(--gray-400)">Tidak ada pengguna ditemukan</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="padding:1rem">{{ $users->links() }}</div>
    </div>
</div>
@endsection
