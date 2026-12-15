@extends('layouts.admin')
@section('title','Kelola Tema')
@section('page_title','Kelola Tema')
@section('content')
<div class="page-header">
    <h2 class="page-title">Tema Undangan</h2>
    <a href="{{ route('admin.themes.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Tema</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="data-table">
            <thead><tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Digunakan</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($themes as $theme)
                <tr>
                    <td>
                        <div style="font-weight:600">{{ $theme->name }}</div>
                        <div style="font-size:.8rem;color:var(--gray-500)">{{ $theme->slug }}</div>
                        <div style="font-size:.75rem;color:var(--gray-400)">Template: {{ $theme->template_file ?? '-' }}</div>
                    </td>
                    <td>
                        <span class="badge badge-{{ ($theme->event_type ?? 'wedding') === 'aqiqah' ? 'info' : 'secondary' }}">{{ \App\Models\InvitationTheme::EVENT_TYPES[$theme->event_type ?? 'wedding'] ?? 'Pernikahan' }}</span>
                        <span class="badge badge-primary">{{ $theme->category_label }}</span>
                    </td>
                    <td>{{ $theme->is_premium ? 'Rp '.number_format($theme->price,0,',','.') : 'Gratis' }}</td>
                    <td>{{ $theme->invitations_count + $theme->aqiqah_invitations_count }}x</td>
                    <td><span class="badge badge-{{ $theme->is_active?'success':'danger' }}">{{ $theme->is_active?'Aktif':'Nonaktif' }}</span></td>
                    <td>
                        <div style="display:flex;gap:.5rem">
                            <a href="{{ route('admin.themes.edit', $theme) }}" class="btn btn-sm btn-outline"><i class="fas fa-edit"></i></a>
                            <form method="POST" action="{{ route('admin.themes.destroy', $theme) }}" onsubmit="return confirm('Hapus tema ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm" style="background:var(--danger);color:#fff"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--gray-400)">Tidak ada tema</td></tr>
                @endforelse
            </tbody>
        </table>
        <div style="padding:1rem">{{ $themes->links() }}</div>
    </div>
</div>
@endsection
