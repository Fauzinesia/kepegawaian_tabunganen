<?php
// Mulai session
session_start();

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Include koneksi database
require_once '../config/koneksi.php';

// Set page title
$page_title = 'Dashboard Admin';

// Query untuk mendapatkan statistik
$query_total_pegawai = "SELECT COUNT(*) as total FROM pegawai WHERE aktif = 1";
$result_total_pegawai = mysqli_query($koneksi, $query_total_pegawai);
$total_pegawai = mysqli_fetch_assoc($result_total_pegawai)['total'];

$query_total_jabatan = "SELECT COUNT(*) as total FROM jabatan";
$result_total_jabatan = mysqli_query($koneksi, $query_total_jabatan);
$total_jabatan = mysqli_fetch_assoc($result_total_jabatan)['total'];

$query_presensi_hari_ini = "SELECT COUNT(*) as total FROM presensi WHERE DATE(tanggal) = CURDATE()";
$result_presensi_hari_ini = mysqli_query($koneksi, $query_presensi_hari_ini);
$presensi_hari_ini = mysqli_fetch_assoc($result_presensi_hari_ini)['total'];

$query_total_gaji_bulan_ini = "SELECT SUM(gaji_bersih) as total FROM gaji WHERE periode_bulan = MONTH(CURDATE()) AND periode_tahun = YEAR(CURDATE())";
$result_total_gaji_bulan_ini = mysqli_query($koneksi, $query_total_gaji_bulan_ini);
$total_gaji_bulan_ini = mysqli_fetch_assoc($result_total_gaji_bulan_ini)['total'] ?? 0;

// Query untuk pegawai terbaru
$query_pegawai_terbaru = "SELECT nama, nip, email, created_at FROM pegawai ORDER BY created_at DESC LIMIT 5";
$result_pegawai_terbaru = mysqli_query($koneksi, $query_pegawai_terbaru);

// Query untuk presensi hari ini
$query_presensi_detail = "SELECT p.nama, pr.tanggal, pr.status, pr.created_at 
                         FROM presensi pr 
                         JOIN pegawai p ON pr.pegawai_id = p.pegawai_id 
                         WHERE DATE(pr.tanggal) = CURDATE() 
                         ORDER BY pr.created_at DESC LIMIT 10";
$result_presensi_detail = mysqli_query($koneksi, $query_presensi_detail);

// Query untuk data grafik
// Data presensi 7 hari terakhir
$query_presensi_7hari = "SELECT DATE(tanggal) as tanggal, COUNT(*) as jumlah 
                        FROM presensi 
                        WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) 
                        GROUP BY DATE(tanggal) 
                        ORDER BY tanggal ASC";
$result_presensi_7hari = mysqli_query($koneksi, $query_presensi_7hari);
$data_presensi_7hari = [];
while ($row = mysqli_fetch_assoc($result_presensi_7hari)) {
    $data_presensi_7hari[] = $row;
}

// Data gaji per bulan (6 bulan terakhir)
$query_gaji_6bulan = "SELECT periode_bulan, periode_tahun, SUM(gaji_bersih) as total_gaji 
                     FROM gaji 
                     WHERE (periode_tahun = YEAR(CURDATE()) AND periode_bulan <= MONTH(CURDATE())) 
                        OR (periode_tahun = YEAR(CURDATE())-1 AND periode_bulan > MONTH(CURDATE())) 
                     GROUP BY periode_tahun, periode_bulan 
                     ORDER BY periode_tahun ASC, periode_bulan ASC 
                     LIMIT 6";
$result_gaji_6bulan = mysqli_query($koneksi, $query_gaji_6bulan);
$data_gaji_6bulan = [];
while ($row = mysqli_fetch_assoc($result_gaji_6bulan)) {
    $data_gaji_6bulan[] = $row;
}

// Data status presensi hari ini
$query_status_presensi = "SELECT status, COUNT(*) as jumlah 
                         FROM presensi 
                         WHERE DATE(tanggal) = CURDATE() 
                         GROUP BY status";
$result_status_presensi = mysqli_query($koneksi, $query_status_presensi);
$data_status_presensi = [];
while ($row = mysqli_fetch_assoc($result_status_presensi)) {
    $data_status_presensi[] = $row;
}

// Data pegawai per jabatan
$query_pegawai_jabatan = "SELECT j.nama_jabatan, COUNT(p.pegawai_id) as jumlah 
                        FROM jabatan j 
                        LEFT JOIN pegawai p ON j.jabatan_id = p.jabatan_id AND p.aktif = 1 
                        GROUP BY j.jabatan_id, j.nama_jabatan 
                        ORDER BY jumlah DESC";
