<!-- Left navbar links -->
<ul class="navbar-nav">
    <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </li>
</ul>

<!-- Right navbar links -->
<ul class="navbar-nav ml-auto">
    {{-- FITUR TAMBAHAN: notifikasi --}}
    <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#" title="Notifikasi">
            <i class="far fa-bell"></i>
            @if ($totalNotif > 0)
                <span class="badge badge-danger navbar-badge">{{ $totalNotif }}</span>
            @endif
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <span class="dropdown-item dropdown-header">{{ $totalNotif }} Notifikasi</span>
            <div class="dropdown-divider"></div>
            <a href="{{ route('admin.transaksi.booking.index') }}" class="dropdown-item">
                <i class="fas fa-receipt mr-2 text-primary"></i> {{ $jumlahBooking }} booking menunggu diambil
            </a>
            <div class="dropdown-divider"></div>
            <a href="{{ route('admin.transaksi.peminjaman.index') }}" class="dropdown-item">
                <i class="fas fa-exclamation-triangle mr-2 text-danger"></i> {{ $jumlahTerlambat }} buku terlambat dikembalikan
            </a>
            <div class="dropdown-divider"></div>
            <a href="{{ route('admin.transaksi.peminjaman.index') }}" class="dropdown-item">
                <i class="fas fa-calendar-day mr-2 text-warning"></i> {{ $jumlahJatuhTempoHariIni }} buku jatuh tempo hari ini
            </a>
            @if ($notifBooking->count())
                <div class="dropdown-divider"></div>
                <span class="dropdown-item dropdown-header text-left">Booking terbaru</span>
                @foreach ($notifBooking as $nb)
                    <a href="{{ route('admin.transaksi.booking.show', $nb->id) }}" class="dropdown-item notif-item">
                        <i class="fas fa-user-clock mr-2 text-info"></i> {{ $nb->anggota->nama ?? '-' }}
                        <span class="float-right text-muted text-sm">{{ \Carbon\Carbon::parse($nb->tgl_booking)->diffForHumans() }}</span>
                    </a>
                @endforeach
            @endif
            <div class="dropdown-divider"></div>
            <a href="{{ route('admin.dashboard') }}" class="dropdown-item dropdown-footer">Lihat Dashboard</a>
        </div>
    </li>
    {{-- FITUR TAMBAHAN: mode gelap & layar penuh --}}
    <li class="nav-item">
        <a class="nav-link" href="#" role="button" onclick="elToggleDarkMode(); return false;" title="Mode gelap / terang">
            <i class="fas fa-moon" id="darkModeIcon"></i>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button" title="Layar penuh">
            <i class="fas fa-expand-arrows-alt"></i>
        </a>
    </li>
    <!-- Profile Dropdown Menu -->
    <li class="nav-item dropdown">
        <a data-mdb-dropdown-init class="nav-link dropdown-toggle d-flex align-items-center" href="#"
            id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-expanded="false">
            <b>{{ Auth::user()->nama }} </b> &nbsp;&nbsp;
            <img src="{{ asset('storage/' . Auth::user()->image) }}" class="rounded-circle" height="40"
                width="40" alt="Avatar" loading="lazy" style="object-fit: cover;" />
        </a>
        <div class="dropdown-menu" style="width: 100%; margin-top: 10px;">
            <a class="dropdown-item" href="{{ route('admin.profil') }}">
                <i class="fas fa-solid fa-user nav-icon"></i> &nbsp; Profil Saya
            </a>
            <a class="dropdown-item" href="{{ route('admin.ganti-password') }}">
                <i class="fas fa-solid fa-lock nav-icon"></i>&nbsp; Ganti Password
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="{{ route('logout') }}"><i class="fas fa-sign-out-alt nav-icon"></i>&nbsp;
                Logout</a>
        </div>
    </li>
</ul>
