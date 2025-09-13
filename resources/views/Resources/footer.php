<!--  Import Js Files -->
<script src="/modernize/bootstrap/package/dist/libs/jquery/dist/jquery.min.js"></script>
<script src="/modernize/bootstrap/package/dist/libs/simplebar/dist/simplebar.min.js"></script>
<script src="/modernize/bootstrap/package/dist/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<!--  core files -->
<script src="/modernize/bootstrap/package/dist/js/app.min.js"></script>
<script src="/modernize/bootstrap/package/dist/js/app.init.js"></script>
<script src="/modernize/bootstrap/package/dist/js/app-style-switcher.js"></script>
<script src="/modernize/bootstrap/package/dist/js/sidebarmenu.js"></script>
<script src="/modernize/bootstrap/package/dist/js/custom.js"></script>
<!--  current page js files -->
<script src="/modernize/bootstrap/package/dist/libs/owl.carousel/dist/owl.carousel.min.js"></script>
<script src="/modernize/bootstrap/package/dist/libs/apexcharts/dist/apexcharts.min.js"></script>
<script src="/modernize/bootstrap/package/dist/js/dashboard.js"></script>
<!--  datatables js -->
<script src="/modernize/bootstrap/package/dist/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>
<script src="/modernize/bootstrap/package/dist/js/datatable/datatable-advanced.init.js"></script>
<script src="/modernize/bootstrap/package/dist/js/datatable/datatable-basic.init.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- ---------------------------------------------- -->
<!-- current page js files -->
<!-- ---------------------------------------------- -->
<script src="/modernize/bootstrap/package/dist/js/apps/jquery.PrintArea.js"></script>
<script src="/modernize/bootstrap/package/dist/js/apps/invoice.js"></script>

<script>
    $(document).ready(function () {
        <?php if (Session::has('icon')) { ?>
            Swal.fire({
                icon: "<?= Session::get('icon') ?>",
                title: "<?= Session::get('title') ?>",
                text: "<?= Session::get('message') ?>",
            })
        <?php } ?>
    });
</script>