$result_pegawai_jabatan = mysqli_query($koneksi, $query_pegawai_jabatan);
$data_pegawai_jabatan = [];
while ($row = mysqli_fetch_assoc($result_pegawai_jabatan)) {
    $data_pegawai_jabatan[] = $row;
}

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
          <h3 class="mb-0">Dashboard Admin</h3>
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
      
      <!-- Info boxes -->
      <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box">
            <span class="info-box-icon text-bg-primary shadow-sm">
              <i class="bi bi-people-fill"></i>
            </span>
            <div class="info-box-content">
              <span class="info-box-text">Total Pegawai</span>
              <span class="info-box-number"><?php echo number_format($total_pegawai); ?></span>
            </div>
          </div>
        </div>
        
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box">
            <span class="info-box-icon text-bg-success shadow-sm">
              <i class="bi bi-briefcase-fill"></i>
            </span>
            <div class="info-box-content">
              <span class="info-box-text">Total Jabatan</span>
              <span class="info-box-number"><?php echo number_format($total_jabatan); ?></span>
            </div>
          </div>
        </div>
        
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box">
            <span class="info-box-icon text-bg-warning shadow-sm">
              <i class="bi bi-calendar-check-fill"></i>
            </span>
            <div class="info-box-content">
              <span class="info-box-text">Presensi Hari Ini</span>
              <span class="info-box-number"><?php echo number_format($presensi_hari_ini); ?></span>
            </div>
          </div>
        </div>
        
        <div class="col-12 col-sm-6 col-md-3">
          <div class="info-box">
            <span class="info-box-icon text-bg-danger shadow-sm">
              <i class="bi bi-cash-stack"></i>
            </span>
            <div class="info-box-content">
              <span class="info-box-text">Gaji Bulan Ini</span>
              <span class="info-box-number">Rp <?php echo number_format($total_gaji_bulan_ini, 0, ',', '.'); ?></span>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Charts Section -->
      <div class="row mb-4">
        <!-- Grafik Presensi 7 Hari Terakhir -->
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="bi bi-bar-chart-fill me-1"></i>
                Presensi 7 Hari Terakhir
              </h3>
            </div>
            <div class="card-body">
              <canvas id="presensiChart" height="200"></canvas>
            </div>
          </div>
        </div>
        
        <!-- Grafik Gaji 6 Bulan Terakhir -->
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="bi bi-graph-up me-1"></i>
                Trend Gaji 6 Bulan Terakhir
              </h3>
            </div>
            <div class="card-body">
              <canvas id="gajiChart" height="200"></canvas>
            </div>
          </div>
        </div>
      </div>
      
      <div class="row mb-4">
        <!-- Grafik Status Presensi Hari Ini -->
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="bi bi-pie-chart-fill me-1"></i>
                Status Presensi Hari Ini
              </h3>
            </div>
            <div class="card-body">
              <canvas id="statusPresensiChart" height="200"></canvas>
            </div>
          </div>
        </div>
        
        <!-- Grafik Pegawai per Jabatan -->
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="bi bi-people-fill me-1"></i>
                Distribusi Pegawai per Jabatan
              </h3>
            </div>
            <div class="card-body">
              <canvas id="pegawaiJabatanChart" height="200"></canvas>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Main row -->
      <div class="row">
        <!-- Left col -->
        <div class="col-md-8">
          <!-- Pegawai Terbaru -->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="bi bi-people-fill me-1"></i>
                Pegawai Terbaru
              </h3>
              <div class="card-tools">
                <a href="data_pegawai.php" class="btn btn-primary btn-sm">
                  <i class="bi bi-eye"></i> Lihat Semua
                </a>
              </div>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-striped">
                  <thead>
                    <tr>
                      <th>Nama</th>
                      <th>NIP</th>
                      <th>Email</th>
                      <th>Tanggal Daftar</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (mysqli_num_rows($result_pegawai_terbaru) > 0): ?>
                      <?php while ($row = mysqli_fetch_assoc($result_pegawai_terbaru)): ?>
                        <tr>
                          <td><?php echo htmlspecialchars($row['nama']); ?></td>
                          <td><?php echo htmlspecialchars($row['nip']); ?></td>
                          <td><?php echo htmlspecialchars($row['email']); ?></td>
                          <td><?php echo date('d/m/Y', strtotime($row['created_at'])); ?></td>
                        </tr>
                      <?php endwhile; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="4" class="text-center">Belum ada data pegawai</td>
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
          <!-- Presensi Hari Ini -->
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="bi bi-calendar-check-fill me-1"></i>
                Presensi Hari Ini
              </h3>
              <div class="card-tools">
                <a href="data_presensi.php" class="btn btn-primary btn-sm">
                  <i class="bi bi-eye"></i> Lihat Semua
                </a>
              </div>
            </div>
            <div class="card-body p-0">
              <div class="table-responsive">
                <table class="table table-sm">
                  <thead>
                    <tr>
                      <th>Nama</th>
                      <th>Masuk</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php if (mysqli_num_rows($result_presensi_detail) > 0): ?>
                      <?php while ($row = mysqli_fetch_assoc($result_presensi_detail)): ?>
                        <tr>
                          <td><?php echo htmlspecialchars($row['nama']); ?></td>
                          <td><?php echo $row['created_at'] ? date('H:i', strtotime($row['created_at'])) : '-'; ?></td>
                          <td>
                            <?php 
                            $status_class = '';
                            switch($row['status']) {
                              case 'hadir':
                                $status_class = 'badge text-bg-success';
                                break;
                              case 'terlambat':
                                $status_class = 'badge text-bg-warning';
                                break;
                              case 'alpha':
                                $status_class = 'badge text-bg-danger';
                                break;
                              default:
                                $status_class = 'badge text-bg-secondary';
                            }
                            ?>
                            <span class="<?php echo $status_class; ?>"><?php echo ucfirst($row['status']); ?></span>
                          </td>
                        </tr>
                      <?php endwhile; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="3" class="text-center">Belum ada presensi hari ini</td>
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
                <a href="tambah_pegawai.php" class="btn btn-primary">
                  <i class="bi bi-person-plus-fill"></i> Tambah Pegawai
                </a>
                <a href="hitung_gaji.php" class="btn btn-success">
                  <i class="bi bi-calculator"></i> Hitung Gaji
                </a>
                <a href="rekap_presensi.php" class="btn btn-info">
                  <i class="bi bi-file-earmark-text"></i> Rekap Presensi
                </a>
                <a href="laporan_gaji.php" class="btn btn-warning">
                  <i class="bi bi-file-earmark-pdf"></i> Laporan Gaji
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
<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Data untuk grafik dari PHP
const presensiData = ' . json_encode($data_presensi_7hari) . ';
const gajiData = ' . json_encode($data_gaji_6bulan) . ';
const statusPresensiData = ' . json_encode($data_status_presensi) . ';
const pegawaiJabatanData = ' . json_encode($data_pegawai_jabatan) . ';

