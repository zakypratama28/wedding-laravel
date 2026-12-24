@extends('layouts.admin')
@section('title', 'Game Pixel')
@section('page_title', 'Game Pixel — Hadiah & Token Tamu')

@section('content')
<div class="page-header">
    <div>
        <h2 class="page-title">Game Pixel</h2>
        <p style="color:var(--gray-500);font-size:.88rem;margin-top:.25rem">Kelola stok merchandise, token tamu, dan klaim hadiah untuk template Pixel Love Story.</p>
    </div>
</div>

<div class="card" style="margin-bottom:1.25rem">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.game.index') }}" style="display:flex;gap:.75rem;align-items:flex-end;flex-wrap:wrap">
            <div class="form-group" style="margin:0;flex:1;min-width:240px">
                <label class="form-label">Pilih Undangan</label>
                <select name="invitation_id" class="form-control" onchange="this.form.submit()">
                    @forelse($invitations as $inv)
                        <option value="{{ $inv->id }}" {{ $selectedInvitation?->id === $inv->id ? 'selected' : '' }}>
                            #{{ $inv->invitation_code }} — {{ $inv->couple_title }} ({{ $inv->theme?->name ?? 'Tanpa tema' }})
                        </option>
                    @empty
                        <option value="">Belum ada undangan</option>
                    @endforelse
                </select>
            </div>
            @if($selectedInvitation)
                <a href="{{ route('invitation.show', $selectedInvitation->invitation_code) }}" target="_blank" class="btn btn-outline"><i class="fas fa-external-link-alt"></i> Buka Undangan</a>
            @endif
        </form>
    </div>
</div>

