<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $table = 'medicines';
    
    protected $fillable = [
        'id_apotek',
        'nama_obat',
        'kategori',
        'jumlah',
        'expired_date',
        'supplier',
        'wa_supplier',
    ];

    public function apotek()
    {
        return $this->belongsTo(Apotek::class, 'id_apotek');
    }
}