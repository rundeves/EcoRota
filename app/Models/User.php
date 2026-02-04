<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name','email','password','role','is_active','must_change_password',
        'last_login_at','last_login_ip'
    ];

    protected $hidden = ['password','remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'is_active' => 'boolean',
        'must_change_password' => 'boolean',
    ];

    public function isRole(string $role): bool
    {
        return ($this->role ?? '') === $role;
    }

    public function isAnyRole(array $roles): bool
    {
        return in_array((string)($this->role ?? ''), $roles, true);
    }
}
