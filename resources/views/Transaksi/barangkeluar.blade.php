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
                  <button data-bs-toggle="modal" data-bs-target="#addBarangKeluarModal" id="btn-add-contact"
                    class="btn btn-info float-end">
                    <i class="ti ti-plus"></i> Add Barang Keluar
                  </button>
                </div>
                <div class="table-responsive mt-3">
                  <a href="/transaksi/barangkeluar/cetak" target="_blank" class="btn btn-primary mb-2" id="btn-print"><i class="ti ti-printer"></i> Print</a>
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

  <div class="modal fade" id="addBarangKeluarModal" tabindex="-1" role="dialog"
    aria-labelledby="addBarangKeluarModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h5 class="modal-title">Add Barang Keluar</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="add-contact-box">
            <div class="add-contact-content">
              <form id="addBarangKeluarModalTitle" method="POST" action="addbarangkeluar">
                @csrf
                <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                      <select onchange="getbarangbycategory(this.value)" id="barangkeluar_kategori"
                        name="barangkeluar_kategori" class="form-select">
                        <option value="" selected disabled>Pilih Kategori</option>
                        <?php foreach ($kategori as $k) { ?>
                        <option value="<?= $k->id_kategori ?>"><?= $k->nama_kategori ?></option>
                        <?php } ?>
                      </select>
                      <span class="validation-text text-danger"></span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <select name="barangkeluar_nama" class="form-select" id="barangkeluar_nama">
                          <option value="" selected disabled>Pilih Barang</option>
                          <?php foreach ($barang as $bt) { ?>
                          <option value="<?= $bt->id_stock ?>"><?= $bt->nama_stock ?></option>
                          <?php } ?>
                      </select>
                      <span class="validation-text text-danger"></span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <input type="number" name="barangkeluar_jumlah" class="form-control" placeholder="Jumlah Stock" />
                      <span class="validation-text text-danger"></span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <input type="date" name="barangkeluar_tanggal" class="form-control" placeholder="Tanggal" />
                      <span class="validation-text text-danger"></span>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="mb-3">
                      <select name="barangkeluar_customer" class="form-select">
                        <option value="" selected disabled>Pilih Customer</option>
                        <?php foreach ($customer as $cs) { ?>
                        <option value="<?= $cs->customer_id ?>"><?= $cs->customer_nama ?></option>
                        <?php } ?>
                      </select>
                      <span class="validation-text text-danger"></span>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button id="btn-add" class="btn btn-success rounded-pill px-4" type="submit">Add</button>
                  <button class="btn btn-danger rounded-pill px-4" data-bs-dismiss="modal" type="reset">
                    Discard</button>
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
    function getbarangbycategory() {
      let id_kategori = document.getElementById('barangkeluar_kategori').value;
      console.log(id_kategori);
      let formData = new FormData();
      formData.append('_token', "{{ csrf_token() }}");
      formData.append('id_kategori', id_kategori);
      $.ajax({
        type: "POST",
        url: "/transaksi/addbarangkeluar/category",
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        success: function (response) {
          console.log(response);
          // Assume response contains an array of objects with "id" and "name"
          let barangSelect = document.getElementById('barangkeluar_nama');

          // Clear the current options
          barangSelect.innerHTML = '';

          // Add a default option
          let defaultOption = document.createElement('option');
          defaultOption.value = '';
          defaultOption.text = 'Pilih Barang';
          barangSelect.appendChild(defaultOption);

          // Populate the new options from the response
          response.barang.forEach(item => {
            let option = document.createElement('option');
            option.value = item.id_stock;
            option.text = item.nama_stock;
            barangSelect.appendChild(option);
          });

          console.log("Select options updated successfully.");
        },
        error: function (data) {
        },
      });
    }
  </script>
</body>

</html>