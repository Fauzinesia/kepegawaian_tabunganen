<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role pegawai
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pegawai') {
    header('Location: ../../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';
$today = date('Y-m-d');

// Proses absen masuk/keluar
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'masuk') {
        // Cek apakah sudah absen masuk hari ini
        $check_query = "SELECT presensi_id, jam_masuk FROM presensi WHERE pegawai_id = (SELECT pegawai_id FROM users WHERE user_id = $user_id) AND tanggal = '$today'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $existing = mysqli_fetch_assoc($check_result);
            if ($existing['jam_masuk'] != null) {
                $message = 'Anda sudah melakukan absen masuk hari ini!';
                $message_type = 'warning';
            } else {
                // Update jam masuk jika belum ada
                $foto_masuk = null;
                if (isset($_POST['foto_data']) && !empty($_POST['foto_data'])) {
                    $upload_dir = '../../uploads/presensi/';
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $foto_data = $_POST['foto_data'];
                    $foto_data = str_replace('data:image/png;base64,', '', $foto_data);
                    $foto_data = str_replace(' ', '+', $foto_data);
                    $foto_binary = base64_decode($foto_data);
                    
                    $filename = 'masuk_' . $user_id . '_' . date('Ymd_His') . '.png';
                    $filepath = $upload_dir . $filename;
                    
                    if (file_put_contents($filepath, $foto_binary)) {
                        $foto_masuk = 'uploads/presensi/' . $filename;
                    }
                }
                
                $lat_masuk = isset($_POST['latitude']) ? (float)$_POST['latitude'] : null;
                $lng_masuk = isset($_POST['longitude']) ? (float)$_POST['longitude'] : null;
                $jam_masuk = date('H:i:s');
                
                $update_query = "UPDATE presensi SET jam_masuk = '$jam_masuk', foto_masuk = '$foto_masuk', lat_masuk = '$lat_masuk', lng_masuk = '$lng_masuk', updated_at = NOW() WHERE presensi_id = {$existing['presensi_id']}";
                
                if (mysqli_query($conn, $update_query)) {
                    $message = 'Absen masuk berhasil dicatat!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal mencatat absen masuk: ' . mysqli_error($conn);
                    $message_type = 'danger';
                }
            }
        } else {
            // Buat record baru untuk presensi
            $foto_masuk = null;
            if (isset($_POST['foto_data']) && !empty($_POST['foto_data'])) {
                $upload_dir = '../../uploads/presensi/';
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }
                
                $foto_data = $_POST['foto_data'];
                $foto_data = str_replace('data:image/png;base64,', '', $foto_data);
                $foto_data = str_replace(' ', '+', $foto_data);
                $foto_binary = base64_decode($foto_data);
                
                $filename = 'masuk_' . $user_id . '_' . date('Ymd_His') . '.png';
                $filepath = $upload_dir . $filename;
                
                if (file_put_contents($filepath, $foto_binary)) {
                    $foto_masuk = 'uploads/presensi/' . $filename;
                }
            }
            
            $lat_masuk = isset($_POST['latitude']) ? (float)$_POST['latitude'] : null;
            $lng_masuk = isset($_POST['longitude']) ? (float)$_POST['longitude'] : null;
            $jam_masuk = date('H:i:s');
            
            $insert_query = "INSERT INTO presensi (pegawai_id, tanggal, status, jam_masuk, foto_masuk, lat_masuk, lng_masuk, created_at) 
                           VALUES ((SELECT pegawai_id FROM users WHERE user_id = $user_id), '$today', 'HADIR', '$jam_masuk', '$foto_masuk', '$lat_masuk', '$lng_masuk', NOW())";
            
            if (mysqli_query($conn, $insert_query)) {
                $message = 'Absen masuk berhasil dicatat!';
                $message_type = 'success';
            } else {
                $message = 'Gagal mencatat absen masuk: ' . mysqli_error($conn);
                $message_type = 'danger';
            }
        }
    } elseif ($action == 'keluar') {
        // Cek apakah sudah absen masuk dan belum absen keluar hari ini
        $check_query = "SELECT presensi_id, jam_masuk, jam_keluar FROM presensi WHERE pegawai_id = (SELECT pegawai_id FROM users WHERE user_id = $user_id) AND tanggal = '$today'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) == 0) {
            $message = 'Anda belum melakukan absen masuk hari ini!';
            $message_type = 'warning';
        } else {
            $presensi = mysqli_fetch_assoc($check_result);
            if ($presensi['jam_masuk'] == null) {
                $message = 'Anda belum melakukan absen masuk hari ini!';
                $message_type = 'warning';
            } elseif ($presensi['jam_keluar'] != null) {
                $message = 'Anda sudah melakukan absen keluar hari ini!';
                $message_type = 'warning';
            } else {
                // Handle foto keluar
                $foto_keluar = null;
                if (isset($_POST['foto_data']) && !empty($_POST['foto_data'])) {
                    $upload_dir = '../../uploads/presensi/';
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $foto_data = $_POST['foto_data'];
                    $foto_data = str_replace('data:image/png;base64,', '', $foto_data);
                    $foto_data = str_replace(' ', '+', $foto_data);
                    $foto_binary = base64_decode($foto_data);
                    
                    $filename = 'keluar_' . $user_id . '_' . date('Ymd_His') . '.png';
                    $filepath = $upload_dir . $filename;
                    
                    if (file_put_contents($filepath, $foto_binary)) {
                        $foto_keluar = 'uploads/presensi/' . $filename;
                    }
                }
                
                $lat_keluar = isset($_POST['latitude']) ? (float)$_POST['latitude'] : null;
                $lng_keluar = isset($_POST['longitude']) ? (float)$_POST['longitude'] : null;
                $jam_keluar = date('H:i:s');
                
                $update_query = "UPDATE presensi SET jam_keluar = '$jam_keluar', foto_keluar = '$foto_keluar', lat_keluar = '$lat_keluar', lng_keluar = '$lng_keluar', updated_at = NOW() WHERE presensi_id = {$presensi['presensi_id']}";
                
                if (mysqli_query($conn, $update_query)) {
                    $message = 'Absen keluar berhasil dicatat!';
                    $message_type = 'success';
                } else {
                    $message = 'Gagal mencatat absen keluar: ' . mysqli_error($conn);
                    $message_type = 'danger';
                }
            }
        }
    } elseif ($action == 'izin') {
        // Cek apakah sudah ada presensi hari ini
        $check_query = "SELECT presensi_id FROM presensi WHERE pegawai_id = (SELECT pegawai_id FROM users WHERE user_id = $user_id) AND tanggal = '$today'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) > 0) {
            $message = 'Anda sudah memiliki catatan presensi hari ini!';
            $message_type = 'warning';
        } else {
            $status = strtoupper($_POST['status_izin']);
            $insert_query = "INSERT INTO presensi (pegawai_id, tanggal, status, created_at) 
                           VALUES ((SELECT pegawai_id FROM users WHERE user_id = $user_id), '$today', '$status', NOW())";
            
            if (mysqli_query($conn, $insert_query)) {
                $message = 'Pengajuan ' . ucfirst(strtolower($status)) . ' berhasil dicatat!';
                $message_type = 'success';
            } else {
                $message = 'Gagal mencatat pengajuan: ' . mysqli_error($conn);
                $message_type = 'danger';
            }
        }
    }
}

