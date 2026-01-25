<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('home') }}" class="brand-link">
        <img src="{{ asset('admin/dist/img/AdminLTELogo.png') }}" class="brand-image img-circle elevation-3">
        <span class="brand-text font-weight-light">SKPI 2026 (ITBU)</span>
    </a>

    <div class="sidebar">

        @auth
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('admin/dist/img/user2-160x160.jpg') }}" class="img-circle elevation-2">
            </div>
            <div class="info">
                <a href="#" class="d-block">{{ auth()->user()->name }}</a>
            </div>
        </div>
        @endauth

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column">

                <li class="nav-item menu-open">
                    <a href="#" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Starter Pages <i class="right fas fa-angle-left"></i></p>
                    </a>

                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Mata Kuliah</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('url-mahasiswa.index') }}" class="nav-link {{ request()->routeIs('url-mahasiswa.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Pemain Bola</p>
                            </a>
                        </li>



                        @auth
                        @if(auth()->user()->level == 'Admin')
                        <li class="nav-item">
                            <a href="{{ route('url-mahasiswa.index') }}" class="nav-link {{ request()->routeIs('url-mahasiswa.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Mahasiswa</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('url-dosen.index') }}" class="nav-link {{ request()->routeIs('url-dosen.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Dosen</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('url-kendaraan.index') }}" class="nav-link {{ request()->routeIs('url-kendaraan.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Kendaraan</p>
                            </a>
                        </li>

                        @elseif(auth()->user()->level == 'Mahasiswa')
                        <li class="nav-item">
                            <a href="{{ route('url-mahasiswa.index') }}" class="nav-link {{ request()->routeIs('url-mahasiswa.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Mahasiswa</p>
                            </a>
                        </li>

                        @elseif(auth()->user()->level == 'Dosen')
                        <li class="nav-item">
                            <a href="{{ route('url-dosen.index') }}" class="nav-link {{ request()->routeIs('url-dosen.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Dosen</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('url-kendaraan.index') }}" class="nav-link {{ request()->routeIs('url-kendaraan.*') ? 'active' : '' }}">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Kendaraan</p>
                            </a>
                        </li>
                        @endif
                        @endauth

                    </ul>
                </li>

                @auth
                <li class="nav-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link text-left">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>
                @endauth

            </ul>
        </nav>
    </div>
</aside>