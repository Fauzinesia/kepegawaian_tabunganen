<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

// Filter
$filter_jabatan = isset($_GET['jabatan']) ? $_GET['jabatan'] : '';
$filter_status = isset($_GET['status']) ? $_GET['status'] : '';

// Query untuk mengambil data pegawai
$query = "SELECT p.*, j.nama_jabatan, j.gaji_pokok, j.tunjangan_tetap 
          FROM pegawai p 
          LEFT JOIN jabatan j ON p.jabatan_id = j.jabatan_id 
          WHERE 1=1";

if (!empty($filter_jabatan)) {
    $query .= " AND p.jabatan_id = '$filter_jabatan'";
}

if (!empty($filter_status)) {
    $query .= " AND p.aktif = '$filter_status'";
}

$query .= " ORDER BY p.nama ASC";
$result = mysqli_query($conn, $query);

// Query untuk dropdown jabatan
$jabatan_query = "SELECT * FROM jabatan ORDER BY nama_jabatan ASC";
$jabatan_result = mysqli_query($conn, $jabatan_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Pegawai | Sistem Kepegawaian</title>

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
                        <h1 class="m-0">Laporan Pegawai</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">Laporan Pegawai</li>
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
                                <h3 class="card-title">Data Laporan Pegawai</h3>
                                <div class="card-tools no-print">
                                    <a href="cetak_laporan_pegawai.php<?= !empty($_GET) ? '?' . http_build_query($_GET) : '' ?>" target="_blank" class="btn btn-primary btn-sm">
                                        <i class="fas fa-print"></i> Cetak Laporan
                                    </a>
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
                                            <label>Filter Jabatan:</label>
                                            <select name="jabatan" class="form-control">
                                                <option value="">Semua Jabatan</option>
                                                <?php while ($jabatan = mysqli_fetch_assoc($jabatan_result)): ?>
                                                    <option value="<?= $jabatan['jabatan_id'] ?>" <?= $filter_jabatan == $jabatan['jabatan_id'] ? 'selected' : '' ?>>
                                                        <?= htmlspecialchars($jabatan['nama_jabatan']) ?>
                                                    </option>
                                                <?php endwhile; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Filter Status:</label>
                                            <select name="status" class="form-control">
                                                <option value="">Semua Status</option>
                                                <option value="aktif" <?= $filter_status == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                                <option value="nonaktif" <?= $filter_status == 'nonaktif' ? 'selected' : '' ?>>Non-Aktif</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>&nbsp;</label><br>
                                            <button type="submit" class="btn btn-info">
                                                <i class="fas fa-search"></i> Filter
                                            </button>
                                            <a href="laporan_pegawai.php" class="btn btn-secondary">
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
                                    <h2>LAPORAN DATA PEGAWAI</h2>
                                    <h3>KECAMATAN TABUNGANEN</h3>
                                    <p>Tanggal Cetak: <?= date('d F Y') ?></p>
                                    <hr>
                                </div>
                                
                                <div class="table-responsive">
                                    <table id="pegawaiTable" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>NIP</th>
                                                <th>Nama</th>
                                                <th>Jabatan</th>
                                                <th>Email</th>
                                                <th>Telepon</th>
                                                <th>Alamat</th>
                                                <th>Gaji Pokok</th>
                                                <th>Tunjangan</th>
                                                <th>Status</th>
                                                <th>Tanggal Bergabung</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $no = 1;
                                            while ($row = mysqli_fetch_assoc($result)): 
                                            ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= htmlspecialchars($row['nip']) ?></td>
                                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                                <td><?= htmlspecialchars($row['nama_jabatan'] ?? '-') ?></td>
                                                <td><?= htmlspecialchars($row['email']) ?></td>
                                                <td><?= htmlspecialchars($row['telepon'] ?? '-') ?></td>
                                                <td><?= htmlspecialchars($row['alamat'] ?? '-') ?></td>
                                                <td>Rp <?= number_format($row['gaji_pokok'] ?? 0, 0, ',', '.') ?></td>
                                                <td>Rp <?= number_format($row['tunjangan_tetap'] ?? 0, 0, ',', '.') ?></td>
                                                <td>
                                                    <?php if ($row['aktif'] == 1): ?>
                                                        <span class="badge badge-success">Aktif</span>
                                                    <?php else: ?>
                                                        <span class="badge badge-danger">Non-Aktif</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th colspan="11" class="text-center">
                                                    Total Pegawai: <?= mysqli_num_rows($result) ?> orang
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
    $("#pegawaiTable").DataTable({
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
    // Simple export to CSV (can be opened in Excel)
    var table = document.getElementById('pegawaiTable');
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
    downloadLink.download = 'laporan_pegawai_' + new Date().toISOString().slice(0,10) + '.csv';
    downloadLink.href = window.URL.createObjectURL(csvFile);
    downloadLink.style.display = 'none';
    document.body.appendChild(downloadLink);
    downloadLink.click();
    document.body.removeChild(downloadLink);
}
</script>
</body>
</html>