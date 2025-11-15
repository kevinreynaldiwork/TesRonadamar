<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
     public function run()
    {
        DB::table('users')->insert([
            'username'   => 'admin',
            'email'      => 'admin@gmail.com',
            'password'   => 'admin123',
            'role'       => 'admin',
            'created_by' => 'system',
            'created_on' => now(),
            'updated_by' => 'system',
            'updated_on' => now(),
            'Active'     => true,
        ]);
    }
}
