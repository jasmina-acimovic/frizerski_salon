<?php

namespace Database\Seeders;

use App\Models\DuzinaKose;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DuzinaKoseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $duzinaKose = new DuzinaKose();
        $duzinaKose->naziv = 'kratka';
        $duzinaKose->save();

        $duzinaKose = new DuzinaKose();
        $duzinaKose->naziv = 'srednja';
        $duzinaKose->save();

        $duzinaKose = new DuzinaKose();
        $duzinaKose->naziv = 'duga';
        $duzinaKose->save();

    }

}
