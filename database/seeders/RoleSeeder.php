<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        Role::create(['id' => 1, 'name' => 'moderator']);
        Role::create(['id' => 2, 'name' => 'reader']);
    }
}