// Ambil data presensi hari ini
$today_query = "SELECT * FROM presensi WHERE pegawai_id = (SELECT pegawai_id FROM users WHERE user_id = $user_id) AND tanggal = '$today'";
$today_result = mysqli_query($conn, $today_query);
$today_presensi = mysqli_fetch_assoc($today_result);

// Ambil data presensi bulan ini
$current_month = date('Y-m');
$month_query = "SELECT * FROM presensi WHERE pegawai_id = (SELECT pegawai_id FROM users WHERE user_id = $user_id) AND DATE_FORMAT(tanggal, '%Y-%m') = '$current_month' ORDER BY tanggal DESC LIMIT 10";
$month_result = mysqli_query($conn, $month_query);

// Statistik bulan ini
$stats_query = "SELECT 
    COUNT(*) as total_hari,
    COUNT(CASE WHEN status = 'HADIR' THEN 1 END) as hadir,
    COUNT(CASE WHEN status = 'IZIN' THEN 1 END) as izin,
    COUNT(CASE WHEN status = 'SAKIT' THEN 1 END) as sakit,
    COUNT(CASE WHEN status = 'ALPHA' THEN 1 END) as alpha
    FROM presensi 
    WHERE pegawai_id = (SELECT pegawai_id FROM users WHERE user_id = $user_id) AND DATE_FORMAT(tanggal, '%Y-%m') = '$current_month'";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Presensi | Sistem Kepegawaian</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="../../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../../css/adminlte.min.css">
    
    <style>
        .clock {
            font-size: 2rem;
            font-weight: bold;
            color: #007bff;
        }
        .date {
            font-size: 1.2rem;
            color: #6c757d;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <!-- Header -->
    <?php include '../../includes/header.php'; ?>
    <?php include '../../includes/sidebar.php'; ?>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Presensi</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">Presensi</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <?php if ($message): ?>
                <div class="alert alert-<?= $message_type ?> alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <?= $message ?>
                </div>
                <?php endif; ?>
                
                <!-- Jam dan Tanggal -->
                <div class="row">
                    <div class="col-12">
                        <div class="card card-primary">
                            <div class="card-body text-center">
                                <div class="clock" id="clock"></div>
                                <div class="date"><?= date('l, d F Y') ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Status Presensi Hari Ini -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Status Presensi Hari Ini</h3>
                            </div>
                            <div class="card-body">
                                <?php if ($today_presensi): ?>
                                    <div class="alert alert-info">
                                        <h5><i class="icon fas fa-info"></i> Status: <?= ucfirst(strtolower($today_presensi['status'])) ?></h5>
                                        <p><strong>Tanggal:</strong> <?= date('d/m/Y', strtotime($today_presensi['tanggal'])) ?></p>
                                        <?php if ($today_presensi['jam_masuk']): ?>
                                            <p><strong>Jam Masuk:</strong> <?= $today_presensi['jam_masuk'] ?></p>
                                        <?php endif; ?>
                                        <?php if ($today_presensi['jam_keluar']): ?>
                                            <p><strong>Jam Keluar:</strong> <?= $today_presensi['jam_keluar'] ?></p>
                                        <?php endif; ?>
                                        <p><strong>Dibuat:</strong> <?= date('d/m/Y H:i', strtotime($today_presensi['created_at'])) ?></p>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-warning">
                                        <h5><i class="icon fas fa-exclamation-triangle"></i> Belum Presensi</h5>
                                        <p>Anda belum melakukan presensi hari ini.</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Presensi -->
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Form Presensi</h3>
                            </div>
                            <div class="card-body">
                                <?php if (!$today_presensi || ($today_presensi && !$today_presensi['jam_masuk'])): ?>
                                    <!-- Belum absen masuk -->
                                    <div class="mb-3">
                                        <div class="card card-success">
                                            <div class="card-header">
                                                <h5 class="card-title mb-0"><i class="fas fa-camera"></i> Foto Absen Masuk</h5>
                                            </div>
                                            <div class="card-body text-center">
                                                <video id="camera" width="300" height="200" autoplay style="border: 1px solid #ddd; border-radius: 5px;"></video>
                                                <canvas id="canvas" width="300" height="200" style="display: none;"></canvas>
                                                <br><br>
                                                <button type="button" id="captureBtn" class="btn btn-info btn-sm">
                                                    <i class="fas fa-camera"></i> Ambil Foto
                                                </button>
                                                <button type="button" id="retakeBtn" class="btn btn-warning btn-sm" style="display: none;">
                                                    <i class="fas fa-redo"></i> Foto Ulang
                                                </button>
                                                <div id="locationStatus" class="mt-2">
                                                    <small class="text-muted"><i class="fas fa-map-marker-alt"></i> Mendeteksi lokasi...</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-6">
                                            <form method="POST" id="presensiForm">
                                                <input type="hidden" name="action" value="masuk">
                                                <input type="hidden" name="foto_data" id="fotoData">
                                                <input type="hidden" name="latitude" id="latitude">
                                                <input type="hidden" name="longitude" id="longitude">
                                                <button type="submit" class="btn btn-success btn-block" id="absenMasukBtn" disabled>
                                                    <i class="fas fa-sign-in-alt"></i> Absen Masuk
                                                </button>
                                            </form>
                                        </div>
                                        <div class="col-6">
                                            <button type="button" class="btn btn-warning btn-block" data-toggle="modal" data-target="#izinModal">
                                                <i class="fas fa-file-medical"></i> Izin/Sakit
                                            </button>
                                        </div>
                                    </div>
                                <?php elseif ($today_presensi && $today_presensi['jam_masuk'] && !$today_presensi['jam_keluar']): ?>
                                    <!-- Sudah absen masuk, belum keluar -->
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i> Anda sudah absen masuk pada <?= $today_presensi['jam_masuk'] ?>. Silakan ambil foto untuk absen keluar.
                                    </div>
                                    <div class="mb-3">
                                        <div class="card card-danger">
                                            <div class="card-header">
                                                <h5 class="card-title mb-0"><i class="fas fa-camera"></i> Foto Absen Keluar</h5>
                                            </div>
                                            <div class="card-body text-center">
                                                <video id="camera2" width="300" height="200" autoplay style="border: 1px solid #ddd; border-radius: 5px;"></video>
                                                <canvas id="canvas2" width="300" height="200" style="display: none;"></canvas>
                                                <br><br>
                                                <button type="button" id="captureBtn2" class="btn btn-info btn-sm">
                                                    <i class="fas fa-camera"></i> Ambil Foto
                                                </button>
                                                <button type="button" id="retakeBtn2" class="btn btn-warning btn-sm" style="display: none;">
                                                    <i class="fas fa-redo"></i> Foto Ulang
                                                </button>
                                                <div id="locationStatus2" class="mt-2">
                                                    <small class="text-muted"><i class="fas fa-map-marker-alt"></i> Mendeteksi lokasi...</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <form method="POST" id="presensiKeluarForm">
                                        <input type="hidden" name="action" value="keluar">
                                        <input type="hidden" name="foto_data" id="fotoDataKeluar">
                                        <input type="hidden" name="latitude" id="latitudeKeluar">
                                        <input type="hidden" name="longitude" id="longitudeKeluar">
                                        <button type="submit" class="btn btn-danger btn-block" id="absenKeluarBtn" disabled>
                                            <i class="fas fa-sign-out-alt"></i> Absen Keluar
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <!-- Sudah lengkap atau izin/sakit -->
                                    <div class="alert alert-success">
                                        <i class="fas fa-check-circle"></i> Presensi hari ini sudah lengkap.
                                        <?php if ($today_presensi['jam_masuk'] && $today_presensi['jam_keluar']): ?>
                                            <br><small>Masuk: <?= $today_presensi['jam_masuk'] ?> | Keluar: <?= $today_presensi['jam_keluar'] ?></small>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Statistik Bulan Ini -->
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3><?= $stats['hadir'] ?></h3>
                                <p>Hadir</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3><?= $stats['izin'] ?></h3>
                                <p>Izin</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3><?= $stats['sakit'] ?></h3>
                                <p>Sakit</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-injured"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3><?= $stats['alpha'] ?></h3>
                                <p>Alpha</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-times"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Riwayat Presensi -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Riwayat Presensi Bulan Ini</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="presensiTable" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Tanggal</th>
                                                <th>Waktu Presensi</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $no = 1;
                                            while ($row = mysqli_fetch_assoc($month_result)): 
                                            ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                                <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                                                <td>
                                    <?php 
                                    $status_class = '';
                                    switch($row['status']) {
                                        case 'HADIR': $status_class = 'success'; break;
                                        case 'IZIN': $status_class = 'warning'; break;
                                        case 'SAKIT': $status_class = 'info'; break;
                                        case 'ALPHA': $status_class = 'danger'; break;
                                        default: $status_class = 'secondary';
                                    }
                                    ?>
                                    <span class="badge badge-<?= $status_class ?>"><?= ucfirst(strtolower($row['status'])) ?></span>
                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <?php include '../../includes/footer.php'; ?>
</div>

<!-- Modal Izin/Sakit -->
<div class="modal fade" id="izinModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Pengajuan Izin/Sakit</h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form method="POST">
                <input type="hidden" name="action" value="izin">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Jenis Pengajuan</label>
                        <select name="status_izin" class="form-control" required>
                            <option value="">Pilih Jenis</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Ajukan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- DataTables -->
<script src="../../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<!-- AdminLTE App -->
<script src="../../js/adminlte.min.js"></script>

<script>
// Update jam real-time
function updateClock() {
    const now = new Date();
    const timeString = now.toLocaleTimeString('id-ID', {
        hour12: false,
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
    document.getElementById('clock').textContent = timeString;
}

// Update setiap detik
setInterval(updateClock, 1000);
updateClock(); // Panggil sekali saat load

// Variabel global untuk kamera dan lokasi
let stream = null;
let stream2 = null;
let currentPosition = null;

// Fungsi untuk mendapatkan lokasi GPS (untuk absen masuk)
function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                currentPosition = position;
                document.getElementById('latitude').value = position.coords.latitude;
                document.getElementById('longitude').value = position.coords.longitude;
                document.getElementById('locationStatus').innerHTML = 
                    '<small class="text-success"><i class="fas fa-map-marker-alt"></i> Lokasi terdeteksi</small>';
                checkPresensiReady();
            },
            function(error) {
                console.error('Error getting location:', error);
                document.getElementById('locationStatus').innerHTML = 
                    '<small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Gagal mendapatkan lokasi</small>';
            }
        );
    } else {
        document.getElementById('locationStatus').innerHTML = 
            '<small class="text-danger"><i class="fas fa-times"></i> GPS tidak didukung</small>';
    }
}

