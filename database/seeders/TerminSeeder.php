<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Termin;


class TerminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $termin = new Termin();
        $termin->datum = date('Y-m-d', strtotime('-50 days'));
        $termin->vreme = '09:00:00';
        $termin->status = 'završeno';
        $termin->klijent_id = 1;
        $termin->frizer_id = 3;
        $termin->save();

        $termin = new Termin();
        $termin->datum = date('Y-m-d', strtotime('-51 days'));
        $termin->vreme = '09:00:00';
        $termin->status = 'završeno';
        $termin->klijent_id = 2;
        $termin->frizer_id = 2;
        $termin->save();

        $termin = new Termin();
        $termin->datum = date('Y-m-d', strtotime('-10 days'));
        $termin->vreme = '09:00:00';
        $termin->status = 'završeno';
        $termin->klijent_id = 3;
        $termin->frizer_id = 1;
        $termin->save();

        $termin = new Termin();
        $termin->datum = date('Y-m-d', strtotime('-15 days'));
        $termin->vreme = '10:00:00';
        $termin->status = 'završeno';
        $termin->klijent_id = 4;
        $termin->frizer_id = 1;
        $termin->save();


        $termin = new Termin();
        $termin->datum = date('Y-m-d', strtotime('now')); // Današnji datum u formatu YYYY-MM-DD
        $termin->vreme = '09:00:00';
        $termin->status = 'završeno';
        $termin->klijent_id = 5;
        $termin->frizer_id = 1;
        $termin->save();

        $termin = new Termin();
        $termin->datum = date('Y-m-d', strtotime('now')); // Današnji datum u formatu YYYY-MM-DD
        $termin->vreme = '10:00:00';
        $termin->status = 'zakazano';
        $termin->klijent_id = 6;
        $termin->frizer_id = 1;
        $termin->save();

        $termin = new Termin();
        $termin->datum = date('Y-m-d', strtotime('now')); // Današnji datum u formatu YYYY-MM-DD
        $termin->vreme = '10:30:00';
        $termin->status = 'zakazano';
        $termin->klijent_id = 7;
        $termin->frizer_id = 2;
        $termin->save();

        $termin = new Termin();
        $termin->datum = date('Y-m-d', strtotime('now')); // Današnji datum u formatu YYYY-MM-DD
        $termin->vreme = '11:30:00';
        $termin->status = 'otkazano';
        $termin->klijent_id = 8;
        $termin->frizer_id = 2;
        $termin->save();

        $termin = new Termin();
        $termin->datum = date('Y-m-d', strtotime('now')); // Današnji datum u formatu YYYY-MM-DD
        $termin->vreme = '13:30:00';
        $termin->status = 'odbačeno';
        $termin->klijent_id = 9;
        $termin->frizer_id = 1;
        $termin->save();

        $termin = new Termin();
        $termin->datum = date('Y-m-d', strtotime('+1 day')); // Datum za sutra u formatu YYYY-MM-DD
        $termin->vreme = '12:00:00'; // Vreme tačno u podne
        $termin->status = 'zakazano';
        $termin->klijent_id = 10;
        $termin->frizer_id = 3;
        $termin->save();

        $termin = new Termin();
        $termin->datum = date('Y-m-d', strtotime('+2 days')); // Datum za dva dana unapred u formatu YYYY-MM-DD
        $termin->vreme = '09:00:00'; // Vreme tačno u 09:00
        $termin->status = 'otkazano';
        $termin->klijent_id = 11;
        $termin->frizer_id = 1;
        $termin->save();

        $termin = new Termin();
        $termin->datum = date('Y-m-d', strtotime('+7 days'));
        $termin->vreme = '18:00:00';
        $termin->status = 'odbačeno';
        $termin->klijent_id = 12;
        $termin->frizer_id = 1;
        $termin->save();

        $termin = new Termin();
        $termin->datum = date('Y-m-d', strtotime('next Monday'));
        $termin->vreme = '17:30:00';
        $termin->status = 'zakazano';
        $termin->klijent_id = 13;
        $termin->frizer_id = 2;
        $termin->save();
    }
}
