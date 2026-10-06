<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kategori Dokumen Eksternal</title>
    @include('layouts.style_head')
</head>
<body>
    <div class="wrapper">
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>List Kategori Dokumen Eksternal</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-header with-border">
                            <a href="{{ route('admin.dok_eksternal.create') }}" class="btn btn-primary">Tambah Kategori</a>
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
                            {{-- tabel index Kategori Dokumen Eksternal --}}
                            <table class="table table-bordered" id="tabel1">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">ID</th>
                                        <th scope="col">Nama Kategori</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kategoriDokumenEks as $index => $dokumen)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $dokumen->id }}</td>
                                            <td>{{ $dokumen->kategori }}</td>
                                            <td>
                                                <a href="{{ route('admin.dok_eksternal.edit', $dokumen->id) }}" class="btn btn-warning">Edit</a>
                                                <form action="{{ route('admin.dok_eksternal.destroy', $dokumen->id) }}" method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">Hapus</button>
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
