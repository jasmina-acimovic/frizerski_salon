@extends('layouts.admin')

@section('title', 'Termin - detaljno')

@section('main')

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Termini</h1>
    </div>

    <div class="row">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow mb-4" style="min-height: 260px;">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Detaljno</h6>
                </div>

                <div class="card-body">
                    <div class="form-group">
                        <label>Datum:</label>
                        <input type="text" class="form-control" value="{{ $termin->datum }}" readonly>
                    </div>

                    <div class="form-group">
                        <label>Vreme:</label>
                        <input type="text" class="form-control" value="{{ $termin->vreme }}" readonly>
                    </div>

                    <div class="form-group">
                        <label>Status:</label>
                        <input type="text" class="form-control" value="{{ $termin->status }}" readonly>
                    </div>

                    <div class="form-group">
                        <label>Klijent:</label>
                        <input type="text" class="form-control" value="{{ $termin->klijent->ime . ' ' . $termin->klijent->prezime }}" readonly>
                    </div>

                    <div class="form-group">
                        <label>Frizer:</label>
                        <input type="text" class="form-control" value="{{ $termin->frizer->ime . ' ' . $termin->frizer->prezime }}" readonly>
                    </div>
                </div>

                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route('termin.index') }}" class="btn btn-sm btn-secondary shadow-sm">
                        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Nazad
                    </a>

                    <a href="{{ route('termin.edit', ['termin'=>$termin->id]) }}" class="btn btn-sm btn-primary shadow-sm">
                        <i class="fas fa-pen fa-sm text-white-50"></i> Izmeni
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Zakazane usluge</h6>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-active">
                        <tbody>
                            @foreach($termin->ponude as $cenovnik)
                            <tr>
                                <td class="rounded-pill">{{ $cenovnik->naziv }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
