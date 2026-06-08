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
        'username',
        'id_apotek',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function apotek()
    {
        return $this->belongsTo(Apotek::class, 'id_apotek');
    }
}