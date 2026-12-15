<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;

    /** A jelszó hash-e a password_hash oszlopban van (lásd az adatszótárat). */
    protected $authPasswordName = 'password_hash';

    protected $fillable = ['email', 'username', 'full_name', 'password_hash', 'theme'];

    protected $hidden = ['password_hash'];

    protected function casts(): array
    {
        return [
            'password_hash' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /** Nincs „emlékezz rám” token oszlop: a bejelentkezést a munkamenet tartja meg. */
    public function getRememberTokenName()
    {
        return null;
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_members')
            ->withPivot('role', 'joined_at');
    }
}
