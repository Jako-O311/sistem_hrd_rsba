<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dokumen RS</title>
    @include('layouts.style_head')
</head>
<body>
    <div class="wrapper">
        {{-- @include('layouts.bar_navigasi_sdm') --}}
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Dokumen RS</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-header with-border">
                            {{-- tambah dokumen rs --}}
                            <a href="{{ route('dokumen_rs.create') }}" class="btn btn-primary">Tambah dokumen</a>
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
                            {{-- tampilan daftar berkas tersimpan --}}
                            <table class="table table-bordered" id="tabel1">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Deskripsi</th>
                                        {{-- <th>Tgl MOU</th> --}}
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dokumen_rs as $index => $dokumen)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $dokumen->nama }}</td>
                                            <td>{{ $dokumen->deskripsi }}</td>
                                            {{-- <td>{{ $dokumen->tgl_mou }}</td> --}}
                                            <td>
                                                <a href="{{ route('dokumen_rs.show', ['id' => $dokumen->id]) }}" target="_blank" class="btn btn-primary">Cek Dokumen</a>
                                                {{-- <a href="#" class="btn btn-primary">Cek Dokumen</a> --}}
                                                <a href="{{ route('dokumen_rs.edit', $dokumen->id) }}" class="btn btn-warning">Edit</a>
                                                <form action="{{ route('dokumen_rs.destroy', $dokumen->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                                                </form>
                                            </td>
                                            {{-- <td>
                                                <iframe src="{{ route('dokumen_rs.show', ['id' => $dokumen->id]) }}"
                                                        width="100%"
                                                        height="500px"
                                                        style="border:1px solid #ccc;">
                                                </iframe>
                                            </td> --}}
                                        </tr>
                                    @endforeach
                                    {{-- {{ $dokumen_rs->links() }} --}}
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
