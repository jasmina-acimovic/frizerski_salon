<?php

namespace Database\Seeders;

use App\Models\KategorijaFrizer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategorijaFrizerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategorijaFrizer = new KategorijaFrizer();
        $kategorijaFrizer->naziv = 'muški';
        $kategorijaFrizer->save();

        $kategorijaFrizer = new KategorijaFrizer();
        $kategorijaFrizer->naziv = 'ženski';
        $kategorijaFrizer->save();
    }
}

