<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Termin;
use App\Models\Cenovnik;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display a chart of revenue per month.
     */
    public function getZaradaPoMesecima()
    {
        // Dohvati podatke o zaradi po mesecima
        $zaradaPoMesecima = Termin::selectRaw('MONTH(datum) as mesec, SUM(cenovniks.cena) as ukupna_zarada')
            ->join('cenovnik_termin', 'termins.id', '=', 'cenovnik_termin.termin_id')
            ->join('cenovniks', 'cenovnik_termin.cenovnik_id', '=', 'cenovniks.id')
            ->where('termins.status', 'završeno')
            // uslov filtrira termine koji su se dogodili od početka tekuće godine, da toga nema, svi meseci iako ne pripadaju
            //istoj kalendarskoj godini bi bili zajedno grupisani
            ->where ('datum', '>', date('Y-m-d', strtotime(date('Y').'-01-01') /*time()-24*60*60*100*/))
            ->groupBy('mesec')
            ->orderBy('mesec')
            ->get();


        // Prikazi Blade view sa podacima za dijagram
        return view('admin.dashboard.diagram', ['zaradaPoMesecima' => $zaradaPoMesecima]);
    }
}
