<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'user_level',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'user_level' => 'integer',
            'password' => 'hashed',
        ];
    }

    public function isSuperadmin(): bool
    {
        return (int) $this->user_level === 1;
    }

    public function isAdmin(): bool
    {
        return (int) $this->user_level === 2;
    }

    public function isOperator(): bool
    {
        return (int) $this->user_level === 3;
    }

    public function hasRole(int $role): bool
    {
        return (int) $this->user_level === $role;
    }

    public function getRoleLabelAttribute(): string
    {
        return match ((int) $this->user_level) {
            1 => 'Superadmin',
            2 => 'Admin',
            default => 'Operator',
        };
    }
}