// Fungsi untuk mendapatkan lokasi GPS (untuk absen keluar)
function getLocationKeluar() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                currentPosition = position;
                document.getElementById('latitudeKeluar').value = position.coords.latitude;
                document.getElementById('longitudeKeluar').value = position.coords.longitude;
                document.getElementById('locationStatus2').innerHTML = 
                    '<small class="text-success"><i class="fas fa-map-marker-alt"></i> Lokasi terdeteksi</small>';
                checkPresensiKeluarReady();
            },
            function(error) {
                console.error('Error getting location:', error);
                document.getElementById('locationStatus2').innerHTML = 
                    '<small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Gagal mendapatkan lokasi</small>';
            }
        );
    } else {
        document.getElementById('locationStatus2').innerHTML = 
            '<small class="text-danger"><i class="fas fa-times"></i> GPS tidak didukung</small>';
    }
}



// Fungsi untuk mengaktifkan kamera (absen masuk)
function startCamera() {
    const video = document.getElementById('camera');
    if (video) {
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(function(mediaStream) {
                stream = mediaStream;
                video.srcObject = mediaStream;
            })
            .catch(function(error) {
                console.error('Error accessing camera:', error);
                alert('Gagal mengakses kamera. Pastikan browser memiliki izin kamera.');
            });
    }
}

