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
    <div class="wrapper">
        {{-- @include('layouts.bar_navigasi_sdm') --}}
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Profil Pegawai</h1>
            </section>
            <section class="content">
                <div class="card">
                    <div class="card-header">
                        <a href="{{ route('profil.create') }}" class="btn btn-primary">Tambah Profil Pegawai</a>
                        <div class="card-tools">
                            <div class="input-group">
                                {{-- <input type="text" name="table_search" class="form-control float-right" placeholder="Cari">
                                <div class="input-group-append">
                                    <button type="submit" class="btn btn-default">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div> --}}
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                    {{-- <div class="card-body table-responsive" style="height:490px;"> --}}
                        {{-- <table class="table table-bordered table-head-fixed text-nowrap" id="example1"> --}}
                        <table class="table table-bordered" style="background-color: white" id="tabel1">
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
                                        <a href="{{ route('profil.check', $p->nrp) }}" class="btn btn-info">Cek</a>
                                        <a href="{{ route('profil.edit', $p->nrp) }}" class="btn btn-warning">Edit</a>
                                        <a href="{{ route('profil.delete', $p->nrp) }}" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                                    </td>
                                </tr>
                                @endforeach
                                {{-- {{ $profil->links() }} --}}
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>
    @include('layouts.style_body')
</body>
</html>
