<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Kategori</title>
    @include('layouts.style_head')
</head>
<body>
    <div class="wrapper">
        {{-- @include('layouts.bar_navigasi_sdm') --}}
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Edit Kategori Dokumen Internal - {{ $dataKatInternal->kategori }}</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('admin.dok_internal.update', $dataKatInternal->id) }}" method="POST" enctype="multipart/form-data">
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
                                    <label for="id">ID</label>
                                    <input type="text" name="id" id="id" class="form-control" required value="{{ old('id', $dataKatInternal->id) }}">
                                </div>
                                <div class="form-group">
                                    <label for="kategori">Nama Kategori Dokumen Internal</label>
                                    <input type="text" name="kategori" id="kategori" class="form-control" requir value="{{ old('kategori', $dataKatInternal->kategori) }}">
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('admin.dok_internal.index')}}" class="btn btn-secondary">Batal</a>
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
