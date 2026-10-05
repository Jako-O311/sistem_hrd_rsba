<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kategori Ruang</title>
    @include('layouts.style_head')
</head>
<body>
    <div class="wrapper">
        {{-- @include('layouts.bar_navigasi_iprs') --}}
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>List Kategori Ruang</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-header with-border">
                            <a href="{{ route('admin.ruang.create') }}" class="btn btn-primary">Tambah Ruang</a>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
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
                            {{-- tabel index kategori ruang --}}
                            <table class="table table-bordered" id="tabel1">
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
