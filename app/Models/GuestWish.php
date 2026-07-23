<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuestWish extends Model
{
    protected $fillable = ['invitation_id', 'guest_name', 'message', 'is_approved'];

    protected function casts(): array
    {
        return ['is_approved' => 'boolean'];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(WeddingInvitation::class, 'invitation_id');
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }
}