// Grafik Presensi 7 Hari Terakhir
const presensiCtx = document.getElementById("presensiChart").getContext("2d");
const presensiChart = new Chart(presensiCtx, {
    type: "line",
    data: {
        labels: presensiData.map(item => {
            const date = new Date(item.tanggal);
            return date.toLocaleDateString("id-ID", {weekday: "short", day: "numeric", month: "short"});
        }),
        datasets: [{
            label: "Jumlah Presensi",
            data: presensiData.map(item => item.jumlah),
            borderColor: "rgb(75, 192, 192)",
            backgroundColor: "rgba(75, 192, 192, 0.2)",
            tension: 0.1,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

// Grafik Gaji 6 Bulan Terakhir
const gajiCtx = document.getElementById("gajiChart").getContext("2d");
const gajiChart = new Chart(gajiCtx, {
    type: "bar",
    data: {
        labels: gajiData.map(item => {
            const bulan = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
            return bulan[item.periode_bulan - 1] + " " + item.periode_tahun;
        }),
        datasets: [{
            label: "Total Gaji (Rp)",
            data: gajiData.map(item => item.total_gaji),
            backgroundColor: "rgba(54, 162, 235, 0.8)",
            borderColor: "rgba(54, 162, 235, 1)",
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return "Rp " + value.toLocaleString("id-ID");
                    }
                }
            }
        },
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return "Total: Rp " + context.parsed.y.toLocaleString("id-ID");
                    }
                }
            }
        }
    }
});

// Grafik Status Presensi Hari Ini (Pie Chart)
const statusPresensiCtx = document.getElementById("statusPresensiChart").getContext("2d");
const statusPresensiChart = new Chart(statusPresensiCtx, {
    type: "doughnut",
    data: {
        labels: statusPresensiData.map(item => item.status.toUpperCase()),
        datasets: [{
            data: statusPresensiData.map(item => item.jumlah),
            backgroundColor: [
                "rgba(75, 192, 192, 0.8)",
                "rgba(255, 206, 86, 0.8)",
                "rgba(255, 99, 132, 0.8)",
                "rgba(153, 102, 255, 0.8)"
            ],
            borderColor: [
                "rgba(75, 192, 192, 1)",
                "rgba(255, 206, 86, 1)",
                "rgba(255, 99, 132, 1)",
                "rgba(153, 102, 255, 1)"
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: "bottom"
            }
        }
    }
});

// Grafik Pegawai per Jabatan (Horizontal Bar)
const pegawaiJabatanCtx = document.getElementById("pegawaiJabatanChart").getContext("2d");
const pegawaiJabatanChart = new Chart(pegawaiJabatanCtx, {
    type: "bar",
    data: {
        labels: pegawaiJabatanData.map(item => item.nama_jabatan),
        datasets: [{
            label: "Jumlah Pegawai",
            data: pegawaiJabatanData.map(item => item.jumlah),
            backgroundColor: "rgba(255, 159, 64, 0.8)",
            borderColor: "rgba(255, 159, 64, 1)",
            borderWidth: 1
        }]
    },
    options: {
        indexAxis: "y",
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            x: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});

// Auto refresh setiap 5 menit
setTimeout(function() {
    location.reload();
}, 300000); // 5 menit
</script>
';

// Include footer
include '../includes/footer.php';
?>