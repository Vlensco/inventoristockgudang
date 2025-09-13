<ul id="sidebarnav"> 
    <!-- Home -->
    <li class="nav-small-cap">
        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
        <span class="hide-menu">Home</span>
    </li>

    <!-- Dashboard -->
    <li class="sidebar-item">
        <a class="sidebar-link {{ Request::is('/') ? 'active' : '' }}" href="/" aria-expanded="false">
            <span>
                <i class="ti ti-aperture"></i>
            </span>
            <span class="hide-menu">Dashboard</span>
        </a>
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

    <!-- Laporan -->
    <li class="sidebar-item {{ Request::is('laporan*') ? 'active' : '' }}">
        <a class="sidebar-link has-arrow" href="#" aria-expanded="false">
            <span class="d-flex">
                <i class='bx bxs-report' style="font-size: 1.5em;"></i>
            </span>
            <span class="hide-menu">Laporan</span>
        </a>
        <ul aria-expanded="false" class="collapse first-level">
            <li class="sidebar-item {{ Request::is('laporan/barangmasuk') ? 'active' : '' }}">
                <a href="/laporan/barangmasuk" class="sidebar-link">
                    <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                    </div>
                    <span class="hide-menu">Barang Masuk</span>
                </a>
            </li>
            <li class="sidebar-item {{ Request::is('laporan/barangkeluar') ? 'active' : '' }}">
                <a href="/laporan/barangkeluar" class="sidebar-link">
                    <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                    </div>
                    <span class="hide-menu">Barang Keluar</span>
                </a>
            </li>
            <li class="sidebar-item {{ Request::is('laporan/customer') ? 'active' : '' }}">
                <a href="/laporan/customer" class="sidebar-link">
                    <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                    </div>
                    <span class="hide-menu">Customer</span>
                </a>
            </li>
            <li class="sidebar-item {{ Request::is('laporan/supplier') ? 'active' : '' }}">
                <a href="/laporan/supplier" class="sidebar-link">
                    <div class="round-16 d-flex align-items-center justify-content-center">
                        <i class="ti ti-circle"></i>
                    </div>
                    <span class="hide-menu">Supplier</span>
                </a>
            </li>
        </ul>
    </li>
</ul>
