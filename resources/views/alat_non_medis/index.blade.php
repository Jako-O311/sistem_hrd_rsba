<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kelola Data Alat Non-Medis</title>
    @include('layouts.style_head')
</head>
<body>
    <div class="wrapper">
        @include('layouts.bar_navigasi_iprs')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Kelola Data Alat Non-Medis</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="box">
                        {{-- <div class="box-header with-border">
                            <a href="{{ route('alat_non_medis.create') }}" class="btn btn-primary">Tambah Alat Medis</a>
                        </div> --}}
                        {{-- <div class="box-body">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Alat Medis</th>
                                        <th>Jenis Alat Medis</th>
                                        <th>Jumlah</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($alat_medis as $index => $alat)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $alat->nama }}</td>
                                            <td>{{ $alat->merk }}</td>
                                            <td>{{ $alat->kalibrasi }}</td>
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
                                </tbody>
                            </table>
                        </div> --}}
                    </div>
                </div>
            </section>
        </div>
    </div>
    @include('layouts.style_body')
</body>
</html>
