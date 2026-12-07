<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Kartu Anggota</title>
    <style>
        @page { margin: 0; }
        body { margin: 0; font-family: DejaVu Sans, sans-serif; color: #fff; }
        .kartu { width: 400pt; height: 260pt; background: #4338ca; position: relative; overflow: hidden; }
        .lingkaran1 { position: absolute; width: 260pt; height: 260pt; border-radius: 130pt; background: #6d28d9; right: -90pt; top: -110pt; }
        .lingkaran2 { position: absolute; width: 180pt; height: 180pt; border-radius: 90pt; background: #0891b2; left: -70pt; bottom: -110pt; }
        .isi { position: absolute; left: 62pt; top: 18pt; right: 22pt; }
        .logo { position: absolute; left: 22pt; top: 16pt; width: 34pt; }
        .judul { font-size: 15pt; font-weight: bold; letter-spacing: 1pt; }
        .sub { font-size: 7.5pt; opacity: .85; }
        .foto { position: absolute; left: 22pt; top: 78pt; width: 82pt; height: 104pt; border: 3pt solid #fff; border-radius: 8pt; background: #c7d2fe; }
        .data { position: absolute; left: 122pt; top: 78pt; right: 18pt; font-size: 8.5pt; }
        .data .label { font-size: 6.5pt; opacity: .8; text-transform: uppercase; letter-spacing: .5pt; }
        .data .nilai { font-size: 10pt; font-weight: bold; margin-bottom: 6pt; }
        .nomor { position: absolute; left: 22pt; bottom: 16pt; font-size: 12pt; letter-spacing: 3pt; font-weight: bold; }
        .peran { position: absolute; right: 22pt; bottom: 16pt; background: #fff; color: #4338ca; padding: 3pt 10pt; border-radius: 10pt; font-size: 8pt; font-weight: bold; }
    </style>
</head>

<body>
    <div class="kartu">
        <div class="lingkaran1"></div>
        <div class="lingkaran2"></div>
        <img src="{{ public_path('assets/custom/logo-tni.png') }}" class="logo">
        <div class="isi">
            <div class="judul">E-LIBRARY KOMPLEKS TNI</div>
            <div class="sub">KARTU ANGGOTA PERPUSTAKAAN &middot; KOMPLEKS TNI</div>
        </div>

        @if ($foto)
            <img src="{{ $foto }}" class="foto">
        @else
            <div class="foto"></div>
        @endif

        <div class="data">
            <div class="label">Nama</div>
            <div class="nilai">{{ $user->nama }}</div>
            <div class="label">Email</div>
            <div class="nilai">{{ $user->email }}</div>
            <div class="label">Alamat</div>
            <div class="nilai">{{ \Illuminate\Support\Str::limit($user->alamat, 60) }}</div>
            <div class="label">Anggota Sejak</div>
            <div class="nilai">{{ $user->created_at ? \Carbon\Carbon::parse($user->created_at)->translatedFormat('d F Y') : '-' }}</div>
        </div>

        <div class="nomor">TNI-{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}</div>
        <div class="peran">{{ $user->role_id == 1 ? 'ADMINISTRATOR' : 'MEMBER' }}</div>
    </div>
</body>

</html>
