<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InvitationTheme extends Model
{
    public const CATEGORIES = [
        'elegant' => 'Elegan',
        'minimalist' => 'Minimalis',
        'modern' => 'Modern',
        'rustic' => 'Rustic',
        'traditional' => 'Adat / Tradisional',
        'floral' => 'Floral',
        'islamic' => 'Islami',
        'fun' => 'Ceria & Anak',
    ];

    public const EVENT_TYPES = [
        'wedding' => 'Pernikahan',
        'aqiqah' => 'Aqiqah',
    ];

    protected $fillable = [
        'name', 'slug', 'description', 'thumbnail', 'template_file',
        'category', 'event_type', 'is_premium', 'is_active', 'price',
    ];

    protected function casts(): array
    {
        return [
            'is_premium' => 'boolean',
            'is_active' => 'boolean',
            'price' => 'decimal:2',
        ];
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(WeddingInvitation::class, 'theme_id');
    }

    public function aqiqahInvitations(): HasMany
    {
        return $this->hasMany(AqiqahInvitation::class, 'theme_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeEvent($query, string $eventType)
    {
        return $query->where('event_type', $eventType);
    }

    public function scopeFree($query)
    {
        return $query->where('is_premium', false);
    }

    public function scopePremium($query)
    {
        return $query->where('is_premium', true);
    }

    public static function availableTemplates(string $eventType = 'wedding'): array
    {
        $folder = $eventType === 'aqiqah' ? 'views/invitation-templates/aqiqah/' : 'views/invitation-templates/';
        $files = glob(resource_path($folder.'*.blade.php')) ?: [];

        $templates = array_map(
            fn (string $file) => basename($file, '.blade.php'),
            $files
        );

        sort($templates);

        return $templates ?: ($eventType === 'aqiqah' ? [] : ['elegant-gold']);
    }

    public static function categoryLabel(?string $category): string
    {
        return self::CATEGORIES[$category] ?? ucfirst((string) $category);
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::categoryLabel($this->category);
    }
}
