@extends('layouts.admin')

@section('title', 'Klijenti - izmena')

@section('main')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Klijent</h1>
        </div>
        <div class="row">
            <div class="col-lg-6 col-md-8 col-sm-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Izmena</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('klijent.update', ['klijent' => $klijent->id]) }}" method="post" id="forma">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label>Ime:</label>
                                <input type="text" name="ime" id="ime" class="form-control" value="{{ $klijent->ime }}">
                                <span id="ime-error" class="error-message"></span>
                            </div>
                            <div class="form-group">
                                <label>Prezime:</label>
                                <input type="text" name="prezime" id="prezime" class="form-control" value="{{ $klijent->prezime }}">
                                <span id="prezime-error" class="error-message"></span>
                            </div>
                            <div class="form-group">
                                <label>Broj telefona:</label>
                                <input type="text" name="broj_telefona" id="broj_telefona" class="form-control" value="{{ $klijent->broj_telefona }}">
                                <span id="broj_telefona-error" class="error-message"></span>
                            </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('klijent.index') }}" class="btn btn-sm btn-secondary shadow-sm"><i class="fas fa-arrow-left fa-sm text-white-50"></i> Nazad</a>
                        <button id="submit-btn" class="btn btn-sm btn-primary shadow-sm"><i class="fas fa-check fa-sm text-white-50"></i> Sačuvaj</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>

    window.addEventListener("load", function(){
        document.getElementById('submit-btn').addEventListener('click', function(e){

            // Dohvati originalne vrednosti
            original_ime = "{{ $klijent->ime }}";
            original_prezime = "{{ $klijent->prezime }}";
            original_broj_telefona = "{{ $klijent->broj_telefona }}";

            // Dohvati trenutne vrednosti
            novo_ime = document.getElementById('ime').value;
            novo_prezime = document.getElementById('prezime').value;
            novi_broj_teelfona = document.getElementById('broj_telefona').value;

            validno = true;

            // Provera validnosti imena samo ako je promenjeno
            if (novo_ime != original_ime) {
                regex = /^[a-zA-Z]{3,}$/;
                if (!novo_ime.match(regex)) {
                    document.getElementById('ime').classList.add('error');
                    document.getElementById('ime-error').innerHTML = 'Unesite ime od najmanje tri slova.';
                    document.getElementById('ime-error').classList.add('info');
                    validno = false;
                }
            }

            // Provera validnosti prezimena samo ako je promenjeno
            if (novo_prezime != original_prezime) {
                regex = /^[a-zA-Z]{3,}$/;
                if (!novo_prezime.match(regex)) {
                    document.getElementById('prezime').classList.add('error');
                    document.getElementById('prezime-error').innerHTML = 'Unesite prezime od najmanje tri slova.';
                    document.getElementById('prezime-error').classList.add('info');
                    validno = false;
                }
            }
             // Provera validnosti broja telefona samo ako je promenjen
             if (novi_broj_teelfona != original_broj_telefona) {
                regex = /0\d{2}\/[0-9]{3}[\-]?[0-9]{3,4}$/;
                if (!novi_broj_teelfona.match(regex)) {
                    document.getElementById('broj_telefona').classList.add('error');
                    document.getElementById('broj_telefona-error').innerHTML = 'Unesite broj telefona u formatu 06X/XXX-XXXX.';
                    document.getElementById('broj_telefona-error').classList.add('info');
                    validno = false;
                }
            }

            if (validno) {
                // Ako su svi uslovi ispunjeni, možemo poslati formu
                document.getElementById('forma').submit();
            } else {
                e.preventDefault(); // Spreči podnošenje forme ako validacija nije prošla
            }
        });

        // Dodaj event listenere za uklanjanje klase error kada je input u fokusu
        document.getElementById('ime').addEventListener("focus", function(){
            this.classList.remove('error');
            document.getElementById('ime-error').innerHTML = ''; // Resetuj poruku o grešci
        });

        document.getElementById('prezime').addEventListener("focus", function(){
            this.classList.remove('error');
            document.getElementById('prezime-error').innerHTML = ''; // Resetuj poruku o grešci
        });

        document.getElementById('broj_telefona').addEventListener("focus", function() {
            this.classList.remove('error');
            document.getElementById('broj_telefona-error').innerHTML = ''; // Resetuj poruku o grešci
        });
    });

</script>

@endsection
