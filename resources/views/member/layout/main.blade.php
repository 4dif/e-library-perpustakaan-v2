<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <link rel="icon" type="image/png" href="{{ asset('assets/custom/logo-tni.png') }}">
    <title>E-Library Kompleks TNI | @yield('title')</title>

    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('assets/dist/css/adminlte.min.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Google Font: Source Sans Pro -->
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
    <!-- Toastr -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/toastr/toastr.min.css') }}">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    {{-- FITUR TAMBAHAN: SweetAlert2, font Poppins & tema E-Library --}}
    <link rel="stylesheet" href="{{ asset('assets/plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/custom/elibrary.css') }}">
    <style>
        img {
            height: 200px;
            object-fit: cover;
        }

        .img-pinjam {
            height: 100px;
            object-fit: cover;
        }

        .profil-img {
            height: 40px;
            width: 40px;
            object-fit: cover;
        }

        html,
        body {
            height: 100%;
            margin: 0;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        .content {
            flex: 1;
        }

        .footer {
            background-color: #343a40;
            color: white;
        }
    </style>
</head>

<body>
    <div class="content">
        {{-- Navbar Start --}}
        @include('member.layout.navbar')
        {{-- Navbar End --}}

        {{-- FITUR TAMBAHAN: pengingat jatuh tempo & batas ambil booking --}}
        @auth
            @foreach ($pengingat as $p)
                <div class="alert {{ $p->terlambat ? 'alert-danger' : 'alert-warning' }} reminder-bar text-center mb-0 py-2">
                    <i class="fas {{ $p->terlambat ? 'fa-exclamation-circle' : 'fa-clock' }} mr-1"></i>
                    Buku <b>{{ $p->judul_buku }}</b>
                    @if ($p->terlambat)
                        <b>terlambat {{ $p->hari }} hari</b> &mdash; denda berjalan Rp {{ number_format($p->hari * $p->denda, 0, ',', '.') }}. Segera kembalikan ke perpustakaan.
                    @else
                        harus dikembalikan paling lambat <b>{{ \Carbon\Carbon::parse($p->tgl_kembali)->translatedFormat('l, d F Y') }}</b>.
                    @endif
                </div>
            @endforeach
            @if ($bookingAktif && !request()->is('member/data-booking/*'))
                <div class="alert alert-info reminder-bar text-center mb-0 py-2">
                    <i class="fas fa-receipt mr-1"></i> Booking <b>{{ $bookingAktif->id_booking }}</b> menunggu diambil sebelum
                    <b>{{ \Carbon\Carbon::parse($bookingAktif->batas_ambil)->translatedFormat('d F Y, H:i') }}</b>.
                    <a href="{{ route('member.dataBooking', auth()->id()) }}" class="alert-link">Lihat bukti booking</a>
                </div>
            @endif
        @endauth

        @hasSection('hero')
            @yield('hero')
        @else
            <header class="container pt-4">
                <h1>@yield('title')</h1>
            </header>
        @endif

        {{-- Content Start --}}
        @yield('content')
        {{-- Content End --}}
    </div>

    {{-- Footer Start --}}
    @include('member.layout.footer')
    {{-- Footer End --}}

    <!-- jQuery -->
    <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- AdminLTE App -->
    {{-- <script src="{{ asset('assets/dist/js/adminlte.min.js') }}"></script> --}}
    <!-- Toastr -->
    <script src="{{ asset('assets/plugins/toastr/toastr.min.js') }}"></script>
    <!-- bs-custom-file-input -->
    <script src="{{ asset('assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js') }}"></script>
    <!-- DataTables -->
    <script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>

    {{-- FITUR TAMBAHAN: SweetAlert2 & script E-Library --}}
    <script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ asset('assets/custom/elibrary.js') }}"></script>

    {{-- PERBAIKAN: APP_URL dideklarasikan sebelum @stack('scripts') agar bisa dipakai script di halaman --}}
    <script>
        const APP_URL = {!! json_encode(url('/')) !!}
    </script>

    @stack('scripts')

    <script>
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000", // Default 5 seconds
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        }

        @if (Session::has('error'))
            toastr.error("{{ Session::get('error') }}");
        @endif

        @if (Session::has('success'))
            toastr.success("{{ Session::get('success') }}");
        @endif

        @if (Session::has('info'))
            toastr.info("{{ Session::get('info') }}");
        @endif
    </script>
</body>

</html>
