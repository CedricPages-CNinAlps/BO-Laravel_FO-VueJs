<?php

namespace App\Models;

use App\Models\Concerns\Historise;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, Historise;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'totp_secret',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'actif' => 'boolean',
        'totp_secret' => 'encrypted',
        'totp_active_le' => 'datetime',
    ];

    /** S10 : double authentification obligatoire pour le super admin et l'admin, possible pour les autres. */
    public function doitAvoirDeuxFacteurs(): bool
    {
        return in_array($this->role, [config('groupemo.roles.super'), config('groupemo.roles.admin')], true);
    }
}
