<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit kerjasama_eksternal {{ $dokumen_eks->nama_berkas }}</title>
    @include('layouts.style_head')
</head>
<body>
    <div class="wrapper">
        {{-- @include('layouts.bar_navigasi_sdm') --}}
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Edit kerjasama_eksternal {{ $dokumen_eks->nama_berkas }}</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('kerjasama_eksternal.update', $dokumen_eks->id) }}" method="POST" enctype="multipart/form-data">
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
                                    <label for="nama_berkas">Nama Berkas</label>
                                    <input type="text" name="nama_berkas" id="nama_berkas" class="form-control" value="{{ old('nama_berkas', $dokumen_eks->nama_berkas) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="deskripsi">Deskripsi</label>
                                    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $dokumen_eks->deskripsi) }}</textarea>
                                </div>
                                <div class="form-group">
                                    <label for="id_kategori">Kategori</label>
                                    <select name="id_kategori" id="id_kategori" class="form-control" style="width: 250px" required>
                                        @foreach ($list_berkas_eks as $index => $berkas)
                                            <option value="{{ $index + 1 }}" {{ old('id_kategori', $dokumen_eks->id_kategori) == ($index + 1) ? "selected='selected'":""}}>{{ $berkas->kategori }}</option>
                                        @endforeach
                                        {{-- <option value="1" {{ old('id_kategori', $dokumen_eks->id_kategori) == '1' ? "selected='selected'":""}}>Surat Permohonan</option>
                                        <option value="2" {{ old('id_kategori', $dokumen_eks->id_kategori) == '2' ? "selected='selected'":""}}>MOU</option>
                                        <option value="3" {{ old('id_kategori', $dokumen_eks->id_kategori) == '3' ? "selected='selected'":""}}>PKS</option>
                                        <option value="4" {{ old('id_kategori', $dokumen_eks->id_kategori) == '4' ? "selected='selected'":""}}>SPK</option> --}}
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="tgl_mou">Tgl. MOU</label>
                                    <input type="date" name="tgl_mou" id="tgl_mou" class="form-control" style="width: 200px" value="{{ old('tgl_mou', $dokumen_eks->tgl_mou) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="tgl_mou_akhir">Tgl. MOU Akhir</label>
                                    <input type="date" name="tgl_mou_akhir" id="tgl_mou_akhir" class="form-control" style="width: 200px" value="{{ old('tgl_mou_akhir', $dokumen_eks->tgl_mou_akhir) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="dokumen">Upload Dokumen</label>
                                    <input type="file" name="url_berkas" id="url_berkas" class="form-control" style="width: 400px">
                                    <small>File tersimpan: <a href="{{ route('kerjasama_eksternal.show', ['id' => $dokumen_eks->id]) }}" target="_blank">{{ $dokumen_eks->url_berkas }}</a></small>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('kerjasama_eksternal.index')}}" class="btn btn-secondary">Batal</a>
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
