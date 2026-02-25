@extends('layouts.admin')

@section('title', 'Tipovi klijenata - nov unos')

@section('main')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Tipovi klijenta</h1>
        </div>
        <div class="row">
            <div class="col-lg-5">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Nov unos</h6>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('tip_klijenta.store') }}" id="forma">
                            @csrf
                            <div class="form-group">
                                <label for="naziv">Naziv:</label>
                                <input type="text" name="naziv" id="naziv" class="form-control" autofocus>
                                <span id="naziv-error" class="error-message"></span>
                            </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('tip_klijenta.index') }}" class="btn btn-sm btn-secondary shadow-sm">
                            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Nazad
                        </a>
                        <button id="submit-btn" class="btn btn-sm btn-primary shadow-sm">
                            <i class="fas fa-plus fa-sm text-white-50"></i> Unesi
                        </button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.addEventListener("load", function(){
            document.getElementById('submit-btn').addEventListener('click', function(e){
                var input_naziv = document.getElementById('naziv');
                var validno = true;

                // Provera validnosti imena
                var regex = /^[a-zA-Z]{4,}$/;
                if (!input_naziv.value.match(regex)) {
                    input_naziv.classList.add('error');
                    document.getElementById('naziv-error').innerHTML = 'Unesite naziv od najmanje 4 slova.';
                    document.getElementById('naziv-error').classList.add('info');

                    validno = false;
                }

                if (validno) {
                    document.getElementById('forma').submit(); // Pošalji formu
                } else {
                    e.preventDefault(); // Spreči podnošenje forme ako validacija nije prošla
                }
            });

            // Dodaj event listenere za uklanjanje klase error kada je input u fokusu
            document.getElementById('naziv').addEventListener("focus", function(){
                this.classList.remove('error');
                document.getElementById('naziv-error').innerHTML = ''; // Resetuj poruku o grešci
            });
        });
    </script>
@endsection

