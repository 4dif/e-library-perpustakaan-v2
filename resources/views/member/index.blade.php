@extends('member.layout.main')

@section('title', 'Katalog Buku')

{{-- FITUR TAMBAHAN: hero, pencarian & filter katalog --}}
@section('hero')
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 fade-up">
                    <h2>Temukan buku favoritmu,<br>booking dari mana saja.</h2>
                    <p class="mb-3" style="opacity:.9">Cari koleksi Perpustakaan Universitas Nusa Mandiri, masukkan ke keranjang,
                        lalu ambil bukunya di perpustakaan dalam 1x24 jam.</p>
                    <div>
                        <span class="hero-stat"><b>{{ number_format($statKatalog['judul'], 0, ',', '.') }}</b>Judul Buku</span>
                        <span class="hero-stat"><b>{{ number_format($statKatalog['tersedia'], 0, ',', '.') }}</b>Eksemplar Tersedia</span>
                        <span class="hero-stat"><b>{{ $statKatalog['kategori'] }}</b>Kategori</span>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block text-center" style="font-size: 8rem; opacity: .25">
                    <i class="fas fa-book-open"></i>
                </div>
            </div>

            <form action="{{ route('member.katalog') }}" method="GET" class="hero-search mt-4 fade-up">
                <div class="form-row">
                    <div class="col-md-5 mb-2 mb-md-0">
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text bg-white border-0"><i class="fas fa-search text-muted"></i></span></div>
                            <input type="text" name="q" class="form-control" value="{{ request('q') }}"
                                placeholder="Cari judul, pengarang, penerbit atau ISBN...">
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-2 mb-md-0">
                        <select name="kategori" class="custom-select">
                            <option value="">Semua Kategori</option>
                            @foreach ($kategoriList as $kat)
                                <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 col-6 mb-2 mb-md-0">
                        <select name="urut" class="custom-select">
                            <option value="">Terbaru</option>
                            <option value="populer" {{ request('urut') == 'populer' ? 'selected' : '' }}>Terpopuler</option>
                            <option value="judul" {{ request('urut') == 'judul' ? 'selected' : '' }}>Judul A-Z</option>
                            <option value="tahun" {{ request('urut') == 'tahun' ? 'selected' : '' }}>Tahun Terbit</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-search mr-1"></i> Cari</button>
                    </div>
                </div>
                <div class="custom-control custom-switch mt-2 ml-2">
                    <input type="checkbox" class="custom-control-input" id="tersedia" name="tersedia" value="1" {{ request('tersedia') == '1' ? 'checked' : '' }}>
                    <label class="custom-control-label text-muted" for="tersedia">Hanya tampilkan buku yang tersedia</label>
                </div>
            </form>

            <div class="mt-3">
                <a href="{{ route('member.katalog') }}" class="chip {{ !request()->filled('kategori') && request()->routeIs('member.katalog') ? 'active' : '' }}">Semua</a>
                @foreach ($kategoriList as $kat)
                    <a href="{{ route('member.katalog', array_merge(request()->except('page'), ['kategori' => $kat->id])) }}"
                        class="chip {{ request('kategori') == $kat->id ? 'active' : '' }}">{{ $kat->nama_kategori }}
                        <small>({{ $kat->buku_count }})</small></a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
