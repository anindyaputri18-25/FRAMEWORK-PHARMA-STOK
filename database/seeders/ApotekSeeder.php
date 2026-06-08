<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApotekSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('apoteks')->insert([
            [
                'nama_apotek' => 'Apotek Sehat Sejahtera',
                'kota'        => 'Madiun',
                'provinsi'    => 'Jawa Timur',
                'status'      => 'aktif',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'nama_apotek' => 'Apotek Maju Bersama',
                'kota'        => 'Solo',
                'provinsi'    => 'Jawa Tengah',
                'status'      => 'aktif',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}