<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ApotekSeeder::class,
            MedicineSeeder::class,
        ]);

        User::create([
            'username'   => 'superadmin',
            'email'      => 'superadmin@pharmastock.com',
            'password'   => Hash::make('admin123'),
            'role'       => 'Super Admin',
            'id_apotek'  => null,
        ]);

        User::create([
            'username'   => 'admin_apotek1',
            'email'      => 'admin@apotek1.com',
            'password'   => Hash::make('admin123'),
            'role'       => 'Admin',
            'id_apotek'  => 1,
        ]);
    }
}