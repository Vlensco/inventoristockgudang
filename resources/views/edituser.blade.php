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
                                    <h3 class="fw-semibold mb-8" style="text-align: left">Edit User <??></h3>
                            </div>
                                <div class="basic-form">
                                    <form action="/user/saveedituser" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                                        <input type="hidden" name="id_admin" value="<?= $user->id_admin ?>">
                                        <div class="row">
                                            <div class="col-12 mt-4">
                                                <input required type="text" name="nama" class="form-control"
                                                    placeholder="Nama Supplier" value="<?= $user->nama?>">
                                            </div>
                                            <div class="col-12 mt-4">
                                                <input required type="text" name="email"
                                                    class="form-control" placeholder="Email"
                                                    value="<?= $user->email?>">
                                            </div>
                                            <div class="col-12 mt-4">
                                                <input required type="text" name="username" class="form-control"
                                                    placeholder="Username" value="<?= $user->username?>">
                                            </div>
                                            <div class="col-12 mt-4">
                                                <input required type="text" name="password" class="form-control"
                                                    placeholder="Password">
                                            </div>
                                            <div class="col-12 mt-4">
                                            <select name="role" class="form-select" id="role">
                                            <option value="karyawan" <?php if($user->role == "karyawan") echo "selected";?>>Karyawan</option>
                                            <option value="manajer"<?php if($user->role == "manajer") echo "selected";?>>Manajer</option>
                                            <option value="supervisor" <?php if($user->role == "supervisor") echo "selected";?>>Supervisor</option>
                                            </select>
                                            </div>
                                        </div>
                                        <a href="/settings/user" class="btn btn-primary mt-4">Back</a>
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