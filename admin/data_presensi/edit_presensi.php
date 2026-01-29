<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

$pageTitle = 'Edit Presensi';
$error = '';
$success = '';

// Ambil ID presensi dari parameter URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: data_presensi.php');
    exit();
}

$presensi_id = $_GET['id'];

// Ambil data presensi berdasarkan ID
try {
    $stmt = $pdo->prepare("SELECT p.*, pg.nama, pg.nip FROM presensi p 
                          JOIN pegawai pg ON p.pegawai_id = pg.pegawai_id 
                          WHERE p.presensi_id = ?");
    $stmt->execute([$presensi_id]);
    $presensi = $stmt->fetch();
    
    if (!$presensi) {
        header('Location: data_presensi.php');
        exit();
    }
} catch (PDOException $e) {
    $error = "Error: " . $e->getMessage();
}

// Proses update data presensi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pegawai_id = $_POST['pegawai_id'];
    $tanggal = $_POST['tanggal'];
    $jam_masuk = !empty($_POST['jam_masuk']) ? $_POST['jam_masuk'] : null;
    $jam_keluar = !empty($_POST['jam_keluar']) ? $_POST['jam_keluar'] : null;
    $status = strtoupper($_POST['status']);
    $lat_masuk = !empty($_POST['lat_masuk']) ? (float)$_POST['lat_masuk'] : null;
    $lng_masuk = !empty($_POST['lng_masuk']) ? (float)$_POST['lng_masuk'] : null;
    $lat_keluar = !empty($_POST['lat_keluar']) ? (float)$_POST['lat_keluar'] : null;
    $lng_keluar = !empty($_POST['lng_keluar']) ? (float)$_POST['lng_keluar'] : null;
    $keterangan = $_POST['keterangan'] ?? '';
    
    // Handle upload foto masuk jika ada
    $foto_masuk_path = $presensi['foto_masuk']; // Gunakan foto lama sebagai default
    
    if (isset($_FILES['foto_masuk']) && $_FILES['foto_masuk']['error'] == 0) {
        $upload_dir = '../../uploads/presensi/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['foto_masuk']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = 'masuk_' . $pegawai_id . '_' . date('Ymd_His') . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['foto_masuk']['tmp_name'], $upload_path)) {
                $foto_masuk_path = 'uploads/presensi/' . $new_filename;
            }
        }
    }
    
    // Handle upload foto keluar jika ada
    $foto_keluar_path = $presensi['foto_keluar']; // Gunakan foto lama sebagai default
    
    if (isset($_FILES['foto_keluar']) && $_FILES['foto_keluar']['error'] == 0) {
        $upload_dir = '../../uploads/presensi/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['foto_keluar']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            $new_filename = 'keluar_' . $pegawai_id . '_' . date('Ymd_His') . '.' . $file_extension;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['foto_keluar']['tmp_name'], $upload_path)) {
                $foto_keluar_path = 'uploads/presensi/' . $new_filename;
            }
        }
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE presensi SET pegawai_id = ?, tanggal = ?, jam_masuk = ?, jam_keluar = ?, status = ?, foto_masuk = ?, foto_keluar = ?, lat_masuk = ?, lng_masuk = ?, lat_keluar = ?, lng_keluar = ?, keterangan = ? WHERE presensi_id = ?");
        $stmt->execute([$pegawai_id, $tanggal, $jam_masuk, $jam_keluar, $status, $foto_masuk_path, $foto_keluar_path, $lat_masuk, $lng_masuk, $lat_keluar, $lng_keluar, $keterangan, $presensi_id]);
        
        $success = "Data presensi berhasil diperbarui!";
        
        // Refresh data presensi setelah update
        $stmt = $pdo->prepare("SELECT p.*, pg.nama, pg.nip FROM presensi p 
                              JOIN pegawai pg ON p.pegawai_id = pg.pegawai_id 
                              WHERE p.presensi_id = ?");
        $stmt->execute([$presensi_id]);
        $presensi = $stmt->fetch();
        
    } catch (PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}

