<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'UserID';

    protected $fillable = [
        'Username', 'Password', 'Email', 'NamaLengkap', 'Alamat', 'role',
    ];

    protected $hidden = [
        'Password', 'remember_token',
    ];

    // Beritahu Laravel kalau kolom password kita namanya 'Password' (P kapital)
    public function getAuthPassword()
    {
        return $this->Password;
    }
}