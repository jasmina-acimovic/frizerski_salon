@extends('layouts.admin')

@section('title', 'Cenovnik - nov unos')

@section('main')
<div class="container-fluid contact py-5">
    <div class="container">
        @if(Session::has('statusmsg'))
            <div class="alert alert-success" role="alert">
                {{ Session::get('statusmsg') }}
            </div>
        @endif
    </div>
</div>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Cenovnik</h1>
    </div>
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Nov unos</h6>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route("cenovnik.store") }}" id="forma">
                        @csrf

                        <div class="form-group">
                            <label>Naziv:</label>
                            <input type="text" name="naziv" id="naziv" class="form-control" autofocus>
                            <span id="naziv-error" class="error-message"></span>
                        </div>

                        <div class="form-group">
                            <label>Tip usluge:</label>
                            <select name="tip_usluge_id" id="tip_usluge_id" class="form-control">
                                <option value="">Odaberite tip usluge</option>
                                @foreach($tipovi_usluge as $tip)
                                    <option value="{{ $tip->id }}">{{ $tip->naziv }}</option>
                                @endforeach
                            </select>
                            <span id="tip-usluge-error" class="error-message"></span>
                        </div>

                        <div class="form-group">
                            <label>Dužina kose:</label>
                            <select name="duzina_kose_id" id="duzina_kose_id" class="form-control">
                                <option value="">Odaberite dužinu kose</option>
                                @foreach($duzine_kose as $duzina)
                                    <option value="{{ $duzina->id }}">{{ $duzina->naziv }}</option>
                                @endforeach
                            </select>
                            <span id="duzina-kose-error" class="error-message"></span>
                        </div>

                        <div class="form-group">
                            <label>Tip klijenta:</label>
                            @foreach($tipovi_klijenata as $tip)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tip_klijenta_id" value="{{ $tip->id }}">{{ $tip->naziv }}
                                </div>
                            @endforeach
                            <span id="tip-klijenta-error" class="error-message"></span>
                        </div>

                        <div class="form-group">
                            <label>Cena:</label>
                            <div class="input-group">
                                <input type="number" name="cena" id="cena" step="0.01" class="form-control">
                                <div class="input-group-append">
                                    <span class="input-group-text">RSD</span>
                                </div>
                            </div>
                            <span id="cena-error" class="error-message"></span>
                        </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route("cenovnik.index") }}" class="btn btn-sm btn-secondary shadow-sm"><i
                            class="fas fa-arrow-left fa-sm text-white-50"></i> Nazad</a>

                    <button id="submit-btn" class="btn btn-sm btn-primary shadow-sm"><i
                            class="fas fa-plus fa-sm text-white-50"></i> Unesi</button>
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
            var select_usluga = document.getElementById('tip_usluge_id');
            var select_kosa = document.getElementById('duzina_kose_id');
            var checked_radio = document.querySelector("input[name='tip_klijenta_id']:checked");
            var input_cena = parseFloat(document.getElementById('cena').value);
            var validno = true;

            var regex = /^[a-zA-Z]{5,}(\s*[a-zA-Z]{5,})?$/;
            if (!input_naziv.value.match(regex)) {
                input_naziv.classList.add('error');
                document.getElementById('naziv-error').innerHTML = 'Unesite naziv od najmanje 5 slova.';
                document.getElementById('naziv-error').classList.add('info');
                validno = false;
            }

            if (select_usluga.selectedIndex == 0 ) {
                document.getElementById('tip-usluge-error').innerHTML = 'Odaberite tip usluge.';
                document.getElementById('tip-usluge-error').classList.add('info');
                validno = false;
            }

            if (select_kosa.selectedIndex == 0) {
                document.getElementById('duzina-kose-error').innerHTML = 'Odaberite dužinu kose.';
                document.getElementById('duzina-kose-error').classList.add('info');
                validno = false;
            }

            if(checked_radio == null) {
                document.getElementById('tip-klijenta-error').innerHTML = 'Odaberite tip klijenta.';
                document.getElementById('tip-klijenta-error').classList.add('info');
                validno = false;
            }

            if (isNaN(input_cena) || input_cena <= 0) {
                document.getElementById('cena-error').innerHTML = 'Unesite validnu cenu veću od 0 u formatu 1000.00.';
                document.getElementById('cena-error').classList.add('info');
                validno = false;
            }

            if (validno) {
                document.getElementById('forma').submit();
            } else {
                e.preventDefault();
            }
        });

        document.getElementById('naziv').addEventListener("focus", function(){
            this.classList.remove('error');
            document.getElementById('naziv-error').innerHTML = '';
        });

        document.getElementById('tip_usluge_id').addEventListener("focus", function(){
            document.getElementById('tip-usluge-error').innerHTML = '';
        });

        document.getElementById('duzina_kose_id').addEventListener("focus", function(){
            document.getElementById('duzina-kose-error').innerHTML = '';
        });

        let radio_buttons = document.getElementsByName('tip_klijenta_id');
        for (let i = 0; i < radio_buttons.length; i++) {
            radio_buttons[i].addEventListener('focus', function() {
                document.getElementById('tip-klijenta-error').innerHTML = '';
            });
        }

        document.getElementById('cena').addEventListener("focus", function(){
            this.classList.remove('error');
            document.getElementById('cena-error').innerHTML = '';
        });
    });
</script>
@endsection
