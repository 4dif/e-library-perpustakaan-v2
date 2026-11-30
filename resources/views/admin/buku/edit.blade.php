@extends('admin.layout.main')

@section('title', 'Master Buku')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Edit Data Buku</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form action="{{ route('admin.master.buku.update', $buku->id) }}" method="POST" id="bukuForm"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-4 col-md-6">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="judul_buku">Judul Buku</label>
                                                <textarea class="form-control" rows="1" placeholder="Isikan judul buku." style="resize: none" id="judul_buku"
                                                    name="judul_buku" maxlength="128" required>{{ old('judul_buku', $buku->judul_buku) }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="id_kategori">Kategori Buku</label>
                                                {{-- PERBAIKAN: option "-- Pilih Kategori --" diberi value kosong agar teksnya tidak ikut tersimpan --}}
                                                <select class="form-control select2 @error('id_kategori') is-invalid @enderror" style="width: 100%;"
                                                    name="id_kategori" id="id_kategori" required>
                                                    <option value="">-- Pilih Kategori --</option>
                                                    @foreach ($kategori as $item)
                                                        <option value="{{ $item->id }}" {{ old('id_kategori', $buku->id_kategori) == $item->id ? 'selected' : '' }}>
                                                            {{ $item->nama_kategori }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('id_kategori')
                                                    <span class="error invalid-feedback d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="pengarang">Pengarang</label>
                                                <input type="text" class="form-control" id="pengarang" name="pengarang"
                                                    placeholder="Isikan nama pengarang" value="{{ old('pengarang', $buku->pengarang) }}" maxlength="64" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="penerbit">Penerbit</label>
                                                <input type="text" class="form-control" id="penerbit" name="penerbit"
                                                    placeholder="Isikan nama penerbit" value="{{ old('penerbit', $buku->penerbit) }}" maxlength="64" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label for="isbn">ISBN</label>
                                                <input type="text" class="form-control" id="isbn" name="isbn"
                                                    placeholder="Isikan ISBN" value="{{ old('isbn', $buku->isbn) }}"
                                                    onkeypress="return /[0-9, -]/i.test(event.key)" maxlength="64" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-4 col-md-6">
                                            <div class="form-group">
                                                <label for="tahun_terbit">Tahun Terbit</label>
                                                <input type="text" class="form-control @error('tahun_terbit') is-invalid @enderror" id="tahun_terbit" name="tahun_terbit"
                                                    placeholder="Isikan tahun terbit" value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                                                    onkeypress="return /[0-9]/i.test(event.key)" maxlength="4" required>
                                                @error('tahun_terbit')
                                                    <span class="error invalid-feedback">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-lg-8 col-md-6">
                                            <div class="form-group">
                                                <label for="stok">Stok</label>
                                                <input type="text" class="form-control" id="stok" name="stok"
                                                    placeholder="Jumlah stok buku" value="{{ old('stok', $buku->stok) }}"
                                                    onkeypress="return /[0-9]/i.test(event.key)" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6 col-md-6">
                                            <div class="form-group">
                                                <label for="dipinjam">Dipinjam</label>
                                                <input type="text" class="form-control" id="dipinjam" name="dipinjam"
                                                    placeholder="Buku dipinjam" value="{{ old('dipinjam', $buku->dipinjam) }}"
                                                    onkeypress="return /[0-9]/i.test(event.key)" required>
                                            </div>
                                        </div>

                                        <div class="col-lg-6 col-md-6">
                                            <div class="form-group">
                                                <label for="dibooking">Dibooking</label>
                                                <input type="text" class="form-control" id="dibooking" name="dibooking"
                                                    placeholder="Buku dibooking" value="{{ old('dibooking', $buku->dibooking) }}"
                                                    onkeypress="return /[0-9]/i.test(event.key)" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <div>
                                                    <label for="image">Gambar</label>
                                                    <div class="custom-file">
                                                        <input type="hidden" name="oldImage" value="{{ $buku->image }}" id="oldImage">
                                                        <input type="file" class="custom-file-input @error('image') is-invalid @enderror" id="image" name="image"
                                                            accept="image/x-png,image/jpg,image/jpeg" onchange="previewImage()">
                                                        <label class="custom-file-label" for="image">Pilih file...</label>
                                                    </div>
                                                    @error('image')
                                                        <span class="error invalid-feedback d-block">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <div>
                                                    <img class="img-preview img-fluid mb-3 col-sm-5 d-block" src="{{ asset('storage/' . $buku->image) }}"
                                                        style="width: 100%;">
                                                    <a href="#" class="btn btn-info ml-2 d-none" id="reset"
                                                        onclick="resetImage()">Reset Image</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-body -->

                        <div class="card-footer">
                            <a href="{{ route('admin.master.buku.index') }}" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div><!-- /.container-fluid -->
@endsection

@push('scripts')
    <script>
        function previewImage() {
            const image = $('#image');
            const imgPreview = $('.img-preview');
            const file = image[0].files[0];
            const reader = new FileReader();

            reader.onload = function(event) {
                imgPreview.attr('src', event.target.result);
            }

            if (file) {
                reader.readAsDataURL(file);
                $('.custom-file-label').html(file.name);
                $('#reset').removeClass('d-none');
            }
        }

        function resetImage() {
            const imgPreview = $('.img-preview');
            const oldImage = $('#oldImage').val();
            imgPreview.attr('src', APP_URL + '/storage/' + oldImage);
            // PERBAIKAN: file yang dipilih ikut dikosongkan, bukan hanya preview-nya
            $('#image').val('');
            $('.custom-file-label').html('Pilih file...');
            $('#reset').addClass('d-none');
        }
    </script>
@endpush
