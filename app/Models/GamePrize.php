<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GamePrize extends Model
{
    protected $fillable = [
        'invitation_id', 'name', 'description', 'stock', 'weight', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'stock' => 'integer',
            'weight' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(WeddingInvitation::class, 'invitation_id');
    }

    public function guestTokens(): HasMany
    {
        return $this->hasMany(GameGuestToken::class, 'prize_id');
    }
}
