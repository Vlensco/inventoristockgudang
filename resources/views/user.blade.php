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
                  <h3 class="fw-semibold mb-8" style="text-align: center">User</h3>
                  <button data-bs-toggle="modal" data-bs-target="#addUserModal" id="btn-add-user"
                    class="btn btn-info float-end">
                    <i class="ti ti-plus"></i> Add User
                  </button>
                </div>
                <div class="table-responsive mt-3">
                <table id="config-table" class="table border table-striped table-bordered display text-nowrap">
                    <thead>
                      <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Nama</th>
                        <th class="text-center">Email</th>
                        <th class="text-center">Username</th>
                        <th class="text-center">Role</th>
                        <th class="text-center">Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php 
                      $no = 1;
foreach ($user as $us) { ?>
                      <tr>
                        <td class="text-center">
                          <?= $no++; ?>
                        </td>
                        <td class="text-center">
                          <?= $us['nama']; ?>
                        </td>
                        <td class="text-center">
                          <?= $us['email']; ?>
                        </td>
                        <td class="text-center">
                          <?= $us['username']; ?>
                        </td>
                        <td class="text-center">
                          <?= $us['role']; ?>
                        </td>
                        <td class="d-flex justify-content-center gap-2">
                          <a class="btn btn-sm text-warning" href="/settings/user/edit/<?= $us['id_admin']; ?>"><i class="ti ti-pencil fs-5"></i></a>
                          <button class="btn btn-sm text-danger"
                            onclick="deleteUser('<?= $us['id_admin']; ?>', '<?= $us['nama']; ?>')"><i class="ti ti-trash fs-5"></i></button>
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

        <div class="modal fade" id="addUserModal" tabindex="-1" role="dialog"
          aria-labelledby="addUserModalTitle" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
              <div class="modal-header d-flex align-items-center">
                <h5 class="modal-title">New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="add-contact-box">
                  <div class="add-contact-content">
                    <form id="addUserModalTitle" method="POST" action="adduser">
                      @csrf
                      <div class="row">
                        <div class="col-md-6">
                          <div class="mb-3">
                            <input type="text" name="nama" class="form-control" placeholder="Nama User" />
                            <span class="validation-text text-danger"></span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <input type="text" name="email" class="form-control"
                              placeholder="Email" />
                            <span class="validation-text text-danger"></span>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-6">
                          <div class="mb-3">
                            <input type="text" name="username" class="form-control" placeholder="Username" />
                            <span class="validation-text text-danger"></span>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="mb-3">
                            <input type="text" name="password" class="form-control"
                              placeholder="Password" />
                            <span class="validation-text text-danger"></span>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-12">
                          <div class="mb-3">
                            <select name="role" class="form-select" id="role">
                            <option value="" selected disabled>Pilih Role</option>
                            <option value="karyawan">Karyawan</option>
                            <option value="manajer">Manajer</option>
                            <option value="supervisor">Supervisor</option>
                            </select>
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
      function deleteUser(id_admin, nama) {
        Swal.fire({
          title: 'Delete Data?',
          html: `Are you sure want to delete <b>${nama}</b>? <br> You won't be able to revert this!</br>`,
          icon : "warning",
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes, delete!'
        }).then((result) => {
          if (result.isConfirmed) {
            let formData = new FormData();
            formData.append('_token', "{{ csrf_token() }}");
            formData.append('id_admin', id_admin);
            $.ajax({
              type: "POST",
              url: "/user/deleteuser",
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