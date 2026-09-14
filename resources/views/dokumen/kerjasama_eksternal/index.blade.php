<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dokumen Kerjasama Eksternal</title>
    @include('layouts.style_head')
</head>
<body>
    <div class="wrapper">
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Dokumen Kerjasama Eksternal</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-header with-border">
                            <a href="{{ route('kerjasama_eksternal.create') }}" class="btn btn-primary">Tambah Dokumen Eksternal</a>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered" id="tabel1">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Berkas</th>
                                        <th>Kategori</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dokumen_eks as $index => $dokumen)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $dokumen->nama_berkas }}</td>
                                            <td>{{ $dokumen->id_kategori }}</td>
                                            <td>
                                                <a href="{{ route('kerjasama_eksternal.show', ['id' => $dokumen->id]) }}" target="_blank" class="btn btn-primary">Cek Dokumen</a>
                                                <a href="{{ route('kerjasama_eksternal.edit', $dokumen->id) }}" class="btn btn-warning">Edit</a>
                                                <form action="{{ route('kerjasama_eksternal.destroy', $dokumen->id) }}" method="POST">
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
