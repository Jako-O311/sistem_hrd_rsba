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
                            <form class="form" enctype="multipart/form-data">
                                <div style="display: flex;">
                                    <div style="flex: 3; padding: 10px;">
                                        <div class="container" style="background-color: white; padding: 1%;">
                                            <div class="form-group row" style="margin: 0%" style="margin: 0%">
                                                <label for="nama_lengkap" class="col-sm-2">Nama Lengkap</label>
                                                <div class="col-sm-10">
                                                    : {{ old('nama_lengkap', $profil->nama_lengkap) }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="nrp" class="col-sm-2">NRP</label>
                                                <div class="col-sm-10">
                                                    : {{ old('nrp', $profil->nrp) }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="tgl_kontrak_awal" class="col-sm-2">Tgl. Kontrak Awal</label>
                                                <div class="col-sm-10">
                                                    : {{ old('tgl_kontrak_awal', $profil->tgl_kontrak_awal) }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="tgl_kontrak_akhir" class="col-sm-2">Tgl. Kontrak Akhir</label>
                                                <div class="col-sm-10">
                                                    : {{ old('tgl_kontrak_akhir', $profil->tgl_kontrak_akhir) }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="status_aktif" class="col-sm-2">Status Aktif</label>
                                                <div class="col-sm-10">
                                                    : {{ old('status_aktif', $profil->status_aktif) == 1 ? "Aktif":"Tidak Aktif" }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="otoritas" class="col-sm-2">Otoritas</label>
                                                <div class="col-sm-10">
                                                    : {{ old('otoritas', $profil->otoritas) }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="jenis_kelamin" class="col-sm-2">Jenis Kelamin</label>
                                                <div class="col-sm-10">
                                                    : {{ old('jenis_kelamin', $profil->jenis_kelamin) == 'L' ? "Laki-laki":"Perempuan" }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="nomor_hp" class="col-sm-2">No. HP</label>
                                                <div class="col-sm-10">
                                                    : {{ old('nomor_hp', $profil->nomor_hp) }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="email" class="col-sm-2">E-Mail</label>
                                                <div class="col-sm-10">
                                                    : {{ old('email', $profil->email) }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="alamat" class="col-sm-2">Alamat</label>
                                                <div class="col-sm-10">
                                                    : {{ old('alamat', $profil->alamat) }}
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        <table class="table table-sm table-bordered table-hover" style="background-color: white">
                                            <tbody>
                                                <tr>
                                                    <td style="text-align: center; width: 25%">CV</td>
                                                    <td style="text-align: center; width: 25%">Kontrak Kerja</td>
                                                    <td style="text-align: center; width: 25%">Sertifikat</td>
                                                    <td style="text-align: center; width: 25%">Surat Keputusan</td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align: center;"><a href="{{ route('profil.cu', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->cu }}</a></td>
                                                    <td style="text-align: center;"><a href="{{ route('profil.kontrak', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->kontrak_kerja }}</a></td>
                                                    <td style="text-align: center;"><a href="{{ route('profil.sertifikat', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->sertifikat }}</a></td>
                                                    <td style="text-align: center;"><a href="{{ route('profil.keputusan', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->surat_keputusan }}</a></td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align: center;">SIP</td>
                                                    <td style="text-align: center;">STR</td>
                                                    <td style="text-align: center;" colspan="2">Dokumen Lain</td>
                                                </tr>
                                                <tr>
                                                    <td style="text-align: center;"><a href="{{ route('profil.sip', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->sip }}</a></td>
                                                    <td style="text-align: center;"><a href="{{ route('profil.str', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->str }}</a></td>
                                                    <td style="text-align: center;" colspan="2"><a href="{{ route('profil.dokumen_lain', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->dokumen_lain }}</a></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div style="flex: 1; padding: 10px;">
                                        <div class="profile-user-img img-fluid img-bordered" style="width: 80%; height: 40%; text-align: center; align-content: center; background-color: white">
                                            <div class="image">
                                                <img src="{{ asset('uploads/foto/'.$profil->foto) }}" alt="Foto Profil" class="img-fluid" width="200">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <br>

                                {{-- <div class="form-group row" style="margin: 0%">
                                    <label for="cv" class="col-sm-1">CV</label>
                                    <div class="col-sm-10">
                                        <a href="{{ route('profil.cu', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->cu }}</a>
                                    </div>
                                </div>
                                <div class="form-group row" style="margin: 0%">
                                    <label for="kontrak_kerja" class="col-sm-1">Kontrak Kerja</label>
                                    <div class="col-sm-10">
                                        <a href="{{ route('profil.kontrak', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->kontrak_kerja }}</a>
                                    </div>
                                </div>
                                <div class="form-group row" style="margin: 0%">
                                    <label for="sertifikat" class="col-sm-1">Sertifikat</label>
                                    <div class="col-sm-10">
                                        <a href="{{ route('profil.sertifikat', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->sertifikat }}</a>
                                    </div>
                                </div>
                                <div class="form-group row" style="margin: 0%">
                                    <label for="surat_keputusan" class="col-sm-2">Surat Keputusan</label>
                                    <div class="col-sm-10">
                                        <a href="{{ route('profil.keputusan', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->surat_keputusan }}</a>
                                    </div>
                                </div>
                                <div class="form-group row" style="margin: 0%">
                                    <label for="sip" class="col-sm-1">SIP</label>
                                    <div class="col-sm-10">
                                        <a href="{{ route('profil.sip', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->sip }}</a>
                                    </div>
                                </div>
                                <div class="form-group row" style="margin: 0%">
                                    <label for="str" class="col-sm-1">STR</label>
                                    <div class="col-sm-10">
                                        <a href="{{ route('profil.str', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->str }}</a>
                                    </div>
                                </div>
                                <div class="form-group row" style="margin: 0%">
                                    <label for="dokumen_lain" class="col-sm-1">Dokumen Lain</label>
                                    <div class="col-sm-10">
                                        <a href="{{ route('profil.dokumen_lain', ['nrp' => $profil->nrp]) }}" class="btn btn-app" target="_blank"><i class="fas fa-file mr-2"></i>{{ $profil->dokumen_lain }}</a>
                                    </div>
                                </div> --}}
                            </form>




                                {{-- <div class="row">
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
                                        <input type="text" class="form-control" id="status_aktif" name="status_aktif" readonly value="{{ old('status_aktif', $profil->status_aktif) }}">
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
                                        <input type="text" class="form-control" id="jenis_kelamin" name="jenis_kelamin" readonly value="{{ old('jenis_kelamin', $profil->jenis_kelamin) }}">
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
                                </div> --}}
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
                            <div></div>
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
                            <div></div>
                            <table class="table table-striped table-bordered">
                                <thead class="thead-dark">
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
