<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role pegawai
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pegawai') {
    header('Location: ../../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Ambil data pegawai dan jabatan
$user_query = "SELECT u.*, p.*, j.nama_jabatan, j.gaji_pokok, j.tunjangan_transport, j.tunjangan_makan, j.tunjangan_keluarga 
               FROM users u 
               LEFT JOIN pegawai p ON u.id = p.user_id 
               LEFT JOIN jabatan j ON p.jabatan_id = j.id 
               WHERE u.id = $user_id";
$user_result = mysqli_query($conn, $user_query);
$user_data = mysqli_fetch_assoc($user_result);

// Filter bulan dan tahun
$bulan = $_GET['bulan'] ?? date('m');
$tahun = $_GET['tahun'] ?? date('Y');

// Ambil data gaji
$gaji_query = "SELECT g.*, DATE_FORMAT(g.periode, '%M %Y') as periode_format 
               FROM gaji g 
               WHERE g.user_id = $user_id 
               AND MONTH(g.periode) = '$bulan' 
               AND YEAR(g.periode) = '$tahun' 
               ORDER BY g.periode DESC";
$gaji_result = mysqli_query($conn, $gaji_query);

// Ambil riwayat gaji (6 bulan terakhir)
$riwayat_query = "SELECT g.*, DATE_FORMAT(g.periode, '%M %Y') as periode_format 
                  FROM gaji g 
                  WHERE g.user_id = $user_id 
                  ORDER BY g.periode DESC 
                  LIMIT 6";
$riwayat_result = mysqli_query($conn, $riwayat_query);

// Statistik gaji
$stats_query = "SELECT 
    COUNT(*) as total_bulan,
    AVG(total_gaji) as rata_gaji,
    MAX(total_gaji) as gaji_tertinggi,
    MIN(total_gaji) as gaji_terendah
    FROM gaji 
    WHERE user_id = $user_id";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Gaji | Sistem Kepegawaian</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="../../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../../css/adminlte.min.css">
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
                        <h1 class="m-0">Data Gaji</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">Data Gaji</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <!-- Info Pegawai -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">Informasi Pegawai</h3>
                            </div>
                            <div class="card-body">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="40%"><strong>NIP</strong></td>
                                        <td>: <?= htmlspecialchars($user_data['nip'] ?? '-') ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Nama</strong></td>
                                        <td>: <?= htmlspecialchars($user_data['nama_lengkap'] ?? $user_data['username']) ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Jabatan</strong></td>
                                        <td>: <?= htmlspecialchars($user_data['nama_jabatan'] ?? '-') ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status</strong></td>
                                        <td>: 
                                            <span class="badge badge-<?= $user_data['status'] == 'aktif' ? 'success' : 'danger' ?>">
                                                <?= ucfirst($user_data['status'] ?? 'Tidak Aktif') ?>
                                            </span>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card card-info">
                            <div class="card-header">
                                <h3 class="card-title">Komponen Gaji</h3>
                            </div>
                            <div class="card-body">
                                <?php if ($user_data['nama_jabatan']): ?>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="50%"><strong>Gaji Pokok</strong></td>
                                        <td>: Rp <?= number_format($user_data['gaji_pokok'], 0, ',', '.') ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tunjangan Transport</strong></td>
                                        <td>: Rp <?= number_format($user_data['tunjangan_transport'], 0, ',', '.') ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tunjangan Makan</strong></td>
                                        <td>: Rp <?= number_format($user_data['tunjangan_makan'], 0, ',', '.') ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tunjangan Keluarga</strong></td>
                                        <td>: Rp <?= number_format($user_data['tunjangan_keluarga'], 0, ',', '.') ?></td>
                                    </tr>
                                    <tr class="border-top">
                                        <td><strong>Total Kotor</strong></td>
                                        <td><strong>: Rp <?= number_format($user_data['gaji_pokok'] + $user_data['tunjangan_transport'] + $user_data['tunjangan_makan'] + $user_data['tunjangan_keluarga'], 0, ',', '.') ?></strong></td>
                                    </tr>
                                </table>
                                <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle"></i> Belum ada jabatan yang ditetapkan.
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Filter -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Filter Data Gaji</h3>
                            </div>
                            <div class="card-body">
                                <form method="GET" class="form-inline">
                                    <div class="form-group mr-3">
                                        <label for="bulan" class="mr-2">Bulan:</label>
                                        <select name="bulan" id="bulan" class="form-control">
                                            <?php for($i = 1; $i <= 12; $i++): ?>
                                            <option value="<?= sprintf('%02d', $i) ?>" <?= $bulan == sprintf('%02d', $i) ? 'selected' : '' ?>>
                                                <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                                            </option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                    <div class="form-group mr-3">
                                        <label for="tahun" class="mr-2">Tahun:</label>
                                        <select name="tahun" id="tahun" class="form-control">
                                            <?php for($i = date('Y'); $i >= date('Y') - 5; $i--): ?>
                                            <option value="<?= $i ?>" <?= $tahun == $i ? 'selected' : '' ?>><?= $i ?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-search"></i> Filter
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Data Gaji Bulan Ini -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Data Gaji <?= date('F Y', mktime(0, 0, 0, $bulan, 1, $tahun)) ?></h3>
                            </div>
                            <div class="card-body">
                                <?php if (mysqli_num_rows($gaji_result) > 0): ?>
                                    <?php $gaji = mysqli_fetch_assoc($gaji_result); ?>
                                    <div class="row">
                                        <div class="col-md-8">
                                            <table class="table table-bordered">
                                                <tr>
                                                    <td width="30%"><strong>Periode</strong></td>
                                                    <td><?= $gaji['periode_format'] ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Gaji Pokok</strong></td>
                                                    <td>Rp <?= number_format($gaji['gaji_pokok'], 0, ',', '.') ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Tunjangan Transport</strong></td>
                                                    <td>Rp <?= number_format($gaji['tunjangan_transport'], 0, ',', '.') ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Tunjangan Makan</strong></td>
                                                    <td>Rp <?= number_format($gaji['tunjangan_makan'], 0, ',', '.') ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Tunjangan Keluarga</strong></td>
                                                    <td>Rp <?= number_format($gaji['tunjangan_keluarga'], 0, ',', '.') ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Bonus</strong></td>
                                                    <td>Rp <?= number_format($gaji['bonus'], 0, ',', '.') ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Potongan</strong></td>
                                                    <td>Rp <?= number_format($gaji['potongan'], 0, ',', '.') ?></td>
                                                </tr>
                                                <tr class="bg-light">
                                                    <td><strong>Total Gaji</strong></td>
                                                    <td><strong>Rp <?= number_format($gaji['total_gaji'], 0, ',', '.') ?></strong></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Status Pembayaran</strong></td>
                                                    <td>
                                                        <span class="badge badge-<?= $gaji['status_bayar'] == 'lunas' ? 'success' : 'warning' ?>">
                                                            <?= ucfirst($gaji['status_bayar']) ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                                <?php if ($gaji['tanggal_bayar']): ?>
                                                <tr>
                                                    <td><strong>Tanggal Bayar</strong></td>
                                                    <td><?= date('d/m/Y', strtotime($gaji['tanggal_bayar'])) ?></td>
                                                </tr>
                                                <?php endif; ?>
                                            </table>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card card-success">
                                                <div class="card-header">
                                                    <h3 class="card-title">Aksi</h3>
                                                </div>
                                                <div class="card-body text-center">
                                                    <a href="../../admin/penggajian/slip_gaji.php?id=<?= $gaji['id'] ?>" 
                                                       class="btn btn-primary btn-block" target="_blank">
                                                        <i class="fas fa-print"></i> Cetak Slip Gaji
                                                    </a>
                                                    <?php if ($gaji['status_bayar'] == 'lunas'): ?>
                                                    <div class="mt-2">
                                                        <small class="text-success">
                                                            <i class="fas fa-check-circle"></i> Gaji sudah dibayar
                                                        </small>
                                                    </div>
                                                    <?php else: ?>
                                                    <div class="mt-2">
                                                        <small class="text-warning">
                                                            <i class="fas fa-clock"></i> Menunggu pembayaran
                                                        </small>
                                                    </div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i> Belum ada data gaji untuk periode <?= date('F Y', mktime(0, 0, 0, $bulan, 1, $tahun)) ?>.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Statistik Gaji -->
                <?php if ($stats['total_bulan'] > 0): ?>
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3><?= $stats['total_bulan'] ?></h3>
                                <p>Total Bulan</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-calendar"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>Rp <?= number_format($stats['rata_gaji'], 0, ',', '.') ?></h3>
                                <p>Rata-rata Gaji</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3>Rp <?= number_format($stats['gaji_tertinggi'], 0, ',', '.') ?></h3>
                                <p>Gaji Tertinggi</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-arrow-up"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>Rp <?= number_format($stats['gaji_terendah'], 0, ',', '.') ?></h3>
                                <p>Gaji Terendah</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-arrow-down"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Riwayat Gaji -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Riwayat Gaji (6 Bulan Terakhir)</h3>
                            </div>
                            <div class="card-body">
                                <?php if (mysqli_num_rows($riwayat_result) > 0): ?>
                                <div class="table-responsive">
                                    <table id="riwayatTable" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Periode</th>
                                                <th>Gaji Pokok</th>
                                                <th>Total Tunjangan</th>
                                                <th>Bonus</th>
                                                <th>Potongan</th>
                                                <th>Total Gaji</th>
                                                <th>Status</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $no = 1;
                                            mysqli_data_seek($riwayat_result, 0); // Reset pointer
                                            while ($row = mysqli_fetch_assoc($riwayat_result)): 
                                                $total_tunjangan = $row['tunjangan_transport'] + $row['tunjangan_makan'] + $row['tunjangan_keluarga'];
                                            ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= $row['periode_format'] ?></td>
                                                <td>Rp <?= number_format($row['gaji_pokok'], 0, ',', '.') ?></td>
                                                <td>Rp <?= number_format($total_tunjangan, 0, ',', '.') ?></td>
                                                <td>Rp <?= number_format($row['bonus'], 0, ',', '.') ?></td>
                                                <td>Rp <?= number_format($row['potongan'], 0, ',', '.') ?></td>
                                                <td><strong>Rp <?= number_format($row['total_gaji'], 0, ',', '.') ?></strong></td>
                                                <td>
                                                    <span class="badge badge-<?= $row['status_bayar'] == 'lunas' ? 'success' : 'warning' ?>">
                                                        <?= ucfirst($row['status_bayar']) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="../../admin/penggajian/slip_gaji.php?id=<?= $row['id'] ?>" 
                                                       class="btn btn-sm btn-primary" target="_blank" title="Cetak Slip">
                                                        <i class="fas fa-print"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php else: ?>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i> Belum ada riwayat gaji.
                                    </div>
                                <?php endif; ?>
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
<!-- DataTables -->
<script src="../../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<!-- AdminLTE App -->
<script src="../../js/adminlte.min.js"></script>

<script>
$(function () {
    $("#riwayatTable").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "pageLength": 10,
        "order": [[ 1, "desc" ]],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        }
    });
});
</script>
</body>
</html>