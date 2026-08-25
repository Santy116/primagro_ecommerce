<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@primeragro.com'],
            [
                'name' => 'Admin PT Primer Agro Lestari',
                'phone' => '081234567890',
                'address' => 'PT Primer Agro Lestari',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'status' => 'aktif',
                'locale' => 'id',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pemilik@primeragro.com'],
            [
                'name' => 'Pemilik Perusahaan',
                'phone' => '081234567891',
                'address' => 'PT Primer Agro Lestari',
                'password' => Hash::make('pemilik12345'),
                'role' => 'pemilik',
                'status' => 'aktif',
                'locale' => 'id',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pelanggan@example.com'],
            [
                'name' => 'Pelanggan Contoh',
                'phone' => '081234567892',
                'address' => 'Cianjur, Jawa Barat',
                'password' => Hash::make('pelanggan12345'),
                'role' => 'pelanggan',
                'status' => 'aktif',
                'locale' => 'id',
            ]
        );
    }
}