<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

$pageTitle = 'Tambah Presensi';

// Proses form jika ada data yang dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pegawai_id = (int)$_POST['pegawai_id'];
    $tanggal = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $jam_masuk = !empty($_POST['jam_masuk']) ? mysqli_real_escape_string($koneksi, $_POST['jam_masuk']) : null;
    $jam_keluar = !empty($_POST['jam_keluar']) ? mysqli_real_escape_string($koneksi, $_POST['jam_keluar']) : null;
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan'] ?? '');
    
    // Handle file upload untuk foto masuk
    $foto_masuk = null;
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
                $foto_masuk = 'uploads/presensi/' . $new_filename;
            }
        }
    }
    
    // Handle file upload untuk foto keluar
    $foto_keluar = null;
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
                $foto_keluar = 'uploads/presensi/' . $new_filename;
            }
        }
    }
    
    $lat_masuk = !empty($_POST['lat_masuk']) ? (float)$_POST['lat_masuk'] : null;
    $lng_masuk = !empty($_POST['lng_masuk']) ? (float)$_POST['lng_masuk'] : null;
    $lat_keluar = !empty($_POST['lat_keluar']) ? (float)$_POST['lat_keluar'] : null;
    $lng_keluar = !empty($_POST['lng_keluar']) ? (float)$_POST['lng_keluar'] : null;
    
    // Cek apakah sudah ada presensi untuk pegawai dan tanggal tersebut
    $check_presensi = mysqli_query($koneksi, "SELECT presensi_id FROM presensi WHERE pegawai_id = '$pegawai_id' AND tanggal = '$tanggal'");
    if (mysqli_num_rows($check_presensi) > 0) {
        $error = "Presensi untuk pegawai ini pada tanggal tersebut sudah ada!";
    } else {
        // Insert data presensi
        $query = "INSERT INTO presensi (pegawai_id, tanggal, jam_masuk, jam_keluar, status, foto_masuk, foto_keluar, lat_masuk, lng_masuk, lat_keluar, lng_keluar, keterangan) 
                  VALUES ('$pegawai_id', '$tanggal', '$jam_masuk', '$jam_keluar', '$status', '$foto_masuk', '$foto_keluar', '$lat_masuk', '$lng_masuk', '$lat_keluar', '$lng_keluar', '$keterangan')";
        
        if (mysqli_query($koneksi, $query)) {
            $_SESSION['success'] = "Data presensi berhasil ditambahkan!";
            header('Location: data_presensi.php');
            exit();
        } else {
            $error = "Gagal menambahkan data presensi: " . mysqli_error($koneksi);
        }
    }
}

// Ambil data pegawai untuk dropdown
$pegawai_query = mysqli_query($koneksi, "SELECT pegawai_id, nip, nama FROM pegawai WHERE aktif = 1 ORDER BY nama ASC");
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
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title"><?= $pageTitle ?></h3>
                            </div>
                            <form method="POST" enctype="multipart/form-data">
                                <div class="card-body">
                                    <?php if (isset($error)): ?>
                                        <div class="alert alert-danger"><?= $error ?></div>
                                    <?php endif; ?>
                                    
                                    <div class="form-group">
                                        <label for="pegawai_id">Pegawai *</label>
                                        <select class="form-control" id="pegawai_id" name="pegawai_id" required>
                                            <option value="">Pilih Pegawai</option>
                                            <?php while ($pegawai = mysqli_fetch_assoc($pegawai_query)): ?>
                                                <option value="<?= $pegawai['pegawai_id'] ?>"><?= htmlspecialchars($pegawai['nip'] . ' - ' . $pegawai['nama']) ?></option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="tanggal">Tanggal *</label>
                                        <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= date('Y-m-d') ?>" required>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="jam_masuk">Jam Masuk</label>
                                                <input type="time" class="form-control" id="jam_masuk" name="jam_masuk">
                                                <small class="form-text text-muted">Opsional - Waktu masuk kerja</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="jam_keluar">Jam Keluar</label>
                                                <input type="time" class="form-control" id="jam_keluar" name="jam_keluar">
                                                <small class="form-text text-muted">Opsional - Waktu keluar kerja</small>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="status">Status *</label>
                                        <select class="form-control" id="status" name="status" required>
                                            <option value="">Pilih Status</option>
                                            <option value="HADIR">Hadir</option>
                                            <option value="IZIN">Izin</option>
                                            <option value="SAKIT">Sakit</option>
                                            <option value="ALFA">Alfa</option>
                                        </select>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="foto_masuk">Foto Masuk</label>
                                                <input type="file" class="form-control-file" id="foto_masuk" name="foto_masuk" accept="image/*">
                                                <small class="form-text text-muted">Opsional - Foto saat masuk</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="foto_keluar">Foto Keluar</label>
                                                <input type="file" class="form-control-file" id="foto_keluar" name="foto_keluar" accept="image/*">
                                                <small class="form-text text-muted">Opsional - Foto saat keluar</small>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Lokasi Masuk</label>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <input type="number" step="any" class="form-control" name="lat_masuk" placeholder="Latitude">
                                                    </div>
                                                    <div class="col-6">
                                                        <input type="number" step="any" class="form-control" name="lng_masuk" placeholder="Longitude">
                                                    </div>
                                                </div>
                                                <small class="form-text text-muted">Opsional - Koordinat lokasi masuk</small>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Lokasi Keluar</label>
                                                <div class="row">
                                                    <div class="col-6">
                                                        <input type="number" step="any" class="form-control" name="lat_keluar" placeholder="Latitude">
                                                    </div>
                                                    <div class="col-6">
                                                        <input type="number" step="any" class="form-control" name="lng_keluar" placeholder="Longitude">
                                                    </div>
                                                </div>
                                                <small class="form-text text-muted">Opsional - Koordinat lokasi keluar</small>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="keterangan">Keterangan</label>
                                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Keterangan tambahan (opsional)"></textarea>
                                        <small class="form-text text-muted">Opsional - Catatan atau keterangan tambahan</small>
                                    </div>

                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="data_presensi.php" class="btn btn-secondary">Batal</a>
                                </div>
                            </form>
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

<script>
// Auto hide/show jam masuk dan jam keluar berdasarkan status
$('#status').change(function() {
    var status = $(this).val();
    if (status === 'hadir') {
        $('#jam_masuk').prop('required', true);
        $('#jam_masuk').closest('.form-group').show();
        $('#jam_keluar').closest('.form-group').show();
    } else {
        $('#jam_masuk').prop('required', false);
        $('#jam_masuk').val('');
        $('#jam_keluar').val('');
        $('#jam_masuk').closest('.form-group').hide();
        $('#jam_keluar').closest('.form-group').hide();
    }
});

// Set default jam masuk jika status hadir
$('#status').change(function() {
    if ($(this).val() === 'hadir' && $('#jam_masuk').val() === '') {
        var now = new Date();
        var hours = String(now.getHours()).padStart(2, '0');
        var minutes = String(now.getMinutes()).padStart(2, '0');
        $('#jam_masuk').val(hours + ':' + minutes);
    }
});
</script>
</body>
</html>