<!DOCTYPE html>
<html lang="en">

@include('Resources.head')

<body>

  @include('Resources.preloader')

  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

    @include('Resources.sidebar')

    @include('Resources.header')

    <div class="content-body">

      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-body">
                <div class="mt-5 d-flex justify-content-between">
                  <h3 class="fw-semibold mb-8" style="text-align: left">Edit Stock Barang</h3>
                </div>
                <div class="basic-form">
                  <form action="/updatestock" method="POST">
                    @csrf
                    <input type="hidden" name="id_stock" value="<?= $stock->id_stock ?>">
                    <input type="hidden" name="id_kategori" value="<?= $idKategori ?>">
                    <!-- panggil id kategori nya yg udah di return tadi. simpan kedalam input hidden -->
                    <div class="row">
                      <div class="col-12 mt-4">
                        <input required type="text" name="nama_stock" class="form-control" placeholder="Nama Stock"
                          value="<?= $stock->nama_stock?>">
                      </div>
                      <div class="col-12 mt-4">
                        <input required type="number" name="jumlah_stock" class="form-control"
                          placeholder="Jumlah Stock" value="<?= $stock->jumlah_stock?>" readonly>
                      </div>
                    </div>
                    <a href="<?= $backUrl?>" class="btn btn-primary mt-4">Back</a>
                    <button class="btn btn-primary mt-4" type="submit">Submit</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="dark-transparent sidebartoggler"></div>
  <div class="dark-transparent sidebartoggler"></div>

  @include('Resources.searchbar')

  @include('Resources.customizer')

  @include('Resources.footer')

</body>

</html>