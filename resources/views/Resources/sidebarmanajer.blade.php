<ul id="sidebarnav">
    <li class="nav-small-cap">
        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
        <span class="hide-menu">Home</span>
    </li>

    <li class="sidebar-item">
        <a class="sidebar-link {{ Request::is('/') ? 'active' : '' }}" href="/" aria-expanded="false">
            <span>
                <i class="ti ti-aperture"></i>
            </span>
            <span class="hide-menu">Dashboard</span>
        </a>
    </li>
    <li class="sidebar-item">
        <a class="sidebar-link {{ Request::is('kategori*') ? 'active' : '' }}" href="/kategori" aria-expanded="false">
            <span>
                <i class='bx bx-category' style="font-size: 1.5em;"></i>
            </span>
            <span class="hide-menu">Kategori</span>
        </a>
    </li>
    <li class="sidebar-item">
        <a class="sidebar-link {{ Request::is('customer*') ? 'active' : '' }}" href="/customer" aria-expanded="false">
            <span>
                <i class="ti ti-user"></i>
            </span>
            <span class="hide-menu">Customer</span>
        </a>
    </li>
    <li class="sidebar-item">
        <a class="sidebar-link {{ Request::is('supplier*') ? 'active' : '' }}" href="/supplier" aria-expanded="false">
            <span>
                <i class="ti ti-package"></i>
            </span>
            <span class="hide-menu">Supplier</span>
        </a>
    </li>
    <li class="sidebar-item">
        <a class="sidebar-link has-arrow {{ Request::is('transaksi*') ? 'active' : '' }}" href="#" aria-expanded="false">
            <span class="d-flex">
                <i class='bx bx-wallet' style="font-size: 1.5em;"></i>
            </span>
            <span class="hide-menu">Transaksi</span>
        </a>
        <ul aria-expanded="false" class="collapse first-level">
            <li class="sidebar-item">
                <a href="/transaksi/barangmasuk" class="sidebar-link {{ Request::is('transaksi/barangmasuk*') ? 'active' : '' }}">
                    <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                    </div>
                    <span class="hide-menu">Barang Masuk</span>
                </a>
            </li>
            <li class="sidebar-item">
                <a href="/transaksi/barangkeluar" class="sidebar-link {{ Request::is('transaksi/barangkeluar*') ? 'active' : '' }}">
                    <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                    </div>
                    <span class="hide-menu">Barang Keluar</span>
                </a>
            </li>
        </ul>
    </li>
    <li class="nav-small-cap">  
        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
        <span class="hide-menu">Other</span>
    </li>
    <li class="sidebar-item">
        <a class="sidebar-link has-arrow {{ Request::is('settings*') ? 'active' : '' }}" href="#" aria-expanded="false">
            <span class="d-flex">
                <i class="ti ti-settings"></i>
            </span>
            <span class="hide-menu">Settings</span>
        </a>
        <ul aria-expanded="false" class="collapse first-level">
            <li class="sidebar-item">
                <a href="/settings/user" class="sidebar-link {{ Request::is('/settings/user*') ? 'active' : '' }}">
                    <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                    </div>
                    <span class="hide-menu">User</span>
                </a>
            </li>
        </ul>
    </li>
</ul>
