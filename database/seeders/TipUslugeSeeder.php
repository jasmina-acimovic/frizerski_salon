<?php

namespace Database\Seeders;

use App\Models\TipUsluge;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


class TipUslugeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tipUsluge = new TipUsluge();
        $tipUsluge->naziv = 'šišanje';
        $tipUsluge->save();

        $tipUsluge = new TipUsluge();
        $tipUsluge->naziv = 'farbanje';
        $tipUsluge->save();

        $tipUsluge = new TipUsluge();
        $tipUsluge->naziv = 'nega kose';
        $tipUsluge->save();

        $tipUsluge = new TipUsluge();
        $tipUsluge->naziv = 'frizure';
        $tipUsluge->save();


    }
}

