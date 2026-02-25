
@extends('layouts.admin')

@section('title', 'Cenovnik - detaljno')

@section('main')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Cenovnik</h1>
    </div>
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Detaljno</h6>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label>Usluga:</label>
                        <input type="text" class="form-control" value="{{ $ponuda->naziv }}" readonly>
                    </div>

                    <div class="form-group">
                        <label>Tip usluge:</label>
                        <input type="text" class="form-control" value="{{ $ponuda->tipUsluge->naziv }}" readonly>
                    </div>

                    <div class="form-group">
                        <label>Dužina kose:</label>
                         <!-- Kada se koristi ternarni operator, PHP prvo procenjuje uslov.
                            Ako je uslov istinit (true), dodeljuje se vrednost koja sledi nakon ?.
                            Ako je uslov lažan (false), dodeljuje se vrednost koja sledi nakon :.-->
                        <input type="text" class="form-control" value="{{ $ponuda->duzinaKose ? $ponuda->duzinaKose->naziv : '/' }}" readonly>
                    </div>

                    <div class="form-group">
                        <label>Tip klijenta:</label>
                        <input type="text" class="form-control" value="{{ $ponuda->tipKlijenta->naziv }}" readonly>
                    </div>

                    <div class="form-group">
                        <label>Cena:</label>
                        <input type="text" class="form-control" value="{{ $ponuda->cena }} RSD" readonly>
                    </div>

                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('cenovnik.index') }}" class="btn btn-sm btn-secondary shadow-sm">
                        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Nazad
                    </a>

                    <a href="{{ route('cenovnik.edit', ['cenovnik'=>$ponuda->id]) }}" class="btn btn-sm btn-primary shadow-sm">
                        <i class="fas fa-pen fa-sm text-white-50"></i> Izmeni
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
