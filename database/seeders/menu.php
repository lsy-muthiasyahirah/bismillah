<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
// WAJIB TAMBAHKAN BARIS INI:
use Illuminate\Support\Facades\DB; 

class menu extends Seeder
{
    public function run(): void
    {
        DB::table('menu')->insert([
        [
            'menu' => 'Jenaka Coffee',
            'harga' => 15000.00
        ],
        [
            'menu' => 'Americano',
            'harga' => 10000.00
        ],
        [
            'menu' => 'Aren Coffee',
            'harga' => 15000.00
        ],
        [
            'menu' => 'Butterscotch Coffee',
            'harga' => 15000.00
        ],
        [
            'menu' => 'Coffee Latte',
            'harga' => 15000.00
        ],
        [
            'menu' => 'Caramel Coffee',
            'harga' => 15000.00
        ],
        [
            'menu' => 'Hazelnut Coffee',
            'harga' => 15000.00
        ],
        [
            'menu' => 'Pandan Coffee',
            'harga' => 15000.00
        ],
        [
            'menu' => 'Spanish Coffee',
            'harga' => 15000.00
        ],
        [
            'menu' => 'Vanila Coffee',
            'harga' => 15000.00
        ]
    ]);
    }
}