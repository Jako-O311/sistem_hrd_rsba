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
                            @if (count($masaWaktuHabis) > 0)
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong><i class="fas fa-exclamation-triangle"></i> Perhatian!</strong>
                                    Ada {{ count($masaWaktuHabis) }} berkas yang masa waktunya telah berakhir:
                                    <ul class="mb-0 mt-2">
                                        @foreach($masaWaktuHabis as $b)
                                            <li>
                                                <strong>{{ $b->nama_berkas }}</strong>
                                                (Habis pada: {{ \Carbon\Carbon::parse($b->tgl_mou_akhir)->format('d M Y') }})
                                            </li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif
                            @if (count($masaWaktuAkanHabis) > 0)
                                <div class="alert alert-warning alert-dismissible fade show" role="alert" style="color: black">
                                    Ada {{ count($masaWaktuAkanHabis) }} berkas yang masa waktunya akan berakhir:
                                    <ul class="mb-0 mt-2">
                                        @foreach($masaWaktuAkanHabis as $b)
                                            @php
                                                // Menghitung sisa hari secara real-time
                                                $sisaHari = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($b->tgl_mou_akhir), false);
                                            @endphp
                                            <li>
                                                <strong>{{ $b->nama_berkas }}</strong>
                                                (H-{{ $sisaHari }}, Habis pada: {{ \Carbon\Carbon::parse($b->tgl_mou_akhir)->format('d M Y') }})
                                            </li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif
                            <table class="table table-bordered" id="tabel1" style="width: 100%">
                                <thead class="thead-dark">
                                    <tr>
                                        <th style="width: 5%">No</th>
                                        <th>Nama Berkas</th>
                                        <th>Deskripsi</th>
                                        <th>Kategori</th>
                                        <th style="width: 12%">Tgl. MOU</th>
                                        <th style="width: 15%">Tgl. MOU Akhir</th>
                                        <th style="width: 13%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dokumen_eks as $index => $dokumen)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td style="max-width: 3cm">{{ $dokumen->nama_berkas }}</td>
                                            <td style="max-width: 5cm">{{ $dokumen->deskripsi }}</td>
                                            <td style="max-width: 1cm">{{ $dokumen->kategori }}</td>
                                            <td style="max-width: 1cm">{{ $dokumen->tgl_mou }}</td>
                                            <td style="max-width: 1cm">{{ $dokumen->tgl_mou_akhir }}</td>
                                            <td style="max-width: 2cm">
                                                <a href="{{ route('kerjasama_eksternal.show', ['id' => $dokumen->id]) }}" target="_blank" class="btn btn-primary">Cek</a>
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
