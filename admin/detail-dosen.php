<main class="app-main">
    <!--begin::App Content Header-->
    <div class="app-content-header">
        <!--begin::Container-->
        <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
                <!--begin::Col-->
                <div class="col-sm-6">
                    <h3 class="mb-0">Detail Dosen</h3>
                </div>
                <!--end::Col-->
                <!--begin::Col-->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Detail Dosen</li>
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
                                    $idx = $_GET['id'] ?? null;
                                    require_once "../config.php";
                                    $sql = "select * from dosen where id='$idx'";
                                    $data = $db->query($sql);
                                    foreach ($data as $d) {
                                    switch ($d['fakultas']) {
                                        case '1': $fakultas = "FDS"; break;
                                        case '2': $fakultas = "FEBI"; break;
                                        case '3': $fakultas = "FTIK"; break;
                                        case '4': $fakultas = "FASYA"; break;
                                        case '5': $fakultas = "FUAH"; break;
                                        default:  $fakultas = "Tidak dikenal"; break;
                                    }
                                    $jk = ($d['jenis kelamin'] == 'L') ? "Laki-laki" : "Perempuan";
                                        
                                        echo "<table border=1 class='table table-striped table-hover'>
                                        <tr><td>NIDN </td><td>$d[nidn]</td></tr>
                                        <tr><td>Nama </td><td>$d[nama]</td></tr>
                                        <tr><td>Jenis Kelamin </td><td>{$jk}</td></tr>
                                        <tr><td>Fakultas </td><td>$fakultas</td></tr>
                                        <tr><td>Status </td><td>$d[status]</td></tr>                                        
                                        </table>";
                                    }
                                    ?>
                                    <a href="./?p=dosen">Kembali</a>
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
