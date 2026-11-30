@extends('admin.layout.main')

@section('title', 'Dashboard')
@section('content')
    <div class="container-fluid">
        {{-- Banner sambutan --}}
        <div class="row mb-3">
            <div class="col-12">
                <div class="welcome-banner">
                    <h3 class="mb-1">Selamat datang, {{ Auth::user()->nama }} 👋</h3>
                    <p class="mb-0" style="opacity:.9">
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }} &middot;
                        Ada <b>{{ $statistik['booking_aktif'] }}</b> booking menunggu diambil dan
                        <b>{{ $statistik['terlambat'] }}</b> buku terlambat dikembalikan.
                    </p>
                </div>
            </div>
        </div>

        {{-- Kartu statistik --}}
        <div class="row">
            @php
                $kartu = [
                    ['bg-grad-1', 'fas fa-book', $statistik['judul_buku'], 'Judul Buku', $statistik['stok_tersedia'] . ' eksemplar tersedia', route('admin.master.buku.index')],
                    ['bg-grad-2', 'fas fa-users', $statistik['member'], 'Anggota', $statistik['kategori'] . ' kategori buku', route('admin.master.user.index')],
                    ['bg-grad-3', 'fas fa-receipt', $statistik['booking_aktif'], 'Booking Aktif', 'Menunggu diambil', route('admin.transaksi.booking.index')],
                    ['bg-grad-4', 'fas fa-book-reader', $statistik['sedang_pinjam'], 'Sedang Dipinjam', $statistik['terlambat'] . ' terlambat', route('admin.transaksi.peminjaman.index')],
                ];
            @endphp
            @foreach ($kartu as $k)
                <div class="col-xl-3 col-md-6 mb-4">
                    <a href="{{ $k[5] }}">
                        <div class="stat-card {{ $k[0] }}">
                            <div class="stat-value">{{ number_format($k[2], 0, ',', '.') }}</div>
                            <div class="stat-label">{{ $k[3] }}</div>
                            <div class="stat-sub">{{ $k[4] }}</div>
                            <i class="{{ $k[1] }} stat-icon"></i>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="row" id="grafik">
            {{-- Grafik sirkulasi --}}
            <div class="col-lg-8 mb-4">
                <div class="card h-100">
                    <div class="card-header border-0 d-flex align-items-center flex-wrap">
                        <h3 class="card-title font-weight-bold mb-0"><i class="fas fa-chart-line mr-2 text-primary"></i>{{ $judulSirkulasi }}</h3>
                        {{-- FITUR TAMBAHAN: filter periode grafik sirkulasi --}}
                        <form method="GET" action="{{ route('admin.dashboard') }}#grafik" class="ml-auto filter-grafik">
                            <input type="hidden" name="kategori_data" value="{{ $kategoriData }}">
                            <label for="filterPeriode" class="sr-only">Periode grafik sirkulasi</label>
                            <select name="periode" id="filterPeriode" class="custom-select custom-select-sm" onchange="this.form.submit()">
                                @foreach ($pilihanPeriode as $nilai => $teks)
                                    <option value="{{ $nilai }}" @selected($periode === (string) $nilai)>{{ $teks }}</option>
                                @endforeach
                            </select>
                            <noscript><button type="submit" class="btn btn-sm btn-primary ml-1">Terapkan</button></noscript>
                        </form>
                    </div>
                    <div class="card-body pt-2">
                        {{-- PERBAIKAN: canvas dibungkus wadah bertinggi tetap. Tanpa ini Chart.js (responsive)
                             ikut membesar mengikuti tinggi kartu, kartu ikut membesar, dan grafik memanjang terus. --}}
                        <div class="d-flex flex-wrap mb-3 chart-ringkas">
                            <span class="mr-4"><i class="fas fa-square mr-1" style="color:#6366f1"></i>Dipinjam: <b>{{ array_sum($grafik['pinjam']) }}</b> buku</span>
                            <span class="mr-4"><i class="fas fa-square mr-1" style="color:#06b6d4"></i>Dikembalikan: <b>{{ array_sum($grafik['kembali']) }}</b> buku</span>
                            @if (array_sum($grafik['pinjam']) + array_sum($grafik['kembali']) === 0)
                                <span class="text-muted">Belum ada transaksi pada periode ini</span>
                            @endif
                        </div>
                        <div class="chart-box">
                            <canvas id="chartSirkulasi"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Grafik kategori --}}
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-header border-0">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-chart-pie mr-2 text-primary"></i>Buku per Kategori</h3>
                        {{-- FITUR TAMBAHAN: filter isi grafik kategori --}}
                        <form method="GET" action="{{ route('admin.dashboard') }}#grafik" class="filter-grafik mt-2" style="clear: both;">
                            <input type="hidden" name="periode" value="{{ $periode }}">
                            <label for="filterKategori" class="sr-only">Data grafik per kategori</label>
                            <select name="kategori_data" id="filterKategori" class="custom-select custom-select-sm" onchange="this.form.submit()">
                                @foreach ($pilihanKategori as $nilai => $teks)
                                    <option value="{{ $nilai }}" @selected($kategoriData === $nilai)>{{ $teks }}</option>
                                @endforeach
                            </select>
                            <noscript><button type="submit" class="btn btn-sm btn-primary mt-1">Terapkan</button></noscript>
                        </form>
                    </div>
                    <div class="card-body">
                        @if ($kategoriChart->count() === 0)
                            <div class="empty-state"><i class="fas fa-folder-open d-block"></i>Belum ada kategori</div>
                        @elseif (!$kategoriAdaData)
                            <div class="empty-state"><i class="fas fa-chart-pie d-block"></i>Belum ada data untuk pilihan ini<br><small>{{ $keteranganKategori }}</small></div>
                        @else
                            @php
                                $warnaKategori = ['#4f46e5', '#06b6d4', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899', '#64748b', '#14b8a6', '#f97316'];
                                $totalKategori = $kategoriChart->sum('nilai');
                            @endphp
                            <p class="text-muted small text-center mb-2">{{ $keteranganKategori }} &middot; total <b>{{ $totalKategori }}</b></p>
                            <div class="chart-box chart-box-sm">
                                <canvas id="chartKategori"></canvas>
                            </div>
                            <ul class="legend-kategori list-unstyled mb-0 mt-3">
                                @foreach ($kategoriChart as $i => $k)
                                    <li>
                                        <span class="dot" style="background: {{ $warnaKategori[$i % count($warnaKategori)] }}"></span>
                                        <span class="nama">{{ $k->nama_kategori }}</span>
                                        <span class="nilai">{{ $k->nilai }}
                                            <small class="text-muted">({{ $totalKategori ? round($k->nilai / $totalKategori * 100) : 0 }}%)</small>
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- Jatuh tempo --}}
            <div class="col-lg-7 mb-4">
                <div class="card h-100">
                    <div class="card-header border-0">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-bell mr-2 text-danger"></i>Terlambat & Jatuh Tempo (3 hari)</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Anggota</th>
                                    <th>Buku</th>
                                    <th>Batas Kembali</th>
                                    <th class="text-right">Denda Berjalan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($jatuhTempo as $j)
                                    @php
                                        $batas = \Carbon\Carbon::parse($j->tgl_kembali);
                                        $telat = now()->gt($batas) ? (int) ceil($batas->diffInDays(now())) : 0;
                                    @endphp
                                    <tr>
                                        <td><b>{{ $j->nama }}</b><br><small class="text-muted">{{ $j->no_pinjam }}</small></td>
                                        <td>{{ $j->judul_buku }}</td>
                                        <td>
                                            {{ $batas->format('d-m-Y') }}<br>
                                            @if ($telat > 0)
                                                <span class="badge badge-danger">Terlambat {{ $telat }} hari</span>
                                            @else
                                                <span class="badge badge-warning">{{ $batas->diffForHumans() }}</span>
                                            @endif
                                        </td>
                                        <td class="text-right">Rp {{ number_format($telat * $j->denda, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">
                                            <div class="empty-state py-4"><i class="fas fa-check-circle d-block text-success"></i>Tidak ada peminjaman yang terlambat 🎉</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Buku terpopuler --}}
            <div class="col-lg-5 mb-4">
                <div class="card h-100">
                    <div class="card-header border-0">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-fire mr-2 text-warning"></i>Buku Terpopuler</h3>
                    </div>
                    <div class="card-body">
                        @forelse ($bukuPopuler as $b)
                            <div class="d-flex align-items-center mb-3">
                                <span class="rank-badge mr-3">{{ $loop->iteration }}</span>
                                <img src="{{ asset('storage/' . $b->image) }}" class="mini-cover mr-3" alt="cover">
                                <div class="flex-grow-1">
                                    <div class="font-weight-bold">{{ $b->judul_buku }}</div>
                                    <small class="text-muted">{{ $b->pengarang }}</small>
                                </div>
                                <span class="badge badge-primary">{{ $b->total }}x dipinjam</span>
                            </div>
                        @empty
                            <div class="empty-state"><i class="fas fa-book d-block"></i>Belum ada data peminjaman</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- Booking terbaru --}}
            <div class="col-lg-8 mb-4">
                <div class="card h-100">
                    <div class="card-header border-0">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-receipt mr-2 text-info"></i>Booking Terbaru</h3>
                        <div class="card-tools">
                            <a href="{{ route('admin.transaksi.booking.index') }}" class="btn btn-sm btn-outline-primary">Lihat semua</a>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID Booking</th>
                                    <th>Anggota</th>
                                    <th>Jumlah Buku</th>
                                    <th>Sisa Waktu Ambil</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($bookingTerbaru as $bk)
                                    <tr>
                                        <td><b>{{ $bk->id_booking }}</b></td>
                                        <td>{{ $bk->anggota->nama ?? '-' }}</td>
                                        <td>{{ $bk->booking_detail_count }} buku</td>
                                        <td><span class="badge badge-info">{{ \Carbon\Carbon::parse($bk->batas_ambil)->diffForHumans() }}</span></td>
                                        <td class="text-right">
                                            <a href="{{ route('admin.transaksi.booking.show', $bk->id) }}" class="btn btn-xs btn-primary">Proses</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada booking</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Ringkasan denda & aksi cepat --}}
            <div class="col-lg-4 mb-4">
                <div class="stat-card bg-grad-5 mb-4">
                    <div class="stat-value">Rp {{ number_format($statistik['total_denda'], 0, ',', '.') }}</div>
                    <div class="stat-label">Total Denda Tercatat</div>
                    <div class="stat-sub">Dari buku yang sudah dikembalikan</div>
                    <i class="fas fa-coins stat-icon"></i>
                </div>
                <div class="card">
                    <div class="card-header border-0">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-bolt mr-2 text-warning"></i>Aksi Cepat</h3>
                    </div>
                    <div class="card-body pt-0">
                        <a href="{{ route('admin.master.buku.create') }}" class="btn btn-primary btn-block text-left"><i class="fas fa-plus mr-2"></i>Tambah Buku</a>
                        <a href="{{ route('admin.transaksi.peminjaman.index') }}" class="btn btn-outline-primary btn-block text-left"><i class="fas fa-undo mr-2"></i>Proses Pengembalian</a>
                        <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-primary btn-block text-left"><i class="fas fa-file-alt mr-2"></i>Laporan Sirkulasi</a>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- /.container-fluid -->
