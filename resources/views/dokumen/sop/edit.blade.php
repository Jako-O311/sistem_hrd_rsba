<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit SOP {{ $sop->judul }}</title>
    @include('layouts.style_head')
</head>
<body>
    <div class="wrapper">
        {{-- @include('layouts.bar_navigasi_sdm') --}}
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Edit SOP {{ $sop->judul }}</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('sop.update', $sop->id) }}" method="POST" enctype="multipart/form-data">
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
                                    <label for="judul">Judul</label>
                                    <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul', $sop->judul) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="isi">Deskripsi</label>
                                    <textarea type="text" name="isi" id="isi" class="form-control" rows="3" required>{{ old('isi', $sop->isi) }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="tgl_dikeluarkan">Tgl. Dikeluarkan</label>
                                    <input type="date" name="tgl_dikeluarkan" id="tgl_dikeluarkan" class="form-control" style="width: 200px" value="{{ old('tgl_dikeluarkan', $sop->tgl_dikeluarkan) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="dokumen">Upload Dokumen</label>
                                    <input type="file" name="url_berkas" id="url_berkas" class="form-control" style="width: 400px">
                                    <small>File tersimpan: <a href="{{ route('sop.show', ['id' => $sop->id]) }}" target="_blank">{{ $sop->url_berkas }}</a></small>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('sop.index')}}" class="btn btn-secondary">Batal</a>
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