// Fungsi untuk mengaktifkan kamera (absen keluar)
function startCamera2() {
    const video = document.getElementById('camera2');
    if (video) {
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(function(mediaStream) {
                stream2 = mediaStream;
                video.srcObject = mediaStream;
            })
            .catch(function(error) {
                console.error('Error accessing camera:', error);
                alert('Gagal mengakses kamera. Pastikan browser memiliki izin kamera.');
            });
    }
}



// Fungsi untuk mengambil foto (absen masuk)
function capturePhoto() {
    const video = document.getElementById('camera');
    const canvas = document.getElementById('canvas');
    const context = canvas.getContext('2d');
    
    context.drawImage(video, 0, 0, canvas.width, canvas.height);
    const dataURL = canvas.toDataURL('image/png');
    
    document.getElementById('fotoData').value = dataURL;
    
    // Tampilkan preview foto
    video.style.display = 'none';
    canvas.style.display = 'block';
    document.getElementById('captureBtn').style.display = 'none';
    document.getElementById('retakeBtn').style.display = 'inline-block';
    
    checkPresensiReady();
}

// Fungsi untuk mengambil foto (absen keluar)
function capturePhoto2() {
    const video = document.getElementById('camera2');
    const canvas = document.getElementById('canvas2');
    const context = canvas.getContext('2d');
    
    context.drawImage(video, 0, 0, canvas.width, canvas.height);
    const dataURL = canvas.toDataURL('image/png');
    
    document.getElementById('fotoDataKeluar').value = dataURL;
    
    // Tampilkan preview foto
    video.style.display = 'none';
    canvas.style.display = 'block';
    document.getElementById('captureBtn2').style.display = 'none';
    document.getElementById('retakeBtn2').style.display = 'inline-block';
    
    checkPresensiKeluarReady();
}



