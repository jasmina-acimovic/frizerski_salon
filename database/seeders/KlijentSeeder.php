<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Klijent;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class KlijentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $klijent = new Klijent();
        $klijent->ime = 'Marija';
        $klijent->prezime = 'Ras';
        $klijent->broj_telefona = '061/111-3456';
        $klijent->save();

        $klijent = new Klijent();
        $klijent->ime = 'Marko';
        $klijent->prezime = 'Markov';
        $klijent->broj_telefona = '060/789-0000';
        $klijent->save();

        $klijent = new Klijent();
        $klijent->ime = 'Marija';
        $klijent->prezime = 'Bošnjaković';
        $klijent->broj_telefona = '065/789-3456';
        $klijent->save();

        $klijent = new Klijent();
        $klijent->ime = 'Jelena';
        $klijent->prezime = 'Ilić';
        $klijent->broj_telefona = '064/222-335';
        $klijent->save();

        $klijent = new Klijent();
        $klijent->ime = 'Ivan';
        $klijent->prezime = 'Ivić';
        $klijent->broj_telefona = '060/232-5899';
        $klijent->save();

        $klijent = new Klijent();
        $klijent->ime = 'Violeta';
        $klijent->prezime = 'Marković';
        $klijent->broj_telefona = '060/032-5899';
        $klijent->save();

        $klijent = new Klijent();
        $klijent->ime = 'Marko';
        $klijent->prezime = 'Stanković';
        $klijent->broj_telefona = '060/532-5899';
        $klijent->save();

        $klijent = new Klijent();
        $klijent->ime = 'Olivera';
        $klijent->prezime = 'Obućina';
        $klijent->broj_telefona = '060/112-5899';
        $klijent->save();

        $klijent = new Klijent();
        $klijent->ime = 'Ana';
        $klijent->prezime = 'Selaković';
        $klijent->broj_telefona = '060/222-5899';
        $klijent->save();

        $klijent = new Klijent();
        $klijent->ime = 'Dragana';
        $klijent->prezime = 'Maksimović';
        $klijent->broj_telefona = '060/000-5899';
        $klijent->save();

        $klijent = new Klijent();
        $klijent->ime = 'Darko';
        $klijent->prezime = 'Maslar';
        $klijent->broj_telefona = '060/232-9999';
        $klijent->save();


        $klijent = new Klijent();
        $klijent->ime = 'Dragica';
        $klijent->prezime = 'Milutinović';
        $klijent->broj_telefona = '060/232-5555';
        $klijent->save();


        $klijent = new Klijent();
        $klijent->ime = 'Jovana';
        $klijent->prezime = 'Božović';
        $klijent->broj_telefona = '066/232-9999';
        $klijent->save();

        User::create(['name'=>'admin', 'email'=>'admin@admin.com', 'email_verified_at'=> now(),    'password'=> bcrypt('adminpass')]);


    }
}
