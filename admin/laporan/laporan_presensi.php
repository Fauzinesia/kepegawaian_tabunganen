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

// Query untuk mengambil data presensi
$query = "SELECT p.*, pg.nip, pg.nama, j.nama_jabatan 
          FROM presensi p 
          JOIN pegawai pg ON p.pegawai_id = pg.pegawai_id 
          LEFT JOIN jabatan j ON pg.jabatan_id = j.jabatan_id 
          WHERE DATE_FORMAT(p.tanggal, '%Y-%m') = '$filter_bulan'";

if (!empty($filter_pegawai)) {
    $query .= " AND p.pegawai_id = '$filter_pegawai'";
}

$query .= " ORDER BY p.tanggal DESC, pg.nama ASC";
$result = mysqli_query($conn, $query);

// Query untuk dropdown pegawai
$pegawai_query = "SELECT pegawai_id, nip, nama FROM pegawai ORDER BY nama ASC";
$pegawai_result = mysqli_query($conn, $pegawai_query);

// Query untuk statistik
$stats_query = "SELECT 
    COUNT(*) as total_presensi,
    COUNT(CASE WHEN status = 'hadir' THEN 1 END) as hadir,
    COUNT(CASE WHEN status = 'izin' THEN 1 END) as izin,
    COUNT(CASE WHEN status = 'sakit' THEN 1 END) as sakit,
    COUNT(CASE WHEN status = 'alpha' THEN 1 END) as alpha
    FROM presensi p 
    JOIN pegawai pg ON p.pegawai_id = pg.pegawai_id 
    WHERE DATE_FORMAT(p.tanggal, '%Y-%m') = '$filter_bulan'";

if (!empty($filter_pegawai)) {
    $stats_query .= " AND p.pegawai_id = '$filter_pegawai'";
}

$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Presensi | Sistem Kepegawaian</title>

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
                        <h1 class="m-0">Laporan Presensi</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">Laporan Presensi</li>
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
                                <h3><?= $stats['hadir'] ?></h3>
                                <p>Hadir</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-check"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3><?= $stats['izin'] ?></h3>
                                <p>Izin</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3><?= $stats['sakit'] ?></h3>
                                <p>Sakit</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-user-injured"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3><?= $stats['alpha'] ?></h3>
                                <p>Alpha</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-times"></i>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Data Laporan Presensi</h3>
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
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Bulan/Tahun:</label>
                                            <input type="month" name="bulan" class="form-control" value="<?= $filter_bulan ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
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
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>&nbsp;</label><br>
                                            <button type="submit" class="btn btn-info">
                                                <i class="fas fa-search"></i> Filter
                                            </button>
                                            <a href="laporan_presensi.php" class="btn btn-secondary">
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
                                    <h2>LAPORAN PRESENSI PEGAWAI</h2>
                                    <h3>KECAMATAN TABUNGANEN</h3>
                                    <p>Periode: <?= date('F Y', strtotime($filter_bulan . '-01')) ?></p>
                                    <p>Tanggal Cetak: <?= date('d F Y') ?></p>
                                    <hr>
                                </div>
                                
                                <!-- Statistik untuk Print -->
                                <div class="d-none d-print-block mb-4">
                                    <div class="row">
                                        <div class="col-3 text-center">
                                            <strong>Hadir: <?= $stats['hadir'] ?></strong>
                                        </div>
                                        <div class="col-3 text-center">
                                            <strong>Izin: <?= $stats['izin'] ?></strong>
                                        </div>
                                        <div class="col-3 text-center">
                                            <strong>Sakit: <?= $stats['sakit'] ?></strong>
                                        </div>
                                        <div class="col-3 text-center">
                                            <strong>Alpha: <?= $stats['alpha'] ?></strong>
                                        </div>
                                    </div>
                                    <hr>
                                </div>
                                
                                <div class="table-responsive">
                                    <table id="presensiTable" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Tanggal</th>
                                                <th>NIP</th>
                                                <th>Nama Pegawai</th>
                                                <th>Jabatan</th>
                                                <th>Jam Masuk</th>
                                                <th>Jam Keluar</th>
                                                <th>Status</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $no = 1;
                                            while ($row = mysqli_fetch_assoc($result)): 
                                            ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                                <td><?= htmlspecialchars($row['nip']) ?></td>
                                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                                <td><?= htmlspecialchars($row['nama_jabatan'] ?? '-') ?></td>
                                                <td><?= $row['jam_masuk'] ? date('H:i', strtotime($row['jam_masuk'])) : '-' ?></td>
                                                <td><?= $row['jam_keluar'] ? date('H:i', strtotime($row['jam_keluar'])) : '-' ?></td>
                                                <td>
                                                    <?php 
                                                    $status_class = '';
                                                    switch($row['status']) {
                                                        case 'hadir': $status_class = 'success'; break;
                                                        case 'izin': $status_class = 'warning'; break;
                                                        case 'sakit': $status_class = 'info'; break;
                                                        case 'alpha': $status_class = 'danger'; break;
                                                        default: $status_class = 'secondary';
                                                    }
                                                    ?>
                                                    <span class="badge badge-<?= $status_class ?>"><?= ucfirst($row['status']) ?></span>
                                                </td>
                                                <td><?= htmlspecialchars($row['keterangan'] ?? '-') ?></td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="9" class="text-center">
                                                    Total Presensi: <?= mysqli_num_rows($result) ?> record
                                                </th>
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
    $("#presensiTable").DataTable({
        "responsive": true,
        "lengthChange": false,
        "autoWidth": false,
        "pageLength": 25,
        "order": [[ 1, "desc" ]],
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
        }
    });
});

function exportToExcel() {
    var table = document.getElementById('presensiTable');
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
    downloadLink.download = 'laporan_presensi_' + '<?= $filter_bulan ?>' + '.csv';
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = 'none';
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}
</script>
</body>
</html>