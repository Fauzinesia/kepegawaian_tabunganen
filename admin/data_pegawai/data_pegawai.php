<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

$pageTitle = 'Data Pegawai';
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
                                <h3 class="card-title">Daftar Pegawai</h3>
                                <div class="card-tools">
                                    <a href="tambah_pegawai.php" class="btn btn-primary btn-sm">
                                        <i class="fas fa-plus"></i> Tambah Pegawai
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>NIP</th>
                                                <th>Nama</th>
                                                <th>Jabatan</th>
                                                <th>Email</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Query untuk mengambil data pegawai
                                            $query = "SELECT u.*, p.nip, p.nama, p.email, j.nama_jabatan FROM users u 
                                                     LEFT JOIN pegawai p ON u.pegawai_id = p.pegawai_id 
                                                     LEFT JOIN jabatan j ON p.jabatan_id = j.jabatan_id 
                                                     WHERE u.role = 'pegawai' 
                                                     ORDER BY p.nama ASC";
                                            $result = mysqli_query($koneksi, $query);
                                            $no = 1;
                                            
                                            if (mysqli_num_rows($result) > 0) {
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    echo "<tr>";
                                                    echo "<td>" . $no++ . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['nip'] ?? '-') . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['nama'] ?? '-') . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['nama_jabatan'] ?? '-') . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['email'] ?? '-') . "</td>";
                                                    echo "<td>";
                                                    if ($row['aktif'] == 1) {
                                                        echo "<span class='badge' style='background-color: #28a745; color: white; font-weight: bold;'>Aktif</span>";
                                                    } else {
                                                        echo "<span class='badge' style='background-color: #dc3545; color: white; font-weight: bold;'>Tidak Aktif</span>";
                                                    }
                                                    echo "</td>";
                                                    echo "<td>";
                                                    echo "<a href='edit_pegawai.php?id=" . $row['user_id'] . "' class='btn btn-warning btn-sm' title='Edit Pegawai'><i class='fas fa-edit'></i> Edit</a> ";
                                                    echo "<a href='hapus_pegawai.php?id=" . $row['user_id'] . "' class='btn btn-danger btn-sm' title='Hapus Pegawai' onclick='return confirm(\"Yakin ingin menghapus data ini?\")' ><i class='fas fa-trash'></i> Hapus</a>";
                                                    echo "</td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='7' class='text-center'>Tidak ada data pegawai</td></tr>";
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