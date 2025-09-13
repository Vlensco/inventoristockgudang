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

    <div class="container-fluid">
      <section class="datatables">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="mb-2">
                  <h3 class="fw-semibold mb-8" style="text-align: center">Stock Barang</h3>
                  <button data-bs-toggle="modal" data-bs-target="#addStockBarangModal" id="btn-add-contact"
                    class="btn btn-info float-end">
                    <i class="ti ti-plus fs-5"></i> Add Stock Barang
                  </button>
                </div>
                <div class="table-responsive mt-3">
                   <!-- <table id="file_export1" class="table border table-striped table-bordered display text-nowrap"> -->
                   <table id="config-table" class="table border table-striped table-bordered display text-nowrap">
                    <thead>
                      <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Nama Barang</th>
                        <th class="text-center">Jumlah Stock</th>
                        <th class="text-center">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php 
                      $no = 1;
foreach ($daftarStock as $ds) { ?>
                      <tr>
                        <td class="text-center">
                          <?= $no++; ?>
                        </td>
                        <td class="text-center">
                          <?=  $namaKategori . " " . $ds['nama_stock']; ?>
                        </td>
                        <td class="text-center">
                          <?= $ds['jumlah_stock']; ?>
                        <td class="d-flex justify-content-center">
                          <a href="/kategori/stock/<?= $idkategori;?>/edit/<?= $ds['id_stock']; ?>"
                          class="btn btn-sm text-warning"><i class="ti ti-pencil fs-5"></i></a>
                          <a href="/kategori/stock/<?= $idkategori;?>/detail/<?= $ds['id_stock']; ?>"
                            class="btn btn-sm text-info"><i class="ti ti-eye fs-5"></i></a>
                        </td>
                      </tr>
                      <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
        <a href="/kategori" class="btn btn-primary">Back</a>
      </section>
    </div>
    <div class="dark-transparent sidebartoggler"></div>
    <div class="dark-transparent sidebartoggler"></div>
  </div>


  <div class="modal fade" id="addStockBarangModal" tabindex="-1" role="dialog"
          aria-labelledby="addStockBarangModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header d-flex align-items-center">
                <h5 class="modal-title">New Stock Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="add-contact-box">
                  <div class="add-contact-content">
                    <form id="addStockBarangModalTitle" method="POST" action="addstockbarang">
                      @csrf
                      <input type="hidden" name="stock_kategori" value="<?= $idkategori; ?>">
                      <div class="row">
                        <div class="col-md-6">
                          <div class="mb-3">
                            <input type="text" name="nama_stock" class="form-control" placeholder="<?= $namaKategori; ?>" />
                            <span class="validation-text text-danger"></span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <input type="number" name="jumlah_stock" class="form-control"
                              placeholder="Jumlah Awal" />
                            <span class="validation-text text-danger"></span>
                          </div>
                        </div>
                      </div>
                      <!-- <div class="row">
                        <div class="col-md-12">
                          <div class="mb-3">
                            <input type="text" name="customer_alamat" class="form-control" placeholder="Alamat" />
                          </div>
                        </div>
                      </div> -->
                      <div class="modal-footer">
                        <button id="btn-add" class="btn btn-success rounded-pill px-4" type="submit">Add</button>
                        <button class="btn btn-danger rounded-pill px-4" data-bs-dismiss="modal" type="reset"> Discard
                        </button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

  @include('Resources.searchbar')

  @include('Resources.customizer')

  @include('Resources.footer')

  <script>
    $(document).ready(function () {
      <?php if (session()->has('icon')) { ?>
      Swal.fire({
        icon: '<?= session('icon'); ?>',
        title: '<?= session('title'); ?>',
        text: '<?= session('message'); ?>'
      })
      <?php } ?>
    })
  </script>

</body>

</html>