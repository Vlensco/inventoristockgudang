<!DOCTYPE html>
<html lang="en">

@include('Resources.head')

<body>

  @include('Resources.preloader')

  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

    @include('Resources.sidebar')

    @include('Resources.header')

    <div class="container-fluid">
      <div class="card bg-light-info shadow-none position-relative overflow-hidden">
        <div class="card-body px-4 py-3">
          <div class="row align-items-center">
            <div class="col-9">
              <h4 class="fw-semibold mb-8">Kategori</h4>
              <nav aria-label="breadcrumb">
                <button data-bs-toggle="modal" data-bs-target="#addKategoriModal" id="btn-add-kategori"
                  class="btn btn-info ">
                  <i class='ti ti-plus'></i> Add Kategori
                </button>
              </nav>
            </div>
            <div class="col-3">
              <div class="text-center mb-n5">
                <img src="/modernize/bootstrap/package/dist/images/breadcrumb/ChatBc.png" alt=""
                  class="img-fluid mb-n4" />
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row el-element-overlay">
        <?php foreach ($daftarKategori as $dk) { ?>
        <div class="col-lg-3 col-md-6">
          <div class="card overflow-hidden">
            <div class="el-card-item pb-3">
              <a href="/kategori/stock/<?= $dk['id_kategori']; ?>">
                <div class="
                      el-card-avatar
                      mb-3
                      el-overlay-1
                      w-100
                      overflow-hidden
                      position-relative
                      text-center
                    ">
                  <img  src="<?= url('/') ?>/storage/<?= $dk['gambar_kategori']; ?>" alt="" class="img-fluid">
                  <div class="el-overlay w-100 overflow-hidden">
                  </div>
                </div>
              </a>
              <div class="el-card-content text-center">
                <a href="/kategori/stock/<?= $dk['id_kategori']; ?>">
                  <h4 class="mb-0 fs-5"><?= $dk['nama_kategori']; ?></h4>
                </a>
                <span class="text-muted"><?= $dk['deskripsi_kategori']; ?></span>
                <div class="d-flex align-items-center justify-content-center">
                  <button class="btn btn-sm text-warning" 
                    onclick="editKategori('<?= $dk['id_kategori']; ?>', '<?= $dk['nama_kategori']; ?>', '<?= $dk['deskripsi_kategori']; ?>')"
                    id="btn-edit-kategori">
                    <i class="ti ti-pencil fs-5"></i>
                  </button>
                  <button class="btn btn-sm text-danger"
                    onclick="deleteKategori('<?= $dk['id_kategori']; ?>', '<?= $dk['nama_kategori']; ?>')">
                    <i class="ti ti-trash fs-5"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php } ?>
      </div>
    </div>
  </div>

  <div class="modal fade" id="addKategoriModal" tabindex="-1" role="dialog" aria-labelledby="addKategoriModalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h5 class="modal-title">New Kategori</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="add-contact-box">
            <div class="add-contact-content">
              <form id="addKategoriModalTitle" method="POST" action="addkategori" enctype="multipart/form-data">
                @csrf
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <input type="text" name="nama_kategori" class="form-control" placeholder="Kategori" />
                      <span class="validation-text text-danger"></span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <div class="custom-file">
                        <input type="file" name="gambar_kategori" class="form-control" id="inputGroupFile01" />
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="mb-3">
                      <input type="text" name="deskripsi_kategori" class="form-control"
                        placeholder="Deskripsi Singkat" />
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

  <div class="modal fade" id="editKategoriModal" tabindex="-1" role="dialog" aria-labelledby="editKategoriModalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h5 class="modal-title">Edit Kategori</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="edit-contact-box">
            <div class="edit-contact-content">
              <form id="editKategoriForm" method="POST" action="updatekategori" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="id_kategori" id="editKategoriId">
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <input type="text" name="nama_kategori" id="editNamaKategori" class="form-control"
                        placeholder="Kategori" />
                      <span class="validation-text text-danger"></span>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <div class="custom-file">
                        <input type="file" name="gambar_kategori" class="form-control" id="editGambarKategori" />
                        <small class="text-muted">Current image will be replaced</small>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="mb-3">
                      <input type="text" name="deskripsi_kategori" id="editDeskripsiKategori" class="form-control"
                        placeholder="Deskripsi Singkat" />
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button id="btn-update" class="btn btn-primary rounded-pill px-4" type="submit">Update</button>
                  <button class="btn btn-danger rounded-pill px-4" data-bs-dismiss="modal" type="reset">Cancel</button>
                </div>
              </form>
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
    function deleteKategori(id_kategori, nama_kategori) {
      Swal.fire({
        title: 'Delete Data?',
        html: `Are you sure want to delete <b>${nama_kategori}</b>? <br> You won't be able to revert this!</br>`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete!'
      }).then((result) => {
        if (result.isConfirmed) {
          let formData = new FormData();
          formData.append('_token', "{{ csrf_token() }}");
          formData.append('id_kategori', id_kategori);
          $.ajax({
            type: "POST",
            url: "/kategori/deletekategori",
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

    function editKategori(id_kategori, nama_kategori, deskripsi_kategori) {
      var id = document.getElementById('editKategoriId');
      var nama = document.getElementById('editNamaKategori');
      var deskripsi = document.getElementById('editDeskripsiKategori');
      id.value = id_kategori;
      nama.value = nama_kategori;
      deskripsi.value = deskripsi_kategori;

      $('#editKategoriModal').modal('show');
    }

    
  </script>
</body>

</html>