@if($selectedInvitation)
    @php
        $prizes = $selectedInvitation->gamePrizes;
        $tokens = $selectedInvitation->gameTokens;
        $totalStock = $prizes->sum('stock');
        $spunCount = $tokens->whereNotNull('spun_at')->count();
        $claimedCount = $tokens->whereNotNull('claimed_at')->count();
    @endphp

    <div class="stats-grid" style="margin-bottom:1.25rem">
        @foreach([
            ['fa-box-open', 'primary', $prizes->count(), 'Hadiah'],
            ['fa-cubes', 'info', $totalStock, 'Total Stok'],
            ['fa-ticket-alt', 'warning', $tokens->count(), 'Token Tamu'],
            ['fa-gift', 'success', $spunCount, 'Sudah Memutar'],
            ['fa-check-double', 'accent', $claimedCount, 'Sudah Diambil'],
        ] as [$icon, $color, $value, $label])
            <div class="stat-card">
                <div class="stat-card-icon {{ $color }}"><i class="fas {{ $icon }}"></i></div>
                <div class="stat-card-body">
                    <div class="stat-card-value">{{ $value }}</div>
                    <div class="stat-card-label">{{ $label }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Prizes --}}
    <div class="card" style="margin-bottom:1.25rem">
        <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;gap:1rem;flex-wrap:wrap">
            <h3 class="card-title"><i class="fas fa-box-open text-primary"></i> Merchandise &amp; Stok</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.game.prizes.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:.75rem;align-items:end;margin-bottom:1.25rem;padding:1rem;background:var(--gray-50,#f8fafc);border:1px solid var(--gray-200,#e2e8f0);border-radius:10px">
                @csrf
                <input type="hidden" name="invitation_id" value="{{ $selectedInvitation->id }}">
                <div class="form-group" style="margin:0">
                    <label class="form-label">Nama Hadiah</label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Tote Bag" required>
                </div>
                <div class="form-group" style="margin:0">
                    <label class="form-label">Deskripsi Singkat</label>
                    <input type="text" name="description" class="form-control" placeholder="Opsional">
                </div>
                <div class="form-group" style="margin:0">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock" class="form-control" value="1" min="0" required>
                </div>
                <div class="form-group" style="margin:0">
                    <label class="form-label">Bobot</label>
                    <input type="number" name="weight" class="form-control" value="1" min="1" max="100">
                </div>
                <div class="form-group" style="margin:0">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-plus"></i> Tambah</button>
                </div>
            </form>

            @if($prizes->isEmpty())
                <p style="color:var(--gray-500)">Belum ada hadiah.</p>
            @else
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead><tr><th>Hadiah</th><th>Stok</th><th>Bobot</th><th>Aktif</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @foreach($prizes as $prize)
                                <tr>
                                    <td data-label="Hadiah" style="min-width:200px">
                                        <input type="text" name="name" form="prize-form-{{ $prize->id }}" value="{{ $prize->name }}" class="form-control" style="margin-bottom:.35rem" required>
                                        <input type="text" name="description" form="prize-form-{{ $prize->id }}" value="{{ $prize->description }}" class="form-control" placeholder="Deskripsi" style="font-size:.8rem">
                                    </td>
                                    <td data-label="Stok">
                                        <input type="number" name="stock" form="prize-form-{{ $prize->id }}" value="{{ $prize->stock }}" min="0" class="form-control" style="width:92px" required>
                                    </td>
                                    <td data-label="Bobot">
                                        <input type="number" name="weight" form="prize-form-{{ $prize->id }}" value="{{ $prize->weight }}" min="1" max="100" class="form-control" style="width:80px">
                                    </td>
                                    <td data-label="Aktif">
                                        <label style="display:inline-flex;align-items:center;gap:.35rem;font-size:.82rem">
                                            <input type="checkbox" name="is_active" value="1" form="prize-form-{{ $prize->id }}" {{ $prize->is_active ? 'checked' : '' }}> Aktif
                                        </label>
                                    </td>
                                    <td data-label="Aksi">
                                        <div style="display:flex;gap:.4rem;flex-wrap:wrap">
                                            <button type="submit" form="prize-form-{{ $prize->id }}" class="btn btn-sm btn-primary"><i class="fas fa-save"></i></button>
                                            <form method="POST" action="{{ route('admin.game.prizes.destroy', $prize) }}" onsubmit="return confirm('Hapus hadiah ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm" style="background:var(--danger);color:#fff"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </div>
                                        <form id="prize-form-{{ $prize->id }}" method="POST" action="{{ route('admin.game.prizes.update', $prize) }}">
                                            @csrf @method('PUT')
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Tokens --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-ticket-alt text-primary"></i> Token Tamu &amp; Klaim Hadiah</h3>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.game.tokens.store') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:.75rem;align-items:end;margin-bottom:1.25rem;padding:1rem;background:var(--gray-50,#f8fafc);border:1px solid var(--gray-200,#e2e8f0);border-radius:10px">
                @csrf
                <input type="hidden" name="invitation_id" value="{{ $selectedInvitation->id }}">
                <div class="form-group" style="margin:0">
                    <label class="form-label">Nama Tamu</label>
                    <input type="text" name="guest_name" class="form-control" placeholder="Contoh: Budi" required>
                </div>
                <div class="form-group" style="margin:0">
                    <label class="form-label">Jumlah Link</label>
                    <input type="number" name="amount" class="form-control" value="1" min="1" max="20">
                </div>
                <div class="form-group" style="margin:0">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-link"></i> Buat Link Tamu</button>
                </div>
            </form>

            @if($tokens->isEmpty())
                <p style="color:var(--gray-500)">Belum ada token tamu. Buat link tamu agar mereka bisa memutar roda hadiah.</p>
            @else
                <div class="table-wrapper">
                    <table class="data-table">
                        <thead><tr><th>Tamu</th><th>Link Unik</th><th>Hadiah</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @foreach($tokens as $t)
                                @php
                                    $gameUrl = route('invitation.show', ['code' => $selectedInvitation->invitation_code, 'to' => $t->guest_name ?: 'Tamu Undangan', 'token' => $t->token]);
                                @endphp
                                <tr>
                                    <td data-label="Tamu"><strong>{{ $t->guest_name ?: 'Tamu' }}</strong><div style="font-size:.75rem;color:var(--gray-500)">{{ $t->created_at?->format('d M Y H:i') }}</div></td>
                                    <td data-label="Link Unik" style="max-width:300px">
                                        <input type="text" readonly value="{{ $gameUrl }}" class="form-control" style="font-size:.72rem;margin-bottom:.35rem" onclick="this.select()">
                                        <button type="button" class="btn btn-sm btn-outline" onclick="navigator.clipboard.writeText('{{ $gameUrl }}');this.textContent='Tersalin'"><i class="fas fa-copy"></i> Salin Link</button>
                                    </td>
                                    <td data-label="Hadiah">
                                        @if($t->prize)
                                            <strong>{{ $t->prize->name }}</strong>
                                            <div style="font-size:.78rem;color:var(--gray-600)">Kode: <code>{{ $t->claim_code }}</code></div>
                                        @else
                                            <span style="color:var(--gray-400)">{{ $t->spun_at ? 'Hadiah terhapus' : 'Belum memutar' }}</span>
                                        @endif
                                    </td>
                                    <td data-label="Status">
                                        @if($t->spun_at)
                                            <span class="badge badge-info">Sudah putar</span>
                                            @if($t->claimed_at)
                                                <span class="badge badge-success">Sudah diambil</span>
                                            @else
                                                <span class="badge badge-warning">Belum diambil</span>
                                            @endif
                                        @else
                                            <span class="badge badge-secondary">Token aktif</span>
                                        @endif
                                    </td>
                                    <td data-label="Aksi">
                                        <div style="display:flex;gap:.4rem;flex-wrap:wrap">
                                            @if($t->spun_at)
                                                <form method="POST" action="{{ route('admin.game.tokens.claim', $t) }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-primary">{{ $t->claimed_at ? 'Batal Ambil' : 'Tandai Diambil' }}</button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('admin.game.tokens.destroy', $t) }}" onsubmit="return confirm('Hapus token tamu ini? Link lama tidak bisa dipakai lagi.')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm" style="background:var(--danger);color:#fff"><i class="fas fa-trash"></i></button>
                                            </form>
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
@else
    <div class="card"><div class="empty-state"><i class="fas fa-gamepad"></i><h4>Belum Ada Undangan</h4><p>Buat undangan pernikahan terlebih dahulu.</p></div></div>
@endif
@endsection
