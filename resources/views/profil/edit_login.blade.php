<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @include('layouts.style_head')
    <title>Ganti data login {{ $profil->nama_lengkap }}</title>
</head>
<body>
    <div class="wrapper">
        {{-- @include('layouts.bar_navigasi_sdm') --}}
        @include('layouts.navbar_sidebar')
        <div class="content-wrapper">
            <section class="content-header">
                <h1>Ganti data login {{ $profil->nama_lengkap }}</h1>
            </section>
            <section class="content">
                <div class="container">
                    <div class="card">
                        <form action="{{ route('profil.update_login', $profil->nrp) }}" method="POST" enctype="multipart/form-data">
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
                            {{-- <br><br> --}}
                            @csrf
                            @method('PUT')
                            <div class="card-header">
                                {{-- kembali ke index profil --}}
                                <a href="{{ route('profil.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="username">Username</label>
                                            <input type="text" class="form-control" id="username" name="username" value="{{ old('username', $profil->username) }}" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="password">Password</label>
                                            <input type="password" class="form-control" id="password" name="password" required>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="container-sm">
                                            <label for="password_confirmation">Konfirmasi Password</label>
                                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>
    @include('layouts.style_body')
</body>
</html>
