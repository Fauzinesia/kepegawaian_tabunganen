<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

$pageTitle = 'Tambah Pegawai';

// Proses form jika ada data yang dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nip = mysqli_real_escape_string($koneksi, $_POST['nip']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $jabatan_id = (int)$_POST['jabatan_id'];
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    
    // Cek apakah NIP sudah ada
    $check_nip = mysqli_query($koneksi, "SELECT pegawai_id FROM pegawai WHERE nip = '$nip'");
    if (mysqli_num_rows($check_nip) > 0) {
        $error = "NIP sudah digunakan!";
    } else {
        // Mulai transaksi
        mysqli_begin_transaction($koneksi);
        
        try {
            // Insert data pegawai terlebih dahulu
             $query_pegawai = "INSERT INTO pegawai (nip, nama, email, alamat, no_hp, jenis_kelamin, jabatan_id, aktif) \n                              VALUES ('$nip', '$nama', '$email', '$alamat', '$no_hp', '$jenis_kelamin', '$jabatan_id', 1)";
             
             if (!mysqli_query($koneksi, $query_pegawai)) {
                 throw new Exception("Gagal menambahkan data pegawai: " . mysqli_error($koneksi));
             }
             
             // Ambil pegawai_id yang baru saja diinsert
             $pegawai_id = mysqli_insert_id($koneksi);
             
             // Insert data user
             $query_user = "INSERT INTO users (pegawai_id, username, password, role, aktif) 
                           VALUES ('$pegawai_id', '$username', '$password', 'pegawai', 1)";
             
             if (!mysqli_query($koneksi, $query_user)) {
                 throw new Exception("Gagal menambahkan data user: " . mysqli_error($koneksi));
             }
             
             // Commit transaksi
             mysqli_commit($koneksi);
            $_SESSION['success'] = "Data pegawai berhasil ditambahkan!";
            header('Location: data_pegawai.php');
            exit();
            
        } catch (Exception $e) {
             // Rollback transaksi jika ada error
             mysqli_rollback($koneksi);
             $error = $e->getMessage();
         }
    }
}

// Ambil data jabatan untuk dropdown
$jabatan_query = mysqli_query($koneksi, "SELECT jabatan_id, nama_jabatan FROM jabatan ORDER BY nama_jabatan ASC");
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
                            <li class="breadcrumb-item"><a href="data_pegawai.php">Data Pegawai</a></li>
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
                                        <label for="nip">NIP *</label>
                                        <input type="text" class="form-control" id="nip" name="nip" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="nama">Nama Lengkap *</label>
                                        <input type="text" class="form-control" id="nama" name="nama" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="email">Email *</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="username">Username *</label>
                                        <input type="text" class="form-control" id="username" name="username" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="password">Password *</label>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="jenis_kelamin">Jenis Kelamin *</label>
                                        <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                                            <option value="">Pilih Jenis Kelamin</option>
                                            <option value="L">Laki-laki</option>
                                            <option value="P">Perempuan</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="jabatan_id">Jabatan *</label>
                                        <select class="form-control" id="jabatan_id" name="jabatan_id" required>
                                            <option value="">Pilih Jabatan</option>
                                            <?php while ($jabatan = mysqli_fetch_assoc($jabatan_query)): ?>
                                                <option value="<?= $jabatan['jabatan_id'] ?>"><?= htmlspecialchars($jabatan['nama_jabatan']) ?></option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="alamat">Alamat</label>
                                        <textarea class="form-control" id="alamat" name="alamat" rows="3"></textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="no_hp">Telepon</label>
                                        <input type="text" class="form-control" id="no_hp" name="no_hp">
                                    </div>
                                    

                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <a href="data_pegawai.php" class="btn btn-secondary">Batal</a>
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
</body>
</html>