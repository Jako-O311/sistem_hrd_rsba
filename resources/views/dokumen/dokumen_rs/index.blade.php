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
        @include('layouts.bar_navigasi_sdm')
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
                            {{-- tampilan daftar berkas tersimpan --}}
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Tgl. MOU</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dokumen_rs as $index => $dokumen)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $dokumen->nama }}</td>
                                            <td>{{ $dokumen->tgl_mou }}</td>
                                            <td>
                                                <form action="{{ route('dokumen_rs.destroy', $dokumen->id) }}" method="POST">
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
