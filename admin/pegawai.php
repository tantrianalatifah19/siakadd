<?php
require_once "../config.php";
error_reporting(0);
date_default_timezone_set("Asia/Jakarta");
session_start();

if($_SESSION['isLogin']==false or $_SESSION['level']!="admin"){
    header("location:../logout.php");
}

$keyword = isset($_POST['keyword']) ? $_POST['keyword'] : '';
$category = isset($_POST['category']) ? $_POST['category'] : '';
$sql = "SELECT * FROM pegawai";

if (isset($_POST["tombolcari"])) {
  if (!empty($keyword) && !empty($category)) {
      $sql = "SELECT * FROM pegawai WHERE $category LIKE '%$keyword%'";
    }
  }

$data = $db->query($sql);
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0"><i class="bi bi-people-fill"></i> Data Pegawai</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard Pegawai</li>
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
                <div class="col-lg-12 col-md-12 col-sm-12">
                  <div class="table-responsive">
                    <form method="post" action="#">
                      <table>
                        <tr>
                          <td><a href="./?p=tambahpegawai" class="btn btn-dark btn-sm" style="width: 80px">+ Add</a></td>
                          <td width="10px"></td>
                          <td>
                            <input type="text" name="keyword" class="form-control" placeholder="Masukan Kata kunci..." style="width: 200px" value="<?= htmlspecialchars($keyword); ?>">
                          </td>
                          <td>
                            <select name="category" class="form-select">
                              <option value="nip" <?= $category == "nip" ? "selected" : ""; ?>>NIP</option>
                              <option value="nama" <?= $category == "nama" ? "selected" : ""; ?>>Nama</option>
                              <option value="jenis_kelamin" <?= $category == "jenis_kelamin" ? "selected" : ""; ?>>Jenis Kelamin</option>
                              <option value="jabatan" <?= $category == "jabatan" ? "selected" : ""; ?>>Jabatan</option>
                              <option value="alamat" <?= $category == "alamat" ? "selected" : ""; ?>>Alamat</option>
                            </select>
                          </td>
                          <td>
                            <input type="submit" class="btn btn-secondary" value="Cari" name="tombolcari">
                          </td>
                        </tr>
                      </table>
                    </form>
                  </div>

                  <table class="table table-striped">
                    <thead>
                      <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama </th>
                        <th>Jenis Kelamin</th>
                        <th>Jabatan</th>
                        <th>Alamat</th>
                        <th>Opsi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $nomor = 1;
                      foreach ($data as $d) {

                        echo "
                          <tr>
                            <td>{$nomor}</td>
                            <td>{$d['nip']}</td>
                            <td>{$d['nama']}</td>
                            <td>{$d['jenis_kelamin']}</td>
                            <td>{$d['jabatan']}</td>
                            <td>{$d['alamat']}</td>
                            <td>
                              <a href='./?p=detail-pegawai&id={$d['id']}' class='btn btn-xs btn-info'>Detail</a>
                              <a href='./?p=edit-pegawai&id={$d['id']}' class='btn btn-xs btn-warning'>Edit</a>
                              <a href='./?p=hapus-pegawai&id={$d['id']}' class='btn btn-xs btn-danger' onclick=\"return confirm('Apakah data akan dihapus?')\">Hapus</a>
                            </td>
                          </tr>
                        ";
                        $nomor++;
                      }
                      ?>
                    </tbody>
                  </table>

                  <div class="col-md-6">
                    <div id="sidebar-color-code" class="w-100"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