// Fungsi untuk foto ulang (absen masuk)
function retakePhoto() {
    const video = document.getElementById('camera');
    const canvas = document.getElementById('canvas');
    
    video.style.display = 'block';
    canvas.style.display = 'none';
    document.getElementById('captureBtn').style.display = 'inline-block';
    document.getElementById('retakeBtn').style.display = 'none';
    
    document.getElementById('fotoData').value = '';
    document.getElementById('absenMasukBtn').disabled = true;
}

// Fungsi untuk foto ulang (absen keluar)
function retakePhoto2() {
    const video = document.getElementById('camera2');
    const canvas = document.getElementById('canvas2');
    
    video.style.display = 'block';
    canvas.style.display = 'none';
    document.getElementById('captureBtn2').style.display = 'inline-block';
    document.getElementById('retakeBtn2').style.display = 'none';
    
    document.getElementById('fotoDataKeluar').value = '';
    document.getElementById('absenKeluarBtn').disabled = true;
}

// Fungsi untuk mengecek apakah presensi masuk siap
function checkPresensiReady() {
    const fotoData = document.getElementById('fotoData').value;
    const latitude = document.getElementById('latitude').value;
    const longitude = document.getElementById('longitude').value;
    
    if (fotoData && latitude && longitude) {
        document.getElementById('absenMasukBtn').disabled = false;
    }
}

