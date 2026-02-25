<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KategorijaFrizer;
use Illuminate\Support\Facades\Session;


class KategorijaFrizerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Spisak ce da dohvati sve usluge, posto imamo model Usluga i da vrati odgovarajuci view
        $kategorije_frizera = KategorijaFrizer::where('publish', 1)->get();
        return view("admin.kategorija_frizer.index", ['kategorije_frizera'=>$kategorije_frizera]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.kategorija_frizer.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nova = new KategorijaFrizer();
        $nova->naziv = $request->input('naziv');


        if ($nova->save()) {
            Session::flash('statusmsg', 'Nova kategorija frizera je uspešno dodata!');
            Session::flash('alert-class', 'success');
        } else {
            Session::flash('statusmsg', 'Novu kategoriju frizera nije moguće dodati!');
            Session::flash('alert-class', 'danger');
        }
        return redirect(route("kategorija_frizer.index"));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
         // Daje nam tacno jedan red, jedan objekat koji odgovara id-u iz URL-a
         $kategorija_frizer = KategorijaFrizer::find($id);
         return view('admin.kategorija_frizer.show', [
             'kategorija_frizer'=>$kategorija_frizer
         ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kategorija_frizer = KategorijaFrizer::find($id);
        return view("admin.kategorija_frizer.edit",[
            'kategorija_frizer' => $kategorija_frizer
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        $kategorija_frizer = KategorijaFrizer::find($id);
        $kategorija_frizer->naziv = $request->input('naziv');


        if ($kategorija_frizer->save()) {
            Session::flash('statusmsg', 'Kategorija frizera je uspešno izmenjena!');
            Session::flash('alert-class', 'success');
        } else {
            Session::flash('statusmsg', 'Kategoriju frizera nije moguće izmeniti!');
            Session::flash('alert-class', 'danger');
        }
        return redirect(route("kategorija_frizer.index"));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kategorija_frizer = KategorijaFrizer::find($id);


        if ($kategorija_frizer->frizeri()->exists()) {
            Session::flash('statusmsg', 'Kategoriju frizera nije moguće ukloniti, jer postoje frizeri povezani sa tom kategorijom!');
            Session::flash('alert-class', 'danger');
        } else {
            $kategorija_frizer->publish = 2;

                if ($kategorija_frizer->save()){
                Session::flash('statusmsg', 'Kategorija frizera je uspešno uklonjena!');
                Session::flash('alert-class', 'success');

                }
        }
        return redirect(route('kategorija_frizer.index'));
    }
}
