<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable implements FilamentUser, HasAvatar
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'fcm_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the user's avatar URL.
     */
    protected function avatar(): Attribute
    {
        return Attribute::make(
            get: function (?string $value, array $attributes) {
                // Return the raw value for Filament views
                if (!request()->is('api/*')) {
                    return $value;
                }

                if (!$value) {
                    return 'https://ui-avatars.com/api/?name=' . urlencode($attributes['name'] ?? 'User') . '&color=FFFFFF&background=09090b';
                }

                // If it already starts with http, return it as is (e.g., Google login)
                if (str_starts_with($value, 'http')) {
                    return $value;
                }

                // If it already starts with /storage/ or storage/, use asset()
                $path = ltrim($value, '/');
                if (!str_starts_with($path, 'storage/')) {
                    $path = 'storage/' . $path;
                }

                return asset($path);
            }
        );
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->email === 'sokhengofficial321@gmail.com';
    }

    public function getFilamentAvatarUrl(): ?string
    {
        $val = $this->getRawOriginal('avatar');
        return $val ? '/storage/' . $val : 'https://ui-avatars.com/api/?name=' . urlencode($this->name ?? 'User') . '&color=FFFFFF&background=09090b';
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
