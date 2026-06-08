<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Apotek; // <-- Panggil model Apotek

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $idApotek = Apotek::first()->id ?? 1; 

        DB::table('medicines')->insert([
            [
                'id_apotek'    => $idApotek, 
                'nama_obat'    => 'Paracetamol 500mg',
                'kategori'     => 'Obat Bebas',
                'jumlah'       => 150,
                'expired_date' => '2026-12-31',
                'supplier'     => 'PT Kimia Farma',
                'wa_supplier'  => '6281234567890',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'id_apotek'    => $idApotek,
                'nama_obat'    => 'Amoxicillin 500mg',
                'kategori'     => 'Obat Keras',
                'jumlah'       => 10,
                'expired_date' => '2026-06-30',
                'supplier'     => 'PT Kalbe Farma',
                'wa_supplier'  => '6289876543210',
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
            [
                'id_apotek'    => $idApotek,
                'nama_obat'    => 'Vitamin C 1000mg',
                'kategori'     => 'Obat Bebas',
                'jumlah'       => 0,
                'expired_date' => '2027-01-01',
                'supplier'     => 'PT Sido Muncul',
                'wa_supplier'  => null,
                'created_at'   => now(),
                'updated_at'   => now(),
            ],
        ]);
    }
}