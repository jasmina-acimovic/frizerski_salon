<?php

namespace Database\Seeders;

use App\Models\TipKlijenta;
use Illuminate\Database\Seeder;

class TipKlijentaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $tipKlijenta = new TipKlijenta();
        $tipKlijenta->naziv = 'muško';
        $tipKlijenta->save();

        $tipKlijenta = new TipKlijenta();
        $tipKlijenta->naziv = 'žensko';
        $tipKlijenta->save();

        $tipKlijenta = new TipKlijenta();
        $tipKlijenta->naziv = 'dete';
        $tipKlijenta->save();
    }
}
