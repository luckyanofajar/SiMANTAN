<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'alamat',
        'provider',
        'provider_id',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /*
    |--------------------------------------------------------------------------
    | ACCESSOR FOTO PROFILE
    |--------------------------------------------------------------------------
    */

    public function getAvatarUrlAttribute()
    {
        // kalau ada avatar
        if ($this->avatar && file_exists(public_path('storage/' . $this->avatar))) {

            return asset('storage/' . $this->avatar);
        }

        // default avatar
        return asset('images/default-avatar.png');
    }

    /*
    |--------------------------------------------------------------------------
    | ROLE CHECK
    |--------------------------------------------------------------------------
    */

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPetani()
    {
        return $this->role === 'petani';
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */

    // relasi penyewaan user
    public function penyewaans()
    {
        return $this->hasMany(Penyewaan::class);
    }
}