@extends('layouts.admin')

@section('title', 'Termini - nov unos')

@section('main')

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Termini</h1>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Nov unos</h6>
                </div>
                <div class="card-body">
                    <form id="forma" method="post" action="{{ route('termin.store') }}">
                        @csrf
                        <div class="form-group">
                            <label>Datum:</label>
                            <input type="text" id="datepicker" name="datum" class="form-control" autofocus>
                            <span id="datum-error" class="error-message"></span>
                        </div>
                        <div class="form-group">
                            <label>Vreme:</label>
                            <input type="text" id="vreme" name="vreme" class="form-control">
                            <span id="vreme-error" class="error-message"></span>
                        </div>
                        <div class="form-group">
                            <label>Klijent:</label>
                            <select id="klijent_id" name="klijent_id" class="form-control">
                                <option value="">Odaberite klijenta</option>
                                @foreach($klijenti as $klijent)
                                <option value="{{ $klijent->id }}">{{ $klijent->ime }} {{ $klijent->prezime }}</option>
                                @endforeach
                            </select>
                            <span id="klijent-error" class="error-message"></span>
                        </div>
                        <div class="form-group">
                            <label>Frizer:</label>
                            <select id="frizer_id" name="frizer_id" class="form-control">
                                <option value="">Odaberite frizera</option>
                                @foreach($frizeri as $frizer)
                                <option value="{{ $frizer->id }}">{{ $frizer->ime }} {{ $frizer->prezime }}</option>
                                @endforeach
                            </select>
                            <span id="frizer-error" class="error-message"></span>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a href="{{ route('termin.index') }}" class="btn btn-sm btn-secondary shadow-sm">
                                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Nazad
                            </a>
                            <button id="submit-btn" class="btn btn-sm btn-primary shadow-sm" type="button">
                                <i class="fas fa-plus fa-sm text-white-50"></i> Unesi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    window.addEventListener("load", function() {
        $("#datepicker").datepicker({
            dateFormat: "yy-mm-dd",
            minDate: 0,
            beforeShowDay: function(date) {
                var day = date.getDay();
                return [(day != 0), ''];
            }
        });

        $('#vreme').timepicker({
            timeFormat: 'H:mm',     // Promena formata vremena na 24-satni format
            interval: 30,           // Intervali od 30 minuta
            minTime: '8:00',        // Minimalno vreme koje se može izabrati (8:00 ujutru)
            maxTime: '20:00',       // Maksimalno vreme koje se može izabrati (20:00)
            startTime: '08:00',     // Početno vreme
            dynamic: false,         // Onemogućavanje dinamičkog ažuriranja vremena
            dropdown: true,         // Korišćenje padajućeg menija
            scrollbar: true         // Prikazivanje trake za pomeranje (scrollbar)
        });

        document.getElementById('submit-btn').addEventListener('click', function(e) {
            let validno = true;

            let datum = document.getElementById('datepicker');
            let vreme = document.getElementById('vreme');
            let select_klijent = document.getElementById('klijent_id');
            let select_frizer = document.getElementById('frizer_id');

            if (!datum.value) {
                datum.classList.add('error');
                document.getElementById('datum-error').innerHTML = 'Odaberite datum.';
                document.getElementById('datum-error').classList.add('info');
                validno = false;
            }

            if (!vreme.value) {
                vreme.classList.add('error');
                document.getElementById('vreme-error').innerHTML = 'Odaberite vreme.';
                document.getElementById('vreme-error').classList.add('info');
                validno = false;
            }

            if (select_klijent.selectedIndex == 0) {
                document.getElementById('klijent-error').innerHTML = 'Odaberite klijenta.';
                document.getElementById('klijent-error').classList.add('info');
                validno = false;
            }

            if (select_frizer.selectedIndex == 0) {
                document.getElementById('frizer-error').innerHTML = 'Odaberite frizera.';
                document.getElementById('frizer-error').classList.add('info');
                validno = false;
            }

            if (validno) {
                document.getElementById('forma').submit();
            } else {
                e.preventDefault();
            }
        });

        document.getElementById('datepicker').addEventListener("focus", function(){
            this.classList.remove('error');
            document.getElementById('datum-error').innerHTML = '';
        });

        document.getElementById('vreme').addEventListener("focus", function(){
            this.classList.remove('error');
            document.getElementById('vreme-error').innerHTML = '';
        });

        document.getElementById('klijent_id').addEventListener("focus", function(){
            this.classList.remove('error');
            document.getElementById('klijent-error').innerHTML = '';
        });

        document.getElementById('frizer_id').addEventListener("focus", function(){
            this.classList.remove('error');
            document.getElementById('frizer-error').innerHTML = '';
        });
    });
</script>

@endsection
