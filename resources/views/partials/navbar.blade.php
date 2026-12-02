<nav class="navbar navbar-expand-lg navbar-dark bg-kursusku shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            KursusKu
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                {{-- BERANDA --}}
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>

                {{-- PENDAFTARAN PUBLIK --}}
                <li class="nav-item">
                    <a class="nav-link"
                       href="{{ route('public-registration.create') }}">
                        Daftar Kursus
                    </a>
                </li>

                @auth

                    {{-- MENU KHUSUS ADMIN DAN OPERATOR --}}
                    @if(in_array(auth()->user()->role, ['admin', 'operator']))

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('courses.index') }}">
                                Lihat Kursus
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('courses.create') }}">
                                Tambah Kursus
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('participants.index') }}">
                                Data Peserta
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('enrollments.create') }}">
                                Pendaftaran
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('enrollments.index') }}">
                                Data Pendaftaran
                            </a>
                        </li>

                    @endif

                    {{-- MENU KHUSUS ADMIN --}}
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('users.index') }}">
                                Manajemen Pengguna
                            </a>
                        </li>
                    @endif

                    {{-- MENU SEMUA PENGGUNA LOGIN --}}
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('profile') }}">
                            Profil
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="btn btn-outline-light btn-sm">
                                Logout
                            </button>
                        </form>
                    </li>

                @else

                    {{-- MENU PENGUNJUNG --}}
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-light btn-sm"
                           href="{{ route('login') }}">
                            Login
                        </a>
                    </li>

                @endauth

            </ul>
        </div>
    </div>
</nav>
