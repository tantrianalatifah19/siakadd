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
$sql = "SELECT * FROM dosen";

if(isset($_POST["tombolcari"])){
    if(!empty($keyword) && !empty($category)){
        if($category == "fakultas"){
            if($keyword == "FDS"){
                $fakultas = 1;
            } elseif($keyword == "FEBI"){
                $fakultas = 2;
            } elseif($keyword == "FTIK"){
                $fakultas = 3;
            } elseif($keyword == "FASYA"){
                $fakultas = 4;
            } elseif($keyword == "FUAH"){
                $fakultas = 5;
            } else {
                $fakultas = 0;
            }

            $sql = "SELECT * FROM dosen WHERE fakultas = '$fakultas'";

        } else {
            $sql = "SELECT * FROM dosen WHERE $category LIKE '%$keyword%'";
        }
    }
}

$data = $db->query($sql);
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0"><i class="bi bi-person-badge-fill me-2"></i>Data Dosen</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard Dosen</li>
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
              <div class="table-responsive">

                <form method="post" action="#">
                  <table>
                    <tr>
                      <td><a href="./?p=tambahdosen" class="btn btn-dark btn-sm" style="width: 80px">+ Add</a></td>
                      <td width="10px"></td>
                      <td><input type="text" name="keyword" class="form-control" placeholder="Masukan Kata kunci..." value="<?= htmlspecialchars($keyword); ?>" style="width: 200px;"></td>
                      <td>
                        <select name="category" class="form-select">
                          <option value="nidn" <?= $category=="nidn"?"selected":""; ?>>NIDN</option>
                          <option value="nama" <?= $category=="nama"?"selected":""; ?>>Nama</option>
                          <option value="gender" <?= $category=="gender"?"selected":""; ?>>Jenis Kelamin</option>
                          <option value="fakultas" <?= $category=="fakultas"?"selected":""; ?>>Fakultas</option>
                          <option value="status" <?= $category=="status"?"selected":""; ?>>Status</option>
                        </select>
                      </td>
                      <td><input type="submit" name="tombolcari" value="Cari" class="btn btn-secondary"></td>
                    </tr>
                  </table>
                </form>

                <table class="table table-striped mt-3">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>NIDN</th>
                      <th>Nama Dosen</th>
                      <th>Jenis Kelamin</th>
                      <th>Fakultas</th>
                      <th>Status</th>
                      <th>Opsi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $no = 1;
                    foreach($data as $d){
                      switch($d['fakultas']){
                        case 1: $f = "FDS"; break;
                        case 2: $f = "FEBI"; break;
                        case 3: $f = "FTIK"; break;
                        case 4: $f = "FASYA"; break;
                        case 5: $f = "FUAH"; break;
                        default: $f = "Tidak Diketahui";
                      }

                      echo "
                      <tr>
                        <td>{$no}</td>
                        <td>{$d['nidn']}</td>
                        <td>{$d['nama']}</td>
                        <td>{$d['jenis kelamin']}</td>
                        <td>{$f}</td>
                        <td>{$d['status']}</td>
                        <td>
                          <a href='./?p=detail-dosen&id={$d['id']}' class='btn btn-xs btn-info'>Detail</a>
                          <a href='./?p=edit-dosen&id={$d['id']}' class='btn btn-xs btn-warning'>Edit</a>
                          <a href='./?p=hapus-dosen&id={$d['id']}' class='btn btn-xs btn-danger' onclick=\"return confirm('Apakah data ingin dihapus?')\">Hapus</a>
                        </td>
                      </tr>
                      ";
                      $no++;
                    }
                    ?>
                  </tbody>
                </table>

              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>

</main>
