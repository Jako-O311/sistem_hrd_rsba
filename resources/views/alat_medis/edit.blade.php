<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit data alat {{ $alat_medis->nama }}</title>
    @include('layouts.style_head')
</head>
<body>
    <div class="wrapper">
        {{-- @include('layouts.bar_navigasi_iprs') --}}
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Edit data alat {{ $alat_medis->nama}}</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-header">
                            {{-- kembali ke index alat medis --}}
                            <a href="{{ route('alat_medis.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('alat_medis.update', $alat_medis->id) }}" method="POST" enctype="multipart/form-data">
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
                                @method('PUT')
                                <div class="form-group">
                                    <label for="nama">Nama Alat</label>
                                    <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $alat_medis->nama) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="no_alat">Nomor Alat</label>
                                    <input type="text" name="no_alat" id="no_alat" class="form-control" value="{{ old('no_alat', $alat_medis->no_alat) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="merk">Merk</label>
                                    <input type="text" name="merk" id="merk" class="form-control" value="{{ old('merk', $alat_medis->merk) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="tgl_pengadaan">Tgl. Pengadaan</label>
                                    <input type="date" name="tgl_pengadaan" id="tgl_pengadaan" class="form-control" style="width: 200px" value="{{ Carbon\Carbon::now()->format('Y-m-d') }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="kalibrasi">Kalibrasi</label>
                                    <input type="date" name="kalibrasi" id="kalibrasi" class="form-control" style="width: 200px" value="{{ old('kalibrasi', $alat_medis->kalibrasi) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="kondisi">Kondisi</label>
                                    <textarea class="form-control" id="kondisi" name="kondisi" rows="3" required>{{ old('kondisi', $alat_medis->kondisi) }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="id_ruang">Ruang</label>
                                    <select class="form-control" id="id_ruang" name="id_ruang" style="width: 250px" required>
                                        @foreach ($list_ruang as $index => $ruang)
                                            <option value="{{ $index + 1 }}" {{ old('id_ruang', $alat_medis->id_ruang) == ($index + 1) ? "selected='selected'":"" }}>{{ $ruang->nama_ruang }}</option>
                                        @endforeach
                                        {{-- <option value="1" {{ old('id_ruang', $alat_medis->id_ruang) == 1 ? "selected='selected'":""}}>Pendaftaran</option>
                                        <option value="2" {{ old('id_ruang', $alat_medis->id_ruang) == 2 ? "selected='selected'":""}}>Farmasi</option>
                                        <option value="3" {{ old('id_ruang', $alat_medis->id_ruang) == 3 ? "selected='selected'":""}}>IGD</option>
                                        <option value="4" {{ old('id_ruang', $alat_medis->id_ruang) == 4 ? "selected='selected'":""}}>IKO</option>
                                        <option value="5" {{ old('id_ruang', $alat_medis->id_ruang) == 5 ? "selected='selected'":""}}>Kantor</option>
                                        <option value="6" {{ old('id_ruang', $alat_medis->id_ruang) == 6 ? "selected='selected'":""}}>Kelas 1 & VIP</option>
                                        <option value="7" {{ old('id_ruang', $alat_medis->id_ruang) == 7 ? "selected='selected'":""}}>Kelas 2 & 3</option>
                                        <option value="8" {{ old('id_ruang', $alat_medis->id_ruang) == 8 ? "selected='selected'":""}}>Nakes Lain</option>
                                        <option value="9" {{ old('id_ruang', $alat_medis->id_ruang) == 9 ? "selected='selected'":""}}>Kasir</option>
                                        <option value="10" {{ old('id_ruang', $alat_medis->id_ruang) == 10 ? "selected='selected'":""}}>Laboratorium</option>
                                        <option value="11" {{ old('id_ruang', $alat_medis->id_ruang) == 11 ? "selected='selected'":""}}>Poli</option>
                                        <option value="12" {{ old('id_ruang', $alat_medis->id_ruang) == 12 ? "selected='selected'":""}}>ICU</option>
                                        <option value="13" {{ old('id_ruang', $alat_medis->id_ruang) == 13 ? "selected='selected'":""}}>VK</option>
                                        <option value="14" {{ old('id_ruang', $alat_medis->id_ruang) == 14 ? "selected='selected'":""}}>SDM</option> --}}
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                {{-- kembali ke index alat medis --}}
                                <a href="{{ route('alat_medis.index') }}" class="btn btn-secondary">Batal</a>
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
