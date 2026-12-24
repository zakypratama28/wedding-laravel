<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameGuestToken extends Model
{
    protected $fillable = [
        'invitation_id', 'guest_name', 'token', 'spun_at', 'prize_id', 'claim_code', 'claimed_at',
    ];

    protected function casts(): array
    {
        return [
            'spun_at' => 'datetime',
            'claimed_at' => 'datetime',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(WeddingInvitation::class, 'invitation_id');
    }

    public function prize(): BelongsTo
    {
        return $this->belongsTo(GamePrize::class, 'prize_id');
    }
}
