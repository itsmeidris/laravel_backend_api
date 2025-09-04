<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class FootballSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('football')->insert([
            'pl_name' => 'Ronaldo',
            'pl_email' => 'ronaldo7@gmail.com',
            'pl_password' => Hash::make('secret123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
