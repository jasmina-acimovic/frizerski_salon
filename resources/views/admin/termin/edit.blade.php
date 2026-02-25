@extends('layouts.admin')

@section('title', 'Termini - izmena')

@section('main')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Termin</h1>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Detalji</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('termin.update', ['termin' => $termin->id]) }}" method="post">
                        @csrf
                        @method('PUT')
                        <input type="hidden" id="termin_id" name="termin_id" value="{{ $termin->id }}">

                        <div class="form-group d-flex align-items-center">
                            <label class="mr-3">Datum:</label>
                            <input type="text" id="datepicker" name="datum" class="form-control" value="{{ $termin->datum }}">
                        </div>

                        <div class="form-group d-flex align-items-center">
                            <label class="mr-3">Vreme:</label>
                            <input type="text" id="vreme" name="vreme" class="form-control" value="{{ $termin->vreme }}">
                        </div>

                        <div class="form-group">
                            <label>Status:</label>
                            <span id="status-error" class="error-message"></span>
                            <select class="form-control" id="status" name="status">
                                <option value="zakazano"
                                    @if($termin->status == "zakazano")
                                        selected
                                    @endif
                                    @if($termin->status == "odbačeno" or $termin->status == "završeno")
                                    disabled
                                @endif
                                >zakazano</option>

                                <option value="otkazano"
                                    @if($termin->status == "otkazano")
                                        selected
                                    @endif
                                    @if($termin->status == "odbačeno" or $termin->status == "završeno")
                                        disabled
                                    @endif
                                >otkazano</option>

                                <option value="odbačeno"
                                    @if($termin->status == "odbačeno")
                                        selected
                                    @endif
                                    @if($termin->status == "otkazano" or $termin->status == "završeno")
                                        disabled
                                    @endif
                                >odbačeno</option>

                                <option value="završeno"
                                    @if($termin->status == "završeno")
                                        selected
                                    @endif
                                    @if( $termin->status =="otkazano" or $termin->status == "odbačeno")
                                        disabled
                                    @endif
                                >završeno</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Klijent:</label>
                            <select name="klijent_id" class="form-control">
                                @foreach($klijenti as $klijent)
                                    <option @if($klijent->id == $termin->klijent_id) selected @endif value="{{ $klijent->id }}">{{ $klijent->ime }} {{ $klijent->prezime }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Frizer:</label>
                            <select name="frizer_id" class="form-control">
                                @foreach($frizeri as $frizer)
                                    <option @if($frizer->id == $termin->frizer_id) selected @endif value="{{ $frizer->id }}">{{ $frizer->ime }} {{ $frizer->prezime }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('termin.index') }}" class="btn btn-sm btn-secondary shadow-sm"><i class="fas fa-arrow-left fa-sm text-white-50"></i> Nazad</a>
                        <button class="btn btn-sm btn-primary shadow-sm"><i class="fas fa-check fa-sm text-white-50"></i> Sačuvaj</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Zakazane usluge</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered" id="uslugeTable">
                        <tbody id="tabela_usluga">
                            <!-- AJAX će ovde ubaciti redove -->
                            <!--
                             <tr data-usluga_id="12">
                                <td>Farbanje</td>
                                <td>
                                    <button class="btn_obrisi btn btn-danger">Obrisi</button>
                                </td>
                            </tr>
                            -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Dodavanje nove usluge</h6>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <select id="novaUslugaSelect" name="usluga_id" class="form-control">

                        </select>
                    </div>
                    <button type="button" id="btnDodajUslugu" class="btn btn-sm btn-primary shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Dodaj</button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    async function dodajUsluguUTermin(usluga) {
        let tr = document.createElement('tr');
        tr.dataset.usluga_id = usluga.id;

        let td1 = document.createElement('td');
        td1.innerHTML = usluga.naziv;

        let td2 = document.createElement('td');
        let btn1 = document.createElement('button');
        btn1.classList.add('btn', 'btn-sm', 'btn-danger', 'shadow-sm', 'action-btn', 'mr-1');
        btn1.innerHTML = '<i class="fas fa-trash fa-sm text-white-50"></i>';

        btn1.addEventListener("click", async function() {
            if (confirm("Potvrdi brisanje ovog reda")) {
                let usluga_id = this.parentNode.parentNode.dataset.usluga_id;

                let response = await fetch(`/api/termin-usluga/detach/${termin_id}`, {
                    method: "DELETE",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({ usluga_id: usluga_id })
                });

                let obrisanaUsluga = await response.json();
                let redZaBrisanje = document.querySelector(`#tabela_usluga > tr[data-usluga_id="${obrisanaUsluga.id}"]`);
                if (redZaBrisanje) {
                    redZaBrisanje.parentNode.removeChild(redZaBrisanje);
                    alert("Red je obrisan");
                } else {
                    alert("Greška prilikom pronalaženja reda za brisanje.");
                }
            }
        });

        td2.appendChild(btn1);
        tr.appendChild(td1);
        tr.appendChild(td2);

        document.getElementById('tabela_usluga').appendChild(tr);
    }

    async function dodajSveUsluge(usluga) {
    let select = document.getElementById('novaUslugaSelect');
    let option = document.createElement('option');
    option.value = usluga.id;// Ovo je vrednost koja će biti poslata na server
    option.innerHTML = usluga.naziv;//Ovde ce biti prikazan naziv usluge
    select.appendChild(option);
}

