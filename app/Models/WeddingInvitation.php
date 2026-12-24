<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Storage;

class WeddingInvitation extends Model
{
    protected $fillable = [
        'user_id', 'theme_id', 'invitation_code',
        'bride_name', 'bride_father', 'bride_mother', 'bride_photo',
        'groom_name', 'groom_father', 'groom_mother', 'groom_photo',
        'bride_instagram', 'groom_instagram', 'opening_quote',
        'wedding_date', 'wedding_time', 'akad_date', 'akad_time',
        'venue_name', 'venue_address', 'venue_map_link',
        'reception_venue', 'reception_address', 'love_story', 'adat_notes',
        'bank_name', 'bank_account_number', 'bank_account_name',
        'bank_name_2', 'bank_account_number_2', 'bank_account_name_2',
        'cover_photo', 'gallery_photos', 'custom_music', 'status', 'views_count',
        'love_story_milestones',
    ];

    protected function casts(): array
    {
        return [
            'wedding_date' => 'date',
            'akad_date' => 'date',
            'gallery_photos' => 'array',
            'love_story_milestones' => 'array',
            'views_count' => 'integer',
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

        static::deleting(function (WeddingInvitation $invitation) {
            $invitation->deleteUploadedFiles();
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
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function theme(): BelongsTo
    {
        return $this->belongsTo(InvitationTheme::class, 'theme_id');
    }

    public function guests(): MorphMany
    {
        return $this->morphMany(Guest::class, 'invitable');
    }

    public function wishes(): MorphMany
    {
        return $this->morphMany(GuestWish::class, 'invitable');
    }

    public function gamePrizes(): HasMany
    {
        return $this->hasMany(GamePrize::class, 'invitation_id');
    }

    public function gameTokens(): HasMany
    {
        return $this->hasMany(GameGuestToken::class, 'invitation_id');
    }

    /* ---- Scopes ---- */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /* ---- Accessors ---- */
    public function getCoupleTitleAttribute(): string
    {
        return "{$this->bride_name} & {$this->groom_name}";
    }

    public function getDisplayTitleAttribute(): string
    {
        return $this->couple_title;
    }

    public function getWeddingDateFormattedAttribute(): ?string
    {
        if (! $this->wedding_date) {
            return null;
        }
        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $ts = $this->wedding_date->timestamp;

        return $days[date('w', $ts)].', '.date('d', $ts).' '.$months[(int) date('m', $ts)].' '.date('Y', $ts);
    }

    public function whatsappMessage(?string $guestName = null): string
    {
        $url = route('invitation.show', $this->invitation_code);
        $recipient = "Kepada Yth.\nBapak/Ibu/Saudara/i";

        if ($guestName) {
            $recipient .= "\n*{$guestName}*";
            $url .= '?to='.rawurlencode($guestName);
        }

        $recipient .= "\n_______\n";
        $couple = $this->couple_title;
        $date = $this->wedding_date_formatted ?: '-';

        return <<<TEXT
{$recipient}
Tanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami:

*{$couple}*
{$date}

Berikut link undangan kami untuk info lengkap acara:
{$url}

Merupakan suatu kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.

Silakan konfirmasi kehadiran melalui link undangan.

Catatan:
Untuk pengalaman terbaik, buka melalui Google Chrome terbaru.

Terima kasih.

Hormat kami,
{$couple}

_Undangan digital by Weddintation_
TEXT;
    }

    public function getBackgroundMusicSourceAttribute(): ?string
    {
        if ($this->custom_music) {
            return $this->custom_music;
        }

        foreach ([
            'music/Christina-Perri-A-Thousand-Years-The-Piano-Guys.m4a',
            'music/Christina-Perri-A-Thousand-Years-The-Piano-Guys.mp3',
        ] as $musicFile) {
            if (file_exists(public_path($musicFile))) {
                return $musicFile;
            }
        }

        return null;
    }

    public function getBackgroundMusicUrlAttribute(): ?string
    {
        $source = $this->background_music_source;
        if (! $source) {
            return null;
        }

        return str_starts_with($source, 'http')
            ? $source
            : (str_starts_with($source, 'music/') ? asset($source) : asset('storage/'.$source));
    }

    public function getBackgroundMusicTypeAttribute(): string
    {
        $source = $this->background_music_source;
        $extension = $source
            ? strtolower(pathinfo(parse_url($source, PHP_URL_PATH) ?: $source, PATHINFO_EXTENSION))
            : '';

        return in_array($extension, ['m4a', 'mp4'], true) ? 'audio/mp4' : 'audio/mpeg';
    }

    public function getBridePhotoUrlAttribute(): string
    {
        if ($this->bride_photo) {
            return str_starts_with($this->bride_photo, 'http') ? $this->bride_photo : asset('storage/'.$this->bride_photo);
        }

        return 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=600';
    }

    public function getGroomPhotoUrlAttribute(): string
    {
        if ($this->groom_photo) {
            return str_starts_with($this->groom_photo, 'http') ? $this->groom_photo : asset('storage/'.$this->groom_photo);
        }

        return 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600';
    }

    public function getCoverPhotoUrlAttribute(): string
    {
        if ($this->cover_photo) {
            return str_starts_with($this->cover_photo, 'http') ? $this->cover_photo : asset('storage/'.$this->cover_photo);
        }

        return 'https://images.unsplash.com/photo-1519741497674-611481863552?w=1920';
    }

    public function getGalleryPhotoUrlsAttribute(): array
    {
        if (is_array($this->gallery_photos) && count($this->gallery_photos) > 0) {
            return array_map(function ($path) {
                return str_starts_with($path, 'http') ? $path : asset('storage/'.$path);
            }, $this->gallery_photos);
        }

        return [
            'https://images.unsplash.com/photo-1519741497674-611481863552?w=600',
            'https://images.unsplash.com/photo-1529636798458-92182e662485?w=600',
            'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=600',
            'https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?w=600',
            'https://images.unsplash.com/photo-1522673607200-164d1b6ce486?w=600',
            'https://images.unsplash.com/photo-1591604466107-ec97de577aff?w=600',
        ];
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function deleteUploadedFiles(): void
    {
        $paths = [
            $this->bride_photo,
            $this->groom_photo,
            $this->cover_photo,
            $this->custom_music,
        ];

        foreach ($this->gallery_photos ?? [] as $photo) {
            $paths[] = $photo;
        }

        foreach ($this->love_story_milestones ?? [] as $milestone) {
            $paths[] = is_array($milestone) ? ($milestone['photo'] ?? null) : null;
        }

        $paths = array_filter(
            $paths,
            fn ($path) => is_string($path) && str_starts_with($path, 'invitations/')
        );

        if ($paths) {
            Storage::disk('public')->delete(array_values(array_unique($paths)));
        }
    }
}
