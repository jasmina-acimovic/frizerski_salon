<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Frizer;

class FrizerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $frizer = new Frizer();
        $frizer->ime = 'Jelena';
        $frizer->prezime = 'Marković';
        $frizer->kategorija_frizer_id = 2;
        $frizer->save();

        $frizer = new Frizer();
        $frizer->ime = 'Milica';
        $frizer->prezime = 'Nikolić';
        $frizer->kategorija_frizer_id = 1;
        $frizer->save();

        $frizer = new Frizer();
        $frizer->ime = 'Sanja';
        $frizer->prezime = 'Vukomanović';
        $frizer->kategorija_frizer_id = 2;
        $frizer->save();
    }
}
