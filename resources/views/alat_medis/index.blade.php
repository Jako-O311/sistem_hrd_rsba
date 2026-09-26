<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kelola Data Alat Medis</title>
    @include('layouts.style_head')
</head>
<body>
    <div class="wrapper">
        {{-- @include('layouts.bar_navigasi_iprs') --}}
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Kelola Data Alat Medis</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-header with-border">
                            <a href="{{ route('alat_medis.create') }}" class="btn btn-primary">Tambah Alat Medis</a>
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
                            <table class="table table-bordered" id="tabel1">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>No</th>
                                        <th>No. Alat</th>
                                        <th>Nama Alat</th>
                                        <th>Merk</th>
                                        <th>Tgl. Pengadaan</th>
                                        <th>Kalibrasi</th>
                                        <th>Kondisi</th>
                                        <th>Ruang</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($alat_medis as $index => $alat)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $alat->no_alat }}</td>
                                            <td>{{ $alat->nama }}</td>
                                            <td>{{ $alat->merk }}</td>
                                            <td>{{ $alat->tgl_pengadaan }}</td>
                                            <td>{{ $alat->kalibrasi }}</td>
                                            <td>{{ $alat->kondisi }}</td>
                                            <td>{{ $alat->ruang }}</td>
                                            <td>
                                                <a href="{{ route('alat_medis.edit', $alat->id) }}" class="btn btn-warning">Edit</a>
                                                <form action="{{ route('alat_medis.destroy', $alat->id) }}" method="POST" style="display:inline-block;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    {{-- {{ $alat_medis->links() }} --}}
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
