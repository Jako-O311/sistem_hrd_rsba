<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @include('layouts.style_head')
    <title>Cek Profil {{ $profil->nama_lengkap }}</title>
</head>
<body>
    <div class="wrapper">
        {{-- @include('layouts.bar_navigasi_sdm') --}}
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Cek Profil {{ $profil->nama_lengkap }}</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-header">
                            {{-- kembali ke index profil --}}
                            <a href="{{ route('profil.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                        <div class="card-body">
                            <form class="form-horizontal" enctype="multipart/form-data">
                                <div class="form-group row">
                                    <label for="nama_lengkap" class="col-sm-2">Nama Lengkap</label>
                                    <div class="col-sm-10">
                                        : {{ old('nama_lengkap', $profil->nama_lengkap) }}
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="nrp" class="col-sm-2">NRP</label>
                                    <div class="col-sm-10">
                                        : {{ old('nrp', $profil->nrp) }}
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="tgl_kontrak_awal" class="col-sm-2">Tgl. Kontrak Awal</label>
                                    <div class="col-sm-10">
                                        : {{ old('tgl_kontrak_awal', $profil->tgl_kontrak_awal) }}
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="tgl_kontrak_akhir" class="col-sm-2">Tgl. Kontrak Akhir</label>
                                    <div class="col-sm-10">
                                        : {{ old('tgl_kontrak_akhir', $profil->tgl_kontrak_akhir) }}
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="status_aktif" class="col-sm-2">Status Aktif</label>
                                    <div class="col-sm-10">
                                        : {{ old('status_aktif', $profil->status_aktif) == 1 ? "Aktif":"Tidak Aktif"}}
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="otoritas" class="col-sm-2">Otoritas</label>
                                    <div class="col-sm-10">
                                        : {{ old('otoritas', $profil->otoritas) }}
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="jenis_kelamin" class="col-sm-2">Jenis Kelamin</label>
                                    <div class="col-sm-10">
                                        : {{ old('jenis_kelamin', $profil->jenis_kelamin) == 'L' ? "Laki-laki":"Perempuan"}}
                                    </div>
                                </div>



                                <div class="row">
                                    <div class="form-group">
                                        <label for="tgl_kontrak_awal">Tgl. Kontrak Awal</label>
                                        <input type="text" class="form-control" id="tgl_kontrak_awal" name="tgl_kontrak_awal" readonly value="{{ old('tgl_kontrak_awal', $profil->tgl_kontrak_awal) }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="tgl_kontrak_akhir">Tgl. Kontrak Akhir</label>
                                        <input type="text" class="form-control" id="tgl_kontrak_akhir" name="tgl_kontrak_akhir" readonly value="{{ old('tgl_kontrak_akhir', $profil->tgl_kontrak_akhir) }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="status_aktif">Status Aktif</label>
                                        {{-- <input type="text" class="form-control" id="status_aktif" name="status_aktif" readonly value="{{ old('status_aktif', $profil->status_aktif) }}"> --}}
                                        <select class="form-control" id="status_aktif" name="status_aktif" value="{{ old('status_aktif', $profil->status_aktif) }}" disabled>
                                            <option value="1" {{ old('status_aktif', $profil->status_aktif) == 1 ? "selected='selected'":""}}>Aktif</option>
                                            <option value="0" {{ old('status_aktif', $profil->status_aktif) == 0 ? "selected='selected'":""}}>Tidak Aktif</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group">
                                        <label for="id_otoritas">Otoritas</label>
                                        <input type="text" class="form-control" id="id_otoritas" name="id_otoritas" readonly value="{{ old('otoritas', $profil->otoritas) }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="jenis_kelamin">Jenis Kelamin</label>
                                        {{-- <input type="text" class="form-control" id="jenis_kelamin" name="jenis_kelamin" readonly value="{{ old('jenis_kelamin', $profil->jenis_kelamin) }}"> --}}
                                        <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" disabled>
                                            <option value="L" {{ old('jenis_kelamin', $profil->jenis_kelamin) == 'L' ? "selected='selected'":""}}>Laki-laki</option>
                                            <option value="P" {{ old('jenis_kelamin', $profil->jenis_kelamin) == 'P' ? "selected='selected'":""}}>Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="nomor_hp">No. HP</label>
                                        <input type="text" class="form-control" id="nomor_hp" name="nomor_hp" readonly value="{{ old('nomor_hp', $profil->nomor_hp) }}">
                                    </div>
                                    <div class="form-group">
                                        <label for="email">E-Mail</label>
                                        <input type="text" class="form-control" id="email" name="email" readonly value="{{ old('email', $profil->email) }}">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group col-5">
                                        <label for="alamat">Alamat</label>
                                        <textarea class="form-control" id="alamat" name="alamat" rows="3" readonly>{{ old('alamat', $profil->alamat) }}</textarea>
                                    </div>
                                </div>
                                <div class="row">
                                    <div>
                                        <div class="form-group">
                                            <label for="cv">CV</label>
                                            <a href="{{ route('profil.cu', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->cu }}</a>
                                        </div>
                                        <div class="form-group">
                                            <label for="kontrak_kerja">Kontrak Kerja</label>
                                            <a href="{{ route('profil.kontrak', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->kontrak_kerja }}</a>
                                        </div>
                                        <div class="form-group">
                                            <label for="sertifikat">Sertifikat</label>
                                            <a href="{{ route('profil.sertifikat', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->sertifikat }}</a>
                                        </div>
                                        <div class="form-group">
                                            <label for="surat_keputusan">Surat Keputusan</label>
                                            <a href="{{ route('profil.keputusan', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->surat_keputusan }}</a>
                                        </div>
                                        <div class="form-group">
                                            <label for="sip">SIP</label>
                                            <a href="{{ route('profil.sip', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->sip }}</a>
                                        </div>
                                        <div class="form-group">
                                            <label for="str">STR</label>
                                            <a href="{{ route('profil.str', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->str }}</a>
                                        </div>
                                        <div class="form-group">
                                            <label for="dokumen_lain">Dokumen Lain</label>
                                            <a href="{{ route('profil.dokumen_lain', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->dokumen_lain }}</a>
                                        </div>
                                    </div>
                                </div>
                            </form>



                            {{-- <table class="table table-striped table-bordered">
                                <thead>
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
                            <div></div>
                            <table class="table table-striped table-bordered">
                                <thead>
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
                            <div></div>
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr class="table-primary">
                                        <td>CU</td>
                                        <td>Kontrak Kerja</td>
                                        <td>Sertifikat</td>
                                        <td>Surat Keputusan</td>
                                        <td>SIP</td>
                                        <td>STR</td>
                                        <td>Dokumen Lain</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><a href="{{ route('profil.cu', ['nrp' => $profil->nrp]) }}" target="_blank">{{ $profil->cu }}</a></td>
                                        <td><a href="{{ route('profil.kontrak', ['nrp' => $profil->nrp]) }}" target="_blank">{{ $profil->kontrak_kerja }}</a></td>
                                        <td><a href="{{ route('profil.sertifikat', ['nrp' => $profil->nrp]) }}" target="_blank">{{ $profil->sertifikat }}</a></td>
                                        <td><a href="{{ route('profil.keputusan', ['nrp' => $profil->nrp]) }}" target="_blank">{{ $profil->surat_keputusan }}</a></td>
                                        <td><a href="{{ route('profil.sip', ['nrp' => $profil->nrp]) }}" target="_blank">{{ $profil->sip }}</a></td>
                                        <td><a href="{{ route('profil.str', ['nrp' => $profil->nrp]) }}" target="_blank">{{ $profil->str }}</a></td>
                                        <td><a href="{{ route('profil.dokumen_lain', ['nrp' => $profil->nrp]) }}" target="_blank">{{ $profil->dokumen_lain }}</a></td>
                                    </tr>
                                </tbody>
                            </table> --}}
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    @include('layouts.style_body')
</body>
</html>
