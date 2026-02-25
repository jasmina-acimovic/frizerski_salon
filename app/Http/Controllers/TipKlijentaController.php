<?php

namespace App\Http\Controllers;

use App\Models\TipKlijenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;


class TipKlijentaController extends Controller

{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Spisak ce da dohvati sve usluge, posto imamo model Usluga i da vrati odgovarajuci view
        $tipovi_klijenata = TipKlijenta::where('publish', 1)->get();
        return view("admin.tip_klijenta.index", ['tipovi_klijenata'=>$tipovi_klijenata]);
    }





    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.tip_klijenta.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $novi = new TipKlijenta();
        $novi->naziv = $request->input('naziv');
        $novi->save();

        if ($novi->save()) {
            Session::flash('statusmsg', 'Novi tip klijenta je uspešno dodat!');
            Session::flash('alert-class', 'success');
        } else {
            Session::flash('statusmsg', 'Novog tipa klijenta nije moguće dodati!');
            Session::flash('alert-class', 'danger');
        }

        return redirect(route("tip_klijenta.index"));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
         // Daje nam tacno jedan red, jedan objekat koji odgovara id-u iz URL-a
         $tip_klijenta = TipKlijenta::find($id);
         return view('admin.tip_klijenta.show', [
             'tip_klijenta'=>$tip_klijenta
         ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tip_klijenta = TipKlijenta::find($id);
        return view("admin.tip_klijenta.edit",[
            'tip_klijenta' => $tip_klijenta
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $tip_klijenta = TipKlijenta::find($id);
        $tip_klijenta->naziv = $request->input('naziv');


        if ($tip_klijenta->save()) {
            Session::flash('statusmsg', 'Tip klijenta je uspešno izmenjen!');
            Session::flash('alert-class', 'success');
        } else {
            Session::flash('statusmsg', 'Tip klijenta nije moguće izmeniti!');
            Session::flash('alert-class', 'danger');
        }

        return redirect(route("tip_klijenta.index"));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $tip_klijenta = TipKlijenta::find($id);


        if ($tip_klijenta->ponude()->exists()) {
            Session::flash('statusmsg', 'Nije moguće ukloniti tipa klijenta, jer postoje povezane usluge u cenovniku!');
            Session::flash('alert-class', 'danger');
        } else {

            $tip_klijenta->publish = 2;

                if ($tip_klijenta->save()){
                Session::flash('statusmsg', 'Tip klijenta je uspešno uklonjen!');
                Session::flash('alert-class', 'success');
            }
        }

        return redirect(route('tip_klijenta.index'));
    }
}
