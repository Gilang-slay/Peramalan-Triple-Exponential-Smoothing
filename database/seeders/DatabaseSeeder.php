<?php

namespace Database\Seeders;

use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Insert admin user
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nama' => 'Admin',
                'username' => 'admin',
                'password' => bcrypt('12345678'),
                'role' => 'admin',
                'status' => 1,
                'no_hp' => '0812345670',
            ]
        );

        // Insert manager user
        User::updateOrCreate(
            ['email' => 'manager@gmail.com'],
            [
                'nama' => 'Manager',
                'username' => 'manager',
                'password' => bcrypt('12345678'),
                'role' => 'manager',
                'status' => 1,
                'no_hp' => '0812345671',
            ]
        );

        // Insert penjualan user
        User::updateOrCreate(
            ['email' => 'penjualan@gmail.com'],
            [
                'nama' => 'Penjualan',
                'username' => 'penjualan',
                'password' => bcrypt('12345678'),
                'role' => 'penjualan',
                'status' => 1,
                'no_hp' => '0812345678',
            ]
        );

        // Insert pemilik toko user
        User::updateOrCreate(
            ['email' => 'pemilik@gmail.com'],
            [
                'nama' => 'Pemilik Toko',
                'username' => 'pemilik',
                'password' => bcrypt('12345678'),
                'role' => 'pemilik_toko',
                'status' => 1,
                'no_hp' => '0812345679',
            ]
        );

        // Produk akan di-import dari file Excel
        // Tidak ada seeder produk default untuk menghindari konflik dengan import
    }
}

