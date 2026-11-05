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
    <div class="wrapper">
        {{-- @include('layouts.bar_navigasi_sdm') --}}
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Edit Profil {{ $profil->nama_lengkap }}</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <form action="{{ route('profil.update', $profil->nrp) }}" method="POST" enctype="multipart/form-data">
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
                            {{-- <br><br> --}}
                            @csrf
                            @method('PUT')
                            <div class="card-header">
                                {{-- kembali ke index profil --}}
                                <a href="{{ route('profil.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div style="display: flex;">
                                        <div style="flex: 3;">
                                            <div class="container">
                                                <div class="row">
                                                    <div class="form-group">
                                                        <div class="container-sm">
                                                            <label for="nama_lengkap">Nama Lengkap</label>
                                                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $profil->nama_lengkap) }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="container-sm">
                                                            <label for="nrp">NRP</label>
                                                            <input type="text" class="form-control" id="nrp" name="nrp" value="{{ old('nrp', $profil->nrp) }}" required>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group">
                                                        <div class="container-sm">
                                                            <label for="tgl_kontrak_awal">Tgl. Kontrak Awal</label>
                                                            <input type="date" class="form-control" id="tgl_kontrak_awal" name="tgl_kontrak_awal" value="{{ old('tgl_kontrak_awal', $profil->tgl_kontrak_awal) }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="container-sm">
                                                            <label for="tgl_kontrak_akhir">Tgl. Kontrak Akhir</label>
                                                            <input type="date" class="form-control" id="tgl_kontrak_akhir" name="tgl_kontrak_akhir" value="{{ old('tgl_kontrak_akhir', $profil->tgl_kontrak_akhir) }}" required>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="container-sm">
                                                            <label for="status_aktif">Status Aktif</label>
                                                            <select class="form-control" id="status_aktif" name="status_aktif" value="{{ old('status_aktif', $profil->status_aktif) }}" required>
                                                                <option value="1" {{ old('status_aktif', $profil->status_aktif) == 1 ? "selected='selected'":""}}>Aktif</option>
                                                                <option value="0" {{ old('status_aktif', $profil->status_aktif) == 0 ? "selected='selected'":""}}>Tidak Aktif</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- {{$profil->id_otoritas}} --}}
                                                <div class="row">
                                                    <div class="form-group">
                                                        <div class="container-sm">
                                                            <label for="id_otoritas">Otoritas</label>
                                                            <select class="form-control" id="id_otoritas" name="id_otoritas" required>
                                                                {{-- optimasi kode --}}
                                                                @foreach ($list_otoritas as $index => $o)
                                                                    <option value="{{ $o->id }}" {{ old('id_otoritas', $profil->id_otoritas) == ($o->id) ? "selected='selected'":"" }}>{{ $o->nama_otoritas }}</option>
                                                                @endforeach
                                                                {{-- @if (Auth::guard('pegawai')->user()->id_otoritas == 1) // bugfix untuk edit akun admin
                                                                    <option value="1" {{ old('id_otoritas', $profil->id_otoritas) == 1 ? "selected='selected'":""}}>Admin</option>
                                                                @endif
                                                                @foreach ($list_otoritas as $index => $o)
                                                                    @if ($o->id !== 1)
                                                                        <option value="{{ $index + 1 }}" {{ old('id_otoritas', $profil->id_otoritas) == ($index + 1) ? "selected='selected'":"" }}>{{ $o->nama_otoritas }}</option>
                                                                    @endif
                                                                @endforeach --}}
                                                                {{-- <option value="2" {{ old('id_otoritas', $profil->id_otoritas) == 2 ? "selected='selected'":""}}>SDM</option> //bugfix menampilkan data lama untuk komponen data pilihan
                                                                <option value="3" {{ old('id_otoritas', $profil->id_otoritas) == 3 ? "selected='selected'":""}}>IPRS</option> --}}
                                                            </select>
                                                            {{-- <select class="form-control " name="id_mapel" id="id_mapel">
                                                            <option value="null" disabled>== Pilih Mata Pelajaran ==</option>
                                                            @foreach ($mapel as $key)
                                                                <option value="{{ $key->id_mapel }}" {{ old('id_mapel', $detailmapel->id_mapel) == $key->id_mapel ? 'selected':'' }}>{{$key->nama_mapel}} </option>
                                                            @endforeach
                                                            </select> --}}{{-- <select class="form-control" name="id_otoritas" id="id_otoritas" required>
                                                                <option value="">Pilih</option>
                                                                @foreach ($otoritas as $)

                                                                @endforeach
                                                            </select> --}}
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="container-sm">
                                                            <label for="jenis_kelamin">Jenis Kelamin</label>
                                                            <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                                                                <option value="L" {{ old('jenis_kelamin', $profil->jenis_kelamin) == 'L' ? "selected='selected'":""}}>Laki-laki</option>
                                                                <option value="P" {{ old('jenis_kelamin', $profil->jenis_kelamin) == 'P' ? "selected='selected'":""}}>Perempuan</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group">
                                                        <div class="container-sm">
                                                            <label for="nomor_hp">No. HP</label>
                                                            <input type="text" class="form-control" id="nomor_hp" name="nomor_hp" value="{{ old('nomor_hp', $profil->nomor_hp) }}">
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="container-sm">
                                                            <label for="email">E-Mail</label>
                                                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $profil->email) }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-group">
                                                        <div class="container-sm">
                                                            <label for="alamat">Alamat</label>
                                                            <textarea class="form-control" id="alamat" name="alamat" rows="3" cols="50">{{ old('alamat', $profil->alamat) }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="container-sm">
                                                        <a href="{{ route('profil.edit_login', $profil->nrp) }}" class="btn btn-warning">Ganti Username dan Password</a>
                                                    </div>

                                                    <div class="form-group" hidden> // bugfix agar username tidak bernilai null saat update data pegawai
                                                        <label for="username">Username</label>
                                                        <input type="text" class="form-control" id="username" name="username" required value="{{ old('username', $profil->username) }}">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div style="flex: 1;">
                                            <div class="row">
                                                <div class="form-group">
                                                    <label for="foto">Foto</label>
                                                    <input type="file" class="form-control" id="foto" name="foto"></input>
                                                </div>
                                                <div class="image">
                                                    <img src="{{ asset('uploads/foto/'.$profil->foto) }}" alt="Foto Profil" class="img-fluid" width="200">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div style="display: flex;">
                                        <div class="container">
                                            <div style="flex: 1;">
                                                <div class="form-group">
                                                    <label for="cu">CU</label>
                                                    <input type="file" class="form-control" id="cu" name="cu">
                                                    <small>File tersimpan: {{ $profil->cu }}</small>
                                                </div>
                                                <div class="form-group">
                                                    <label for="kontrak_kerja">Kontrak Kerja</label>
                                                    <input type="file" class="form-control" id="kontrak_kerja" name="kontrak_kerja">
                                                    <small>File tersimpan: {{ $profil->kontrak_kerja }}</small>
                                                </div>
                                                <div class="form-group">
                                                    <label for="sertifikat">Sertifikat</label>
                                                    <input type="file" class="form-control" id="sertifikat" name="sertifikat">
                                                    <small>File tersimpan: {{ $profil->sertifikat }}</small>
                                                </div>
                                                <div class="form-group">
                                                    <label for="surat_keputusan">Surat Keputusan</label>
                                                    <input type="file" class="form-control" id="surat_keputusan" name="surat_keputusan">
                                                    <small>File tersimpan: {{ $profil->surat_keputusan }}</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="container">
                                            <div style="flex: 1;">
                                                <div class="form-group">
                                                    <label for="sip">SIP</label>
                                                    <input type="file" class="form-control" id="sip" name="sip">
                                                    <small>File tersimpan: {{ $profil->sip }}</small>
                                                </div>
                                                <div class="form-group">
                                                    <label for="str">STR</label>
                                                    <input type="file" class="form-control" id="str" name="str">
                                                    <small>File tersimpan: {{ $profil->str }}</small>
                                                </div>
                                                <div class="form-group">
                                                    <label for="dokumen_lain">Dokumen Lain</label>
                                                    <input type="file" class="form-control" id="dokumen_lain" name="dokumen_lain">
                                                    <small>File tersimpan: {{ $profil->dokumen_lain }}</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </div>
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
