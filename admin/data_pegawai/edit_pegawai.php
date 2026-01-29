<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

$pageTitle = 'Edit Pegawai';

// Ambil ID pegawai dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: data_pegawai.php');
    exit();
}

$pegawai_id = (int)$_GET['id'];

// Ambil data pegawai
$pegawai_query = mysqli_query($koneksi, "SELECT u.*, p.nip, p.nama, p.email, p.jabatan_id, p.alamat, p.no_hp, p.jenis_kelamin, p.aktif 
                                        FROM users u 
                                        LEFT JOIN pegawai p ON u.pegawai_id = p.pegawai_id 
                                        WHERE u.user_id = $pegawai_id AND u.role = 'pegawai'");
if (mysqli_num_rows($pegawai_query) == 0) {
    $_SESSION['error'] = "Data pegawai tidak ditemukan!";
    header('Location: data_pegawai.php');
    exit();
}
$pegawai = mysqli_fetch_assoc($pegawai_query);

// Proses form jika ada data yang dikirim
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nip = mysqli_real_escape_string($koneksi, $_POST['nip']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $jabatan_id = (int)$_POST['jabatan_id'];
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $jenis_kelamin = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $aktif = (int)$_POST['aktif'];
    
    // Cek apakah NIP sudah ada (kecuali untuk pegawai yang sedang diedit)
    $check_nip = mysqli_query($koneksi, "SELECT pegawai_id FROM pegawai WHERE nip = '$nip' AND pegawai_id != {$pegawai['pegawai_id']}");
    if (mysqli_num_rows($check_nip) > 0) {
        $error = "NIP sudah digunakan!";
    } else {
        // Mulai transaksi
        mysqli_autocommit($koneksi, false);
        
        try {
            // Update data pegawai
            $query_pegawai = "UPDATE pegawai SET 
                              nip = '$nip', 
                              nama = '$nama', 
                              email = '$email', 
                              jabatan_id = '$jabatan_id', 
                              alamat = '$alamat', 
                              no_hp = '$no_hp',
                              jenis_kelamin = '$jenis_kelamin',
                              aktif = '$aktif'
                              WHERE pegawai_id = {$pegawai['pegawai_id']}";
            
            if (!mysqli_query($koneksi, $query_pegawai)) {
                throw new Exception("Error updating pegawai: " . mysqli_error($koneksi));
            }
            
            // Update password jika diisi
            if (!empty($_POST['password'])) {
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $query_user = "UPDATE users SET password = '$password' WHERE user_id = $pegawai_id";
                
                if (!mysqli_query($koneksi, $query_user)) {
                    throw new Exception("Error updating password: " . mysqli_error($koneksi));
                }
            }
            
            // Commit transaksi
            mysqli_commit($koneksi);
            $_SESSION['success'] = "Data pegawai berhasil diupdate!";
            header('Location: data_pegawai.php');
            exit();
            
        } catch (Exception $e) {
            // Rollback transaksi jika ada error
            mysqli_rollback($koneksi);
            $error = "Gagal mengupdate data pegawai: " . $e->getMessage();
        }
        
        // Kembalikan autocommit
        mysqli_autocommit($koneksi, true);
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
                                        <input type="text" class="form-control" id="nip" name="nip" value="<?= htmlspecialchars($pegawai['nip'] ?? '') ?>" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="nama">Nama Lengkap *</label>
                                        <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($pegawai['nama'] ?? '') ?>" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="email">Email *</label>
                                        <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($pegawai['email'] ?? '') ?>" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="password">Password (Kosongkan jika tidak ingin mengubah)</label>
                                        <input type="password" class="form-control" id="password" name="password">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="jabatan_id">Jabatan *</label>
                                        <select class="form-control" id="jabatan_id" name="jabatan_id" required>
                                            <option value="">Pilih Jabatan</option>
                                            <?php while ($jabatan = mysqli_fetch_assoc($jabatan_query)): ?>
                                                <option value="<?= $jabatan['jabatan_id'] ?>" <?= ($jabatan['jabatan_id'] == $pegawai['jabatan_id']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($jabatan['nama_jabatan']) ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="alamat">Alamat</label>
                                        <textarea class="form-control" id="alamat" name="alamat" rows="3"><?= htmlspecialchars($pegawai['alamat'] ?? '') ?></textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="no_hp">Telepon</label>
                                        <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= htmlspecialchars($pegawai['no_hp'] ?? '') ?>">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="jenis_kelamin">Jenis Kelamin *</label>
                                        <select class="form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                                            <option value="">Pilih Jenis Kelamin</option>
                                            <option value="L" <?= ($pegawai['jenis_kelamin'] == 'L') ? 'selected' : '' ?>>Laki-laki</option>
                                            <option value="P" <?= ($pegawai['jenis_kelamin'] == 'P') ? 'selected' : '' ?>>Perempuan</option>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="aktif">Status *</label>
                                        <select class="form-control" id="aktif" name="aktif" required>
                                            <option value="1" <?= ($pegawai['aktif'] == 1) ? 'selected' : '' ?>>Aktif</option>
                                            <option value="0" <?= ($pegawai['aktif'] == 0) ? 'selected' : '' ?>>Tidak Aktif</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">Update</button>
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