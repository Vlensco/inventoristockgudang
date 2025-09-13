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
                  <h3 class="fw-semibold mb-8" style="text-align: center">Stock Barang Masuk</h3>
                  <button data-bs-toggle="modal" data-bs-target="#addBarangMasukModal" id="btn-add-contact"
                    class="btn btn-info float-end">
                    <i class="ti ti-plus"></i> Add Barang Masuk
                  </button>
                </div>
                <div class="table-responsive mt-3">
                  <a href="/transaksi/barangmasuk/cetak" target="_blank" class="btn btn-primary mb-2" id="btn-print"><i
                      class="ti ti-printer"></i> Print</a>
                  <table id="config-table" class="table border table-striped table-bordered display text-nowrap">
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
      </section>
    </div>
    <div class="dark-transparent sidebartoggler"></div>
    <div class="dark-transparent sidebartoggler"></div>
  </div>

  <div class="modal fade" id="addBarangMasukModal" tabindex="-1" role="dialog"
    aria-labelledby="addBarangMasukModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h5 class="modal-title">Add Barang Masuk</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="add-contact-box">
            <div class="add-contact-content">
              <form id="addBarangMasukModalTitle" method="POST" action="addbarangmasuk">
                @csrf
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <select onchange="getbarangbycategory(this.value)" id="barangmasuk_kategori"
                        name="barangmasuk_kategori" class="form-select">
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
                      <select name="barangmasuk_nama" id="barangmasuk_nama" class="form-select">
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
                      <input type="number" name="barangmasuk_jumlah" class="form-control" placeholder="Jumlah Stock" />
                      <span class="validation-text text-danger"></span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <input type="date" name="barangmasuk_tanggal" class="form-control" placeholder="Tanggal" />
                      <span class="validation-text text-danger"></span>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="mb-3">
                      <select name="barangmasuk_supplier" class="form-select">
                        <option value="" selected disabled>Pilih Supplier</option>
                        <?php foreach ($supplier as $sp) { ?>
                        <option value="<?= $sp->supplier_id ?>"><?= $sp->supplier_nama ?></option>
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
      let id_kategori = document.getElementById('barangmasuk_kategori').value;
      console.log(id_kategori);
      let formData = new FormData();
      formData.append('_token', "{{ csrf_token() }}");
      formData.append('id_kategori', id_kategori);
      $.ajax({
        type: "POST",
        url: "/transaksi/addbarangmasuk/category",
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        success: function (response) {
          console.log(response);
          // Assume response contains an array of objects with "id" and "name"
          let barangSelect = document.getElementById('barangmasuk_nama');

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