<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

use function Symfony\Component\Clock\now;

class UserSeeder extends Seeder
{
    
    public function run(): void
    {
        //FORMA BÁSICA, NO SE PUEDE USAR EL MODELO
        // DB::table('users')->insert([
        //     [
        //     'name' => 'Miguel',
        //     'email' => 'miguel@example.com',
        //     'password' => Hash::make('1234'),
        //     'email_verified_at' => now(),
        //     'created_at' => now(),
        //     'updated_at' => now(),
        //     ],
        //     [
        //     'name' => 'Hugo',
        //     'email' => 'hugo@example.com',
        //     'password' => Hash::make('1234'),
        //     'email_verified_at' => now(),
        //     'created_at' => now(),
        //     'updated_at' => now(),
        //     ]
        // ]);

        //FORMA SEPARADA, SE PUEDE USAR EL MODELO
        User::create(
            [
            'name' => 'Miguel',
            'email' => 'miguel@example.com',
            'password' =>'1234',
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        User::create(
        [
            'name' => 'Hugo',
            'email' => 'hugo@example.com',
            'password' => '1234',
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
