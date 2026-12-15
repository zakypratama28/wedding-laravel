<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class GuestWish extends Model
{
    protected $fillable = ['invitation_id', 'invitable_type', 'invitable_id', 'guest_name', 'message', 'is_approved'];

    protected function casts(): array
    {
        return ['is_approved' => 'boolean'];
    }

    protected static function booted(): void
    {
        static::creating(function (GuestWish $wish) {
            if (! $wish->invitable_type && $wish->invitation_id) {
                $wish->invitable_type = WeddingInvitation::class;
                $wish->invitable_id = $wish->invitation_id;
            }

            if ($wish->invitable_type === WeddingInvitation::class && ! $wish->invitation_id) {
                $wish->invitation_id = $wish->invitable_id;
            }
        });
    }

    public function invitable(): MorphTo
    {
        return $this->morphTo();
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
