<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GameGuestToken;
use App\Models\GamePrize;
use App\Models\WeddingInvitation;
use App\Services\WeddingGameData;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PixelGameController extends Controller
{
    public function index(Request $request, WeddingGameData $gameData)
    {
        $invitations = WeddingInvitation::with('theme')->orderByDesc('id')->get();
        $selectedId = $request->integer('invitation_id') ?: $invitations->first()?->id;
        $selectedInvitation = $invitations->firstWhere('id', $selectedId);

        if ($selectedInvitation) {
            $gameData->ensurePrizes($selectedInvitation);
            $selectedInvitation->load([
                'gamePrizes' => fn ($q) => $q->orderBy('id'),
                'gameTokens' => fn ($q) => $q->with('prize')->latest(),
            ]);
        }

        return view('admin.game.index', compact('invitations', 'selectedInvitation'));
    }

    public function storePrize(Request $request)
    {
        $data = $request->validate([
            'invitation_id' => 'required|exists:wedding_invitations,id',
            'name' => 'required|string|max:120',
            'description' => 'nullable|string|max:500',
            'stock' => 'required|integer|min:0|max:100000',
            'weight' => 'nullable|integer|min:1|max:100',
        ]);

        GamePrize::create([
            'invitation_id' => $data['invitation_id'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'stock' => $data['stock'],
            'weight' => $data['weight'] ?? 1,
            'is_active' => true,
        ]);

        return redirect()->route('admin.game.index', ['invitation_id' => $data['invitation_id']])
            ->with('success', 'Hadiah berhasil ditambahkan.');
    }

    public function updatePrize(Request $request, GamePrize $prize)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'description' => 'nullable|string|max:500',
            'stock' => 'required|integer|min:0|max:100000',
            'weight' => 'nullable|integer|min:1|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        $prize->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'stock' => $data['stock'],
            'weight' => $data['weight'] ?? 1,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.game.index', ['invitation_id' => $prize->invitation_id])
            ->with('success', 'Hadiah berhasil diperbarui.');
    }

    public function destroyPrize(GamePrize $prize)
    {
        if ($prize->guestTokens()->exists()) {
            return back()->with('error', 'Hadiah sudah pernah dimenangkan. Nonaktifkan saja agar riwayat tamu tetap aman.');
        }

        $invitationId = $prize->invitation_id;
        $prize->delete();

        return redirect()->route('admin.game.index', ['invitation_id' => $invitationId])
            ->with('success', 'Hadiah berhasil dihapus.');
    }

    public function storeToken(Request $request)
    {
        $data = $request->validate([
            'invitation_id' => 'required|exists:wedding_invitations,id',
            'guest_name' => 'required|string|max:100',
            'amount' => 'nullable|integer|min:1|max:20',
        ]);

        $amount = $data['amount'] ?? 1;

        for ($i = 0; $i < $amount; $i++) {
            do {
                $token = Str::random(40);
            } while (GameGuestToken::where('token', $token)->exists());

            $name = $amount > 1 ? $data['guest_name'].' '.($i + 1) : $data['guest_name'];

            GameGuestToken::create([
                'invitation_id' => $data['invitation_id'],
                'guest_name' => $name,
                'token' => $token,
            ]);
        }

        return redirect()->route('admin.game.index', ['invitation_id' => $data['invitation_id']])
            ->with('success', $amount > 1 ? "{$amount} link tamu berhasil dibuat." : 'Link tamu berhasil dibuat.');
    }

    public function toggleClaim(GameGuestToken $token)
    {
        $token->update([
            'claimed_at' => $token->claimed_at ? null : now(),
        ]);

        return redirect()->route('admin.game.index', ['invitation_id' => $token->invitation_id])
            ->with('success', $token->claimed_at ? 'Hadiah ditandai sudah diambil.' : 'Tanda sudah diambil dibatalkan.');
    }

    public function destroyToken(GameGuestToken $token)
    {
        $invitationId = $token->invitation_id;
        $token->delete();

        return redirect()->route('admin.game.index', ['invitation_id' => $invitationId])
            ->with('success', 'Token tamu berhasil dihapus. Link lama tidak bisa dipakai lagi.');
    }
}
