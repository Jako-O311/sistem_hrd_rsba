<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit data alat {{ $alat_non_medis->nama }}</title>
    @include('layouts.style_head')
</head>
<body>
    <div class="wrapper">
        {{-- @include('layouts.bar_navigasi_iprs') --}}
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Edit data alat {{ $alat_non_medis->nama}}</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('alat_non_medis.update', $alat_non_medis->id) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label for="nama">Nama Alat Non-Medis</label>
                                    <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $alat_non_medis->nama) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="merk">Merk</label>
                                    <input type="text" name="merk" id="merk" class="form-control" value="{{ old('merk', $alat_non_medis->merk) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="tgl_pengadaan">Tgl. Pengadaan</label>
                                    <input type="date" name="tgl_pengadaan" id="tgl_pengadaan" class="form-control" value="{{ old('tgl_pengadaan', $alat_non_medis->tgl_pengadaan) }}" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                {{-- kembali ke index alat non-medis --}}
                                <a href="{{ route('alat_non_medis.index') }}" class="btn btn-secondary">Batal</a>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    @include('layouts.style_body')
</body>
</html>
