<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_STUDENT = 'student';
    public const ROLE_ADMINISTRATOR = 'administrator';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    public function isAdministrator(): bool
    {
        return $this->role === self::ROLE_ADMINISTRATOR;
    }

    public function canSubmitRequest(): bool
    {
        return $this->isStudent();
    }

    public function canReviewRequests(): bool
    {
        return $this->isAdministrator();
    }

    public function canViewAllRecords(): bool
    {
        return $this->isAdministrator();
    }

    /**
     * Light, muted pastel pairs (background, foreground) for the account avatar.
     *
     * The pair is picked deterministically from the email, so a given account
     * always renders the same colour on every page load — it only looks random
     * because the hash scatters users across the palette.
     *
     * @return array{bg: string, fg: string}
     */
    public function avatarColor(): array
    {
        $palette = [
            ['bg' => '#e8f0fe', 'fg' => '#3b6fa8'], // soft blue
            ['bg' => '#e7f5ec', 'fg' => '#2f7a52'], // mint
            ['bg' => '#fdf0e6', 'fg' => '#a9613a'], // peach
            ['bg' => '#f3ecfa', 'fg' => '#6d4fa8'], // lavender
            ['bg' => '#fdecf2', 'fg' => '#a84c77'], // rose
            ['bg' => '#e8f6f6', 'fg' => '#2e7d7d'], // teal
            ['bg' => '#fbf3e0', 'fg' => '#8a6b2f'], // sand
            ['bg' => '#efeff7', 'fg' => '#5a5f9e'], // periwinkle
        ];

        $index = abs(crc32((string) $this->email)) % count($palette);

        return $palette[$index];
    }
}
