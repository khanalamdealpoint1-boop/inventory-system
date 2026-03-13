<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // User ka role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // User Admin hai?
    public function isAdmin()
    {
        return $this->role && $this->role->name === 'admin';
    }

    // User Staff hai?
    public function isStaff()
    {
        return $this->role && $this->role->name === 'staff';
    }
}