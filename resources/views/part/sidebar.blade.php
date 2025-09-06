<ul class="navbar-nav sidebar sidebar-light accordion border-right" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center bg-success justify-content-center" href="/home">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('/img/logo.png') }}">
        </div>
        <div class="sidebar-brand-text mx-3">E-Perpustakaan Dilmilti 3 SBY</div>
    </a>
    <hr class="sidebar-divider my-0">
    <li class="nav-item">
        <a class="nav-link" href="/home">
            <i class="fa-solid fa-house"></i>
            <span>Home</span></a>
    </li>
    <hr class="sidebar-divider">
    <div class="sidebar-heading">
        Features

    </div>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBootstrap" aria-expanded="true" aria-controls="collapseBootstrap">
            <i class="fa-solid fa-book"></i>
            <span>Buku</span>
        </a>
        <div id="collapseBootstrap" class="collapse" aria-labelledby="headingBootstrap" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Buku</h6>
                <a class="collapse-item" href="/buku">Lihat Semua Buku</a>

                @if (Auth::user()->isAdmin == 1)
                <a class="collapse-item" href="/buku/create">Tambah Buku</a>
                @endif

            </div>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseEbook" aria-expanded="true" aria-controls="collapseEbook">
            <i class="fa-solid fa-book"></i>
            <span>Ebook</span>
        </a>
        <div id="collapseEbook" class="collapse" aria-labelledby="headingBootstrap" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Ebook</h6>
                <a class="collapse-item" href="/ebook">Lihat Semua Ebook</a>

                @if (Auth::user()->isAdmin == 1)
                <a class="collapse-item" href="/ebook/create">Tambah Ebook</a>
                @endif

            </div>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseKategori" aria-expanded="true" aria-controls="collapseKategori">
            <i class="fa-solid fa-book-open"></i>
            <span>Kategori</span>
        </a>
        <div id="collapseKategori" class="collapse" aria-labelledby="headingForm" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Kategori</h6>
                <a class="collapse-item" href="/kategori">Lihat Kategori</a>

                @if (Auth::user()->isAdmin == 1)
                <a class="collapse-item" href="/kategori/create">Tambah Kategori</a>
                @endif

            </div>
        </div>
    </li>

    @if (Auth::user()->isAdmin == 1)
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAnggota" aria-expanded="true" aria-controls="collapseAnggota">
            <i class="fa-solid fa-users"></i>
            <span>Anggota</span>
        </a>
        <div id="collapseAnggota" class="collapse" aria-labelledby="headingTable" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Anggota</h6>
                <a class="collapse-item" href="/anggota">Lihat Anggota</a>
                <a class="collapse-item" href="/anggota/create">Tambah Anggota</a>
            </div>
        </div>
    </li>
    @endif

    @if (Auth::user()->isAdmin == 1)
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePeminjam" aria-expanded="true" aria-controls="collapsePeminjam">
            <i class="fa-solid fa-user-pen"></i>
            <span>Peminjaman</span>
        </a>
        <div id="collapsePeminjam" class="collapse" aria-labelledby="headingPeminjam" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Peminjaman</h6>
                <a class="collapse-item" href="/peminjaman">Riwayat Peminjaman</a>
                <a class="collapse-item" href="/peminjaman/create">Tambahkan Peminjaman</a>
                <a class="collapse-item" href="/pengembalian">Kembalikan Buku</a>
            </div>
        </div>
    </li>
    @endif

    @if (Auth::user()->isAdmin == 0)
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePeminjam" aria-expanded="true" aria-controls="collapsePeminjam">
            <i class="fas fa-fw fa-table"></i>
            <span>Pinjaman Buku</span>
        </a>
        <div id="collapsePeminjam" class="collapse" aria-labelledby="headingPeminjam" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Pinjam Buku</h6>
                <a class="collapse-item" href="/peminjaman">Pinjaman Saya</a>
            </div>
        </div>
    </li>
    @endif

    @if (Auth::user()->isAdmin == 1 )
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseAdmin" aria-expanded="true" aria-controls="collapseAdmin">
            <i class="fa-solid fa-shield-halved"></i>
            <span>Menu Admin</span>
        </a>
        <div id="collapseAdmin" class="collapse" aria-labelledby="headingTable" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Admin</h6>
                <a class="collapse-item" href="/admin">Lihat Admin</a>
                <a class="collapse-item" href="/admin/create">Tambah Admin</a>
            </div>
        </div>
    </li>
    @endif


</ul>