<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @include('layouts.style_head')
    <title>Profil Pegawai</title>
</head>
<body>
    <div>
        @include('layouts.bar_navigasi_sdm')
        <div class="wrapper">
            {{-- <a href="{{ route('r_profil_pegawai') }}">Profil Pegawai</a> --}}
            <table class="table">
                <thead class="thead-dark">
                    <tr>
                        <th scope="col">NRP</th>
                        <th scope="col">Nama Lengkap</th>
                        <th scope="col">Tgl. Kontrak Awal</th>
                        <th scope="col">Tgl. Kontrak Akhir</th>
                        <th scope="col">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($profil as $p)
                    <tr>
                        <td>{{ $p->nrp }}</td>
                        <td>{{ $p->nama_lengkap }}</td>
                        <td>{{ $p->tgl_kontrak_awal }}</td>
                        <td>{{ $p->tgl_kontrak_akhir }}</td>
                        <td>
                            <a href="{{ route('r_profil_pegawai_cek', $p->nrp) }}" class="btn btn-info">Cek</a>
                            <a href="{{ route('r_profil_pegawai_edit', $p->nrp) }}" class="btn btn-warning">Edit</a>
                            <a href="{{ route('r_profil_pegawai_delete', $p->nrp) }}" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus profil ini?')">Hapus</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@include('layouts.style_body')
</body>
</html>
