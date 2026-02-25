<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CenovnikTerminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('cenovnik_termin')->insert([
            ['cenovnik_id' => 10, 'termin_id' => 1],
            ['cenovnik_id' => 13, 'termin_id' => 2],
            ['cenovnik_id' => 2, 'termin_id' => 3],
            ['cenovnik_id' => 4, 'termin_id' => 3],
            ['cenovnik_id' => 4, 'termin_id' => 4],
            ['cenovnik_id' => 5, 'termin_id' => 5],
            ['cenovnik_id' => 10, 'termin_id' => 6],
            ['cenovnik_id' => 11, 'termin_id' => 7],
            ['cenovnik_id' => 2, 'termin_id' => 8],
            ['cenovnik_id' => 5, 'termin_id' => 9],
            ['cenovnik_id' => 1, 'termin_id' => 10],
            ['cenovnik_id' => 4, 'termin_id' => 10],
            ['cenovnik_id' => 7, 'termin_id' => 11],
            ['cenovnik_id' => 9, 'termin_id' => 12],
            ['cenovnik_id' => 7, 'termin_id' => 13],
        ]);
    }
}
