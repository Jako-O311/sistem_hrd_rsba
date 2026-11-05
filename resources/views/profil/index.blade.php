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
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show">
                                {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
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
                        @if (count($kontrakHabis) > 0)
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong><i class="fas fa-exclamation-triangle"></i> Perhatian!</strong>
                                Ada {{ count($kontrakHabis) }} pegawai yang masa kontraknya telah berakhir:
                                <ul class="mb-0 mt-2">
                                    @foreach($kontrakHabis as $p)
                                        <li>
                                            <strong>{{ $p->nama_lengkap }}</strong>
                                            (Habis pada: {{ \Carbon\Carbon::parse($p->tgl_kontrak_akhir)->format('d M Y') }})
                                        </li>
                                    @endforeach
                                </ul>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                        @if (count($kontrakAkanHabis) > 0)
                            <div class="alert alert-warning alert-dismissible fade show" role="alert" style="color: black">
                                Ada {{ count($kontrakAkanHabis) }} pegawai yang masa kontraknya akan berakhir:
                                <ul class="mb-0 mt-2">
                                    @foreach($kontrakAkanHabis as $p)
                                        @php
                                            // Menghitung sisa hari secara real-time
                                            $sisaHari = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($p->tgl_kontrak_akhir), false);
                                        @endphp
                                        <li>
                                            <strong>{{ $p->nama_lengkap }}</strong>
                                            (H-{{ $sisaHari }}, Habis pada: {{ \Carbon\Carbon::parse($p->tgl_kontrak_akhir)->format('d M Y') }})
                                        </li>
                                    @endforeach
                                </ul>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                        {{-- <a href="{{ route('profil.index_1') }}" class="btn btn-success">Index: Status Aktif</a> --}}
                        <a href="{{ route('profil.index_tidak_aktif') }}" class="btn btn-success">Index: Status Tidak Aktif</a>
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
