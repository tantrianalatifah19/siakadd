<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Edit Dosen</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Dosen</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-tools">
                                <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
                                    <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                    <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                </button>
                                <button type="button" class="btn btn-tool" data-lte-toggle="card-remove" title="Remove">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div id="sidebar-color-code" class="w-100"></div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <form method="post" action="#">
                                    <?php
                                    require_once "../config.php";
                                    $id = $_GET['id'];

                                    if (isset($_POST['simpanEdit'])) {
                                        $nidn = $_POST['nidn'];
                                        $nama = $_POST['nama'];
                                        $jk = $_POST['jk'];
                                        $fakultas = $_POST['fakultas'];
                                        $status = $_POST['status'];

                                        $sql = "update dosen set nidn='$nidn',nama='$nama', fakultas='$fakultas', status='$status', `jenis kelamin`='$jk' where id='$id'";
                                        $hasil = $db->query($sql);
                                        if ($hasil) {
                                            echo "<script>
                                            window.location.href='./?p=dosen';
                                            </script>";
                                        }
                                    } 
                                    $sql = "select * from dosen where id='$id'";
                                    $data = $db->query($sql);
                                    foreach ($data as $d) {
                                        switch ($d['fakultas']) {
                                            case '1':
                                                $fakultas = "FDS";
                                                $fds = "selected";
                                                break;
                                            case '2':
                                                $fakultas = "FEBI";
                                                $febi = "selected";
                                                break;
                                            case '3':
                                                $fakultas = "FTIK";
                                                $ftik = "selected";
                                                break;
                                                
                                            case '4':
                                                $fakultas = "FASYA";
                                                $fasya = "selected";
                                                break;
                                            case '5':
                                                $fakultas = "FUAH";     
                                                $fuah = "selected";
                                                break;

                                            default:
                                                $fakultas = "Tidak Dikenal";
                                                break;
                                        }

                                        if ($d['jenis kelamin'] == 'L') {
                                            $l = "checked";
                                            $p = "";
                                        } else {
                                            $l = "";
                                            $p = "checked";
                                        }

                                        $aktif = "";
                                        $tidakaktif = "";

                                        if ($d['status'] == '1') {
                                            $aktif = "selected";
                                        } else {
                                            $tidakaktif = "selected";
                                        }

                                        echo "<table border=1 class=table table-striped table-hover'>
                                        <tr><td>NIDN</td><td><input type='number' name='nidn' value='$d[nidn]' class=form-control'></td></tr>
                                        <tr><td>NAMA</td><td><input type='text' name='nama' value='$d[nama]'></td></tr>
                                        <tr><td>Jenis Kelamin</td><td>
                                        <input type='radio' name='jk' value='L' $l> Laki-laki
                                        <input type='radio' name='jk' value='P' $p> Perempuan</td></tr>
                                        <tr><td>Fakultas</td><td>
                                        <select name='fakultas'>
                                        <option></option>
                                        <option value='1' $fds>FDS</option>
                                        <option value='2' $febi>FEBI</option>
                                        <option value='3' $ftik>FTIK</option>
                                        <option value='4' $fasya>FASYA</option>
                                        <option value='5' $fuah>FUAH</option>

                                        </select>
                                        </td></tr>
                                        <tr><td>Status</td><td>
                                        <select name='status'>
                                        <option></option>
                                        <option value='1' $aktif>aktif</option>
                                        <option value='2' $tidakaktif>tidak aktif</option>


                                        </select>
                                        </td></tr>
                                        <tr><td></td><td>
                                        <input type= 'submit' value='Simpan Perubahan' name='simpanEdit'
                                        class='btn btn-primary'>
                                        </td></tr>
                                        </table>";
                                    }
                                    ?>
                                    <a href="./?p=dosen">Kembali</a>
                                </form>
                            </div>
                        </div>
</main>