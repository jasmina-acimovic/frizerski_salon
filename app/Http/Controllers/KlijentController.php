<?php

namespace App\Http\Controllers;

use App\Models\Klijent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;



class KlijentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $klijenti = Klijent::where('publish', 1)->get();

         return view("admin.klijent.index", ['klijenti'=>$klijenti]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.klijent.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)

    {
        $novi = new Klijent();
        $novi->ime = $request->input('ime');
        $novi->prezime = $request->input('prezime');
        $novi->broj_telefona = $request->input('broj_telefona');
        $novi->save();

        if ($novi->save()) {
            Session::flash('statusmsg', 'Novi klijent je uspešno dodat!');
            Session::flash('alert-class', 'success');
        } else {
            Session::flash('statusmsg', 'Novog klijenta nije moguće dodati!');
            Session::flash('alert-class', 'danger');
        }
        return redirect(route("klijent.index"));
    }

    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
        // Daje nam tacno jedan red, jedan objekat koji odgovara id-u iz URL-a
        $klijent = Klijent::find($id);
        return view('admin.klijent.show', [
            'klijent'=>$klijent
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $klijent = Klijent::find($id);
        return view("admin.klijent.edit",[
            'klijent' => $klijent
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $klijent = Klijent::find($id);
        $klijent->ime = $request->input('ime');
        $klijent->prezime = $request->input('prezime');
        $klijent->broj_telefona = $request->input('broj_telefona');


        if ($klijent->save()) {
            Session::flash('statusmsg', 'Klijent je uspešno izmenjen!');
            Session::flash('alert-class', 'success');
        } else {
            Session::flash('statusmsg', 'Klijenta nije moguće izmeniti!');
            Session::flash('alert-class', 'danger');
        }
        return redirect(route("klijent.index"));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $klijent = Klijent::find($id);


       // Provera da li postoje zakazani termini za klijenta
       if ($klijent->termini()->exists()) {
        Session::flash('statusmsg', 'Nije moguće ukloniti klijenta, jer klijent ima zakazani termin');
        Session::flash('alert-class', 'danger');
    } else {
        $klijent->publish = 2;

            if ($klijent->save()){
            Session::flash('statusmsg', 'Klijent je uspešno uklonjen.');
            Session::flash('alert-class', 'success');


            }
    }

    return redirect(route('klijent.index'));
}
}
