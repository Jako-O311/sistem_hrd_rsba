<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @include('layouts.style_head')
    <title>Edit Profil {{ $profil->nama_lengkap }}</title>
</head>
<body>
    <div>
        @include('layouts.bar_navigasi_sdm')
        <h1>Edit Profil Pegawai</h1>
        <div class="wrapper">
            <form action="{{ route('r_profil_pegawai_update', $profil->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="{{ $profil->nama_lengkap }}" required>
                </div>
                <div class="form-group">
                    <label for="nrp">NRP</label>
                    <input type="text" class="form-control" id="nrp" name="nrp" value="{{ $profil->nrp }}" required>
                </div>
                <div class="form-group">
                    <label for="tgl_kontrak_awal">Tgl. Kontrak Awal</label>
                    <input type="date" class="form-control" id="tgl_kontrak_awal" name="tgl_kontrak_awal" value="{{ $profil->tgl_kontrak_awal }}" required>
                </div>
                <div class="form-group">
                    <label for="tgl_kontrak_akhir">Tgl. Kontrak Akhir</label>
                    <input type="date" class="form-control" id="tgl_kontrak_akhir" name="tgl_kontrak_akhir" value="{{ $profil->tgl_kontrak_akhir }}" required>
                </div>
                <div class="form-group">
                    <label for="status_aktif">Status Aktif</label>
                    <select class="form-control" id="status_aktif" name="status_aktif" required>
                        <option value="1" {{ $profil->status_aktif == 1 ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ $profil->status_aktif == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="id_otoritas">Otoritas</label>
                    <input type="text" class="form-control" id="id_otoritas" name="id_otoritas" value="{{ $profil->id_otoritas }}" required>
                </div>
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="L" {{ $profil->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ $profil->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="nomor_hp">No. HP</label>
                    <input type="text" class="form-control" id="nomor_hp" name="nomor_hp" value="{{ $profil->nomor_hp }}" required>
                </div>
                <div class="form-group">
                    <label for="email">E-Mail</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ $profil->email }}" required>
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea class="form-control" id="alamat" name="alamat" required>{{ $profil->alamat }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update Profil</button>
            </form>
        </div>
    </div>
@include('layouts.style_body')
</body>
</html>
