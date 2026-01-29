<?php
// Mulai session
session_start();

// Cek apakah user sudah login dan memiliki role pegawai
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pegawai') {
    header('Location: ../login.php');
    exit();
}

// Include koneksi database
require_once '../config/koneksi.php';

// Set page title
$page_title = 'Dashboard Pegawai';

$pegawai_id = $_SESSION['user_id'];

// Query untuk mendapatkan data pegawai
$query_pegawai = "SELECT * FROM pegawai WHERE pegawai_id = '$pegawai_id'";
$result_pegawai = mysqli_query($koneksi, $query_pegawai);
$data_pegawai = mysqli_fetch_assoc($result_pegawai);

// Query untuk presensi bulan ini
$query_presensi_bulan_ini = "SELECT COUNT(*) as total FROM presensi WHERE pegawai_id = '$pegawai_id' AND MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())";
$result_presensi_bulan_ini = mysqli_query($koneksi, $query_presensi_bulan_ini);
$presensi_bulan_ini = mysqli_fetch_assoc($result_presensi_bulan_ini)['total'];

// Query untuk presensi hari ini
$query_presensi_hari_ini = "SELECT * FROM presensi WHERE pegawai_id = '$pegawai_id' AND DATE(tanggal) = CURDATE()";
$result_presensi_hari_ini = mysqli_query($koneksi, $query_presensi_hari_ini);
$presensi_hari_ini = mysqli_fetch_assoc($result_presensi_hari_ini);

// Query untuk gaji bulan ini
$query_gaji_bulan_ini = "SELECT * FROM gaji WHERE pegawai_id = '$pegawai_id' AND periode_bulan = MONTH(CURDATE()) AND periode_tahun = YEAR(CURDATE())";
$result_gaji_bulan_ini = mysqli_query($koneksi, $query_gaji_bulan_ini);
$gaji_bulan_ini = mysqli_fetch_assoc($result_gaji_bulan_ini);

// Query untuk riwayat presensi 7 hari terakhir
$query_riwayat_presensi = "SELECT * FROM presensi WHERE pegawai_id = '$pegawai_id' ORDER BY tanggal DESC LIMIT 7";
$result_riwayat_presensi = mysqli_query($koneksi, $query_riwayat_presensi);

// Query untuk riwayat gaji 3 bulan terakhir
$query_riwayat_gaji = "SELECT * FROM gaji WHERE pegawai_id = '$pegawai_id' ORDER BY periode_tahun DESC, periode_bulan DESC LIMIT 3";
$result_riwayat_gaji = mysqli_query($koneksi, $query_riwayat_gaji);

// Include header
include '../includes/header.php';
?>

<!-- Include sidebar -->
<?php include '../includes/sidebar.php'; ?>

