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
                  <h3 class="fw-semibold mb-8" style="text-align: center">Customer</h3>
                  <button data-bs-toggle="modal" data-bs-target="#addCustomerModal" id="btn-add-contact"
                    class="btn btn-info float-end">
                    <i class="ti ti-plus"></i> Add Customer
                  </button>
                </div>
                <div class="table-responsive mt-3">
                <a href="/customer/cetak" target="_blank" class="btn btn-primary mb-2" id="btn-print"><i
                      class="ti ti-printer"></i> Print</a>
                  <table id="config-table" class="table border table-striped table-bordered display text-nowrap">
                    <thead>
                      <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Nama Customer</th>
                        <th class="text-center">Nomor Telepon</th>
                        <th class="text-center">Alamat</th>
                        <th class="text-center">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php 
                      $no = 1;
foreach ($customer as $cs) { ?>
                      <tr>
                        <td class="text-center">
                          <?= $no++; ?>
                        </td>
                        <td class="text-center">
                          <?= $cs['customer_nama']; ?>
                        </td>
                        <td class="text-center">
                          <?= $cs['customer_notelp']; ?>
                        </td>
                        <td class="text-center">
                          <?= $cs['customer_alamat']; ?>
                        </td>
                        <td class="d-flex justify-content-center gap-2">
                          <a class="btn btn-sm text-warning" href="/customer/edit/<?= $cs['customer_id']; ?>"><i class="ti ti-pencil fs-5"></i></a>
                          <button class="btn btn-sm text-danger "
                            onclick="deleteCustomer('<?= $cs['customer_id']; ?>', '<?= $cs['customer_nama']; ?>')"><i class="ti ti-trash fs-5"></i></button>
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

        <div class="modal fade" id="addCustomerModal" tabindex="-1" role="dialog"
          aria-labelledby="addCustomerModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header d-flex align-items-center">
                <h5 class="modal-title">New Customer</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="add-contact-box">
                  <div class="add-contact-content">
                    <form id="addCustomerModalTitle" method="POST" action="addcustomer">
                      @csrf
                      <div class="row">
                        <div class="col-md-6">
                          <div class="mb-3">
                            <input type="text" name="customer_nama" class="form-control" placeholder="Nama Customer" />
                            <span class="validation-text text-danger"></span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <input type="number" name="customer_notelp" class="form-control"
                              placeholder="Nomor Telepon" />
                            <span class="validation-text text-danger"></span>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-12">
                          <div class="mb-3">
                            <input type="text" name="customer_alamat" class="form-control" placeholder="Alamat" />
                          </div>
                        </div>
                      </div>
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
      </section>
    </div>
    <div class="dark-transparent sidebartoggler"></div>
    <div class="dark-transparent sidebartoggler"></div>

    @include('Resources.searchbar')

    @include('Resources.customizer')

    @include('Resources.footer')

    <script>
      function deleteCustomer(customer_id, customer_nama) {
        Swal.fire({
          title: 'Delete Data?',
          html: `Are you sure want to delete <b>${customer_nama}</b>? <br> You won't be able to revert this!</br>`,
          icon : "warning",
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, delete!'
        }).then((result) => {
          if (result.isConfirmed) {
            let formData = new FormData();
            formData.append('_token', "{{ csrf_token() }}");
            formData.append('customer_id', customer_id);
            $.ajax({
              type: "POST",
              url: "/customer/deletecustomer",
              data: formData,
              cache: false,
              contentType: false,
              processData: false,
              success: function (response) {
                console.log(response);
                if (response.status == true) {
                  window.location.reload();
                } else {
                  window.location.reload();
                }
              },
              error: function (data) {
                window.location.reload();
              },
            });
          }
        });
      }
    </script>

</body>

</html>