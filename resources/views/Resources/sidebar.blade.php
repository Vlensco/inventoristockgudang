<!-- Sidebar Start -->
<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="/" class="text-nowrap logo-img">
                <img style="margin-top: 20px" src="/modernize/bootstrap/package/dist/images/logos/logo_tulisan.jpg" class="dark-logo" width="180"
                    alt="" />
                <img src="/modernize/bootstrap/package/dist/images/logos/light-logo.svg" class="light-logo" width="180"
                    alt="" />
            </a>
            <div class="close-btn d-lg-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                <i class="ti ti-x fs-8 text-muted"></i>
            </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar>
            <?php 
            
            if (Session::get('role')=='karyawan') { ?>
                @include('Resources.sidebarkaryawan')
            <?php }elseif (Session::get('role')=='manajer') { ?>
                @include('Resources.sidebarmanajer')
            <?php }elseif (Session::get('role')=='supervisor') { ?>
                @include('Resources.sidebarsupervisor')
            <?php }
            
            ?>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>
<!--  Sidebar End -->