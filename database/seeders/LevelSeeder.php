<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LevelSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('levels')->insert([
            [
                'id_level' => 1,
                'level' => 'Admin',
            ],
            [
                'id_level' => 2,
                'level' => 'Petugas',
            ],
            [
                'id_level' => 3,
                'level' => 'Manager',
            ],
        ]);
    }
}