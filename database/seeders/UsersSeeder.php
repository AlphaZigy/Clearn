<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    
    public function run()
    {
        for ($i = 0; $i < 300; $i++) {
            $reg_number = generate_reg_number();
            User::create([
                'registration_number' => $reg_number,
                'name' => fake()->name(),
                'gender' => fake()->boolean(60) ? 'male' : 'female',
                'role' => 'student',
                'email' => fake()->email(),
                'password' => Hash::make('12345678'),
            ]);
        }

    }
    
}

function generate_reg_number()
{
    $prefix = 'P' . '22';
    $suffix = str_pad(mt_rand(1, 99999), 4, '0', STR_PAD_LEFT);
    $letter = chr(rand(65, 90));
    $reg_number = $prefix . $suffix . $letter;
    return $reg_number;
}

