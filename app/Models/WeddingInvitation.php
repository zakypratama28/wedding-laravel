<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class WeddingInvitation extends Model
{
    protected $fillable = [
        'user_id', 'theme_id', 'invitation_code',
        'bride_name', 'bride_father', 'bride_mother',
        'groom_name', 'groom_father', 'groom_mother',
        'wedding_date', 'wedding_time', 'akad_date', 'akad_time',
        'venue_name', 'venue_address', 'venue_map_link',
        'reception_venue', 'reception_address', 'love_story',
        'cover_photo', 'gallery_photos', 'custom_music', 'status', 'views_count',
    ];

    protected function casts(): array
    {
        return [
            'wedding_date'  => 'date',
            'akad_date'     => 'date',
            'gallery_photos'=> 'array',
            'views_count'   => 'integer',
        ];
    }

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($invitation) {
            if (empty($invitation->invitation_code)) {
                $invitation->invitation_code = static::generateCode();
            }
        });
    }

    public static function generateCode(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $code = collect(range(1, 8))->map(fn () => $chars[random_int(0, strlen($chars) - 1)])->implode('');
        } while (static::where('invitation_code', $code)->exists());
        return $code;
    }

    /* ---- Relationships ---- */
    public function user(): BelongsTo       { return $this->belongsTo(User::class); }
    public function theme(): BelongsTo      { return $this->belongsTo(InvitationTheme::class, 'theme_id'); }
    public function guests(): HasMany       { return $this->hasMany(Guest::class, 'invitation_id'); }
    public function wishes(): HasMany       { return $this->hasMany(GuestWish::class, 'invitation_id'); }

    /* ---- Scopes ---- */
    public function scopePublished($query) { return $query->where('status', 'published'); }
    public function scopeDraft($query)     { return $query->where('status', 'draft'); }

    /* ---- Accessors ---- */
    public function getCoupleTitleAttribute(): string
    {
        return "{$this->bride_name} & {$this->groom_name}";
    }

    public function getWeddingDateFormattedAttribute(): ?string
    {
        if (!$this->wedding_date) return null;
        $days   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
        $months = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        $ts     = $this->wedding_date->timestamp;
        return $days[date('w', $ts)] . ', ' . date('d', $ts) . ' ' . $months[(int)date('m', $ts)] . ' ' . date('Y', $ts);
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }
}