async function ucitajSveUsluge() {
    // Pronalazi HTML element sa ID-jem 'novaUslugaSelect', što je naš padajući meni
    let select = document.getElementById('novaUslugaSelect');

    try {
        // Šalje GET zahtev na '/api/usluge' kako bi dobio sve usluge
        let response = await fetch('/api/usluge');

        // Proverava da li je odgovor uspešan
        if (!response.ok) {
            throw new Error('HTTP status ' + response.status);
        }

        // Parsira odgovor kao JSON
        let usluge = await response.json();

        // Resetuje sadržaj padajućeg menija i dodaje početnu opciju 'Odaberite uslugu'
        select.innerHTML = '<option value="" disabled selected >Odaberite uslugu</option>';

        // Iterira kroz sve dobijene usluge i dodaje ih kao opcije u padajući meni
        for (let i = 0; i < usluge.length; i++) {
            dodajSveUsluge(usluge[i]);
        }
    } catch (error) {
        // U slučaju greške, ispisuje grešku u konzoli i prikazuje alert korisniku
        console.error('Došlo je do greške prilikom učitavanja usluga:', error);
        alert("Došlo je do greške prilikom učitavanja usluga.");
    }
}


    async function ucitajZakazaneUsluge() {
        document.getElementById('tabela_usluga').innerHTML = '';
        try {
            let response = await fetch(`/api/termin/usluge/${termin_id}`);
            if (!response.ok) {
                throw new Error('HTTP status ' + response.status);
            }
            let redovi = await response.json();
            console.log(redovi);
            for (let i = 0; i < redovi.length; i++) {
                dodajUsluguUTermin(redovi[i]);
            }
        } catch (error) {
            console.error('Došlo je do greške prilikom učitavanja usluga:', error);
            alert("Došlo je do greške prilikom učitavanja usluga.");
        }
    }

    window.addEventListener("load", function() {
        termin_id = document.getElementById('termin_id').value;
        ucitajZakazaneUsluge();
        ucitajSveUsluge();

        document.getElementById('btnDodajUslugu').addEventListener("click", async function() {
            let novaUslugaId = document.getElementById('novaUslugaSelect').value;
            try {
                let response = await fetch(`/api/termin-usluga/attach/${termin_id}`, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({ usluga_id: novaUslugaId })
                });

                if (!response.ok) {
                    throw new Error('HTTP status ' + response.status);
                }

                let novaUsluga = await response.json();
                console.log(novaUsluga);
                document.getElementById('novaUslugaSelect').value = '';
                dodajUsluguUTermin(novaUsluga);
            } catch (error) {
                console.error('Došlo je do greške prilikom dodavanja usluge:', error);
                alert("Došlo je do greške prilikom dodavanja usluge.");
            }
        });
    });
</script>
@endsection
