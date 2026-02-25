<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cenovnik;

class CenovnikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Muško šišanje - mašinica';
        $ponuda->tip_usluge_id = 1;
        $ponuda->duzina_kose_id = null;
        $ponuda->tip_klijenta_id = 1;
        $ponuda->cena = 1200.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Muško šišanje - kratka kosa';
        $ponuda->tip_usluge_id = 1;
        $ponuda->duzina_kose_id = 1;
        $ponuda->tip_klijenta_id = 1;
        $ponuda->cena = 450.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Muško šišanje - srednja kosa';
        $ponuda->tip_usluge_id = 1;
        $ponuda->duzina_kose_id = 2;
        $ponuda->tip_klijenta_id = 1;
        $ponuda->cena = 600.00;
        $ponuda->save();


        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Muško šišanje - duga kosa';
        $ponuda->tip_usluge_id = 1;
        $ponuda->duzina_kose_id = 3;
        $ponuda->tip_klijenta_id = 1;
        $ponuda->cena = 900.00;
        $ponuda->save();


        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Dečije muško šišanje';
        $ponuda->tip_usluge_id = 1;
        $ponuda->duzina_kose_id = null;
        $ponuda->tip_klijenta_id = 3;
        $ponuda->cena = 1200.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Dečije žensko šišanje';
        $ponuda->tip_usluge_id = 1;
        $ponuda->duzina_kose_id = null;
        $ponuda->tip_klijenta_id = 3;
        $ponuda->cena = 2200.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Žensko šišanje - kratka kosa';
        $ponuda->tip_usluge_id = 1;
        $ponuda->duzina_kose_id = 1;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 2700.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Žensko šišanje - srednja kosa';
        $ponuda->tip_usluge_id = 1;
        $ponuda->duzina_kose_id = 2;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 3000.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Žensko šišanje - duga kosa';
        $ponuda->tip_usluge_id = 1;
        $ponuda->duzina_kose_id = 3;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 3500.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Šišanje brade';
        $ponuda->tip_usluge_id = 1;
        $ponuda->duzina_kose_id = null;
        $ponuda->tip_klijenta_id = 1;
        $ponuda->cena = 600.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Farbanje korena';
        $ponuda->tip_usluge_id = 2;
        $ponuda->duzina_kose_id = null;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 3900.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Farbanje - kratka kosa';
        $ponuda->tip_usluge_id = 2;
        $ponuda->duzina_kose_id = 1;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 4900.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Farbanje - srednja kosa';
        $ponuda->tip_usluge_id = 2;
        $ponuda->duzina_kose_id = 2;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 5600.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Farbanje - duga kosa';
        $ponuda->tip_usluge_id = 2;
        $ponuda->duzina_kose_id = 3;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 7400.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Pramenovi - kratka kosa';
        $ponuda->tip_usluge_id = 2;
        $ponuda->duzina_kose_id = 1;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 6500.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Pramenovi - srednja kosa';
        $ponuda->tip_usluge_id = 2;
        $ponuda->duzina_kose_id = 2;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 6700.00;
        $ponuda->save();


        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Pramenovi - duga kosa';
        $ponuda->tip_usluge_id = 2;
        $ponuda->duzina_kose_id = 3;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 8500.00;
        $ponuda->save();


        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Keratin - kratka kosa';
        $ponuda->tip_usluge_id = 3;
        $ponuda->duzina_kose_id = 1;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 7500.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Keratin - srednja kosa';
        $ponuda->tip_usluge_id = 3;
        $ponuda->duzina_kose_id = 2;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 11500.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Keratin - duga kosa';
        $ponuda->tip_usluge_id = 3;
        $ponuda->duzina_kose_id = 3;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 13500.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Ispravljanje - kratka kosa';
        $ponuda->tip_usluge_id = 3;
        $ponuda->duzina_kose_id = 1;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 10000.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Ispravljanje - srednja kosa';
        $ponuda->tip_usluge_id = 3;
        $ponuda->duzina_kose_id = 2;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 14000.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Ispravljanje - duga kosa';
        $ponuda->tip_usluge_id = 3;
        $ponuda->duzina_kose_id = 3;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 16000.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Feniranje - kratka kosa';
        $ponuda->tip_usluge_id = 3;
        $ponuda->duzina_kose_id = 1;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 750.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Feniranje - srednja kosa';
        $ponuda->tip_usluge_id = 3;
        $ponuda->duzina_kose_id = 2;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 900.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Feniranje - duga kosa';
        $ponuda->tip_usluge_id = 3;
        $ponuda->duzina_kose_id = 3;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 1100.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Svečana frizura - srednja kosa';
        $ponuda->tip_usluge_id = 4;
        $ponuda->duzina_kose_id = 2;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 3500.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Svečana frizura - duga kosa';
        $ponuda->tip_usluge_id = 4;
        $ponuda->duzina_kose_id = 2;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 5500.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Afro lokne - kratka kosa';
        $ponuda->tip_usluge_id = 4;
        $ponuda->duzina_kose_id = 1;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 900.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Afro lokne - srednja kosa';
        $ponuda->tip_usluge_id = 4;
        $ponuda->duzina_kose_id = 2;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 1200.00;
        $ponuda->save();


        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Afro lokne - duga kosa';
        $ponuda->tip_usluge_id = 4;
        $ponuda->duzina_kose_id = 3;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 1500.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Riblja kost - jedna';
        $ponuda->tip_usluge_id = 4;
        $ponuda->duzina_kose_id = null;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 500.00;
        $ponuda->save();

        $ponuda = new Cenovnik();
        $ponuda->naziv = 'Riblja kost - dve';
        $ponuda->tip_usluge_id = 4;
        $ponuda->duzina_kose_id = null;
        $ponuda->tip_klijenta_id = 2;
        $ponuda->cena = 800.00;
        $ponuda->save();
    }

}
