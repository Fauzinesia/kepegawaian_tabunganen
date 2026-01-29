<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

$pageTitle = 'Data Gaji';

// Filter berdasarkan bulan dan tahun
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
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
                <!-- Filter -->
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form method="GET" class="form-inline">
                                    <div class="form-group mr-3">
                                        <label for="bulan" class="mr-2">Bulan:</label>
                                        <select name="bulan" id="bulan" class="form-control">
                                            <?php
                                            $nama_bulan = [
                                                '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                                                '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                                                '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                                                '10' => 'Oktober', '11' => 'November', '12' => 'Desember'
                                            ];
                                            foreach ($nama_bulan as $key => $value) {
                                                $selected = ($key == $bulan) ? 'selected' : '';
                                                echo "<option value='$key' $selected>$value</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="form-group mr-3">
                                        <label for="tahun" class="mr-2">Tahun:</label>
                                        <select name="tahun" id="tahun" class="form-control">
                                            <?php
                                            $tahun_sekarang = date('Y');
                                            for ($i = $tahun_sekarang - 2; $i <= $tahun_sekarang + 1; $i++) {
                                                $selected = ($i == $tahun) ? 'selected' : '';
                                                echo "<option value='$i' $selected>$i</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Filter</button>
                                    <a href="hitung_gaji.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>" class="btn btn-success ml-2">
                                        <i class="fas fa-calculator"></i> Hitung Gaji
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Data Gaji Bulan <?= $nama_bulan[$bulan] ?> <?= $tahun ?></h3>
                            </div>
                            <div class="card-body">
                                <?php if (isset($_SESSION['success'])): ?>
                                    <div class="alert alert-success">
                                        <?= $_SESSION['success'] ?>
                                        <?php unset($_SESSION['success']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>NIP</th>
                                                <th>Nama Pegawai</th>
                                                <th>Jabatan</th>
                                                <th>Gaji Pokok</th>
                                                <th>Tunjangan</th>
                                                <th>Hari Kerja</th>
                                                <th>Total Gaji</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            // Query untuk mengambil data gaji
                                            $query = "SELECT g.*, p.nip, p.nama, j.nama_jabatan, j.gaji_pokok, j.tunjangan_tetap as tunjangan
                                                     FROM gaji g
                                                     JOIN pegawai p ON g.pegawai_id = p.pegawai_id
                                                     LEFT JOIN jabatan j ON p.jabatan_id = j.jabatan_id
                                                     WHERE g.periode_bulan = '$bulan' AND g.periode_tahun = '$tahun'
                                                     ORDER BY p.nama ASC";
                                            $result = mysqli_query($koneksi, $query);
                                            $no = 1;
                                            
                                            if (mysqli_num_rows($result) > 0) {
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    echo "<tr>";
                                                    echo "<td>" . $no++ . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['nip']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                                                    echo "<td>" . htmlspecialchars($row['nama_jabatan']) . "</td>";
                                                    echo "<td>Rp " . number_format($row['gaji_pokok'], 0, ',', '.') . "</td>";
                                                    echo "<td>Rp " . number_format($row['tunjangan'], 0, ',', '.') . "</td>";
                                                    echo "<td>-</td>"; // Hari kerja tidak tersedia
                                                    echo "<td>Rp " . number_format($row['gaji_bersih'], 0, ',', '.') . "</td>";
                                                    echo "<td>";
                                                    if ($row['status'] == 'final') {
                                                        echo "<span class='badge badge-success'>Final</span>";
                                                    } else {
                                                        echo "<span class='badge badge-warning'>Draft</span>";
                                                    }
                                                    echo "</td>";
                                                    echo "<td>";
                                                    echo "<a href='slip_gaji.php?id=" . $row['gaji_id'] . "' class='btn btn-info btn-sm' target='_blank'><i class='fas fa-print'></i> Slip</a> ";
                                                    if ($row['status'] == 'draft') {
                                                        echo "<a href='bayar_gaji.php?id=" . $row['gaji_id'] . "' class='btn btn-success btn-sm' onclick='return confirm(\"Konfirmasi pembayaran gaji?\")'>Finalisasi</a>";
                                                    }
                                                    echo "</td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='10' class='text-center'>Tidak ada data gaji untuk periode ini</td></tr>";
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