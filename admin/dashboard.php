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
            <li class="breadcrumb-item active">Dashboard</li>
          </ol>
        </div>
      </div>
    </div>
  </div>

  <!-- Content -->
  <div class="app-content">
    <div class="container-fluid">
      <div class="row">

        <?php 
        require_once "../config.php";
        $dosen_count = $db->query("SELECT COUNT(*) AS total FROM dosen")->fetch_assoc()['total'];
        $pegawai_count = $db->query("SELECT COUNT(*) AS total FROM pegawai")->fetch_assoc()['total'];
        $mahasiswa_count = $db->query("SELECT COUNT(*) AS total FROM mhs")->fetch_assoc()['total'];
        ?>
        
        <!-- Dosen -->
        <div class="col-md-4 mb-4">
          <div class="card text-white bg-primary shadow-lg rounded-4 border-0">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h6 class="text-uppercase fw-bold mb-2">Jumlah Dosen</h6>
                  <h1 class="display-3 fw-bold"><?= $dosen_count ?></h1>
                  <a href="./?p=dosen" class="btn btn-light btn-sm mt-2">
                    📊 Lihat Detail
                  </a>
                </div>
                <i class="bi bi-person-workspace" style="font-size: 4rem; opacity: .4;"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Pegawai -->
        <div class="col-md-4 mb-4">
          <div class="card text-white bg-success shadow-lg rounded-4 border-0">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h6 class="text-uppercase fw-bold mb-2">Jumlah Pegawai</h6>
                  <h1 class="display-3 fw-bold"><?= $pegawai_count ?></h1>
                  <a href="./?p=pegawai" class="btn btn-light btn-sm mt-2">
                    📊 Lihat Detail
                  </a>
                </div>
                <i class="bi bi-people-fill" style="font-size: 4rem; opacity: .4;"></i>
              </div>
            </div>
          </div>
        </div>

        <!-- Mahasiswa -->
        <div class="col-md-4 mb-4">
          <div class="card text-light bg-warning shadow-lg rounded-4 border-0">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h6 class="text-uppercase fw-semibold mb-2">Jumlah Mahasiswa</h6>
                  <h1 class="display-3 fw-bold"><?= $mahasiswa_count ?></h1>
                  <a href="./?p=mahasiswa" class="btn btn-light btn-sm mt-2">
                    📊 Lihat Detail
                  </a>
                </div>
                <i class="bi bi-mortarboard-fill text-dark" style="font-size: 4rem; opacity: .4;"></i>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

</main>
