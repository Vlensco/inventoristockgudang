<!DOCTYPE html>
<html lang="en">

<head>

  @include('Resources.head')

</head>

<body>

  @include('Resources.preloader')

  <div class="preloader">
    <img src="/modernize/bootstrap/package/dist/images/logos/favicon.ico" alt="loader" class="lds-ripple img-fluid" />
  </div>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <div
      class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <a href="/login" class="text-nowrap logo-img text-center d-block mb-5 w-100">
                  <img src="/modernize/bootstrap/package/dist/images/logos/logo_tulisan.jpg" width="180" alt="">
                </a>
                <form action="/login" method="POST" enctype="multipart/form-data">
                  @csrf
                  <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                  <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="username" name="username" class="form-control">
                  </div>
                  <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                  </div>
                  <button class="btn btn-primary w-100 py-8 mb-4 rounded-2">Login</button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!--  Import Js Files -->
  <script src="/modernize/bootstrap/package/dist/libs/jquery/dist/jquery.min.js"></script>
  <script src="/modernize/bootstrap/package/dist/libs/simplebar/dist/simplebar.min.js"></script>
  <script src="/modernize/bootstrap/package/dist/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <!--  core files -->
  <script src="/modernize/bootstrap/package/dist/js/app.min.js"></script>
  <script src="/modernize/bootstrap/package/dist/js/app.init.js"></script>
  <script src="/modernize/bootstrap/package/dist/js/app-style-switcher.js"></script>
  <script src="/modernize/bootstrap/package/dist/js/sidebarmenu.js"></script>

  <script src="/modernize/bootstrap/package/dist/js/custom.js"></script>
</body>

</html>