<!--begin::App Main-->
<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <!--begin::Container-->
    <div class="container-fluid">
      <!--begin::Row-->
      <div class="row">
        <div class="col-sm-6">
          <h3 class="mb-0">Dashboard Pegawai</h3>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
          </ol>
        </div>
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
      
      <!-- Welcome Message -->
      <div class="row">
        <div class="col-12">
          <div class="alert alert-info">
            <h5><i class="bi bi-person-circle"></i> Selamat datang, <?php echo $data_pegawai ? htmlspecialchars($data_pegawai['nama']) : 'Pengguna'; ?>!</h5>
                <p class="mb-0">NIP: <?php echo $data_pegawai ? htmlspecialchars($data_pegawai['nip']) : '-'; ?> | Jabatan: <?php echo $data_pegawai ? htmlspecialchars($data_pegawai['jabatan']) : '-'; ?></p>
          </div>
        </div>
      </div>
      
      <!-- Info boxes -->
      <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box">
            <span class="info-box-icon text-bg-primary shadow-sm">
              <i class="bi bi-calendar-check-fill"></i>
            </span>
            <div class="info-box-content">
              <span class="info-box-text">Presensi Bulan Ini</span>
              <span class="info-box-number"><?php echo number_format($presensi_bulan_ini); ?> hari</span>
            </div>
          </div>
        </div>
        
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box">
            <span class="info-box-icon text-bg-<?php echo $presensi_hari_ini ? 'success' : 'warning'; ?> shadow-sm">
              <i class="bi bi-clock-fill"></i>
            </span>
            <div class="info-box-content">
              <span class="info-box-text">Status Hari Ini</span>
              <span class="info-box-number">
                <?php 
                if ($presensi_hari_ini) {
                  echo ucfirst($presensi_hari_ini['status']);
                } else {
                  echo 'Belum Presensi';
                }
                ?>
              </span>
            </div>
          </div>
        </div>
        
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box">
            <span class="info-box-icon text-bg-success shadow-sm">
              <i class="bi bi-cash-stack"></i>
            </span>
            <div class="info-box-content">
              <span class="info-box-text">Gaji Bulan Ini</span>
              <span class="info-box-number">
                <?php 
                if ($gaji_bulan_ini) {
                  echo 'Rp ' . number_format($gaji_bulan_ini['total_gaji'], 0, ',', '.');
                } else {
                  echo 'Belum Dihitung';
                }
                ?>
              </span>
            </div>
          </div>
        </div>
        
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box">
            <span class="info-box-icon text-bg-info shadow-sm">
              <i class="bi bi-briefcase-fill"></i>
            </span>
            <div class="info-box-content">
              <span class="info-box-text">Status Pegawai</span>
              <span class="info-box-number"><?php echo $data_pegawai ? ucfirst($data_pegawai['status']) : 'Tidak Diketahui'; ?></span>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Main row -->
      <div class="row">
        <!-- Left col -->
        <div class="col-md-8">
          <!-- Presensi Hari Ini -->
          <?php if (!$presensi_hari_ini): ?>
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="bi bi-clock-fill me-1"></i>
                Presensi Hari Ini
              </h3>
            </div>
            <div class="card-body text-center">
              <p class="text-muted">Anda belum melakukan presensi hari ini</p>
              <a href="presensi/presensi.php" class="btn btn-primary btn-lg">
                <i class="bi bi-calendar-check"></i> Lakukan Presensi Sekarang
              </a>
            </div>
          </div>
          <?php else: ?>
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="bi bi-check-circle-fill me-1"></i>
                Presensi Hari Ini
              </h3>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6">
                  <p><strong>Jam Masuk:</strong> <?php echo $presensi_hari_ini['jam_masuk'] ? date('H:i', strtotime($presensi_hari_ini['jam_masuk'])) : '-'; ?></p>
                  <p><strong>Jam Keluar:</strong> <?php echo $presensi_hari_ini['jam_keluar'] ? date('H:i', strtotime($presensi_hari_ini['jam_keluar'])) : 'Belum keluar'; ?></p>
                </div>
                <div class="col-md-6">
                  <p><strong>Status:</strong> 
                    <span class="badge text-bg-<?php echo $presensi_hari_ini['status'] == 'hadir' ? 'success' : ($presensi_hari_ini['status'] == 'terlambat' ? 'warning' : 'danger'); ?>">
                      <?php echo ucfirst($presensi_hari_ini['status']); ?>
                    </span>
                  </p>
                  <p><strong>Keterangan:</strong> <?php echo $presensi_hari_ini['keterangan'] ?: '-'; ?></p>
                </div>
              </div>
              <?php if (!$presensi_hari_ini['jam_keluar']): ?>
              <div class="text-center mt-3">
                <a href="presensi/presensi.php" class="btn btn-warning">
                  <i class="bi bi-clock"></i> Presensi Keluar
                </a>
              </div>
              <?php endif; ?>
            </div>
          </div>
          <?php endif; ?>
          
          <!-- Riwayat Presensi -->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="bi bi-calendar-week me-1"></i>
                Riwayat Presensi (7 Hari Terakhir)
              </h3>
              <div class="card-tools">
                <a href="riwayat_presensi.php" class="btn btn-primary btn-sm">
                  <i class="bi bi-eye"></i> Lihat Semua
                </a>
              </div>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th>Tanggal</th>
                      <th>Jam Masuk</th>
                      <th>Jam Keluar</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (mysqli_num_rows($result_riwayat_presensi) > 0): ?>
                      <?php while ($row = mysqli_fetch_assoc($result_riwayat_presensi)): ?>
                        <tr>
                          <td><?php echo date('d/m/Y', strtotime($row['tanggal'])); ?></td>
                          <td><?php echo $row['jam_masuk'] ? date('H:i', strtotime($row['jam_masuk'])) : '-'; ?></td>
                          <td><?php echo $row['jam_keluar'] ? date('H:i', strtotime($row['jam_keluar'])) : '-'; ?></td>
                          <td>
                            <span class="badge text-bg-<?php echo $row['status'] == 'hadir' ? 'success' : ($row['status'] == 'terlambat' ? 'warning' : 'danger'); ?>">
                              <?php echo ucfirst($row['status']); ?>
                            </span>
                          </td>
                        </tr>
                      <?php endwhile; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="4" class="text-center">Belum ada riwayat presensi</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Right col -->
        <div class="col-md-4">
          <!-- Profil Singkat -->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="bi bi-person-fill me-1"></i>
                Profil Saya
              </h3>
            </div>
            <div class="card-body">
              <div class="text-center mb-3">
                <img src="../assets/img/user2-160x160.jpg" class="rounded-circle" width="80" height="80" alt="Foto Profil">
              </div>
              <p><strong>Nama:</strong> <?php echo $data_pegawai ? htmlspecialchars($data_pegawai['nama']) : '-'; ?></p>
                <p><strong>NIP:</strong> <?php echo $data_pegawai ? htmlspecialchars($data_pegawai['nip']) : '-'; ?></p>
                <p><strong>Jabatan:</strong> <?php echo $data_pegawai ? htmlspecialchars($data_pegawai['jabatan']) : '-'; ?></p>
                <p><strong>Email:</strong> <?php echo $data_pegawai ? htmlspecialchars($data_pegawai['email']) : '-'; ?></p>
                <p><strong>Telepon:</strong> <?php echo $data_pegawai ? htmlspecialchars($data_pegawai['telepon']) : '-'; ?></p>
              <div class="text-center">
                <a href="profil.php" class="btn btn-primary btn-sm">
                  <i class="bi bi-pencil"></i> Edit Profil
                </a>
              </div>
            </div>
          </div>
          
          <!-- Riwayat Gaji -->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="bi bi-cash-stack me-1"></i>
                Riwayat Gaji
              </h3>
              <div class="card-tools">
                <a href="gaji_saya.php" class="btn btn-primary btn-sm">
                  <i class="bi bi-eye"></i> Lihat Semua
                </a>
              </div>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-sm">
                  <thead>
                    <tr>
                      <th>Periode</th>
                      <th>Total Gaji</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (mysqli_num_rows($result_riwayat_gaji) > 0): ?>
                      <?php while ($row = mysqli_fetch_assoc($result_riwayat_gaji)): ?>
                        <tr>
                          <td><?php echo date('M Y', strtotime($row['periode'])); ?></td>
                          <td>Rp <?php echo number_format($row['total_gaji'], 0, ',', '.'); ?></td>
                        </tr>
                      <?php endwhile; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="2" class="text-center">Belum ada riwayat gaji</td>
                      </tr>
                    <?php endif; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          
          <!-- Quick Actions -->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="bi bi-lightning-fill me-1"></i>
                Aksi Cepat
              </h3>
            </div>
            <div class="card-body">
              <div class="d-grid gap-2">
                <a href="presensi/presensi.php" class="btn btn-primary">
                  <i class="bi bi-calendar-check"></i> Presensi
                </a>
                <a href="riwayat_presensi.php" class="btn btn-info">
                  <i class="bi bi-calendar-week"></i> Riwayat Presensi
                </a>
                <a href="slip_gaji_saya.php" class="btn btn-success">
                  <i class="bi bi-file-earmark-pdf"></i> Slip Gaji
                </a>
                <a href="profil.php" class="btn btn-warning">
                  <i class="bi bi-person-gear"></i> Edit Profil
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
      
    </div>
    <!--end::Container-->
  </div>
  <!--end::App Content-->
</main>
<!--end::App Main-->

<?php
// Page specific scripts
$page_scripts = '
<script>
  // Auto refresh setiap 10 menit
  setTimeout(function() {
    location.reload();
  }, 600000); // 10 menit
  
  // Update waktu real-time
  function updateTime() {
    const now = new Date();
    const timeString = now.toLocaleTimeString("id-ID", {
      timeZone: "Asia/Makassar",
      hour12: false
    });
    const dateString = now.toLocaleDateString("id-ID", {
      timeZone: "Asia/Makassar",
      weekday: "long",
      year: "numeric",
      month: "long",
      day: "numeric"
    });
    
    // Update jika ada element untuk menampilkan waktu
    const timeElement = document.getElementById("current-time");
    if (timeElement) {
      timeElement.textContent = dateString + " - " + timeString;
    }
  }
  
  // Update setiap detik
  setInterval(updateTime, 1000);
  updateTime();
</script>
';

// Include footer
include '../includes/footer.php';
?>