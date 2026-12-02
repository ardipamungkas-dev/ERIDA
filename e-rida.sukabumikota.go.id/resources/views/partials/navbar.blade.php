<header id="header" class="header d-flex align-items-center sticky-top shadow-sm" data-aos="fade-down" data-aos-delay="100">
    <div class="container-fluid container-xl d-flex align-items-center justify-content-between">

        <a href="/" class="logo d-flex align-items-center me-auto">
            <img src="{{ asset('assets/img/erida.png') }}" alt="Logo E-Rida" style="max-height: 40px;">
            <span class="d-none d-sm-block fw-bold ms-2" style="font-size: 1.2rem; color: var(--maroon-dark); font-family: sans-serif;">
                E-Rida
            </span>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                {{-- HOME --}}
                <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>

                {{-- PROFILE --}}
                <li class="dropdown">
                    <a href="#" class="{{ request()->routeIs('Profil.*') ? 'active' : '' }}">
                        <span>Profile</span> <i class="bi bi-chevron-down toggle-dropdown"></i>
                    </a>
                    <ul>
                        <li><a href="{{ route('Profil.Definisi') }}">Definisi</a></li>
                        <li><a href="{{ route('Profil.SelayangPandang') }}">Selayang Pandang</a></li>
                        <li><a href="{{ route('Profil.StrukturOrganisasi') }}">Struktur Organisasi</a></li>
                    </ul>
                </li>

                {{-- INFORMASI --}}
                <li class="dropdown">
                    <a href="#" class="{{ request()->routeIs('Informasi.*') ? 'active' : '' }}">
                        <span>Informasi</span> <i class="bi bi-chevron-down toggle-dropdown"></i>
                    </a>
                    <ul>
                        <li><a href="{{ route('Informasi.Regulasi') }}">Regulasi</a></li>
                        <li><a href="{{ route('Informasi.SOP') }}">SOP Kelitbangan</a></li>
                        <li><a href="{{ route('Informasi.Rinduk') }}">Rinduk Kota Sukabumi</a></li>
                        <li><a href="{{ route('Informasi.Agenda') }}">Agenda Kegiatan</a></li>
                        <li><a href="{{ route('Informasi.Berita') }}">Berita</a></li>
                    </ul>
                </li>

                {{-- KELITBANGAN --}}
                <li class="dropdown">
                    <a href="#" class="{{ request()->routeIs('Kelitbangan.*') ? 'active' : '' }}">
                        <span>Kelitbangan</span> <i class="bi bi-chevron-down toggle-dropdown"></i>
                    </a>
                    <ul>
                        <li><a href="{{ route('Kelitbangan.DataIndeks') }}">Data Indeks</a></li>
                        <li><a href="{{ route('Kelitbangan.Hasilpenelitian') }}">Hasil Kajian</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="{{ request()->routeIs('Inovasi.*') ? 'active' : '' }}">
                        <span>Inovasi</span> <i class="bi bi-chevron-down toggle-dropdown"></i>
                    </a>
                    <ul>
                    <li><a href="{{ route('Inovasi') }}" class="{{ request()->is('inovasi') ? 'active' : '' }}">Inovasi</a></li>
                    <li><a href="{{ route('InovDaerah') }}" class="{{ request()->is('inovDaerah') ? 'active' : '' }}">Inovasi Daerah</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#" class="{{ request()->routeIs('Galeri.*') ? 'active' : '' }}">
                        <span>Galeri</span> <i class="bi bi-chevron-down toggle-dropdown"></i>
                    </a>
                    <ul>
                        <li><a href="{{ route('Galeri.Gambar') }}">Foto</a></li>
                        <li><a href="{{ route('Galeri.Video') }}">Video</a></li>
                    </ul>
                </li>

                <li class="dropdown">
                    <a href="#" class="{{ request()->routeIs('ForumKomunikasi.*') ? 'active' : '' }}">
                        <span>Forum</span> <i class="bi bi-chevron-down toggle-dropdown"></i>
                    </a>
                    <ul>
                        <li><a href="{{ route('ForumKomunikasi.UsulanKajian') }}">Usulan Kajian</a></li>
                        <li><a href="{{ route('ForumKomunikasi.UsulanIde') }}">Usulan Ide Inovasi</a></li>
                    </ul>
                </li>

                <li><a href="{{ route('Dokumen.Index') }}" class="{{ request()->is('dokumen') ? 'active' : '' }}">Dokumen</a></li>

              {{-- TUGAS LAIN --}}
<li class="dropdown">
    {{-- Hapus request()->routeIs('tugas.*') agar tidak selalu aktif --}}
    {{-- Atau ganti dengan logika yang lebih spesifik --}}
    <a href="#" class="{{ request()->routeIs('tugas.*') ? 'active' : '' }}">
        <span>Tugas Lain</span> <i class="bi bi-chevron-down toggle-dropdown"></i>
    </a>
    <ul>
        <li><a href="{{ route('tugas.dayasaingdaerah') }}" class="{{ request()->routeIs('tugas.dayasaingdaerah') ? 'active' : '' }}">Indeks Daya Saing Daerah</a></li>
        <li><a href="{{ route('tugas.inovdaerah') }}" class="{{ request()->routeIs('tugas.inovdaerah') ? 'active' : '' }}">Indeks Inovasi Daerah</a></li>
        <li><a href="{{ route('tugas.pengelola') }}" class="{{ request()->routeIs('tugas.pengelola') ? 'active' : '' }}">Indeks Pengelolaan Keuangan</a></li>
    </ul>
</li>
            </ul>
        </nav>

        <div class="d-flex align-items-center">
            
            <i class="mobile-nav-toggle d-xl-none bi bi-list ms-3"></i>
        </div>

    </div>
</header>