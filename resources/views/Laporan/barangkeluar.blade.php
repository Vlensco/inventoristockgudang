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
                  <h3 class="fw-semibold mb-8" style="text-align: center">Stock Barang Keluar</h3>
                </div>
                <div class="table-responsive mt-3">
                  <a href="/laporan/barangkeluar/cetak" target="_blank" class="btn btn-primary mb-2" id="btn-print"><i class="ti ti-printer"></i> Print</a>
                  <table id="config-table" class="table border table-striped table-bordered display text-nowrap">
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
    </div>
    <div class="dark-transparent sidebartoggler"></div>
    <div class="dark-transparent sidebartoggler"></div>
  </div>

  @include('Resources.searchbar')

  @include('Resources.customizer')

  @include('Resources.footer')


</body>

</html>