@endsection

@push('scripts')
    <script>
        $(function() {
            Chart.defaults.global.defaultFontFamily = "'Poppins', 'Source Sans Pro', sans-serif";

            var gridWarna = 'rgba(17, 24, 39, .06)';
            var teksWarna = '#6b7280';
            var tooltipGaya = {
                backgroundColor: 'rgba(30, 27, 75, .92)', titleFontStyle: '600', bodySpacing: 6,
                xPadding: 12, yPadding: 10, cornerRadius: 8, displayColors: true
            };

            // Lebar kelompok batang menyesuaikan jumlah bulan, agar pasangan batang tetap berdekatan
            var jumlahBulan = @json(count($grafik['label']));
            var lebarKelompok = Math.min(0.7, Math.max(0.22, jumlahBulan * 0.065));

            new Chart(document.getElementById('chartSirkulasi'), {
                type: 'bar',
                data: {
                    labels: @json($grafik['label']),
                    datasets: [{
                        label: 'Dipinjam',
                        data: @json($grafik['pinjam']),
                        backgroundColor: 'rgba(99, 102, 241, .85)',
                        hoverBackgroundColor: 'rgba(79, 70, 229, 1)',
                        maxBarThickness: 26,
                        barPercentage: 0.9,
                        categoryPercentage: lebarKelompok
                    }, {
                        label: 'Dikembalikan',
                        data: @json($grafik['kembali']),
                        backgroundColor: 'rgba(6, 182, 212, .8)',
                        hoverBackgroundColor: 'rgba(8, 145, 178, 1)',
                        maxBarThickness: 26,
                        barPercentage: 0.9,
                        categoryPercentage: lebarKelompok
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: { display: false },
                    tooltips: Object.assign({ mode: 'index', intersect: false }, tooltipGaya),
                    hover: { mode: 'index', intersect: false },
                    scales: {
                        yAxes: [{
                            ticks: { beginAtZero: true, precision: 0, suggestedMax: 5, maxTicksLimit: 6, fontColor: teksWarna, padding: 8 },
                            gridLines: { color: gridWarna, drawBorder: false, zeroLineColor: gridWarna }
                        }],
                        xAxes: [{
                            ticks: { fontColor: teksWarna, autoSkip: true, maxRotation: 0 },
                            gridLines: { display: false, drawBorder: false }
                        }]
                    }
                }
            });

            @if ($kategoriAdaData)
                new Chart(document.getElementById('chartKategori'), {
                    type: 'doughnut',
                    data: {
                        labels: @json($kategoriChart->pluck('nama_kategori')),
                        datasets: [{
                            data: @json($kategoriChart->pluck('nilai')),
                            backgroundColor: @json($warnaKategori),
                            borderColor: '#ffffff',
                            borderWidth: 3,
                            hoverBorderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutoutPercentage: 68,
                        legend: { display: false },
                        tooltips: tooltipGaya
                    }
                });
            @endif
        });
    </script>
@endpush
