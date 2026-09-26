<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Dokumen RS {{ $dokumen_rs->nama }}</title>
    @include('layouts.style_head')
</head>
<body>
    <div class="wrapper">
        {{-- @include('layouts.bar_navigasi_sdm') --}}
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Edit Dokumen RS {{ $dokumen_rs->nama }}</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('dokumen_rs.update', $dokumen_rs->id) }}" method="POST" enctype="multipart/form-data">
                                @if(session('success'))
                                    <div class="alert alert-success">
                                        {{ session('success') }}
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
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <label for="nama">Nama Dokumen</label>
                                    <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $dokumen_rs->nama) }}" required>
                                </div>
                                <div class="form-group" hidden>
                                    <label for="tgl_mou">Tgl. MOU</label>
                                    <input type="date" name="tgl_mou" id="tgl_mou" class="form-control" value="{{ old('tgl_mou', $dokumen_rs->tgl_mou) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="deskripsi">Deskripsi</label>
                                    <textarea class="form-control" name="deskripsi" id="deskripsi" rows="3" required>{{ old('deskripsi', $dokumen_rs->deskripsi) }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="url_berkas">Upload Dokumen</label>
                                    <input type="file" name="url_berkas" id="url_berkas" class="form-control">
                                    <small>File tersimpan: <a href="{{ route('dokumen_rs.show', ['id' => $dokumen_rs->id]) }}" target="_blank">{{ $dokumen_rs->url_berkas }}</a></small>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('dokumen_rs.index')}}" class="btn btn-secondary">Batal</a>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    @include('layouts.style_body')
</body>
</html>
