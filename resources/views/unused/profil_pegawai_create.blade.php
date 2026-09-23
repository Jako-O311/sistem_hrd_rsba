<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @include('layouts.style_head')
    <title>Tambah Profil Pegawai</title>
</head>
<body>
    <div>
        {{-- @include('layouts.bar_navigasi_sdm') --}}
        <h1>Tambah Profil Pegawai</h1>
        <div class="wrapper">
            <form action="{{ route('r_profil_pegawai_store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                </div>
                <div class="form-group">
                    <label for="nrp">NRP</label>
                    <input type="text" class="form-control" id="nrp" name="nrp" required>
                </div>
                <div class="form-group">
                    <label for="tgl_kontrak_awal">Tgl. Kontrak Awal</label>
                    <input type="date" class="form-control" id="tgl_kontrak_awal" name="tgl_kontrak_awal" required>
                </div>
                <div class="form-group">
                    <label for="tgl_kontrak_akhir">Tgl. Kontrak Akhir</label>
                    <input type="date" class="form-control" id="tgl_kontrak_akhir" name="tgl_kontrak_akhir" required>
                </div>
                <div class="form-group">
                    <label for="status_aktif">Status Aktif</label>
                    <select class="form-control" id="status_aktif" name="status_aktif" required>
                        <option value="1">Aktif</option>
                        <option value="0">Tidak Aktif</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="id_otoritas">Otoritas</label>
                    <input type="text" class="form-control" id="id_otoritas" name="id_otoritas" required>
                </div>
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="nomor_hp">No. HP</label>
                    <input type="text" class="form-control" id="nomor_hp" name="nomor_hp" required>
                </div>
                <div class="form-group">
                    <label for="email">E-Mail</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label for="cu">CU</label>
                    <input type="text" class="form-control" id="cu" name="cu">
                </div>
                <div class="form-group">
                    <label for="kontrak_kerja">Kontrak Kerja</label>
                    <input type="text" class="form-control" id="kontrak_kerja" name="kontrak_kerja">
                </div>
                <div class="form-group">
                    <label for="sertifikat">Sertifikat</label>
                    <input type="text" class="form-control" id="sertifikat" name="sertifikat">
                </div>
                <div class="form-group">
                    <label for="surat_keputusan">Surat Keputusan</label>
                    <input type="text" class="form-control" id="surat_keputusan" name="surat_keputusan">
                </div>
                <div class="form-group">
                    <label for="sip">SIP</label>
                    <input type="text" class="form-control" id="sip" name="sip">
                </div>
                <div class="form-group">
                    <label for="str">STR</label>
                    <input type="text" class="form-control" id="str" name="str">
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('r_profil_pegawai') }}" class="btn btn-secondary">Batal</a>
                <br><br>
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
                {{-- <table class="table table-striped table-bordered">
                    <thead class="thead-dark">
                        <tr class="table-primary">
                            <th>Nama Lengkap</th>
                            <th>NRP</th>
                            <th>Tgl. Kontrak Awal</th>
                            <th>Tgl. Kontrak Akhir</th>
                            <th>Status Aktif</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $profil->nama_lengkap }}</td>
                            <td>{{ $profil->nrp }}</td>
                            <td>{{ $profil->tgl_kontrak_awal }}</td>
                            <td>{{ $profil->tgl_kontrak_akhir }}</td>
                            <td>{{ $profil->status_aktif }}</td>
                        </tr>
                    </tbody>
                </table>
                <table class="table table-striped table-bordered">
                    <thead class="thead-dark">
                        <tr>
                            <th>Otoritas</th>
                            <th>Jenis Kelamin</th>
                            <th>No. HP</th>
                            <th>E-Mail</th>
                            <th>Alamat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $profil->id_otoritas }}</td>
                            <td>{{ $profil->jenis_kelamin }}</td>
                            <td>{{ $profil->nomor_hp }}</td>
                            <td>{{ $profil->email }}</td>
                            <td>{{ $profil->alamat }}</td>
                        </tr>
                    </tbody>
                </table>
                <table class="table table-striped table-bordered">
                    <thead class="thead-dark">
                        <tr class="table-primary">
                            <td>CU</td>
                            <td>Kontrak Kerja</td>
                            <td>Sertifikat</td>
                            <td>Surat Keputusan</td>
                            <td>SIP</td>
                            <td>STR</td>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $profil->cu }}</td>
                            <td>{{ $profil->kontrak_kerja }}</td>
                            <td>{{ $profil->sertifikat }}</td>
                            <td>{{ $profil->surat_keputusan }}</td>
                            <td>{{ $profil->sip }}</td>
                            <td>{{ $profil->str }}</td>
                        </tr>
                    </tbody>
                </table> --}}
            </form>
        </div>
    </div>

@include('layouts.style_body')
</body>
</html>