// Ambil data pegawai untuk dropdown
try {
    $stmt_pegawai = $pdo->prepare("SELECT pegawai_id, nip, nama FROM pegawai WHERE aktif = 1 ORDER BY nama ASC");
    $stmt_pegawai->execute();
    $pegawai_list = $stmt_pegawai->fetchAll();
} catch (PDOException $e) {
    $pegawai_list = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pageTitle ?> | Sistem Kepegawaian</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../../css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <!-- Header -->
    <?php include '../../includes/header.php'; ?>
    
    <!-- Sidebar -->
    <?php include '../../includes/sidebar.php'; ?>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0"><?= $pageTitle ?></h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="data_presensi.php">Data Presensi</a></li>
                            <li class="breadcrumb-item active"><?= $pageTitle ?></li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Form Edit Presensi</h3>
                            </div>
                            
                            <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <?= $error ?>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($success): ?>
                            <div class="alert alert-success alert-dismissible">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <?= $success ?>
                            </div>
                            <?php endif; ?>
                            
                            <form method="POST" enctype="multipart/form-data">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="pegawai_id">Pegawai *</label>
                                        <select class="form-control" id="pegawai_id" name="pegawai_id" required>
                                            <option value="">Pilih Pegawai</option>
                                            <?php foreach ($pegawai_list as $pegawai): ?>
                                            <option value="<?= $pegawai['pegawai_id'] ?>" <?= ($pegawai['pegawai_id'] == $presensi['pegawai_id']) ? 'selected' : '' ?>>
                                                <?= $pegawai['nip'] ? $pegawai['nip'] . ' - ' : '' ?><?= $pegawai['nama'] ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="tanggal">Tanggal *</label>
                                        <input type="date" class="form-control" id="tanggal" name="tanggal" 
                                               value="<?= $presensi['tanggal'] ?>" required>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="jam_masuk">Jam Masuk</label>
                                                <input type="time" class="form-control" id="jam_masuk" name="jam_masuk" 
                                                       value="<?= $presensi['jam_masuk'] ? date('H:i', strtotime($presensi['jam_masuk'])) : '' ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="jam_keluar">Jam Keluar</label>
                                                <input type="time" class="form-control" id="jam_keluar" name="jam_keluar" 
                                                       value="<?= $presensi['jam_keluar'] ? date('H:i', strtotime($presensi['jam_keluar'])) : '' ?>">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="status">Status *</label>
                                        <select class="form-control" id="status" name="status" required>
                                            <option value="HADIR" <?= ($presensi['status'] == 'HADIR') ? 'selected' : '' ?>>Hadir</option>
                                            <option value="IZIN" <?= ($presensi['status'] == 'IZIN') ? 'selected' : '' ?>>Izin</option>
                                            <option value="SAKIT" <?= ($presensi['status'] == 'SAKIT') ? 'selected' : '' ?>>Sakit</option>
                                            <option value="ALFA" <?= ($presensi['status'] == 'ALFA') ? 'selected' : '' ?>>Alpha</option>
                                        </select>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="foto_masuk">Foto Masuk</label>
                                                <?php if ($presensi['foto_masuk']): ?>
                                                <div class="mb-2">
                                                    <img src="../../<?= $presensi['foto_masuk'] ?>" alt="Foto Masuk" 
                                                         style="width: 150px; height: 150px; object-fit: cover;" class="img-thumbnail">
                                                    <p class="text-muted">Foto masuk saat ini</p>
                                                </div>
                                                <?php endif; ?>
                                                <input type="file" class="form-control-file" id="foto_masuk" name="foto_masuk" 
                                                       accept="image/jpeg,image/jpg,image/png,image/gif">
                                                <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="foto_keluar">Foto Keluar</label>
                                                <?php if ($presensi['foto_keluar']): ?>
                                                <div class="mb-2">
                                                    <img src="../../<?= $presensi['foto_keluar'] ?>" alt="Foto Keluar" 
                                                         style="width: 150px; height: 150px; object-fit: cover;" class="img-thumbnail">
                                                    <p class="text-muted">Foto keluar saat ini</p>
                                                </div>
                                                <?php endif; ?>
                                                <input type="file" class="form-control-file" id="foto_keluar" name="foto_keluar" 
                                                       accept="image/jpeg,image/jpg,image/png,image/gif">
                                                <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF</small>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Lokasi Masuk</label>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <input type="number" step="any" class="form-control" name="lat_masuk" 
                                                               value="<?= $presensi['lat_masuk'] ?>" placeholder="Latitude">
                                                    </div>
                                                    <div class="col-6">
                                                        <input type="number" step="any" class="form-control" name="lng_masuk" 
                                                               value="<?= $presensi['lng_masuk'] ?>" placeholder="Longitude">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Lokasi Keluar</label>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <input type="number" step="any" class="form-control" name="lat_keluar" 
                                                               value="<?= $presensi['lat_keluar'] ?>" placeholder="Latitude">
                                                    </div>
                                                    <div class="col-6">
                                                        <input type="number" step="any" class="form-control" name="lng_keluar" 
                                                               value="<?= $presensi['lng_keluar'] ?>" placeholder="Longitude">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="keterangan">Keterangan</label>
                                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3"><?= $presensi['keterangan'] ?? '' ?></textarea>
                                    </div>
                                </div>
                                
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Update Presensi
                                    </button>
                                    <a href="data_presensi.php" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card card-info">
                            <div class="card-header">
                                <h3 class="card-title">Informasi Presensi</h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr>
                                        <td><strong>ID Presensi:</strong></td>
                                        <td><?= $presensi['presensi_id'] ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Pegawai:</strong></td>
                                        <td><?= $presensi['nama'] ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>NIP:</strong></td>
                                        <td><?= $presensi['nip'] ?? '-' ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Dibuat:</strong></td>
                                        <td><?= date('d/m/Y H:i', strtotime($presensi['created_at'])) ?></td>
                                    </tr>
                                    <?php if ($presensi['updated_at']): ?>
                                    <tr>
                                        <td><strong>Diperbarui:</strong></td>
                                        <td><?= date('d/m/Y H:i', strtotime($presensi['updated_at'])) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                </table>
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

<!-- jQuery -->
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../../js/adminlte.min.js"></script>
</body>
</html>