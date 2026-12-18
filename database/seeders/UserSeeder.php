<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Moderator',
            'email' => 'kit223388223388@gmail.com',
            'password' => Hash::make('123456'),
            'role_id' => 1,
        ]);
    }
}
