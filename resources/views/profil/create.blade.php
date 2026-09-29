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
    <div class="wrapper">
        {{-- @include('layouts.bar_navigasi_sdm') --}}
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Tambah Profil Pegawai</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-header">
                            {{-- kembali ke index profil --}}
                            <a href="{{ route('profil.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                        {{-- form tambah data profil --}}
                        <form action="{{ route('profil.store') }}" method="POST" enctype="multipart/form-data">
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
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="nama_lengkap">Nama Lengkap</label>
                                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="nrp">NRP</label>
                                            <input type="text" class="form-control" id="nrp" name="nrp" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="tgl_kontrak_awal">Tgl. Kontrak Awal</label>
                                            <input type="date" class="form-control" id="tgl_kontrak_awal" name="tgl_kontrak_awal" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="tgl_kontrak_akhir">Tgl. Kontrak Akhir</label>
                                            <input type="date" class="form-control" id="tgl_kontrak_akhir" name="tgl_kontrak_akhir" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="status_aktif">Status Aktif</label>
                                            <select class="form-control" id="status_aktif" name="status_aktif" required>
                                                <option value="1">Aktif</option>
                                                <option value="0">Tidak Aktif</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="id_otoritas">Otoritas</label>
                                            <select class="form-control" id="id_otoritas" name="id_otoritas" required>
                                                @if (Auth::guard('pegawai')->user()->id_otoritas == 1)
                                                    <option value="1">Admin</option>
                                                @endif
                                                {{-- optimasi kode --}}
                                                @foreach ($list_otoritas as $index => $o)
                                                    @if ($o->id !== 1)
                                                        <option value="{{ $index + 1 }}">{{ $o->nama_otoritas }}</option>
                                                    @endif
                                                @endforeach
                                                {{-- @if (count($list_otoritas) > 1)
                                                    @for ($i = 1; $i < count($list_otoritas); $i++)
                                                        <option value="{{ $ }}"></option>
                                                    @endfor
                                                @endif --}}
                                                {{-- <option value="2">SDM</option>
                                                <option value="3">IPRS</option> --}}
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="jenis_kelamin">Jenis Kelamin</label>
                                            <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                                                <option value="L">Laki-laki</option>
                                                <option value="P">Perempuan</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="nomor_hp">No. HP</label>
                                            <input type="text" class="form-control" id="nomor_hp" name="nomor_hp" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="email">E-Mail</label>
                                            <input type="email" class="form-control" id="email" name="email" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="alamat">Alamat</label>
                                            <textarea class="form-control" id="alamat" name="alamat" rows="3" cols="45" required></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="foto">Foto</label>
                                            <input type="file" class="form-control" id="foto" name="foto"></input>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="username">Username</label>
                                            <input type="text" class="form-control" id="username" name="username" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="password">Password</label>
                                            <input type="password" class="form-control" id="password" name="password" required>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="cu">CU</label>
                                            <input type="file" class="form-control" id="cu" name="cu">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="kontrak_kerja">Kontrak Kerja</label>
                                            <input type="file" class="form-control" id="kontrak_kerja" name="kontrak_kerja">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="sertifikat">Sertifikat</label>
                                            <input type="file" class="form-control" id="sertifikat" name="sertifikat">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="surat_keputusan">Surat Keputusan</label>
                                            <input type="file" class="form-control" id="surat_keputusan" name="surat_keputusan">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="sip">SIP</label>
                                            <input type="file" class="form-control" id="sip" name="sip">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="str">STR</label>
                                            <input type="file" class="form-control" id="str" name="str">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="dokumen_lain">Dokumen Lain</label>
                                            <input type="file" class="form-control" id="dokumen_lain" name="dokumen_lain">
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                {{-- kembali ke index profil --}}
                                <a href="{{ route('profil.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

        </div>
    </div>
    @include('layouts.style_body')
</body>
</html>
