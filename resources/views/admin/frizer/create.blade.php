@extends('layouts.admin')

@section('title', 'Frizeri - nov unos')

@section('main')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Frizeri</h1>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Nov unos</h6>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('frizer.store') }}" id="forma">
                        @csrf
                        <div class="form-group">
                            <label>Ime:</label>
                            <input type="text" name="ime" id="ime" class="form-control" autofocus>
                            <span id="ime-error" class="error-message"></span>
                        </div>

                        <div class="form-group">
                            <label>Prezime:</label>
                            <input type="text" name="prezime" id="prezime" class="form-control">
                            <span id="prezime-error" class="error-message"></span>
                        </div>

                        <div class="form-group">
                            <label>Kategorija frizera:</label>
                            @foreach($kategorije_frizera as $kategorija)
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="kategorija_frizer_id" id="kategorija{{ $kategorija->id }}" value="{{ $kategorija->id }}">
                                <label class="form-check-label" for="kategorija{{ $kategorija->id }}">
                                    {{ $kategorija->naziv }}
                                </label>
                            </div>
                            @endforeach
                            <span id="kategorija-error" class="error-message"></span>
                        </div>

                        <div class="card-footer d-flex justify-content-between">
                            <a href="{{ route('frizer.index') }}" class="btn btn-sm btn-secondary shadow-sm"><i class="fas fa-arrow-left fa-sm text-white-50"></i> Nazad</a>
                            <button id="submit-btn" class="btn btn-sm btn-primary shadow-sm"><i class="fas fa-plus fa-sm text-white-50"></i> Unesi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    window.addEventListener("load", function() {
        document.getElementById('submit-btn').addEventListener('click', function(e) {
            var input_ime = document.getElementById('ime');
            var input_prezime = document.getElementById('prezime');
            var checked_radio = document.querySelector("input[name='kategorija_frizer_id']:checked");

            var validno = true;

            // Provera validnosti imena
            var regex = /^[a-zA-Z]{3,}$/;
            if (!input_ime.value.match(regex)) {
                input_ime.classList.add('error');
                document.getElementById('ime-error').innerHTML = 'Unesite ime od najmanje tri slova.';
                document.getElementById('ime-error').classList.add('info');
                validno = false;
            }

            // Provera validnosti prezimena
            if (!input_prezime.value.match(regex)) {
                input_prezime.classList.add('error');
                document.getElementById('prezime-error').innerHTML = 'Unesite prezime od najmanje tri slova.';
                document.getElementById('prezime-error').classList.add('info');
                validno = false;
            }

            // Provera da li je bar jedno radio dugme označeno
            if (!checked_radio) {
                document.getElementById('kategorija-error').innerHTML = 'Odaberite kategoriju frizera.';
                document.getElementById('kategorija-error').classList.add('info');
                validno = false;
            }

            if (!validno) {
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

        var radio_buttons = document.getElementsByName('kategorija_frizer_id');
        for (var i = 0; i < radio_buttons.length; i++) {
            radio_buttons[i].addEventListener('focus', function() {
                // Ukloni klasu error i resetuj poruku o grešci kada je radio dugme u fokusu
                document.getElementById('kategorija-error').innerHTML = '';
            });
        }
    });
</script>

@endsection
