<nav class="navbar fixed-top shadow-lg navbar-expand-lg bg-light">
    <div class="container ">
        <a class="navbar-brand" href="/">
            <img src="/image/LOGOWEB.png" width="200" alt="" srcset="">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Profil <i class="bi bi-caret-down-fill menu-icon"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/sambutan">Sambutan Kepala Sekolah</a></li>
                        <li><a class="dropdown-item" href="/visimisi">Visi dan Misi</a></li>
                        <li><a class="dropdown-item" href="/sejarah">Sejarah</a></li>
                        <li><a class="dropdown-item" href="/struktur">Struktur Organisasi</a></li>
                        <li><a class="dropdown-item" href="/kepala">Profil Kepala Sekolah</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link" href="#" data-bs-auto-close="outside" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Keunggulan <i class="bi bi-caret-down-fill menu-icon"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('saranaprasarana') }}">Sarana dan Prasarana</a></li>
                        <li><a class="dropdown-item" href="{{ route('muatanlokal') }}">Muatan Lokal</a></li>
                        <li><a class="dropdown-item" href="{{ route('ekstra') }}">Ekstrakurikuler</a></li>

                    </ul>
                </li>

                <li class="nav-item">
                    @if(auth('siswa')->check())
                        <a class="nav-link text-danger" href="{{ route('logout.siswa') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-siswa-form').submit();">
                            Logout ({{ auth('siswa')->user()->nama }})
                        </a>

                        <form id="logout-siswa-form" action="{{ route('logout.siswa') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    @elseif(auth('web')->check())
                        <a class="nav-link text-danger" href="{{ route('logout.admin') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout Admin
                        </a>

                        <form id="logout-form" action="{{ route('logout.admin') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    @else
                        <a class="nav-link" href="/login">Login</a>
                    @endif
                </li>
            </ul>
        </div>
    </div>
</nav>
