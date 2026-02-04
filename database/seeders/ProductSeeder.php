<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
            'name' => 'Ratón',
            'description' => 'Ratón ergonómico',
            'price' => 19.99,
            'user_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
            ],
            [
            'name' => 'Teclado',
            'description' => 'Teclado USB',
            'price' => 29.99,
            'user_id' => 2,
            'created_at' => now(),
            'updated_at' => now(),
            ]
        ]);
    }
}
