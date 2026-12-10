<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'username', 'password', 'role', 'status', 'phone',
        'nik_hash', 'nik_masked', 'sipa_number', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token', 'nik_hash'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'email_verified_at' => 'datetime',
        ];
    }

    public function isOwner(): bool { return $this->role === 'owner'; }
    public function isStaff(): bool { return in_array($this->role, ['kasir', 'owner'], true); }
    public function hasNik(): bool { return ! empty($this->nik_hash); }

    public function initials(): string
    {
        return collect(preg_split('/\s+/', trim($this->name)))->take(2)
            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    }

    public function orders() { return $this->hasMany(Order::class); }
}