// Fungsi untuk mengecek apakah presensi keluar siap
function checkPresensiKeluarReady() {
    const fotoData = document.getElementById('fotoDataKeluar').value;
    const latitude = document.getElementById('latitudeKeluar').value;
    const longitude = document.getElementById('longitudeKeluar').value;
    
    if (fotoData && latitude && longitude) {
        document.getElementById('absenKeluarBtn').disabled = false;
    }
}

// Event listeners
$(document).ready(function() {
    // Aktifkan kamera dan GPS untuk absen masuk
    if (document.getElementById('camera')) {
        startCamera();
        getLocation();
        
        // Event listener untuk tombol capture absen masuk
        document.getElementById('captureBtn').addEventListener('click', capturePhoto);
        document.getElementById('retakeBtn').addEventListener('click', retakePhoto);
    }
    
    // Aktifkan kamera dan GPS untuk absen keluar
    if (document.getElementById('camera2')) {
        startCamera2();
        getLocationKeluar();
        
        // Event listener untuk tombol capture absen keluar
        document.getElementById('captureBtn2').addEventListener('click', capturePhoto2);
        document.getElementById('retakeBtn2').addEventListener('click', retakePhoto2);
    }
});

// DataTable
$(function () {
    $("#presensiTable").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "pageLength": 15,
        "order": [[ 1, "desc" ]],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        }
    });
});
</script>
</body>
</html>