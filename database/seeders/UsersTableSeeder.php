<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    //Crear 1 usuario administrador (rol_id = 1)
    public function run(): void
    {
        User::create([
            'name'=>'Admin',
            'lastname'=>'Principal',
            'telephone'=>'3123456789',
            'email'=>'admin@example.com',
            'photo'=>null,
            'password'=>Hash::make('password'),
            'rol_id'=>1,
        ]);

        User::factory()->count(3)->create([
            'rol_id' => 2,
        ]);

        User::factory()->count(10)->create([
            'rol_id'=>3,
        ]);
    }
}
