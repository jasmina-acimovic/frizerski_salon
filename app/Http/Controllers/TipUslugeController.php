<?php

namespace App\Http\Controllers;

use App\Models\TipUsluge;
use App\Models\Cenovnik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;


class TipUslugeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         // Dohvati sve aktivne tipove usluge (publish = 1)
         $tipovi_usluge = TipUsluge::where('publish', 1)->get();

         return view("admin.tip_usluge.index", ['tipovi_usluge'=>$tipovi_usluge]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.tip_usluge.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $novi = new TipUsluge();
        $novi->naziv = $request->input('naziv');
        $novi->save();

        if ($novi->save()) {
            Session::flash('statusmsg', 'Novi tip usluge je uspešno dodat!');
            Session::flash('alert-class', 'success');
        } else {
            Session::flash('statusmsg', 'Novi tip usluge nije moguće dodati!');
            Session::flash('alert-class', 'danger');
        }
        return redirect(route("tip_usluge.index"));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Daje nam tacno jedan red, jedan objekat koji odgovara id-u iz URL-a
        $tip_usluge = TipUsluge::find($id);
        return view('admin.tip_usluge.show', [
            'tip_usluge'=>$tip_usluge
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tip_usluge = TipUsluge::find($id);
        return view("admin.tip_usluge.edit",[
            'tip_usluge' => $tip_usluge
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $tip_usluge = TipUsluge::find($id);
        $tip_usluge->naziv = $request->input('naziv');


        if ($tip_usluge->save()) {
            Session::flash('statusmsg', 'Tip usluge je uspešno izmenjen!');
            Session::flash('alert-class', 'success');
        } else {
            Session::flash('statusmsg', 'Tip usluge nije moguće izmeniti!');
            Session::flash('alert-class', 'danger');
        }
        return redirect(route("tip_usluge.index"));

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{

        $tip_usluge = TipUsluge::findOrFail($id);

        // Provera da li postoje povezane usluge u cenovniku
        if ($tip_usluge->usluge()->exists()) {
            Session::flash('statusmsg', 'Nije moguće označiti tip usluge kao neaktivan, jer postoje povezane usluge.');
            Session::flash('alert-class', 'danger');
        } else {
            // Ako nema povezanih podataka, označavamo tip usluge kao neaktivan
            $tip_usluge->publish = 2;

            if ($tip_usluge->save()) {
                Session::flash('statusmsg', 'Tip usluge je uspešno označen kao neaktivan.');
                Session::flash('alert-class', 'success');
            }
        }

    return redirect()->route('tip_usluge.index');
}

}
