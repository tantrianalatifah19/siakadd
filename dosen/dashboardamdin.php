<main class="app-main">

  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Dashboard Admin</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- App Content -->
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">

        <?php
        require_once "../config.php";

        // Query jumlah dosen
        $dosen_count = $db->query("SELECT COUNT(*) AS total FROM dosen")->fetch_assoc()['total'];

        // Query jumlah pegawai
        $pegawai_count = $db->query("SELECT COUNT(*) AS total FROM pegawai")->fetch_assoc()['total'];

        // Query jumlah mahasiswa
        $mahasiswa_count = $db->query("SELECT COUNT(*) AS total FROM mhs")->fetch_assoc()['total'];
        ?>

        <!-- Card: Dosen -->
        <div class="col-md-4">
          <div class="card text-white bg-primary mb-3">
            <div class="card-body">
              <h5 class="card-title">Jumlah Dosen</h5><br>
              <p class="card-text display-4"><?= $dosen_count ?></p></br>
              <a href="./?p=dosen" class="btn btn-light">Lihat Detail</a>
            </div>
          </div>
        </div>

        <!-- Card: Pegawai -->
        <div class="col-md-4">
          <div class="card text-white bg-success mb-3">
            <div class="card-body">
              <h5 class="card-title">Jumlah Pegawai</h5><br>
              <p class="card-text display-4"><?= $pegawai_count ?></p></br>
              <a href="./?p=pegawai" class="btn btn-light">Lihat Detail</a>
            </div>
          </div>
        </div>

        <!-- Card: Mahasiswa -->
        <div class="col-md-4">
          <div class="card text-white bg-warning mb-3">
            <div class="card-body">
              <h5 class="card-title">Jumlah Mahasiswa</h5><br>
              <p class="card-text display-4"><?= $mahasiswa_count ?></p></br>
              <a href="./?p=mahasiswa" class="btn btn-light">Lihat Detail</a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</main>
