<?php

namespace App\Http\Controllers;

use App\Models\GameGuestToken;
use App\Models\GamePrize;
use App\Models\WeddingInvitation;
use App\Services\WeddingGameData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PixelGameController extends Controller
{
    public function state(Request $request, string $code, WeddingGameData $gameData)
    {
        $invitation = $this->visibleInvitation($code);
        $gameData->ensurePrizes($invitation);

        $tokenValue = (string) $request->query('token', '');
        $token = $tokenValue !== ''
            ? $invitation->gameTokens()->where('token', $tokenValue)->with('prize')->first()
            : null;

        $prizes = $invitation->gamePrizes()->where('is_active', true)->orderBy('id')->get();

        return response()->json([
            'token_valid' => (bool) $token,
            'guest_name' => $token?->guest_name,
            'already_spun' => $token?->spun_at !== null,
            'can_spin' => $token && ! $token->spun_at && $prizes->where('stock', '>', 0)->isNotEmpty(),
            'prize' => $token?->prize ? [
                'id' => $token->prize->id,
                'name' => $token->prize->name,
                'description' => $token->prize->description,
            ] : null,
            'claim_code' => $token?->claim_code,
            'claimed' => $token?->claimed_at !== null,
            'prizes' => $prizes->map(fn ($prize) => [
                'id' => $prize->id,
                'name' => $prize->name,
                'description' => $prize->description,
                'stock' => (int) $prize->stock,
            ])->values(),
        ]);
    }

    public function spin(Request $request, string $code)
    {
        $invitation = $this->visibleInvitation($code);

        $data = $request->validate([
            'token' => 'required|string|max:80',
        ]);

        $token = $invitation->gameTokens()->where('token', $data['token'])->first();

        if (! $token) {
            return response()->json(['message' => 'Token tamu tidak valid. Gunakan link undangan resmi dari admin.'], 422);
        }

        $result = DB::transaction(function () use ($token, $invitation) {
            $lockedToken = GameGuestToken::whereKey($token->id)->lockForUpdate()->first();

            if ($lockedToken->spun_at) {
                return [
                    'status' => 'already_spun',
                    'prize' => $lockedToken->prize ? [
                        'id' => $lockedToken->prize->id,
                        'name' => $lockedToken->prize->name,
                        'description' => $lockedToken->prize->description,
                    ] : null,
                    'claim_code' => $lockedToken->claim_code,
                    'claimed' => $lockedToken->claimed_at !== null,
                ];
            }

            $prizes = GamePrize::where('invitation_id', $invitation->id)
                ->where('is_active', true)
                ->where('stock', '>', 0)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($prizes->isEmpty()) {
                return ['status' => 'no_stock', 'message' => 'Stok hadiah sedang habis. Silakan hubungi admin.'];
            }

            $totalWeight = $prizes->sum(fn ($prize) => max(1, (int) $prize->weight));
            $roll = random_int(1, $totalWeight);
            $selected = $prizes->first();

            foreach ($prizes as $prize) {
                $roll -= max(1, (int) $prize->weight);
                if ($roll <= 0) {
                    $selected = $prize;
                    break;
                }
            }

            $selected->decrement('stock');

            do {
                $claimCode = 'GIFT-'.strtoupper(Str::random(8));
            } while (GameGuestToken::where('claim_code', $claimCode)->exists());

            $lockedToken->update([
                'spun_at' => now(),
                'prize_id' => $selected->id,
                'claim_code' => $claimCode,
            ]);

            return [
                'status' => 'won',
                'prize' => [
                    'id' => $selected->id,
                    'name' => $selected->name,
                    'description' => $selected->description,
                ],
                'claim_code' => $claimCode,
                'claimed' => false,
            ];
        });

        $result['prizes'] = $invitation->gamePrizes()->where('is_active', true)->orderBy('id')->get()
            ->map(fn ($prize) => [
                'id' => $prize->id,
                'name' => $prize->name,
                'description' => $prize->description,
                'stock' => (int) $prize->stock,
            ])->values();

        return response()->json($result);
    }

    private function visibleInvitation(string $code): WeddingInvitation
    {
        $invitation = WeddingInvitation::where('invitation_code', $code)->firstOrFail();

        abort_unless(
            $invitation->status === 'published' || auth()->id() === $invitation->user_id,
            404
        );

        return $invitation;
    }
}
