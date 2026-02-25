<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>@yield('title')</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <!-- Strelice za sortiranje-->
    <link rel="stylesheet" type="text/css" href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}">
    <!-- Custom styles for this template-->
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">
    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <!-- Custom scripts for all pages-->
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>
    <!-- Page level plugins -->
    <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.3/themes/base/jquery-ui.css">
    <!-- jQuery Datepicker -->
    <script src="https://code.jquery.com/ui/1.13.3/jquery-ui.js"></script>
    <!-- jQuery Timepicker -->
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
    <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>


    <style>
        .error {
            border-color: red;
            width: 100%;
            height: 40px;
            font-size: 16px;
            color: red;
        }

        .info {
            color: red;
            font-size: 80%;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            margin-right: 5px;
        }

        .action-btn {
            width: 30px;
        }

        .dataTables_paginate .paginate_button.active {
            border: 2px solid #007bff;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
        }

        .small-alert {
            width: 50px;
        }
    </style>

</head>


<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard.diagram') }}">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-1">Čarobni salon</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Interfejs
            </div>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo1" aria-expanded="true" aria-controls="collapseTwo1">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Cenovnik</span>
                </a>
                <div id="collapseTwo1" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6><a class="collapse-header" data-toggle="collapse" href="#collapse1">Cenovnik</a></h6>
                        <div id="collapse1" class="panel-collapse collapse">
                            <ul class="list-group" style="list-style: none;">
                                <li><a class="collapse-item" href="{{ route('cenovnik.index') }}">Spisak</a></li>
                                <li><a class="collapse-item" href="{{ route('cenovnik.create') }}">Nov unos</a></li>
                            </ul>
                        </div>
                        <h6><a class="collapse-header" data-toggle="collapse" href="#collapse2">Tipovi usluga</a></h6>
                        <div id="collapse2" class="panel-collapse collapse">
                            <ul class="list-group" style="list-style: none;">
                                <li><a class="collapse-item" href="{{ route('tip_usluge.index') }}">Spisak</a></li>
                                <li><a class="collapse-item" href="{{ route('tip_usluge.create') }}">Nov unos</a></li>
                            </ul>
                        </div>
                        <h6><a class="collapse-header" data-toggle="collapse" href="#collapse3">Dužine kose</a></h6>
                        <div id="collapse3" class="panel-collapse collapse">
                            <ul class="list-group" style="list-style: none;">
                                <li><a class="collapse-item" href="{{ route('duzina_kose.index') }}">Spisak</a></li>
                                <li><a class="collapse-item" href="{{ route('duzina_kose.create') }}">Nov unos</a></li>
                            </ul>
                        </div>
                        <h6><a class="collapse-header" data-toggle="collapse" href="#collapse4">Tipovi klijenata</a></h6>
                        <div id="collapse4" class="panel-collapse collapse">
                            <ul class="list-group" style="list-style: none;">
                                <li><a class="collapse-item" href="{{ route('tip_klijenta.index') }}">Spisak</a></li>
                                <li><a class="collapse-item" href="{{ route('tip_klijenta.create') }}">Nov unos</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo5" aria-expanded="true" aria-controls="collapseTwo5">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Klijenti</span>
                </a>
                <div id="collapseTwo5" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Klijenti</h6>
                        <a class="collapse-item" href="{{ route('klijent.index') }}">Spisak</a>
                        <a class="collapse-item" href="{{ route('klijent.create') }}">Nov unos</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo6" aria-expanded="true" aria-controls="collapseTwo6">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Frizeri</span>
                </a>
                <div id="collapseTwo6" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6><a class="collapse-header" data-toggle="collapse" href="#collapse6">Frizeri</a></h6>
                        <div id="collapse6" class="panel-collapse collapse">
                            <ul class="list-group" style="list-style: none;">
                                <li><a class="collapse-item" href="{{ route('frizer.index') }}">Spisak</a></li>
                                <li><a class="collapse-item" href="{{ route('frizer.create') }}">Nov unos</a></li>
                            </ul>
                        </div>
                        <h6><a class="collapse-header" data-toggle="collapse" href="#collapse7">Kategorije frizera</a></h6>
                        <div id="collapse7" class="panel-collapse collapse">
                            <ul class="list-group" style="list-style: none;">
                                <li><a class="collapse-item" href="{{ route('kategorija_frizer.index') }}">Spisak</a></li>
                                <li><a class="collapse-item" href="{{ route('kategorija_frizer.create') }}">Nov unos</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo8" aria-expanded="true" aria-controls="collapseTwo8">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Termini</span>
                </a>
                <div id="collapseTwo8" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Termini</h6>
                        <a class="collapse-item" href="{{ route('termin.index') }}">Spisak</a>
                        <a class="collapse-item" href="{{ route('termin.create') }}">Nov unos</a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>
                        <div class="d-flex align-items-center">
                            <span id="currentDateTime" class="mr-2"></span>
                        </div> <!-- Dodajemo klasu mr-2 za razmak -->
                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name }}</span>
                                <img class="img-profile rounded-circle" src="{{ asset('img/4.png') }}">
                            </a>
                           <!-- Dropdown - User Information -->
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profil
                            </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Odjava
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    @yield("main")
                </div>
                <!-- End of Page Content -->

            </div>
            <!-- End of Main Content -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Spremni za odjavu?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Izaberite "Odjava" ispod ako ste spremni da završite trenutnu sesiju.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Otkaži</button>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button class="btn btn-primary" type="submit">Odjava</button>
                </form>
            </div>
        </div>
    </div>
</div>


    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <script>

        $(document).ready(function() {
            $('#sidebarToggle').on('click', function() {
                $('#accordionSidebar').toggleClass('toggled');
            });
        });

        // Funkcija za ažuriranje datuma i vremena
        function updateDateTime() {
            var today = new Date();
            var day = today.getDate();
            var month = today.getMonth() + 1; // Meseci krecu od nule, dodajemo 1 da bismo dobili pravi mesec
            var year = today.getFullYear();
            var hour = today.getHours();
            var minute = today.getMinutes();
            var second = today.getSeconds();

            // Dodajemo nulu ispred broja ako je manji od 10
            if (hour < 10) hour = "0" + hour;
            if (minute < 10) minute = "0" + minute;
            if (second < 10) second = "0" + second;

            // Postavljamo tekst u element sa id-em 'clock'
            document.getElementById('currentDateTime').innerHTML = day + "/" + month + "/" + year + " - " + hour + ":" + minute + ":" + second;
        }

        updateDateTime(); // Pozivamo funkciju jednom da bismo odmah prikazali trenutno vreme pri učitavanju stranice


       // Ažuriramo vreme svake sekunde koristeći setInterval funkciju
        setInterval(updateDateTime, 1000);
    </script>


</body>

</html>
