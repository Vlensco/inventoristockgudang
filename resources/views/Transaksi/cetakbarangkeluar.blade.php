<!DOCTYPE html>
<html lang="en">

<body>

  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-theme="blue_theme" data-layout="vertical" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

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
                  <table style="width: 100%; border: 1px solid black; border-collapse: collapse; text-align: center;" class="table border table-striped table-bordered display text-nowrap">
                    <thead style="border: 1px solid black; border-collapse: collapse">
                      <tr style="border: 1px solid black; border-collapse: collapse">
                        <th style="border: 1px solid black; border-collapse: collapse" class="text-center">No</th>
                        <th style="border: 1px solid black; border-collapse: collapse" class="text-center">Nama Barang</th>
                        <th style="border: 1px solid black; border-collapse: collapse" class="text-center">Kategori</th>
                        <th style="border: 1px solid black; border-collapse: collapse" class="text-center">Jumlah Stock</th>
                        <th style="border: 1px solid black; border-collapse: collapse" class="text-center">Tanggal</th>
                        <th style="border: 1px solid black; border-collapse: collapse" class="text-center">Waktu</th>
                        <th style="border: 1px solid black; border-collapse: collapse" class="text-center">Customer</th>
                      </tr>
                    </thead>
                    <tbody style="border: 1px solid black; border-collapse: collapse">
                      <?php 
                      $no = 1;
foreach ($barangkeluar as $bk) { ?>
                      <tr style="border: 1px solid black; border-collapse: collapse">
                        <td class="text-center" style="border: 1px solid black; border-collapse: collapse">
                          <?= $no++; ?>
                        </td>
                        <td class="text-center" style="border: 1px solid black; border-collapse: collapse">
                          <?= $bk['barangkeluar_nama']; ?>
                        </td>
                        <td class="text-center" style="border: 1px solid black; border-collapse: collapse">
                          <?= $bk['barangkeluar_kategori']; ?>
                        </td>
                        <td class="text-center" style="border: 1px solid black; border-collapse: collapse">
                          <?= $bk['barangkeluar_jumlah']; ?>
                        </td>
                        <td class="text-center" style="border: 1px solid black; border-collapse: collapse">
                          <?= $bk['barangkeluar_tanggal']; ?>
                        </td>
                        <td class="text-center" style="border: 1px solid black; border-collapse: collapse">
                          <?= $bk['barangkeluar_waktu']; ?>
                        </td>
                        <td class="text-center" style="border: 1px solid black; border-collapse: collapse">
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
  @include('Resources.footer')
  <script>
  $(document).ready(function () {
    window.print();
    setTimeout(window.close, 500);
  });
</script>
</body>

</html>