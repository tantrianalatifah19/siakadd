

 <main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Tambah Dosen</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah Dosen</li>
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
                            <form method="post" action="#">
                                <table>
                                    <tr>
                                        <td>NIDN</td>
                                        <td><input type="number" name="nidn" class="form-control" value="<?= $nidn ?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Nama Lengkap</td>
                                        <td><input type="text" name="nama" class="form-control" value="<?= $nama ?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Jenis Kelamin</td>
                                        <td>
                                            <input type="radio" name="jk" value="L" id="jkL" <?php if ($jk == "L") echo "cheked"; ?>>
                                            <label for="jkL">Laki-laki</label>
                                            <input type="radio" name="jk" value="P" id="jkP" <?php if ($jk == "P") echo "cheked"; ?>>
                                            <label for="jkP">Perempuan</label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Fakultas</td>
                                        <td>
                                            <select class="form-control" name="fakultas">
                                                <option value="1" <?php if ($prodi == "1") echo "selected"; ?>>FDS</option>
                                                <option value="2" <?php if ($prodi == "1") echo "selected"; ?>>FEBI</option>
                                                <option value="3" <?php if ($prodi == "1") echo "selected"; ?>>FTIK </option>
                                                <option value="4" <?php if ($prodi == "1") echo "selected"; ?>>FASYA</option>
                                                <option value="5" <?php if ($prodi == "1") echo "selected"; ?>>FUAH</option>
                                            </select>
                                        </td>
                                    </tr>
                                        <td></td>
                                        <td><input type="submit" name="simpan" value="Simpan" class="btn btn-primary"></td>
                                    </tr>
                                </table>
                            </form>
                            <?php
                            if ($_POST['simpan']) {
                                $nidn = $_POST['nidn'];
                                $nama = $_POST['nama'];
                                $jk = $_POST['jk'];
                                $fakultas = $_POST['fakultas'];
                                

                                require_once "../config.php";
                                $waktu = date("Y-m-d H:i:s");
                                $sql = "insert into dosen set nidn='$nidn', nama='$nama', `jenis kelamin`='$jk', fakultas='$fakultas', waktu='$waktu'";
                                $tes = $db->query($sql);
                                if ($tes) {
                                    // echo "< a href='./?p=add-mhs'>Lihat Data</a>";
                                }
                            }
                            ?>
                            <a href='./?p=dosen'>Lihat Data</a>
                        </div>
</main>
