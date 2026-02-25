@extends('layouts.admin')

@section('title', 'Termini - spisak')

@section('main')

<div class="container-fluid">
    {{-- Prikaz poruka iz sesije --}}
    @if(Session::has('statusmsg'))
    <div class="mb-4">
        <div class="alert alert-{{ Session::get('alert-class') }} alert-dismissible fade show mb-0">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <strong>{{ Session::get('statusmsg') }}</strong>
        </div>
    </div>
    @endif
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Termini</h1>
        <a href="{{ route("termin.create") }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                class="fas fa-plus fa-sm text-white-50"></i> Nov unos</a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Spisak</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Datum</th>
                            <th>Vreme</th>
                            <th>Status</th>
                            <th>Klijent</th>
                            <th>Frizer</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>Datum</th>
                            <th>Vreme</th>
                            <th>Status</th>
                            <th>Klijent</th>
                            <th>Frizer</th>
                            <th></th>
                        </tr>
                    </tfoot>
                    <tbody>
                        @foreach($termini as $termin)
                        <tr>
                            <td>
                                <a href="{{ route('termin.show', ['termin'=>$termin->id]) }}">
                                    {{ $termin->datum }}
                                </a>
                            </td>
                            <td> {{ $termin->vreme }}</td>
                            <td> {{ $termin->status }}</td>
                            <td>{{ $termin->klijent->ime . ' ' . $termin->klijent->prezime }}</td>
                            <td>{{ $termin->frizer->ime . ' ' . $termin->frizer->prezime }}</td>
                            <td style="text-align: right;">
                                <div class="d-inline-flex">
                                    <a href="{{ route('termin.edit', ['termin'=>$termin->id]) }}" class="btn btn-sm btn-success shadow-sm action-btn mr-1" style="margin-right: 10px;">
                                        <i class="fas fa-pen fa-sm text-white-50"></i>
                                    </a>
                                    <form action="{{ route('termin.destroy', ['termin'=>$termin->id]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger shadow-sm action-btn" onclick="return confirm('Potvrdi brisanje')" @if($termin->status == 'završeno') disabled @endif>
                                            <i class="fas fa-trash fa-sm text-white-50"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
    $(document).ready(function() {
        var table = $('#dataTable').DataTable({
            language: {
                url: "{{ asset('sr-SP.json') }}", // URL za lokalizaciju jezika
            },
            pageLength: 11, // Broj redova po stranici
            lengthChange: false, // Isključuje mogućnost promene broja redova po stranici
            info: false, // Isključuje prikaz informacija o trenutnom prikazu (npr. "Prikaz 1 do 10 od 57")
            columnDefs: [
                { targets: [-1], orderable: false } // Onemogućava sortiranje za poslednju kolonu
            ],
            drawCallback: function(settings) {
                var api = this.api(); // Dobija API instancu DataTables-a
                var pageInfo = api.page.info(); // Dobija informacije o trenutnoj paginaciji

                // Ako tabela ima samo jednu stranicu, sakrij paginaciju
                if (pageInfo.pages <= 1) {
                    $('.dataTables_paginate').hide();
                } else {
                    $('.dataTables_paginate').show();
                }

                // Ako je trenutna stranica prva, sakrij dugme "Prethodna"
                if (pageInfo.page == 0) {
                    $('.paginate_button.previous').hide();
                } else {
                    $('.paginate_button.previous').show();
                }

                // Ako je trenutna stranica poslednja, sakrij dugme "Sledeća"
                if (pageInfo.page == pageInfo.pages - 1) {
                    $('.paginate_button.next').hide();
                } else {
                    $('.paginate_button.next').show();
                }

                // Uklanja klasu "active" sa svih dugmadi za paginaciju
                $('.dataTables_paginate .paginate_button').removeClass('active');

                // Dodaje klasu "active" trenutnom dugmetu za paginaciju
                $('.dataTables_paginate .paginate_button:not(.previous):not(.next)').each(function(index) {
                    if (index == pageInfo.page) {
                        $(this).addClass('active');
                    }
                });
            }
        });
    });
</script>

@endsection
