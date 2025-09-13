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
      <div class="mb-2 d-flex justify-content-between">
        <h3 class="fw-semibold mb-8" style="text-align: left">Detail Stock <??></h3>
      </div>
          <div class="card">
                  <div class="card-body">
                      <div class="mb-3 row">
                        <label
                          class="col-md-2 col-form-label"
                          >Nama Stock</label
                        >
                        <div class="col-md-10">
                          <input
                            class="form-control"
                            type="text"
                            value="<?= $namaStock . " " . $detailStock->nama_stock?>" readonly
          id="example-text-input"
          />
      </div>
    </div>
    <div class="mb-3 row">
      <label class="col-md-2 col-form-label">Jumlah Stock</label>
      <div class="col-md-10">
        <input class="form-control" type="search" value="<?= $detailStock->jumlah_stock?>" readonly
          id="example-search-input" />
      </div>
    </div>
    <div class="mb-3 row">
      <label for="example-email-input" class="col-md-2 col-form-label">Kategori</label>
      <div class="col-md-10">
        <input class="form-control" type="email" value="<?= $detailStock->nama_kategori?>" readonly
          id="example-email-input" />
      </div>
    </div>
  </div>
  </div>


  <div class="card">
    <div class="card-body">
      <ul class="nav nav-pills flex-column flex-sm-row mt-6" role="tablist">
        <li class="nav-item flex-sm-fill text-sm-center">
          <a class="nav-link active" data-bs-toggle="tab" href="#navpill-11" role="tab">
            <span>Barang Masuk</span>
          </a>
        </li>
        <li class="nav-item flex-sm-fill text-sm-center">
          <a class="nav-link" data-bs-toggle="tab" href="#navpill-22" role="tab">
            <span>Barang Keluar</span>
          </a>
        </li>
      </ul>
      <!-- Tab panes -->
      <div class="tab-content mt-2">
        <div class="tab-pane active p-3" id="navpill-11" role="tabpanel">
          <div class="row">
            <div class="col-12">
              <section class="datatables">
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-body">
                        <div class="mb-2">
                          <h3 class="fw-semibold mb-8" style="text-align: center">Stock Barang Masuk</h3>
                        </div>
                        <div class="table-responsive mt-3">
                          <!-- <table id="file_export1" class="table border table-striped table-bordered display text-nowrap"> -->
                          <table id="config-table"
                            class="table border table-striped table-bordered display text-nowrap">
                            <thead>
                              <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Nama Barang</th>
                                <th class="text-center">Kategori</th>
                                <th class="text-center">Jumlah Stock</th>
                                <th class="text-center">Tanggal</th>
                                <th class="text-center">Waktu</th>
                                <th class="text-center">Supplier</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php 
                      $no = 1;
foreach ($barangmasuk as $bm) { ?>
                              <tr>
                                <td class="text-center">
                                  <?= $no++; ?>
                                </td>
                                <td class="text-center">
                                  <?= $bm['barangmasuk_nama']; ?>
                                </td>
                                <td class="text-center">
                                  <?= $bm['barangmasuk_kategori']; ?>
                                </td>
                                <td class="text-center">
                                  <?= $bm['barangmasuk_jumlah']; ?>
                                </td>
                                <td class="text-center">
                                  <?= $bm['barangmasuk_tanggal']; ?>
                                </td>
                                <td class="text-center">
                                  <?= $bm['barangmasuk_waktu']; ?>
                                </td>
                                <td class="text-center">
                                  <?= $bm['barangmasuk_supplier']; ?>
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
                <a href="/kategori/stock/<?= $detailStock->id_kategori;?>/" class="btn btn-primary">Back</a>
              </section>
            </div>
          </div>
        </div>

        <div class="tab-pane p-3" id="navpill-22" role="tabpanel">
          <div class="row">
            <div class="col-12">
              <section class="datatables">
                <div class="row">
                  <div class="col-12">
                    <div class="card">
                      <div class="card-body">
                        <div class="mb-2">
                          <h3 class="fw-semibold mb-8" style="text-align: center">Stock Barang Keluar</h3>
                        </div>
                        <div class="table-responsive mt-3">
                          <table id="config-table2"
                            class="table border table-striped table-bordered display text-nowrap">
                            <thead>
                              <tr>
                                <th class="text-center">No</th>
                                <th class="text-center">Nama Barang</th>
                                <th class="text-center">Kategori</th>
                                <th class="text-center">Jumlah Stock</th>
                                <th class="text-center">Tanggal</th>
                                <th class="text-center">Waktu</th>
                                <th class="text-center">Customer</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php 
                            $no = 1;
foreach ($barangkeluar as $bk) { ?>
                              <tr>
                                <td class="text-center">
                                  <?= $no++; ?>
                                </td>
                                <td class="text-center">
                                  <?= $bk['barangkeluar_nama']; ?>
                                </td>
                                <td class="text-center">
                                  <?= $bk['barangkeluar_kategori']; ?>
                                </td>
                                <td class="text-center">
                                  <?= $bk['barangkeluar_jumlah']; ?>
                                </td>
                                <td class="text-center">
                                  <?= $bk['barangkeluar_tanggal']; ?>
                                </td>
                                <td class="text-center">
                                  <?= $bk['barangkeluar_waktu']; ?>
                                </td>
                                <td class="text-center">
                                  <?= $bk['barangkeluar_customer']; ?>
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
              </section>
              <a href="/kategori/stock/<?= $detailStock->id_kategori;?>/" class="btn btn-primary">Back</a>
            </div>
            <div class="dark-transparent sidebartoggler"></div>
            <div class="dark-transparent sidebartoggler"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
  </div>


  <div class="dark-transparent sidebartoggler"></div>
  <div class="dark-transparent sidebartoggler"></div>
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