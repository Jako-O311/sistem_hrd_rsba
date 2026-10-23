@php
    $data_login = Auth::guard('pegawai')->user();
@endphp
<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
    </ul>
    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a href="{{route('logout')}}" class="nav-link btn btn-sm btn-danger">
                <i class="nav-icon fas fa-power-off"></i>
            </a>
        </li>
    </ul>
    <ul class="na"></ul>
</nav>
<!-- /.navbar -->

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
    {{-- <img src="dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> --}}
    <span class="brand-text font-weight-light">Sistem HRD Budi Asih</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
            <img src="{{ asset('uploads/foto/'.$data_login->foto) }}" class="img-circle elevation-2" alt="Foto Profil">
            </div>
            <div class="info">
            {{-- <a href="#" class="d-block">placeholder nama</a> --}}
            <a href="#" class="d-block">{{ $data_login->nama_lengkap }}</a>
            </div>
        </div>
        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
            <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
            <div class="input-group-append">
                <button class="btn btn-sidebar">
                <i class="fas fa-search fa-fw"></i>
                </button>
            </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <!-- Add icons to the links using the .nav-icon class
                with font-awesome or any other icon font library -->

                @if ($data_login->id_otoritas == 1)
                {{-- Sidebar Dashboard Admin --}}
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{Request::is('admin/dashboard') ? 'active' : ''}}">
                    <p>Dashboard</p>
                    </a>
                </li>
                {{-- Sidebar Dashboard Admin --}}
                @else
                {{-- Sidebar Dashboard Bukan Admin --}}
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{Request::is('dashboard') ? 'active' : ''}}">
                    <p>Dashboard</p>
                    </a>
                </li>
                {{-- Sidebar Dashboard Bukan Admin --}}
                @endif

                @if ($data_login->id_otoritas == 1 && $data_login->status_aktif == 1 || $data_login->id_otoritas == 2 && $data_login->status_aktif == 1)
                {{-- Sidebar SDM --}}
                <li class="nav-item">
                    <a href="{{ route('profil.index') }}" class="nav-link {{ Request::is('profil') ? 'active' : (Request::is('profil/*') ? 'active' : '') }}">
                    <p>Profil Pegawai</p>
                    </a>
                </li>
                {{-- Sidebar SDM --}}

                {{-- Sidebar Dokumen --}}
                <li class="nav-item {{ Request::is('dokumen/*') ? 'menu-open' : ''}}"> {{--bugfix tampilan menu dropdown saat dipilih--}}
                    <a href="#" class="nav-link {{Request::is('dokumen/*') ? 'active' : ''}}">
                    <p>Dokumen<i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('dokumen_rs.index') }}" class="nav-link {{ Request::is('dokumen/dokumen_rs') ? 'active' : (Request::is('dokumen/dokumen_rs/*') ? 'active' : '') }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Dokumen RS</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('sop.index') }}" class="nav-link {{ Request::is('dokumen/sop') ? 'active' : (Request::is('dokumen/sop/*') ? 'active' : '') }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>SOP</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('kerjasama_eksternal.index') }}" class="nav-link {{ Request::is('dokumen/eksternal') ? 'active' : (Request::is('dokumen/eksternal/*') ? 'active' : '') }}" class="nav-link">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Kerjasama Eksternal</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('internal.index') }}" class="nav-link {{ Request::is('dokumen/internal') ? 'active' : (Request::is('dokumen/internal/*') ? 'active' : '') }}" class="nav-link">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Dokumen Internal</p>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- Sidebar Dokumen --}}
                @endif

                @if ($data_login->id_otoritas == 1 && $data_login->status_aktif == 1 || $data_login->id_otoritas == 3 && $data_login->status_aktif == 1)
                {{-- Sidebar Alat Medis --}}
                <li class="nav-item">
                    <a href="{{ route('alat_medis.index') }}" class="nav-link {{ Request::is('alat_medis') ? 'active' : (Request::is('alat_medis/*') ? 'active' : '') }}">
                    <p>Alat Medis</p>
                    </a>
                </li>
                {{-- Sidebar Alat Medis --}}
                {{-- Sidebar Alat Medis per Ruang --}}
                <li class="nav-item {{ (Request::is('alat_medis/create') || Request::is('alat_medis/edit/*')) ? '' : (Request::is('alat_medis/*') ? 'menu-open' : '') }}"> {{--bugfix tampilan menu dropdown saat dipilih--}}
                    <a href="#" class="nav-link {{Request::is('alat_medis/*') ? 'active' : ''}}">
                    <p>Alat Medis<i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('alat_medis_pendaftaran.index') }}" class="nav-link {{ Request::is('alat_medis/ruang/pendaftaran') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Pendaftaran</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_medis_farmasi.index') }}" class="nav-link {{ Request::is('alat_medis/ruang/farmasi') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Farmasi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_medis_igd.index') }}" class="nav-link {{ Request::is('alat_medis/ruang/igd') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>IGD</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_medis_iko.index') }}" class="nav-link {{ Request::is('alat_medis/ruang/iko') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>IKO</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_medis_kantor.index') }}" class="nav-link {{ Request::is('alat_medis/ruang/kantor') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Kantor</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_medis_kelas_1_vip.index') }}" class="nav-link {{ Request::is('alat_medis/ruang/kelas_1_vip') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Kelas 1 & VIP</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_medis_kelas_2_3.index') }}" class="nav-link {{ Request::is('alat_medis/ruang/kelas_2_3') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Kelas 2 & 3</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_medis_nakes_lain.index') }}" class="nav-link {{ Request::is('alat_medis/ruang/nakes_lain') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Nakes Lain</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_medis_kasir.index') }}" class="nav-link {{ Request::is('alat_medis/ruang/kasir') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Kasir</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_medis_laboratorium.index') }}" class="nav-link {{ Request::is('alat_medis/ruang/laboratorium') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Laboratorium</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_medis_poli.index') }}" class="nav-link {{ Request::is('alat_medis/ruang/poli') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Poli</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_medis_icu.index') }}" class="nav-link {{ Request::is('alat_medis/ruang/icu') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>ICU</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_medis_vk.index') }}" class="nav-link {{ Request::is('alat_medis/ruang/vk') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>VK</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_medis_sdm.index') }}" class="nav-link {{ Request::is('alat_medis/ruang/sdm') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>SDM</p>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- Sidebar Alat Medis per Ruang --}}

                {{-- Sidebar Alat Non-medis --}}
                <li class="nav-item">
                    <a href="{{ route('alat_non_medis.index') }}" class="nav-link {{ Request::is('alat_non_medis') ? 'active' : (Request::is('alat_non_medis/*') ? 'active' : '') }}">
                    <p>Alat Non-medis</p>
                    </a>
                </li>
                {{-- Sidebar Alat Non-medis --}}
                {{-- Sidebar Alat Non-medis per Ruang --}}
                <li class="nav-item {{ (Request::is('alat_non_medis/create') || Request::is('alat_non_medis/edit/*')) ? '' : (Request::is('alat_non_medis/*') ? 'menu-open' : '')}}"> {{--bugfix tampilan menu dropdown saat dipilih--}}
                    <a href="#" class="nav-link {{Request::is('alat_non_medis/*') ? 'active' : ''}}">
                    <p>Alat Non-medis<i class="fas fa-angle-left right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('alat_non_medis_pendaftaran.index') }}" class="nav-link {{ Request::is('alat_non_medis/ruang/pendaftaran') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Pendaftaran</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_non_medis_farmasi.index') }}" class="nav-link {{ Request::is('alat_non_medis/ruang/farmasi') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Farmasi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_non_medis_igd.index') }}" class="nav-link {{ Request::is('alat_non_medis/ruang/igd') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>IGD</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_non_medis_iko.index') }}" class="nav-link {{ Request::is('alat_non_medis/ruang/iko') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>IKO</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_non_medis_kantor.index') }}" class="nav-link {{ Request::is('alat_non_medis/ruang/kantor') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Kantor</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_non_medis_kelas_1_vip.index') }}" class="nav-link {{ Request::is('alat_non_medis/ruang/kelas_1_vip') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Kelas 1 & VIP</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_non_medis_kelas_2_3.index') }}" class="nav-link {{ Request::is('alat_non_medis/ruang/kelas_2_3') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Kelas 2 & 3</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_non_medis_nakes_lain.index') }}" class="nav-link {{ Request::is('alat_non_medis/ruang/nakes_lain') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Nakes Lain</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_non_medis_kasir.index') }}" class="nav-link {{ Request::is('alat_non_medis/ruang/kasir') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Kasir</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_non_medis_laboratorium.index') }}" class="nav-link {{ Request::is('alat_non_medis/ruang/laboratorium') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Laboratorium</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_non_medis_poli.index') }}" class="nav-link {{ Request::is('alat_non_medis/ruang/poli') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>Poli</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_non_medis_icu.index') }}" class="nav-link {{ Request::is('alat_non_medis/ruang/icu') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>ICU</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_non_medis_vk.index') }}" class="nav-link {{ Request::is('alat_non_medis/ruang/vk') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>VK</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('alat_non_medis_sdm.index') }}" class="nav-link {{ Request::is('alat_non_medis/ruang/sdm') ? 'active' : '' }}">
                            <i class="far fa-circle nav-icon"></i>
                            <p>SDM</p>
                            </a>
                        </li>
                    </ul>
                </li>
                {{-- Sidebar Alat Non-Medis per Ruang --}}
                @endif

                <li class="nav-item">
                    <a href="{{route('logout')}}" class="nav-link btn btn-sm btn-danger">
                    <i class="nav-icon fas fa-power-off"></i>
                    <p>
                        Logout
                        <!-- <span class="right badge badge-danger">New</span> -->
                    </p>
                    </a>
                </li>

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
