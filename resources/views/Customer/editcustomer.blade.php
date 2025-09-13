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

        <div class="content-body">

            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="mt-5 d-flex justify-content-between">
                                    <h3 class="fw-semibold mb-8" style="text-align: left">Edit Customer <??></h3>
                            </div>
                                <div class="basic-form">
                                    <form action="/customer/saveeditcustomer" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                                        <input type="hidden" name="customer_id" value="<?= $customer->customer_id ?>">
                                        <div class="row">
                                            <div class="col-12 mt-4">
                                                <input required type="text" name="customer_nama" class="form-control"
                                                    placeholder="Nama Customer" value="<?= $customer->customer_nama?>">
                                            </div>
                                            <div class="col-12 mt-4">
                                                <input required type="number" name="customer_notelp"
                                                    class="form-control" placeholder="Nomor Telepon"
                                                    value="<?= $customer->customer_notelp?>">
                                            </div>
                                            <div class="col-12 mt-4">
                                                <input required type="text" name="customer_alamat" class="form-control"
                                                    placeholder="Alamat" value="<?= $customer->customer_alamat?>">
                                            </div>
                                        </div>
                                        <a href="/customer" class="btn btn-primary mt-4">Back</a>
                                        <button class="btn btn-primary mt-4" type="submit">Submit</button>
                                        </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="dark-transparent sidebartoggler"></div>
        <div class="dark-transparent sidebartoggler"></div>

        @include('Resources.searchbar')

        @include('Resources.customizer')

        @include('Resources.footer')

</body>

</html>