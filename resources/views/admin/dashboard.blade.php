<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('layouts.style_head')
    <title>SIMRS RSBA HRD | Dashboard</title>
</head>
<body>
    <div class="wrapper">
        @include('layouts.navbar_sidebar')
        @php
            $data_login = Auth::guard('pegawai')->user();
            // dd($data_login);
            $login = Auth::guard('pegawai')->id();
            $data = DB::table('pegawai')->join('otoritas', 'otoritas.id', '=', 'pegawai.id_otoritas')
            ->where('pegawai.id', $login)
            ->select('pegawai.*', 'otoritas.nama_otoritas as otoritas')
            ->get();
            // dd($data);
        @endphp
        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">Dashboard</h1>
                        </div><!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active">Dashboard</li>
                            </ol>
                        </div><!-- /.col -->
                    </div><!-- /.row -->
                </div><!-- /.container-fluid -->
            </div>
            <!-- /.content-header -->

            <!-- Main content -->
            <div class="content">
                <div class="row" style="display: flex">
                    <div class="container" style="flex: 1">
                        <div class="card">
                            <div class="card-header">
                                {{-- <a href="{{ route('admin.ruang.create') }}" class="btn btn-primary">Tambah Ruang</a> --}}
                            </div>
                            <div class="card-body">
                                <!-- small box -->
                                <div class="small-box bg-info">
                                    <div class="inner">
                                        <h3>{{ count($kategoriRuang) }}</h3>

                                        <p>Kategori Ruang</p>
                                    </div>
                                    <div class="icon">
                                        <i class="ion ui-icon-home"></i>
                                    </div>
                                    <a href="{{ route('admin.ruang.index') }}" class="small-box-footer">Index <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                                {{-- tabel index kategori ruang --}}
                                {{-- <table class="table table-bordered" id="tabel1">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">ID</th>
                                            <th scope="col">Nama Ruang</th>
                                            <th scope="col">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($kategoriRuang as $index => $ruang)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $ruang->id }}</td>
                                                <td>{{ $ruang->nama_ruang }}</td>
                                                <td>
                                                    <a href="{{ route('admin.ruang.edit', $ruang->id) }}" class="btn btn-warning">Edit</a>
                                                    <form action="{{ route('admin.ruang.destroy', $ruang->id) }}" method="POST" style="display:inline-block;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table> --}}
                            </div>
                        </div>
                    </div>
                    <div class="container" style="flex: 1">
                        <div class="card">
                            <div class="card-header"></div>
                            <div class="card-body">
                                <!-- small box -->
                                <div class="small-box bg-info">
                                    <div class="inner">
                                        <h3>{{ count($kategoriDokumenInt) }}</h3>

                                        <p>Kategori Dokumen Internal</p>
                                    </div>
                                    <div class="icon">
                                        <i class="ion ui-icon-home"></i>
                                    </div>
                                    <a href="{{ route('admin.dok_internal.index') }}" class="small-box-footer">Index <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                                <!-- small box -->
                                <div class="small-box bg-info">
                                    <div class="inner">
                                        <h3>{{ count($kategoriDokumenEks) }}</h3>

                                        <p>Kategori Dokumen Eksternal</p>
                                    </div>
                                    <div class="icon">
                                        <i class="ion ui-icon-home"></i>
                                    </div>
                                    <a href="{{ route('admin.dok_eksternal.index') }}" class="small-box-footer">Index <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="container-fluid">
                    <div class="card">
                        <div class="card-header">

                        </div>
                        <div class="card-body">
                            <form class="form" enctype="multipart/form-data">
                                <div style="display: flex;">
                                    <div style="flex: 3; padding: 10px;">
                                        <div class="container" style="background-color: white; padding: 1%;">
                                            <div class="form-group row" style="margin: 0%" style="margin: 0%">
                                                <label for="nama_lengkap" class="col-sm-2">Nama Lengkap</label>
                                                <div class="col-sm-10">
                                                    : {{ old('nama_lengkap', $data_login->nama_lengkap) }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="nrp" class="col-sm-2">NRP</label>
                                                <div class="col-sm-10">
                                                    : {{ old('nrp', $data_login->nrp) }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="tgl_kontrak_awal" class="col-sm-2">Tgl. Kontrak Awal</label>
                                                <div class="col-sm-10">
                                                    : {{ old('tgl_kontrak_awal', $data_login->tgl_kontrak_awal) }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="tgl_kontrak_akhir" class="col-sm-2">Tgl. Kontrak Akhir</label>
                                                <div class="col-sm-10">
                                                    : {{ old('tgl_kontrak_akhir', $data_login->tgl_kontrak_akhir) }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="status_aktif" class="col-sm-2">Status Aktif</label>
                                                <div class="col-sm-10">
                                                    : {{ old('status_aktif', $data_login->status_aktif) == 1 ? "Aktif":"Tidak Aktif" }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="otoritas" class="col-sm-2">Otoritas</label>
                                                <div class="col-sm-10">
                                                    : {{ old('otoritas', $data[0]->otoritas) }} {{-- bugfix untuk data otoritas yang tidak terbaca --}}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="jenis_kelamin" class="col-sm-2">Jenis Kelamin</label>
                                                <div class="col-sm-10">
                                                    : {{ old('jenis_kelamin', $data_login->jenis_kelamin) == 'L' ? "Laki-laki":"Perempuan" }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="nomor_hp" class="col-sm-2">No. HP</label>
                                                <div class="col-sm-10">
                                                    : {{ old('nomor_hp', $data_login->nomor_hp) }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="email" class="col-sm-2">E-Mail</label>
                                                <div class="col-sm-10">
                                                    : {{ old('email', $data_login->email) }}
                                                </div>
                                            </div>
                                            <div class="form-group row" style="margin: 0%">
                                                <label for="alamat" class="col-sm-2">Alamat</label>
                                                <div class="col-sm-10">
                                                    : {{ old('alamat', $data_login->alamat) }}
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        {{-- <table class="table table-sm table-bordered table-hover" style="background-color: white">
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
                                        </table> --}}
                                    </div>
                                    <div style="flex: 1; padding: 10px;">
                                        <div class="profile-user-img img-fluid img-bordered" style="width: 80%; height: 40%; text-align: center; align-content: center; background-color: white">
                                            <div class="image">
                                                <img src="{{ asset('uploads/foto/'.$data_login->foto) }}" alt="Foto Profil" class="img-fluid" width="200">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="row" style="display: flex">
                    <div class="container-fluid" style="flex: 1">
                        <div class="card">
                            <div class="card-header">
                                {{-- <a href="{{ route('admin.ruang.create') }}" class="btn btn-primary">Tambah Ruang</a> --}}
                            </div>
                            <div class="card-body">
                                <div class="row" style="flex-wrap: wrap">
                                    <div class="col-lg-3 col-6">
                                        <div class="small-box bg-info">
                                            <div class="inner">
                                                <h3>{{ count($kategoriRuang) }}</h3>

                                                <p>Kategori Ruang</p>
                                            </div>
                                            <div class="icon">
                                                <i class="ion ui-icon-home"></i>
                                            </div>
                                            <a href="{{ route('admin.ruang.index') }}" class="small-box-footer">Index <i class="fas fa-arrow-circle-right"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <div class="small-box bg-info">
                                            <div class="inner">
                                                <h3>{{ count($kategoriDokumenInt) }}</h3>

                                                <p>Kategori Dokumen Internal</p>
                                            </div>
                                            <div class="icon">
                                                <i class="ion ui-icon-home"></i>
                                            </div>
                                            <a href="{{ route('admin.dok_internal.index') }}" class="small-box-footer">Index <i class="fas fa-arrow-circle-right"></i></a>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-6">
                                        <div class="small-box bg-info">
                                            <div class="inner">
                                                <h3>{{ count($kategoriDokumenEks) }}</h3>

                                                <p>Kategori Dokumen Eksternal</p>
                                            </div>
                                            <div class="icon">
                                                <i class="ion ui-icon-home"></i>
                                            </div>
                                            <a href="{{ route('admin.dok_eksternal.index') }}" class="small-box-footer">Index <i class="fas fa-arrow-circle-right"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.content -->
        </div>
        <!-- /.content-wrapper -->
        <footer class="main-footer">
            Dirancang oleh <strong>Jati Prakoso</strong> | jatip0311@gmail.com
            Framework Laravel 6 | <a href="https://laravel.com/">Laravel.com</a>
            Bootstrap AdminLTE3 | <a href="https://adminlte.io">AdminLTE.io</a>
            <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> 1.2
            </div>
        </footer>

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
            <!-- Control sidebar content goes here -->
        </aside>
        <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->

    @include('layouts.style_body')
</body>
</html>
