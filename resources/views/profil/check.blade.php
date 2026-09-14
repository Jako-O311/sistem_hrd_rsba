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
                <h1>Cek Profil Pegawai</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-striped table-bordered">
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
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    @include('layouts.style_body')
</body>
</html>
