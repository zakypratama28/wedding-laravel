<?php

namespace App\Models;

use App\Mail\VerificationCodeMail;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'avatar', 'role_id', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token', 'verification_code'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'verification_expires_at' => 'datetime',
            'verification_sent_at' => 'datetime',
        ];
    }

    /* ---- Relationships ---- */

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(WeddingInvitation::class);
    }

    public function aqiqahInvitations(): HasMany
    {
        return $this->hasMany(AqiqahInvitation::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /* ---- Helpers ---- */

    public function sendVerificationCode(): void
    {
        $code = (string) random_int(100000, 999999);

        $this->forceFill([
            'verification_code' => Hash::make($code),
            'verification_expires_at' => now()->addMinutes(10),
            'verification_attempts' => 0,
            'verification_sent_at' => now(),
        ])->save();

        Mail::to($this->email)->send(new VerificationCodeMail($this, $code));
    }

    public function isAdmin(): bool
    {
        return $this->role?->name === 'admin';
    }

    public function isCustomer(): bool
    {
        return $this->role?->name === 'customer';
    }

    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);
        $initials = strtoupper(substr($words[0], 0, 1));
        if (isset($words[1])) {
            $initials .= strtoupper(substr($words[1], 0, 1));
        }

        return $initials;
    }

    /* ---- Scopes ---- */

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeCustomers($query)
    {
        return $query->whereHas('role', fn ($q) => $q->where('name', 'customer'));
    }
}
