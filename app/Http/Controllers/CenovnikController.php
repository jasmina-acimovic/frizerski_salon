<?php

namespace App\Http\Controllers;
use App\Models\Cenovnik;
use App\Models\DuzinaKose;
use App\Models\TipKlijenta;
use App\Models\TipUsluge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;



class CenovnikController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ponude = Cenovnik::where('publish', 1)->get();

        return view("admin.cenovnik.index", ['ponude' => $ponude]);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.cenovnik.create", ['tipovi_usluge'=>TipUsluge::all(), 'duzine_kose'=>DuzinaKose::all(), 'tipovi_klijenata'=>TipKlijenta::all() ] );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nova = new Cenovnik();
        $nova->naziv = $request->input('naziv');
        $nova->tip_usluge_id = $request->input('tip_usluge_id');
        $nova->duzina_kose_id = $request->input('duzina_kose_id');
        $nova->tip_klijenta_id = $request->input('tip_klijenta_id');
        $nova->cena = $request->input('cena');


        if ($nova->save()) {
            Session::flash('statusmsg', 'Usluga je uspešno dodata!');
            Session::flash('alert-class', 'success');
        } else {
            Session::flash('statusmsg', 'Uslugu nije moguće dodati!');
            Session::flash('alert-class', 'danger');
        }

        return redirect(route("cenovnik.index"));
    }

    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
        $ponuda = Cenovnik::find($id);
        return view('admin.cenovnik.show', [
            'ponuda'=>$ponuda
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
        $ponuda = Cenovnik::find($id);

        return view("admin.cenovnik.edit",[
            'ponuda' => $ponuda,
            'tipovi_usluge'=>TipUsluge::all(), 'duzine_kose'=>DuzinaKose::all(), 'tipovi_klijenata'=>TipKlijenta::all() ] );

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $ponuda = Cenovnik::find($id);
        //ponuda = Cenovnik::findOrFail($id);

            $ponuda->naziv = $request->input('naziv');
            $ponuda->tip_usluge_id = $request->input('tip_usluge_id');
            $ponuda->duzina_kose_id = $request->input('duzina_kose_id');
            $ponuda->tip_klijenta_id = $request->input('tip_klijenta_id');

            if ($ponuda->save()) {
                Session::flash('statusmsg', 'Usluga je uspešno izmenjena!');
                Session::flash('alert-class', 'success');
            } else {
                Session::flash('statusmsg', 'Uslugu nije moguće izmeniti!');
                Session::flash('alert-class', 'danger');
            }


        return redirect(route("cenovnik.index"));
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        $cenovnik = Cenovnik::findOrFail($id);

        // Provera da li postoje povezani podaci (termini)
        if ($cenovnik->termini()->exists()) {
            Session::flash('statusmsg', 'Uslugu nije moguće ukloniti, jer postoji termin povezan sa njom.');
            Session::flash('alert-class', 'danger');
        } else {
            // Ako nema povezanih podataka, označavamo uslugu kao neaktivnu
            $cenovnik->publish = 2;

            if ($cenovnik->save()) {
                Session::flash('statusmsg', 'Usluga je uspešno uklonjena.');
                Session::flash('alert-class', 'success');
            }
        }

        return redirect()->route('cenovnik.index');
    }

}

