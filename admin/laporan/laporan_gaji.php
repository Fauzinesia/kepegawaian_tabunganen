<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

// Filter
$filter_bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');
$filter_pegawai = isset($_GET['pegawai']) ? $_GET['pegawai'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

// Query untuk mengambil data gaji
$query = "SELECT g.*, p.nip, p.nama, j.nama_jabatan 
          FROM gaji g 
          JOIN pegawai p ON g.pegawai_id = p.pegawai_id 
          LEFT JOIN jabatan j ON p.jabatan_id = j.jabatan_id 
          WHERE g.periode_bulan = MONTH('$filter_bulan-01') AND g.periode_tahun = YEAR('$filter_bulan-01')";

if (!empty($filter_pegawai)) {
    $query .= " AND g.pegawai_id = '$filter_pegawai'";
}

if (!empty($filter_status)) {
    $query .= " AND g.status = '$filter_status'";
}

$query .= " ORDER BY p.nama ASC";
$result = mysqli_query($conn, $query);

// Query untuk dropdown pegawai
$pegawai_query = "SELECT pegawai_id, nip, nama FROM pegawai ORDER BY nama ASC";
$pegawai_result = mysqli_query($conn, $pegawai_query);

// Query untuk statistik
$stats_query = "SELECT 
    COUNT(*) as total_data,
    COUNT(CASE WHEN status = 'dibayar' THEN 1 END) as dibayar,
    COUNT(CASE WHEN status = 'belum_dibayar' THEN 1 END) as belum_dibayar,
    SUM(gaji_bersih) as total_nominal,
    SUM(CASE WHEN status = 'dibayar' THEN gaji_bersih ELSE 0 END) as nominal_dibayar,
    SUM(CASE WHEN status = 'belum_dibayar' THEN gaji_bersih ELSE 0 END) as nominal_belum_dibayar
    FROM gaji g 
    JOIN pegawai p ON g.pegawai_id = p.pegawai_id 
    WHERE g.periode_bulan = MONTH('$filter_bulan-01') AND g.periode_tahun = YEAR('$filter_bulan-01')";

if (!empty($filter_pegawai)) {
    $stats_query .= " AND g.pegawai_id = '$filter_pegawai'";
}

$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Gaji | Sistem Kepegawaian</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="../../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../../css/adminlte.min.css">
    
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            .content-wrapper {
                margin-left: 0 !important;
            }
            .main-sidebar {
                display: none !important;
            }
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
                        <h1 class="m-0">Laporan Gaji</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">Laporan Gaji</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <!-- Statistik -->
                <div class="row no-print">
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3><?= $stats['dibayar'] ?></h3>
                                <p>Gaji Dibayar</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3><?= $stats['belum_dibayar'] ?></h3>
                                <p>Belum Dibayar</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>Rp <?= number_format($stats['nominal_dibayar'], 0, ',', '.') ?></h3>
                                <p>Total Dibayar</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3>Rp <?= number_format($stats['nominal_belum_dibayar'], 0, ',', '.') ?></h3>
                                <p>Belum Dibayar</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Data Laporan Gaji</h3>
                                <div class="card-tools no-print">
                                    <button onclick="window.print()" class="btn btn-primary btn-sm">
                                        <i class="fas fa-print"></i> Cetak Laporan
                                    </button>
                                    <button onclick="exportToExcel()" class="btn btn-success btn-sm">
                                        <i class="fas fa-file-excel"></i> Export Excel
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Filter -->
                            <div class="card-body no-print">
                                <form method="GET" class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Bulan/Tahun:</label>
                                            <input type="month" name="bulan" class="form-control" value="<?= $filter_bulan ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Filter Pegawai:</label>
                                            <select name="pegawai" class="form-control">
                                                <option value="">Semua Pegawai</option>
                                                <?php while ($pegawai = mysqli_fetch_assoc($pegawai_result)): ?>
                                                    <option value="<?= $pegawai['pegawai_id'] ?>" <?= $filter_pegawai == $pegawai['pegawai_id'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($pegawai['nip']) ?> - <?= htmlspecialchars($pegawai['nama']) ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Status Pembayaran:</label>
                                            <select name="status" class="form-control">
                                                <option value="">Semua Status</option>
                                                <option value="dibayar" <?= $filter_status == 'dibayar' ? 'selected' : '' ?>>Dibayar</option>
                                                <option value="belum_dibayar" <?= $filter_status == 'belum_dibayar' ? 'selected' : '' ?>>Belum Dibayar</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>&nbsp;</label><br>
                                            <button type="submit" class="btn btn-info">
                                                <i class="fas fa-search"></i> Filter
                                            </button>
                                            <a href="laporan_gaji.php" class="btn btn-secondary">
                                                <i class="fas fa-refresh"></i> Reset
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            
                            <!-- Tabel Data -->
                            <div class="card-body">
                                <!-- Header Laporan untuk Print -->
                                <div class="d-none d-print-block text-center mb-4">
                                    <h2>LAPORAN GAJI PEGAWAI</h2>
                                    <h3>KECAMATAN TABUNGANEN</h3>
                                    <p>Periode: <?= date('F Y', strtotime($filter_bulan . '-01')) ?></p>
                                    <p>Tanggal Cetak: <?= date('d F Y') ?></p>
                                    <hr>
                                </div>
                                
                                <!-- Statistik untuk Print -->
                                <div class="d-none d-print-block mb-4">
                                    <div class="row">
                                        <div class="col-6">
                                            <strong>Total Gaji Dibayar: <?= $stats['dibayar'] ?> pegawai</strong><br>
                                            <strong>Nominal Dibayar: Rp <?= number_format($stats['nominal_dibayar'], 0, ',', '.') ?></strong>
                                        </div>
                                        <div class="col-6">
                                            <strong>Total Belum Dibayar: <?= $stats['belum_dibayar'] ?> pegawai</strong><br>
                                            <strong>Nominal Belum Dibayar: Rp <?= number_format($stats['nominal_belum_dibayar'], 0, ',', '.') ?></strong>
                                        </div>
                                    </div>
                                    <hr>
                                </div>
                                
                                <div class="table-responsive">
                                    <table id="gajiTable" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>NIP</th>
                                                <th>Nama Pegawai</th>
                                                <th>Jabatan</th>
                                                <th>Periode</th>
                                                <th>Gaji Pokok</th>
                                                <th>Tunjangan</th>
                                                <th>Hari Kerja</th>
                                                <th>Total Gaji</th>
                                                <th>Status</th>
                                                <th>Tanggal Bayar</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $no = 1;
                                            $total_keseluruhan = 0;
                                            while ($row = mysqli_fetch_assoc($result)): 
                                                $total_keseluruhan += $row['gaji_bersih'];
                                            ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= htmlspecialchars($row['nip']) ?></td>
                                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                                <td><?= htmlspecialchars($row['nama_jabatan'] ?? '-') ?></td>
                                                <td><?= date('F Y', mktime(0, 0, 0, $row['periode_bulan'], 1, $row['periode_tahun'])) ?></td>
                                                <td>Rp <?= number_format($row['gaji_pokok'], 0, ',', '.') ?></td>
                                                <td>Rp <?= number_format($row['tunjangan_tetap'], 0, ',', '.') ?></td>
                                                <td><?= $row['hari_kerja'] ?> hari</td>
                                                <td><strong>Rp <?= number_format($row['gaji_bersih'], 0, ',', '.') ?></strong></td>
                                                <td>
                                                    <?php if ($row['status'] == 'dibayar'): ?>
                                                        <span class="badge badge-success">Dibayar</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-warning">Belum Dibayar</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?= $row['tanggal_bayar'] ? date('d/m/Y', strtotime($row['tanggal_bayar'])) : '-' ?>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr class="bg-light">
                                                <th colspan="8" class="text-right">TOTAL KESELURUHAN:</th>
                                                <th>Rp <?= number_format($total_keseluruhan, 0, ',', '.') ?></th>
                                                <th colspan="2">Total: <?= mysqli_num_rows($result) ?> record</th>
                                            </tr>
                                        </tfoot>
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
<!-- DataTables -->
<script src="../../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<!-- AdminLTE App -->
<script src="../../js/adminlte.min.js"></script>

<script>
$(function () {
    $("#gajiTable").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "pageLength": 25,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        }
    });
});

function exportToExcel() {
    var table = document.getElementById('gajiTable');
    var csv = [];
    var rows = table.querySelectorAll('tr');
    
    for (var i = 0; i < rows.length; i++) {
        var row = [], cols = rows[i].querySelectorAll('td, th');
        
        for (var j = 0; j < cols.length; j++) {
            var cellText = cols[j].innerText.replace(/"/g, '""');
            row.push('"' + cellText + '"');
        }
        
        csv.push(row.join(','));
    }
    
    var csvFile = new Blob([csv.join('\n')], {type: 'text/csv'});
    var downloadLink = document.createElement('a');
    downloadLink.download = 'laporan_gaji_' + '<?= $filter_bulan ?>' + '.csv';
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = 'none';
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}
</script>
</body>
</html>