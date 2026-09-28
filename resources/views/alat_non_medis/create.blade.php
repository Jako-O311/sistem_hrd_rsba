<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Alat Non-Medis</title>
    @include('layouts.style_head')
</head>
<body>
    <div class="wrapper">
        {{-- @include('layouts.bar_navigasi_iprs') --}}
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Tambah Alat Non-Medis</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-header">
                            {{-- kembali ke index alat non-medis --}}
                            <a href="{{ route('alat_non_medis.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('alat_non_medis.store') }}" method="POST" enctype="multipart/form-data">
                                @if(session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
                                    </div>
                                @endif
                                @if(session('error'))
                                    <div class="alert alert-danger">
                                        {{ session('error') }}
                                    </div>
                                @endif
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                @csrf
                                <div class="form-group">
                                    <label for="nama">Nama Alat</label>
                                    <input type="text" name="nama" id="nama" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="no_alat">Nomor Alat</label>
                                    <input type="text" name="no_alat" id="no_alat" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="merk">Merk</label>
                                    <input type="text" name="merk" id="merk" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label for="tgl_pengadaan">Tgl. Pengadaan</label>
                                    <input type="date" name="tgl_pengadaan" id="tgl_pengadaan" class="form-control" style="width: 200px" required>
                                </div>
                                <div class="form-group">
                                    <label for="kondisi">Kondisi</label>
                                    <textarea class="form-control" id="kondisi" name="kondisi" rows="3" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="id_ruang">Ruang</label>
                                    <select class="form-control" id="id_ruang" name="id_ruang" style="width: 250px" required>
                                        @foreach ($list_ruang as $index => $ruang)
                                            <option value="{{ $index + 1 }}">{{ $ruang->nama_ruang }}</option>
                                        @endforeach
                                        {{-- <option value="1">Pendaftaran</option>
                                        <option value="2">Farmasi</option>
                                        <option value="3">IGD</option>
                                        <option value="4">IKO</option>
                                        <option value="5">Kantor</option> --}}
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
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
