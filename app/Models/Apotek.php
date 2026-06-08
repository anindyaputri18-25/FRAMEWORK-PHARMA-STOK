<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apotek extends Model
{
    protected $table = 'apoteks';
    
    protected $fillable = [
        'nama_apotek',
        'kota',
        'provinsi',
        'status',
    ];

    public function medicines()
    {
        return $this->hasMany(Medicine::class, 'id_apotek');
    }

    public function users()
    {
        return $this->hasMany(User::class, 'id_apotek');
    }
}