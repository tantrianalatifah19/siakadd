<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Edit Pegawai</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Pegawai</li>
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
                                    $idx = $_GET['id'];

                                    if (isset($_POST['simpanEdit'])) {
                                        $nip = $_POST['nip'];
                                        $nama = $_POST['nama'];
                                        $jk = $_POST['jk'];
                                        $jabatan = $_POST['jabatan'];
                                        $alamat = $_POST['alamat'];

                                        $sql = "update pegawai set nip='$nip',nama='$nama', alamat='$alamat', jabatan='$jabatan', jenis_kelamin='$jk' where id='$idx'";
                                        $hasil = $db->query($sql);
                                        if ($hasil) {
                                            echo "<script>
                                            window.location.href='./?p=pegawai';
                                            </script>";
                                        }
                                    }
                                    $sql = "select * from pegawai where id='$idx'";
                                    $data = $db->query($sql);
                                    foreach ($data as $d) {

                                        if ($d['jenis_kelamin'] == 'L') {
                                            $l = "checked";
                                            $p = "";
                                        } else {
                                            $l = "";
                                            $p = "checked";
                                        }
                                        echo "<table border=1 class=table table-striped table-hover'>
                                        <tr><td>NIP</td><td><input type='number' name='nip' value='$d[nip]'></td></tr>
                                        <tr><td>NAMA</td><td><input type='text' name='nama' value='$d[nama]'></td></tr>
                                        <tr><td>Jenis Kelamin</td><td>
                                        <input type='radio' name='jk' value='L' $l> Laki-laki
                                        <input type='radio' name='jk' value='P' $p> Perempuan</td></tr>
                                        <tr><td>jabatan</td><td><input type='text' name='jabatan' value='$d[jabatan]'></td></tr>
                                        <tr><td>Alamat</td><td>
                                        <textarea name='alamat'>$d[alamat]</textarea></td></tr>
                                        <tr><td></td><td>
                                        <input type= 'submit' value='Simpan Perubahan' name='simpanEdit'
                                        class='btn btn-primary'>
                                        </td></tr>
                                        </table>";
                                    }
                                    ?>
                                    <a href="./?p=pegawai">Kembali</a>
                                </form>
                            </div>
                        </div>
</main>