@section('content')

    <main role="main" class="container pt-4">
        {{-- FITUR TAMBAHAN: buku terpopuler (hanya di halaman katalog utama) --}}
        @if (request()->routeIs('member.index') && $bukuPopuler->count())
            <h4 class="section-title mb-3"><i class="fas fa-fire text-warning"></i>Paling Populer</h4>
            <div class="row mb-4">
                @foreach ($bukuPopuler as $pop)
                    <div class="col-lg-3 col-md-6 mb-3">
                        <div class="populer-card" onclick="detailBuku('{{ $pop->id }}');">
                            <img src="{{ asset('storage/' . $pop->image) }}" alt="cover">
                            <div style="min-width:0">
                                <div class="font-weight-bold text-truncate">{{ $pop->judul_buku }}</div>
                                <small class="text-muted d-block text-truncate">{{ $pop->pengarang }}</small>
                                <span class="badge badge-light mt-1">{{ $pop->total_pinjam }}x dipinjam</span>
                                @if ($pop->stok > 0)
                                    <span class="badge badge-success mt-1">Tersedia</span>
                                @else
                                    <span class="badge badge-danger mt-1">Habis</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- FITUR TAMBAHAN: informasi hasil pencarian --}}
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
            <h4 class="section-title mb-2">
                @if (request()->routeIs('member.katalog') && (request()->filled('q') || request()->filled('kategori') || request('tersedia')))
                    Hasil Pencarian
                @else
                    Semua Koleksi
                @endif
            </h4>
            <span class="text-muted mb-2">
                Menampilkan {{ $buku->firstItem() ?? 0 }}–{{ $buku->lastItem() ?? 0 }} dari {{ $buku->total() }} buku
                @if (request()->filled('q'))
                    untuk "<b>{{ request('q') }}</b>"
                @endif
            </span>
        </div>

        @if ($buku->total() == 0)
            <div class="empty-state card">
                <i class="fas fa-search d-block"></i>
                <h5>Buku tidak ditemukan</h5>
                <p>Coba kata kunci lain atau hapus filter.</p>
                <div><a href="{{ route('member.index') }}" class="btn btn-primary">Lihat semua buku</a></div>
            </div>
        @endif

        <div class="row">
            @foreach ($buku as $index => $item)
                <div class="col-lg-3 col-md-4 col-sm-6 d-flex align-items-stretch">
                    <div class="card book-card fade-up" style="width: 100%;">
                        @if ($item->stok > 0)
                            <div class="ribbon-wrapper ribbon-lg">
                                <div class="ribbon bg-success">
                                    Stok: {{ $item->stok }}
                                </div>
                            </div>
                        @else
                            <div class="ribbon-wrapper ribbon-lg">
                                <div class="ribbon bg-danger">
                                    Tidak Tersedia
                                </div>
                            </div>
                        @endif

                        <div class="card-header d-flex justify-content-center" style="background-color: lightgrey">
                            <img src="{{ asset('storage/' . $item->image) }}" class="card-img-top" alt="..."
                                style="max-width: 120px;">
                        </div>
                        <div class="card-body text-center pb-1">
                            <p class="card-text text-bold">{{ $item->judul_buku }}</p>
                            <h6 class="text-center">
                                <span class="badge badge-pill badge-info">{{ $item->kategori->nama_kategori ?? '-' }}</span>
                            </h6>
                            <p class="card-text text-center text-primary mb-0" style="">
                                {{ $item->pengarang }}
                            </p>
                            <p class="card-text text-center text-danger mb-0">{{ $item->penerbit }}</p>
                            <p class="card-text text-center text-success mb-0">{{ $item->tahun_terbit }}</p>
                        </div>
                        <div class="card-footer">
                            <button class="btn btn-sm btn-primary" onclick="detailBuku('{{ $item->id }}');">Detail</button>
                            @if ($item->stok > 0)
                                <form action="{{ route('member.tambahKeranjang') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $item->id }}">
                                    <button type="submit" class="btn btn-sm btn-success">Tambah ke keranjang</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        {{-- PERBAIKAN: Laravel 11 memakai Tailwind untuk pagination default, template ini Bootstrap 4 --}}
        {{ $buku->links('pagination::bootstrap-4') }}
    </main>

    <!-- Modal Detail Buku -->
    <div class="modal fade" id="detailBukuModal" tabindex="-1" role="dialog" aria-labelledby="detailBukuModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Detail Buku</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-3 d-flex justify-content-center align-items-center"
                            style="border-right: 1px solid black">
                            <img src="" class="card-img-top" alt="Cover Buku" style="max-width: 120px;" id="gambar">
                        </div>

                        <div class="col-lg-9 pl-2">
                            <dl>
                                <dt>Judul Buku</dt>
                                <dd id="judul_buku"></dd>
                                <dt>Kategori</dt>
                                <dd id="kategori"></dd>
                                <dt>Pengarang</dt>
                                <dd id="pengarang"></dd>
                                <dt>Penerbit</dt>
                                <dd id="penerbit"></dd>
                                <dt>Tahun Terbit</dt>
                                <dd id="tahun_terbit"></dd>
                                <dt>ISBN</dt>
                                <dd id="isbn"></dd>
                                <dt>Stok</dt>
                                <dd id="stok"></dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    {{-- PERBAIKAN: di modul tombol ini berupa link GET ke /member/tambah-ke-keranjang/{id},
                         padahal rutenya POST tanpa parameter. Diganti menjadi form POST. --}}
                    <form action="{{ route('member.tambahKeranjang') }}" method="POST" class="d-inline"
                        id="tambahKeranjang">
                        @csrf
                        <input type="hidden" name="id" value="" id="id_buku_keranjang">
                        <button type="submit" class="btn btn-success">Tambah ke keranjang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Login -->
    <div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form action="{{ route('loginMember') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Login Member</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="login_email">Email</label>
                            <input type="email" class="form-control" name="email" id="login_email" required>
                        </div>
                        <div class="form-group">
                            <label for="login_password">Password</label>
                            <input type="password" class="form-control" name="password" id="login_password" required>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <p>Belum punya akun? <span class="text-primary" style="cursor: pointer;"
                                onclick="daftarModal();">Daftar di
                                sini</span></p>
                        <button type="submit" class="btn btn-primary">Login</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Daftar Member-->
    <div class="modal fade" id="daftarMemberModal" tabindex="-1" role="dialog" aria-labelledby="daftarMemberModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <form id="daftarMemberForm">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Daftar Member</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label for="nama">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" id="nama"
                                        placeholder="Nama lengkap">
                                    <span class="invalid-feedback" role="alert"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <label for="alamat">Alamat</label>
                                    <input type="text" name="alamat" class="form-control" id="alamat"
                                        placeholder="Alamat">
                                    <span class="invalid-feedback" role="alert"></span>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" class="form-control" id="email"
                                        placeholder="Email">
                                    <span class="invalid-feedback" role="alert"></span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input type="password" name="password" class="form-control" id="password"
                                        placeholder="Password">
                                    <span class="invalid-feedback" role="alert"></span>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12">
                                <div class="form-group">
                                    <label for="konfirmasi_password">Konfirmasi Password</label>
                                    <input type="password" name="konfirmasi_password" class="form-control"
                                        id="konfirmasi_password" placeholder="Konfirmasi Password">
                                    <span class="invalid-feedback" role="alert"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer justify-content-between">
                        <p>Sudah punya akun? <span class="text-primary" style="cursor: pointer;"
                                onclick="loginModal();">Login di
                                sini</span></p>
                        <button type="submit" class="btn btn-primary">Daftar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function detailBuku(id) {
            $.ajax({
                url: '{{ url('/') }}/detail-buku/' + id,
                dataType: 'json',
                type: 'GET',
                error: function() {
                    toastr.error('Server error occurred', 'Error', {
                        CloseButton: true,
                        ProgressBar: true
                    });
                },
                success: function(data) {
                    $('#gambar').attr('src', APP_URL + '/storage/' + data.image);
                    $('#judul_buku').html(data.judul_buku)
                    $('#kategori').html(data.kategori ? data.kategori.nama_kategori : '-')
                    $('#pengarang').html(data.pengarang)
                    $('#penerbit').html(data.penerbit)
                    $('#tahun_terbit').html(data.tahun_terbit)
                    $('#isbn').html(data.isbn)
                    $('#stok').html(data.stok)

                    $('#id_buku_keranjang').val(data.id)
                    if (data.stok > 0) {
                        $('#tambahKeranjang').removeClass('d-none')
                    } else {
                        $('#tambahKeranjang').addClass('d-none')
                    }
                },
            });
            $('#detailBukuModal').modal('show');
        }

        function daftarModal() {
            $('#daftarMemberModal').modal('show');
            $('#loginModal').modal('hide');
        }

        function loginModal() {
            $('#daftarMemberModal').modal('hide');
            $('#loginModal').modal('show');
        }

        $('#daftarMemberForm').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: "{{ route('registerMember') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.success);
                        $('#daftarMemberModal').modal('hide');
                        $('#daftarMemberForm')[0].reset();
                        $('.form-control').removeClass('is-invalid');
                        $('.invalid-feedback').empty();
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        var errors = xhr.responseJSON.errors;
                        $('.form-control').removeClass('is-invalid');
                        $('.invalid-feedback').empty();

                        $.each(errors, function(key, value) {
                            $('#' + key).addClass('is-invalid');
                            $('#' + key).next('.invalid-feedback').html(value[0]);
                        });
                    } else {
                        toastr.error('Terjadi kesalahan, silakan coba lagi.');
                    }
                }
            });
        });
    </script>
@endpush
