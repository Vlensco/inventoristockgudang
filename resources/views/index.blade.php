<!DOCTYPE html>
<html lang="en">

@include('Resources.head')
@php
  use Carbon\Carbon;
  Carbon::setLocale('id');
@endphp

<body>

  @include('Resources.preloader')

  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

    @include('Resources.sidebar')

    @include('Resources.header')

    <div class="container-fluid">
      <!--  Owl carousel -->
      <div class="owl-carousel counter-carousel owl-theme">
        <div class="item">
          <div class="card border-0 zoom-in bg-light-primary shadow-none">
            <div class="card-body">
              <div class="text-center">
                <img src="/modernize/bootstrap/package/dist/images/svgs/icon-inbox.svg" width="50" height="50"
                  class="mb-3" alt="" />
                <p class="fw-semibold fs-3 text-primary mb-1"> Jumlah Kategori </p>
                <h5 class="fw-semibold text-primary mb-0"><?= $jumlahKategori ?></h5>
              </div>
            </div>
          </div>
        </div>
        <div class="item">
          <div class="card border-0 zoom-in bg-light-warning shadow-none">
            <div class="card-body">
              <div class="text-center">
                <img src="/modernize/bootstrap/package/dist/images/svgs/icon-briefcase.svg" width="50" height="50"
                  class="mb-3" alt="" />
                <p class="fw-semibold fs-3 text-warning mb-1">Jumlah Produk</p>
                <h5 class="fw-semibold text-warning mb-0"><?= $jumlahProduk ?></h5>
              </div>
            </div>
          </div>
        </div>
        <div class="item">
          <div class="card border-0 zoom-in bg-light-primary shadow-none">
            <div class="card-body">
              <div class="text-center">
                <img src="/modernize/bootstrap/package/dist/images/svgs/icon-wallet.svg" width="50" height="50"
                  class="mb-3" alt="" />
                <p class="fw-semibold fs-3 text-primary mb-1"> Buying </p>
                <h5 class="fw-semibold text-primary mb-0"><?= $jumlahBarangMasuk ?></h5>
              </div>
            </div>
          </div>
        </div>
        <div class="item">
          <div class="card border-0 zoom-in bg-light-warning shadow-none">
            <div class="card-body">
              <div class="text-center">
                <img src="/modernize/bootstrap/package/dist/images/svgs/icon-dd-cart.svg" width="50" height="50"
                  class="mb-3" alt="" />
                <p class="fw-semibold fs-3 text-warning mb-1">Selling</p>
                <h5 class="fw-semibold text-warning mb-0"><?= $jumlahBarangKeluar ?></h5>
              </div>
            </div>
          </div>
        </div>
        <div class="item">
          <div class="card border-0 zoom-in bg-light-primary shadow-none">
            <div class="card-body">
              <div class="text-center">
                <img src="/modernize/bootstrap/package/dist/images/svgs/icon-user-male.svg" width="50" height="50"
                  class="mb-3" alt="" />
                <p class="fw-semibold fs-3 text-primary mb-1"> Customer </p>
                <h5 class="fw-semibold text-primary mb-0"><?= $jumlahCustomer ?></h5>
              </div>
            </div>
          </div>
        </div>
        <div class="item">
          <div class="card border-0 zoom-in bg-light-warning shadow-none">
            <div class="card-body">
              <div class="text-center">
                <img src="/modernize/bootstrap/package/dist/images/svgs/icon-box.svg" width="50" height="50"
                  class="mb-3" alt="" />
                <p class="fw-semibold fs-3 text-warning mb-1">Supplier</p>
                <h5 class="fw-semibold text-warning mb-0"><?= $jumlahSupplier ?></h5>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="container-fluid" style="margin-top : -100px">
      <section class="datatables">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-body">
                <div class="mb-2">
                  <h3 class="fw-semibold mb-8" style="text-align: center">Last Update Inventory</h>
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
                                      <div class="table-responsive mt-3">
                                        <table class="table border table-striped table-bordered display text-nowrap">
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
                                                <?= $bm['nama_stock']; ?>
                                              </td>
                                              <td class="text-center">
                                                <?= $bm['nama_kategori']; ?>
                                              </td>
                                              <td class="text-center">
                                                <?= $bm['barangmasuk_jumlah']; ?>
                                              </td>
                                              <td class="text-center">
                                                <?= Carbon::parse($bm['barangmasuk_tanggal'])->translatedFormat('j F Y'); ?>
                                              </td>
                                              <td class="text-center">
                                                <?= Carbon::parse($bm['barangmasuk_waktu'])->format('H:i'); ?>
                                              </td>
                                              <td class="text-center">
                                                <?= $bm['supplier_nama']; ?>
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
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="tab-content mt-2">
                      <div class="tab-pane active p-3" id="navpill-22" role="tabpanel">
                        <div class="row">
                          <div class="col-12">
                            <section class="datatables">
                              <div class="row">
                                <div class="col-12">
                                  <div class="card">
                                    <div class="card-body">
                                      <div class="table-responsive mt-3">
                                        <table class="table border table-striped table-bordered display text-nowrap">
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
                                                <?= $bk['nama_stock']; ?>
                                              </td>
                                              <td class="text-center">
                                                <?= $bk['nama_kategori']; ?>
                                              </td>
                                              <td class="text-center">
                                                <?= $bk['barangkeluar_jumlah']; ?>
                                              </td>
                                              <td class="text-center">
                                                <?= Carbon::parse($bk['barangkeluar_tanggal'])->translatedFormat('j F Y'); ?>
                                              </td>
                                              <td class="text-center">
                                                <?= Carbon::parse($bk['barangkeluar_waktu'])->format('H:i'); ?>
                                              </td>
                                              <td class="text-center">
                                                <?= $bk['customer_nama']; ?>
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
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
      </section>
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