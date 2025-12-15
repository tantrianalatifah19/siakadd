
<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <!--begin::Col-->
                <div class="col-sm-6">
                    <h3 class="mb-0">Detail Pegawai</h3>
                </div>
                <!--end::Col-->
                <!--begin::Col-->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail Pegawai</li>
                    </ol>
                </div>
                <!--end::Col-->
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content Header-->
    <!--begin::App Content-->
    <div class="app-content">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <!--begin::Col-->
                <div class="col-12">
                    <!--begin::Card-->
                    <div class="card">
                        <!--begin::Card Header-->
                        <div class="card-header">
                            <!--begin::Card Title-->

                            <!--end::Card Title-->
                            <!--begin::Card Toolbar-->
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-lte-toggle="card-remove" title="Remove">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                            <!--end::Card Toolbar-->
                        </div>
                        <!--end::Card Header-->
                        <!--begin::Card Body-->
                        <div class="card-body">

                            <!--begin::Row-->
                            <div class="row">
                                <!--begin::Col-->
                                <div class="col-lg-6">
                                    <?php
                                    $id = $_GET['id'] ?? null;

                                    require_once "../config.php";
                                    if (!$id) {
                                    echo "<div class='alert alert-danger'>ID Pegawai tidak ditemukan!</div>";
                                    exit;
                    }
                                    $sql = "SELECT * FROM pegawai WHERE id='$id'";
                                    $dataku = $db->query($sql);
                                    if ($dataku->num_rows == 0) {
                                        echo "<div class='alert alert-warning'>Data Pegawai tidak ditemukan!</div>";
                                    } else {
                                        foreach ($dataku as $d) {
                                            
                                            $gender = ($d['jenis_kelamin'] == 'L') ? "Laki-laki" : "Perempuan";

                                          echo "<table border=1 class='table table-striped table-hover'>
                                                <tr><td>NIP</th><td>{$d['nip']}</td></tr>
                                                <tr><td>Nama</th><td>{$d['nama']}</td></tr>
                                                <tr><td>Jenis Kelamin</th><td>{$gender}</td></tr>
                                                <tr><td>Jabatan</th><td>{$d['jabatan']}</td></tr>
                                                <tr><td>Alamat</th><td>{$d['alamat']}</td></tr>
                                            </table>
                                            ";
                                        }
                                    }
                                    ?>
                                  <a href="./?p=pegawai">Kembali</a>
                                </div>

                                <!--end::Col-->
                                <!--begin::Col-->

                                <!--end::Col-->
                                <!--begin::Col-->
                                <div class="col-md-6">
                                    <div id="sidebar-color-code" class="w-100"></div>
                                </div>


                                <!--end::Col-->
                            </div>

                            <!--end::Row-->
                        </div>
                        <!--end::Card Body-->
                        <!--begin::Card Footer-->


</main> 