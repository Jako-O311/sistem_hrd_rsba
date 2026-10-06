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
