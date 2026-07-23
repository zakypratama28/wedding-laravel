<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Guest extends Model
{
    protected $fillable = [
        'invitation_id', 'name', 'email', 'phone', 'address',
        'rsvp_status', 'attending_count', 'dietary_notes', 'wishes',
        'invitation_sent', 'invitation_sent_at', 'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'invitation_sent'    => 'boolean',
            'invitation_sent_at' => 'datetime',
            'responded_at'       => 'datetime',
            'attending_count'    => 'integer',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(WeddingInvitation::class, 'invitation_id');
    }

    public function scopeAttending($query)    { return $query->where('rsvp_status', 'attending'); }
    public function scopePending($query)      { return $query->where('rsvp_status', 'pending'); }
    public function scopeNotAttending($query) { return $query->where('rsvp_status', 'not_attending'); }

    public function getRsvpLabelAttribute(): string
    {
        return match($this->rsvp_status) {
            'attending'     => 'Hadir',
            'not_attending' => 'Tidak Hadir',
            'maybe'         => 'Mungkin',
            default         => 'Menunggu',
        };
    }

    public function getRsvpBadgeAttribute(): string
    {
        return match($this->rsvp_status) {
            'attending'     => 'success',
            'not_attending' => 'danger',
            'maybe'         => 'warning',
            default         => 'secondary',
        };
    }

    public function getWhatsappLinkAttribute(): string
    {
        $phone = preg_replace('/[^0-9]/', '', $this->phone ?? '');
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }
        return 'https://wa.me/' . $phone;
    }
}
