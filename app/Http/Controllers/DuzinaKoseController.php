<?php

namespace App\Http\Controllers;

use App\Models\DuzinaKose;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;


class DuzinaKoseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $duzine_kose = DuzinaKose::where('publish', 1)->get();
        return view("admin.duzina_kose.index", ['duzine_kose' => $duzine_kose]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("admin.duzina_kose.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nova = new DuzinaKose();
        $nova->naziv = $request->input('naziv');


        if ($nova->save()) {
            Session::flash('statusmsg', 'Nova dužina kose je uspešno dodata!');
            Session::flash('alert-class', 'success');
        } else {
            Session::flash('statusmsg', 'Novu dužinu kose nije moguće dodati!');
            Session::flash('alert-class', 'danger');
        }

        return redirect(route("duzina_kose.index"));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Daje nam tacno jedan red, jedan objekat koji odgovara id-u iz URL-a
        $duzina_kose = DuzinaKose::find($id);
        return view('admin.duzina_kose.show', [
            'duzina_kose'=>$duzina_kose
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $duzina_kose = DuzinaKose::find($id);
        return view("admin.duzina_kose.edit",[
            'duzina_kose' => $duzina_kose
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $duzina_kose = DuzinaKose::find($id);
        $duzina_kose->naziv = $request->input('naziv');

        if ($duzina_kose->save()) {
            Session::flash('statusmsg', 'Dužina kose je izmenjena!');
            Session::flash('alert-class', 'success');
        } else {
            Session::flash('statusmsg', 'Dužinu kose nije moguće dodati!');
            Session::flash('alert-class', 'danger');
        }


        return redirect(route("duzina_kose.index"));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,$id)
    {
        $duzina_kose = DuzinaKose::find($id);

// Provera da li postoji usluga koja je konkretno vezana za dužinu kose
        if ($duzina_kose->ponude()->exists()) {
            Session::flash('statusmsg', 'Nije moguće ukloniti dužinu kose, jer postoje povezane usluge u cenovniku.');
            Session::flash('alert-class', 'danger');
        } else {
            $duzina_kose->publish = 2;

                if ($duzina_kose->save()){
                Session::flash('statusmsg', 'Dužinu kose je uspešno uklonjena!');
                Session::flash('alert-class', 'success');
            }
        }

        return redirect(route('duzina_kose.index'));
    }
}
