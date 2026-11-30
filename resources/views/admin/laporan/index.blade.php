@extends('admin.layout.main')

@section('title', 'Laporan Sirkulasi')
@section('content')
    <div class="container-fluid">
        {{-- Filter --}}
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.laporan.index') }}" class="row align-items-end">
                    <div class="col-md-3 col-6">
                        <label class="small text-muted mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control" value="{{ $mulai->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-3 col-6">
                        <label class="small text-muted mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control" value="{{ $akhir->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-6 mt-3 mt-md-0">
                        <button class="btn btn-primary"><i class="fas fa-filter mr-1"></i> Tampilkan</button>
                        <a href="{{ route('admin.laporan.pdf', ['start_date' => $mulai->format('Y-m-d'), 'end_date' => $akhir->format('Y-m-d')]) }}"
                            target="_blank" class="btn btn-danger"><i class="far fa-file-pdf mr-1"></i> Cetak PDF</a>
                        <div class="btn-group">
                            <a href="{{ route('admin.laporan.index', ['start_date' => now()->startOfMonth()->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')]) }}" class="btn btn-outline-secondary">Bulan ini</a>
                            <a href="{{ route('admin.laporan.index', ['start_date' => now()->startOfYear()->format('Y-m-d'), 'end_date' => now()->format('Y-m-d')]) }}" class="btn btn-outline-secondary">Tahun ini</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="row">
            @php
                $kartu = [
                    ['bg-grad-1', 'fas fa-exchange-alt', $ringkasan['transaksi'], 'Transaksi Pinjam', $ringkasan['buku_dipinjam'] . ' buku dipinjam'],
                    ['bg-grad-3', 'fas fa-undo', $ringkasan['dikembalikan'], 'Sudah Kembali', $ringkasan['masih_pinjam'] . ' masih dipinjam'],
                    ['bg-grad-5', 'fas fa-exclamation-triangle', $ringkasan['terlambat'], 'Terlambat', 'Termasuk yang belum kembali'],
                    ['bg-grad-4', 'fas fa-coins', 'Rp ' . number_format($ringkasan['denda_masuk'], 0, ',', '.'), 'Denda Masuk', 'Berjalan: Rp ' . number_format($ringkasan['denda_berjalan'], 0, ',', '.')],
                ];
            @endphp
            @foreach ($kartu as $k)
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="stat-card {{ $k[0] }}">
                        <div class="stat-value">{{ $k[2] }}</div>
                        <div class="stat-label">{{ $k[3] }}</div>
                        <div class="stat-sub">{{ $k[4] }}</div>
                        <i class="{{ $k[1] }} stat-icon"></i>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="card-header border-0">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-book mr-2 text-primary"></i>5 Buku Paling Sering Dipinjam</h3>
                    </div>
                    <div class="card-body">
                        @forelse ($topBuku as $judul => $jml)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between"><span>{{ $judul }}</span><b>{{ $jml }}x</b></div>
                                <div class="progress progress-sm" style="border-radius:6px">
                                    <div class="progress-bar bg-primary" style="width: {{ round($jml / max($topBuku->max(), 1) * 100) }}%"></div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state py-3"><i class="fas fa-book d-block"></i>Tidak ada data</div>
                        @endforelse
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="card-header border-0">
                        <h3 class="card-title font-weight-bold"><i class="fas fa-user-graduate mr-2 text-success"></i>5 Anggota Paling Aktif</h3>
                    </div>
                    <div class="card-body">
                        @forelse ($topAnggota as $nama => $jml)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between"><span>{{ $nama }}</span><b>{{ $jml }} buku</b></div>
                                <div class="progress progress-sm" style="border-radius:6px">
                                    <div class="progress-bar bg-success" style="width: {{ round($jml / max($topAnggota->max(), 1) * 100) }}%"></div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state py-3"><i class="fas fa-users d-block"></i>Tidak ada data</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Detail --}}
        <div class="card">
            <div class="card-header border-0">
                <h3 class="card-title font-weight-bold">Detail Sirkulasi {{ $mulai->format('d-m-Y') }} s/d {{ $akhir->format('d-m-Y') }}</h3>
            </div>
            <div class="card-body">
                <table id="tabel-laporan" class="table table-bordered table-striped" style="font-size: .9rem">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>No. Pinjam</th>
                            <th>Tgl. Pinjam</th>
                            <th>Anggota</th>
                            <th>Judul Buku</th>
                            <th>Batas Kembali</th>
                            <th>Dikembalikan</th>
                            <th>Terlambat</th>
                            <th>Denda</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $r)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $r->no_pinjam }}</td>
                                <td>{{ \Carbon\Carbon::parse($r->tgl_pinjam)->format('d-m-Y') }}</td>
                                <td>{{ $r->anggota }}</td>
                                <td>{{ $r->judul_buku }}</td>
                                <td>{{ \Carbon\Carbon::parse($r->tgl_kembali)->format('d-m-Y') }}</td>
                                <td>{{ $r->tgl_pengembalian ? \Carbon\Carbon::parse($r->tgl_pengembalian)->format('d-m-Y') : '-' }}</td>
                                <td>{{ $r->terlambat }} hari</td>
                                <td>Rp {{ number_format($r->total_denda, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $warna = str_contains($r->keterangan, 'terlambat') ? 'danger' : ($r->status == 'Kembali' ? 'success' : 'info');
                                    @endphp
                                    <span class="badge badge-{{ $warna }}">{{ $r->keterangan }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            $('#tabel-laporan').DataTable({
                responsive: true,
                autoWidth: false,
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data',
                    zeroRecords: 'Data tidak ditemukan',
                    emptyTable: 'Tidak ada transaksi pada periode ini',
                    paginate: { previous: '‹', next: '›' }
                }
            });
        });
    </script>
@endpush
