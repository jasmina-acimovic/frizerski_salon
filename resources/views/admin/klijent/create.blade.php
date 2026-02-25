@extends('layouts.admin')

@section('title', 'Klijenti - nov unos')

@section('main')

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Klijenti</h1>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Nov unos</h6>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route("klijent.store") }}" id="forma">
                        @csrf
                        <div class="form-group">
                            <label for="ime">Ime:</label>
                            <input type="text" name="ime" id="ime" class="form-control" autofocus>
                            <span id="ime-error" class="error-message"></span>
                        </div>
                        <div class="form-group">
                            <label for="prezime">Prezime:</label>
                            <input type="text" name="prezime" id="prezime" class="form-control">
                            <span id="prezime-error" class="error-message"></span>
                        </div>
                        <div class="form-group">
                            <label for="broj_telefona">Broj telefona:</label>
                            <input type="text" name="broj_telefona" id="broj_telefona" class="form-control">
                            <span id="broj_telefona-error" class="error-message"></span>
                        </div>
                    </form>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route("klijent.index") }}" class="btn btn-sm btn-secondary shadow-sm">
                        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Nazad
                    </a>
                    <button id="submit-btn" class="btn btn-sm btn-primary shadow-sm">
                        <i class="fas fa-plus fa-sm text-white-50"></i> Unesi
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    window.addEventListener("load", function() {
        document.getElementById('submit-btn').addEventListener('click', function(e) {
            let validno = true;

            let input_ime = document.getElementById('ime');
            let input_prezime = document.getElementById('prezime');
            let input_broj_telefona = document.getElementById('broj_telefona');

            // Provera validnosti imena
            let regexImePrezime = /^[a-zA-Z]{3,}$/;
            if (!input_ime.value.match(regexImePrezime)) {
                input_ime.classList.add('error');
                document.getElementById('ime-error').innerHTML = 'Unesite ime od najmanje tri slova.';
                document.getElementById('ime-error').classList.add('info');
                validno = false;
            }

            // Provera validnosti prezimena
            if (!input_prezime.value.match(regexImePrezime)) {
                input_prezime.classList.add('error');
                document.getElementById('prezime-error').innerHTML = 'Unesite prezime od najmanje tri slova.';
                document.getElementById('prezime-error').classList.add('info');
                validno = false;
            }

            // Provera validnosti broja telefona
            let regexBrojTelefona = /0\d{2}\/[0-9]{3}[\-]?[0-9]{3,4}$/;
            if (!input_broj_telefona.value.match(regexBrojTelefona)) {
                input_broj_telefona.classList.add('error');
                document.getElementById('broj_telefona-error').innerHTML = 'Unesite broj telefona u formatu 06X/XXX-XXXX.';
                document.getElementById('broj_telefona-error').classList.add('info');
                validno = false;
            }

            if (validno) {
                document.getElementById('forma').submit(); // Pošalji formu
            } else {
                e.preventDefault(); // Spreči podnošenje forme ako validacija nije prošla
            }
        });

        // Dodaj event listenere za uklanjanje klase error kada je input u fokusu
        document.getElementById('ime').addEventListener("focus", function() {
            this.classList.remove('error');
            document.getElementById('ime-error').innerHTML = ''; // Resetuj poruku o grešci
        });

        document.getElementById('prezime').addEventListener("focus", function() {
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
