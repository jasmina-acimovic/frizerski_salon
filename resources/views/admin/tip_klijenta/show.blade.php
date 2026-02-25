
@extends('layouts.admin')

@section('title', 'Tipovi klijenata - detaljno')

@section('main')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Tipovi klijenta</h1>
        </div>
        <div class="row">
            <div class="col-lg-5">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Detaljno</h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Naziv:</label>
                            <input type="text" class="form-control" value="{{ $tip_klijenta->naziv }}" readonly>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('tip_klijenta.index') }}" class="btn btn-sm btn-secondary shadow-sm">
                            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Nazad
                        </a>

                        <a href="{{ route('tip_klijenta.edit', ['tip_klijenta'=>$tip_klijenta->id]) }}" class="btn btn-sm btn-primary shadow-sm">
                            <i class="fas fa-pen fa-sm text-white-50"></i> Izmeni
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
