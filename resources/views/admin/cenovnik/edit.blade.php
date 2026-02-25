
@extends('layouts.admin')

@section('title', 'Cenovnik - izmena')

@section('main')
<div class="container-fluid">
    @if(Session::has('statusmsg'))
        <div class="alert alert-{{ Session::get('statusmsg_type') }} alert-dismissible fade show mb-0">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong>{{ Session::get('statusmsg') }}</strong>
        </div>
    @endif

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Cenovnik</h1>
    </div>
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Izmena</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('cenovnik.update', ['cenovnik'=>$ponuda->id]) }}" method="post" id="forma">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Naziv:</label>
                            <input type="text" name="naziv" id="naziv" class="form-control" value="{{ $ponuda->naziv }}">
                            <span id="naziv-error" class="error-message"></span>
                        </div>

                        <div class="form-group">
                            <label>Tip usluge:</label>
                            <select name="tip_usluge_id" class="form-control">
                                @foreach($tipovi_usluge as $tip)
                                    <option
                                        @if($tip->id == $ponuda->tip_usluge_id)
                                            selected
                                        @endif
                                        value="{{ $tip->id }}">{{ $tip->naziv }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Dužina kose:</label>
                            <select name="duzina_kose_id" class="form-control">
                                @foreach($duzine_kose as $duzina)
                                    <option
                                        @if($duzina->id == $ponuda->duzina_kose_id)
                                            selected
                                        @endif
                                        value="{{ $duzina->id }}">{{ $duzina->naziv }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Tip klijenta:</label>
                            @foreach($tipovi_klijenata as $tip)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="tip_klijenta_id"
                                        @if($tip->id == $ponuda->tip_klijenta_id)
                                            checked
                                        @endif
                                        value="{{ $tip->id }}">{{ $tip->naziv }}
                                </div>
                            @endforeach
                        </div>

                        <div class="form-group">
                            <label>Cena:</label>
                            <div class="input-group">
                                <input type="number" name="cena" id="cena" step="0.01" class="form-control" value="{{ $ponuda->cena }}">
                                <div class="input-group-append">
                                    <span class="input-group-text">RSD</span>
                                </div>
                            </div>
                            <span id="cena-error" class="error-message"></span>
                        </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('cenovnik.index') }}" class="btn btn-sm btn-secondary shadow-sm"><i
                            class="fas fa-arrow-left fa-sm text-white-50"></i> Nazad</a>
                    <button id="submit-btn" class="btn btn-sm btn-primary shadow-sm"><i
                            class="fas fa-check fa-sm text-white-50"></i> Sačuvaj</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>

window.addEventListener("load", function() {
    document.getElementById('submit-btn').addEventListener('click', function(e) {

        original_naziv = "{{ $ponuda->naziv }}";
        original_cena = "{{ $ponuda->cena }}";

        novi_naziv = document.getElementById('naziv').value;
        nova_cena = parseFloat(document.getElementById('cena').value);

        validno = true;




       if (novi_naziv != original_naziv) {
            regex = /^([A-Za-z]{5,})(\s(\-\s)?[A-Za-z]{4,})*/;
                if (!novi_naziv.match(regex)) {
                document.getElementById('naziv').classList.add('error');
                document.getElementById('naziv-error').innerHTML = 'Unesite naziv od najmanje 5 slova.';
                document.getElementById('naziv-error').classList.add('info');
                validno = false;
            }
        }

        // Validacija cene, ako se unese cena koja je drugacija, onda se provera.
        //Ako se unese ista cena, onda se ne menja nista.
        if (nova_cena != parseFloat(original_cena)) {
            if (isNaN(nova_cena) || nova_cena <= 0) {
                document.getElementById('cena').classList.add('error');
                document.getElementById('cena-error').innerHTML = 'Unesite validnu cenu veću od 0 u formatu 1000.00.';
                document.getElementById('cena-error').classList.add('info');
                validno = false;
            }
        }

        // Ako je sve validno, submituj formu
        if (validno) {
            document.getElementById('forma').submit();
        } else {
            e.preventDefault();
        }
    });

    document.getElementById('naziv').addEventListener("focus", function() {
        this.classList.remove('error');
        document.getElementById('naziv-error').innerHTML = '';
    });

    document.getElementById('cena').addEventListener("focus", function() {
        this.classList.remove('error');
        document.getElementById('cena-error').innerHTML = '';
    });
});

</script>

@endsection
