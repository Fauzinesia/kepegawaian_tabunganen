<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

$pageTitle = 'Tambah Jabatan';

// Proses form jika ada data yang dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_jabatan = mysqli_real_escape_string($koneksi, $_POST['nama_jabatan']);
    $gaji_pokok = (int)$_POST['gaji_pokok'];
    $tunjangan_tetap = (int)$_POST['tunjangan_tetap'];
    
    // Cek apakah nama jabatan sudah ada
    $check_jabatan = mysqli_query($koneksi, "SELECT jabatan_id FROM jabatan WHERE nama_jabatan = '$nama_jabatan'");
    if (mysqli_num_rows($check_jabatan) > 0) {
        $error = "Nama jabatan sudah ada!";
    } else {
        // Insert data jabatan
        $query = "INSERT INTO jabatan (nama_jabatan, gaji_pokok, tunjangan_tetap) 
                  VALUES ('$nama_jabatan', '$gaji_pokok', '$tunjangan_tetap')";
        
        if (mysqli_query($koneksi, $query)) {
            $_SESSION['success'] = "Data jabatan berhasil ditambahkan!";
            header('Location: data_jabatan.php');
            exit();
        } else {
            $error = "Gagal menambahkan data jabatan: " . mysqli_error($koneksi);
        }
    }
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
                            <li class="breadcrumb-item"><a href="data_jabatan.php">Data Jabatan</a></li>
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
                            <form method="POST">
                                <div class="card-body">
                                    <?php if (isset($error)): ?>
                                        <div class="alert alert-danger"><?= $error ?></div>
                                    <?php endif; ?>
                                    
                                    <div class="form-group">
                                        <label for="nama_jabatan">Nama Jabatan *</label>
                                        <input type="text" class="form-control" id="nama_jabatan" name="nama_jabatan" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="gaji_pokok">Gaji Pokok *</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp</span>
                                            </div>
                                            <input type="number" class="form-control" id="gaji_pokok" name="gaji_pokok" min="0" required>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="tunjangan_tetap">Tunjangan Tetap *</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Rp</span>
                                            </div>
                                            <input type="number" class="form-control" id="tunjangan_tetap" name="tunjangan_tetap" min="0" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="data_jabatan.php" class="btn btn-secondary">Batal</a>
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
// Format input angka dengan pemisah ribuan
document.getElementById('gaji_pokok').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    e.target.value = value;
});

document.getElementById('tunjangan').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    e.target.value = value;
});
</script>
</body>
</html>