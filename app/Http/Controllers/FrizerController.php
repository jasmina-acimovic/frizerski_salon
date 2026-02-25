<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Frizer;
use App\Models\KategorijaFrizer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;


class FrizerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         //Spisak ce da dohvati sve usluge, posto imamo model Usluga i da vrati odgovarajuci view
         $frizeri = Frizer::where('publish', 1)->get();
         return view("admin.frizer.index", ['frizeri'=>$frizeri],);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.frizer.create", ['kategorije_frizera'=>KategorijaFrizer::all()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $novi = new Frizer();
        $novi->ime = $request->input('ime');
        $novi->prezime = $request->input('prezime');
        $novi->kategorija_frizer_id = $request->input('kategorija_frizer_id');

        if ($novi->save()) {
            Session::flash('statusmsg', 'Nova frizer je uspešno dodat!');
            Session::flash('alert-class', 'success');
        } else {
            Session::flash('statusmsg', 'Novog frizera nije moguće dodati!');
            Session::flash('alert-class', 'danger');
        }
        return redirect(route("frizer.index"));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Daje nam tačno jedan red, jedan objekat koji odgovara id-u iz URL-a
        $frizer = Frizer::find($id);
        $kategorija_frizer = KategorijaFrizer::find($frizer->kategorija_frizer_id);

        return view('admin.frizer.show', [
            'frizer' => $frizer,
            'kategorija_frizer' => $kategorija_frizer
        ]);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $frizer = Frizer::find($id);
        return view("admin.frizer.edit",[
            'frizer' => $frizer,
            'kategorije_frizera' => KategorijaFrizer::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $frizer = Frizer::find($id);
        $frizer->ime = $request->input('ime');
        $frizer->prezime = $request->input('prezime');
        $frizer->kategorija_frizer_id = $request->input('kategorija_frizer_id');


        if ($frizer->save()) {
            Session::flash('statusmsg', 'Frizer je uspešno izmenjen!');
            Session::flash('alert-class', 'success');
        } else {
            Session::flash('statusmsg', 'Frizera nije moguće izmeniti!');
            Session::flash('alert-class', 'danger');
        }
        return redirect(route("frizer.index"));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $frizer = Frizer::find($id);



        if ($frizer->termini()->exists()) {
            Session::flash('statusmsg', 'Frizera nije moguće ukloniti, jer frizer ima zakazani termin!');
            Session::flash('alert-class', 'danger');
        } else {

            $frizer->publish = 2;

                if ($frizer->save()){
                Session::flash('statusmsg', 'Frizer je uspešno uklonjen!');
                Session::flash('alert-class', 'success');
            }
        }
        return redirect(route('frizer.index'));
    }
}
