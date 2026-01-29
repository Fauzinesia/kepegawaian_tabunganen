<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

$pageTitle = 'Data Jabatan';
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
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Daftar Jabatan</h3>
                                <div class="card-tools">
                                    <a href="tambah_jabatan.php" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> Tambah Jabatan
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <?php if (isset($_SESSION['success'])): ?>
                                    <div class="alert alert-success">
                                        <?= $_SESSION['success'] ?>
                                        <?php unset($_SESSION['success']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (isset($_SESSION['error'])): ?>
                                    <div class="alert alert-danger">
                                        <?= $_SESSION['error'] ?>
                                        <?php unset($_SESSION['error']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Jabatan</th>
                                                <th>Gaji Pokok</th>
                                                <th>Tunjangan</th>
                                                <th>Deskripsi</th>
                                                <th>Jumlah Pegawai</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Query untuk mengambil data jabatan dengan jumlah pegawai
                                            $query = "SELECT j.*, COUNT(p.pegawai_id) as jumlah_pegawai 
                                                     FROM jabatan j 
                                                     LEFT JOIN pegawai p ON j.jabatan_id = p.jabatan_id AND p.aktif = 1
                                                     GROUP BY j.jabatan_id 
                                                     ORDER BY j.nama_jabatan ASC";
                                            $result = mysqli_query($koneksi, $query);
                                            $no = 1;
                                            
                                            if (mysqli_num_rows($result) > 0) {
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    echo "<tr>";
                                                    echo "<td>" . $no++ . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['nama_jabatan']) . "</td>";
                                                    echo "<td>Rp " . number_format($row['gaji_pokok'], 0, ',', '.') . "</td>";
                                                    echo "<td>Rp " . number_format($row['tunjangan_tetap'], 0, ',', '.') . "</td>";
                                                    echo "<td>-</td>";
                                                    echo "<td>" . $row['jumlah_pegawai'] . " orang</td>";
                                                    echo "<td class='text-center'>";
                                                    echo "<div class='btn-group' role='group'>";
                                                    echo "<a href='edit_jabatan.php?id=" . $row['jabatan_id'] . "' class='btn btn-warning btn-sm' title='Edit Jabatan'>";
                                                    echo "<i class='fas fa-edit'></i> Edit";
                                                    echo "</a>";
                                                    if ($row['jumlah_pegawai'] == 0) {
                                                        echo "<a href='hapus_jabatan.php?id=" . $row['jabatan_id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Yakin ingin menghapus jabatan ini?\")' title='Hapus Jabatan'>";
                                                        echo "<i class='fas fa-trash'></i> Hapus";
                                                        echo "</a>";
                                                    } else {
                                                        echo "<button class='btn btn-danger btn-sm' disabled title='Tidak dapat dihapus karena masih ada pegawai yang menggunakan jabatan ini'>";
                                                        echo "<i class='fas fa-trash'></i> Hapus";
                                                        echo "</button>";
                                                    }
                                                    echo "</div>";
                                                    echo "</td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='7' class='text-center'>Tidak ada data jabatan</td></tr>";
                                            }
                                            ?>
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

<!-- jQuery -->
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../../js/adminlte.min.js"></script>
</body>
</html>