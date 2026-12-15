<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Storage;

class AqiqahInvitation extends Model
{
    protected $fillable = [
        'user_id', 'theme_id', 'invitation_code',
        'baby_name', 'baby_nickname', 'baby_gender', 'child_order',
        'baby_birth_date', 'baby_birth_place', 'father_name', 'mother_name',
        'event_title', 'event_date', 'event_time',
        'venue_name', 'venue_address', 'venue_map_link',
        'opening_quote', 'name_meaning', 'parents_message', 'event_notes',
        'cover_photo', 'baby_photo', 'gallery_photos', 'custom_music',
        'bank_name', 'bank_account_number', 'bank_account_name',
        'status', 'views_count',
    ];

    protected function casts(): array
    {
        return [
            'baby_birth_date' => 'date',
            'event_date' => 'date',
            'gallery_photos' => 'array',
            'child_order' => 'integer',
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
            if (empty($invitation->event_title)) {
                $invitation->event_title = 'Tasyakuran Aqiqah';
            }
        });

        static::deleting(function (AqiqahInvitation $invitation) {
            $invitation->guests()->delete();
            $invitation->wishes()->delete();
            $invitation->deleteUploadedFiles();
        });
    }

    public static function generateCode(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        do {
            $code = 'AQ'.collect(range(1, 7))->map(fn () => $chars[random_int(0, strlen($chars) - 1)])->implode('');
        } while (static::where('invitation_code', $code)->exists());

        return $code;
    }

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

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function getDisplayTitleAttribute(): string
    {
        return $this->baby_name;
    }

    public function getChildOrderLabelAttribute(): ?string
    {
        return [
            1 => 'pertama',
            2 => 'kedua',
            3 => 'ketiga',
            4 => 'keempat',
            5 => 'kelima',
        ][$this->child_order] ?? null;
    }

    public function getBabyGenderLabelAttribute(): ?string
    {
        return match ($this->baby_gender) {
            'L' => 'Putra',
            'P' => 'Putri',
            default => null,
        };
    }

    public function getEventDateFormattedAttribute(): ?string
    {
        if (! $this->event_date) {
            return null;
        }

        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $ts = $this->event_date->timestamp;

        return $days[date('w', $ts)].', '.date('d', $ts).' '.$months[(int) date('m', $ts)].' '.date('Y', $ts);
    }

    public function getBabyBirthDateFormattedAttribute(): ?string
    {
        if (! $this->baby_birth_date) {
            return null;
        }

        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $ts = $this->baby_birth_date->timestamp;

        return $days[date('w', $ts)].', '.date('d', $ts).' '.$months[(int) date('m', $ts)].' '.date('Y', $ts);
    }

    public function whatsappMessage(?string $guestName = null): string
    {
        $url = route('aqiqah.show', $this->invitation_code);
        $recipient = "Kepada Yth.\nBapak/Ibu/Saudara/i";

        if ($guestName) {
            $recipient .= "\n*{$guestName}*";
            $url .= '?to='.rawurlencode($guestName);
        }

        $recipient .= "\n_______\n";
        $date = $this->event_date_formatted ?: '-';
        $title = $this->event_title ?: 'Tasyakuran Aqiqah';

        return <<<TEXT
{$recipient}
Dengan penuh rasa syukur, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri {$title} buah hati kami:

*{$this->baby_name}*
{$date}

Berikut link undangan kami untuk info lengkap acara:
{$url}

Merupakan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu untuk si kecil.

Silakan konfirmasi kehadiran melalui link undangan.

Terima kasih.

Hormat kami,
{$this->father_name} & {$this->mother_name}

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

    public function getBabyPhotoUrlAttribute(): ?string
    {
        return $this->photoUrl($this->baby_photo);
    }

    public function getCoverPhotoUrlAttribute(): ?string
    {
        return $this->photoUrl($this->cover_photo);
    }

    public function getGalleryPhotoUrlsAttribute(): array
    {
        return array_values(array_filter(array_map(
            fn ($path) => $this->photoUrl($path),
            is_array($this->gallery_photos) ? $this->gallery_photos : []
        )));
    }

    private function photoUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return str_starts_with($path, 'http') ? $path : asset('storage/'.$path);
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function deleteUploadedFiles(): void
    {
        $paths = [$this->baby_photo, $this->cover_photo, $this->custom_music];

        foreach ($this->gallery_photos ?? [] as $photo) {
            $paths[] = $photo;
        }

        $paths = array_filter(
            $paths,
            fn ($path) => is_string($path) && str_starts_with($path, 'aqiqah/')
        );

        if ($paths) {
            Storage::disk('public')->delete(array_values(array_unique($paths)));
        }
    }
}
