<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Frizer;
use App\Models\Klijent;
use App\Models\Termin;
use App\Models\Cenovnik;
use Illuminate\Support\Facades\DB;




class TerminController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $termini = Termin::where('publish', 1)->get();
         return view("admin.termin.index", ['termini'=>$termini]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.termin.create", ['klijenti'=>Klijent::all(), 'frizeri'=>Frizer::all()] );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $novi = new Termin();
        $novi->datum = $request->input('datum');
        $novi->vreme = $request->input('vreme');

        // Postaviti status na "zakazan"
        $novi->status = 'zakazan';

        $novi->klijent_id = $request->input('klijent_id');
        $novi->frizer_id = $request->input('frizer_id');



        if ($novi->save()) {
            Session::flash('statusmsg', 'Termin je uspešno dodat!');
            Session::flash('alert-class', 'success');
        } else {
            Session::flash('statusmsg', 'Termin nije moguće dodati!');
            Session::flash('alert-class', 'danger');
        }
        return redirect()->route('termin.edit', ['termin' => $novi->id]);
    }



    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $termin = Termin::find($id);
        return view('admin.termin.show', [
            'termin'=>$termin
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $termin = Termin::find($id);
        return view("admin.termin.edit",[
            'termin' => $termin,
            'klijenti'=>Klijent::all(), 'frizeri'=>Frizer::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $termin = Termin::find($id);

        $termin->datum = $request->input('datum');
        $termin->vreme = $request->input('vreme');
        $termin->status = $request->input('status');
        $termin->klijent_id = $request->input('klijent_id');
        $termin->frizer_id = $request->input('frizer_id');



        if ($termin->save()) {
            Session::flash('statusmsg', 'Termin je uspešno izmenjen!');
            Session::flash('alert-class', 'success');
        } else {
            Session::flash('statusmsg', 'Termin nije moguće izmeniti!');
            Session::flash('alert-class', 'danger');
        }

        return redirect(route("termin.index"));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $termin = Termin::find($id);


        if ($termin->status == 'zakazano') {
            Session::flash('statusmsg', 'Potrebno je da promenite status termina u "odbačeno" ili "otkazano" pre nego što ga uklonite!');
            Session::flash('alert-class', 'danger');


        }elseif ($termin->status == 'odbačeno' || 'otkazano') {
            $termin->publish = 2;

            if ($termin->save()){

            Session::flash('statusmsg', 'Termin je uspešno uklonjen!');
            Session::flash('alert-class', 'success');
            }
        }
        return redirect(route('termin.index'));
    }


//sve zakazane usluge koje su vezane za odredjeni termin
    public function getUsluge(Request $request, $termin_id)
    {
        $termin = Termin::find($termin_id);



        $usluge = $termin->ponude()->get();

        return response()->json($usluge);
    }


//sve usluge koje postoje
    public function getAllUsluge()
    {
        $usluge = Cenovnik::all();
        return response()->json($usluge);

    }
    public function detachUsluga(Request $request, $termin_id)
    {

        $termin = Termin::find($termin_id);
        //$uslugaId se uzima iz body-ja zahteva pomoću $request->input('usluga_id').
        $uslugaId = $request->input('usluga_id');
        //Filtriranje sa where: Korišćenjem where('cenovnik_id', $uslugaId) nad relacijom $termin->ponude(),
        //mi tražimo konkretnu frizersku uslugu koja ima cenovnik_id jednak $uslugaId.
        //Ova where klauzula radi kao SQL WHERE klauzula koja filtrira rezultate na osnovu datog uslova.
        if ($uslugaId) {
            $usluga = $termin->ponude()->where('cenovnik_id', $uslugaId)->first();
            if ($usluga) {
                $termin->ponude()->detach($uslugaId);
                return response()->json($usluga);
            }
        }
    }


    public function attachUsluga(Request $request, $termin_id)
    {
        $termin = Termin::find($termin_id);

        $novaUslugaId = $request->input('usluga_id');



        if ($novaUslugaId) {
            // Pronađi uslugu po id-ju
            $novaUsluga = Cenovnik::find($novaUslugaId);

            if ($novaUsluga) {
                // Poveži postojeću uslugu sa trenutnim terminom
                $termin->ponude()->attach($novaUslugaId);

                // Vrati ceo objekat usluge
                return response()->json($novaUsluga);

            }
        }

        return response()->json(['error' => 'Usluga nije pronađena'], 404);
    }





}






