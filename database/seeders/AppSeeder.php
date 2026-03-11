<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class AppSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Dimas Indra',
            'username' => 'dimascust',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        Product::create(['name' => 'Kopi Kapal Api', 'price' => 5000]);
        Product::create(['name' => 'Indomie Goreng', 'price' => 3500]);
        Product::create(['name' => 'Susu Ultra 250ml', 'price' => 7000]);
        Product::create(['name' => 'Teh Botol Sosro', 'price' => 4500]);
        Product::create(['name' => 'Api Anggur', 'price' => 22000]);
        Product::create(['name' => 'Anggur Muscat', 'price' => 52000]);
        Product::create(['name' => 'Oplo', 'price' => 22000]);
        Product::create(['name' => 'Ice Sugar', 'price' => 11000]);
        Product::create(['name' => 'TEBS', 'price' => 4000]);
        Product::create(['name' => 'Roti', 'price' => 2000]);
    }
}
