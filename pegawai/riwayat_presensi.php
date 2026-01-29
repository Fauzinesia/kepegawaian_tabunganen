<?php
session_start();
require_once '../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role pegawai
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pegawai') {
    header('Location: ../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Filter parameter
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('Y-m');
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';

// Query untuk mendapatkan data presensi dengan filter
$where_conditions = [];
$where_conditions[] = "pegawai_id = (SELECT pegawai_id FROM users WHERE user_id = $user_id)";

if ($bulan) {
    $where_conditions[] = "DATE_FORMAT(tanggal, '%Y-%m') = '$bulan'";
}

if ($status_filter) {
    $where_conditions[] = "status = '$status_filter'";
}

$where_clause = implode(' AND ', $where_conditions);

// Query untuk menghitung total data
$count_query = "SELECT COUNT(*) as total FROM presensi WHERE $where_clause";
$count_result = mysqli_query($conn, $count_query);
$total_data = mysqli_fetch_assoc($count_result)['total'];

// Pagination
$limit = 15;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;
$total_pages = ceil($total_data / $limit);

// Query untuk mendapatkan data presensi
$query = "SELECT *, foto_masuk, foto_keluar, lat_masuk, lng_masuk, lat_keluar, lng_keluar FROM presensi WHERE $where_clause ORDER BY tanggal DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);

// Query untuk statistik bulan yang dipilih
$stats_query = "SELECT 
    COUNT(*) as total_hari,
    COUNT(CASE WHEN status = 'HADIR' THEN 1 END) as hadir,
    COUNT(CASE WHEN status = 'IZIN' THEN 1 END) as izin,
    COUNT(CASE WHEN status = 'SAKIT' THEN 1 END) as sakit,
    COUNT(CASE WHEN status = 'ALPHA' THEN 1 END) as alpha
    FROM presensi 
    WHERE pegawai_id = (SELECT pegawai_id FROM users WHERE user_id = $user_id) AND DATE_FORMAT(tanggal, '%Y-%m') = '$bulan'";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Presensi | Sistem Kepegawaian</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <!-- Header -->
    <?php include '../includes/header.php'; ?>
    <?php include '../includes/sidebar.php'; ?>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Riwayat Presensi</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">Riwayat Presensi</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                
                <!-- Statistik Bulan Ini -->
                <div class="row">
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
                
                <!-- Filter -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Filter Data</h3>
                            </div>
                            <div class="card-body">
                                <form method="GET" class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Bulan</label>
                                            <input type="month" name="bulan" class="form-control" value="<?= $bulan ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <select name="status" class="form-control">
                                                <option value="">Semua Status</option>
                                                <option value="HADIR" <?= $status_filter == 'HADIR' ? 'selected' : '' ?>>Hadir</option>
                                                <option value="IZIN" <?= $status_filter == 'IZIN' ? 'selected' : '' ?>>Izin</option>
                                                <option value="SAKIT" <?= $status_filter == 'SAKIT' ? 'selected' : '' ?>>Sakit</option>
                                                <option value="ALPHA" <?= $status_filter == 'ALPHA' ? 'selected' : '' ?>>Alpha</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>&nbsp;</label><br>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fas fa-search"></i> Filter
                                            </button>
                                            <a href="riwayat_presensi.php" class="btn btn-secondary">
                                                <i class="fas fa-refresh"></i> Reset
                                            </a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tabel Riwayat Presensi -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Data Riwayat Presensi</h3>
                                <div class="card-tools">
                                    <span class="badge badge-info">Total: <?= $total_data ?> data</span>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Tanggal</th>
                                                <th>Hari</th>
                                                <th>Jam Masuk</th>
                                                <th>Jam Keluar</th>
                                                <th>Status</th>
                                                <th>Foto Masuk</th>
                                                <th>Foto Keluar</th>
                                                <th>Lokasi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            if (mysqli_num_rows($result) > 0):
                                                $no = $offset + 1;
                                                while ($row = mysqli_fetch_assoc($result)): 
                                            ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= date('d/m/Y', strtotime($row['tanggal'])) ?></td>
                                                <td><?= date('l', strtotime($row['tanggal'])) ?></td>
                                                <td><?= $row['jam_masuk'] ? date('H:i', strtotime($row['jam_masuk'])) : '-' ?></td>
                                                <td><?= $row['jam_keluar'] ? date('H:i', strtotime($row['jam_keluar'])) : '-' ?></td>
                                                <td>
                                                    <?php 
                                                    $status_class = '';
                                                    switch($row['status']) {
                                                        case 'HADIR': $status_class = 'success'; break;
                                                        case 'IZIN': $status_class = 'warning'; break;
                                                        case 'SAKIT': $status_class = 'info'; break;
                                                        case 'ALPHA': $status_class = 'danger'; break;
                                                        default: $status_class = 'secondary';
                                                    }
                                                    ?>
                                                    <span class="badge badge-<?= $status_class ?>"><?= ucfirst(strtolower($row['status'])) ?></span>
                                                </td>
                                                <td>
                                                    <?php if ($row['foto_masuk']): ?>
                                                        <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#fotoModal" onclick="showFoto('<?= htmlspecialchars($row['foto_masuk']) ?>', 'Foto Masuk')">
                                                            <i class="fas fa-camera"></i> Lihat
                                                        </button>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($row['foto_keluar']): ?>
                                                        <button type="button" class="btn btn-sm btn-danger" data-toggle="modal" data-target="#fotoModal" onclick="showFoto('<?= htmlspecialchars($row['foto_keluar']) ?>', 'Foto Keluar')">
                                                            <i class="fas fa-camera"></i> Lihat
                                                        </button>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php if ($row['lat_masuk'] && $row['lng_masuk']): ?>
                                                        <button type="button" class="btn btn-sm btn-success" onclick="showLocation(<?= $row['lat_masuk'] ?>, <?= $row['lng_masuk'] ?>, 'Lokasi Masuk')">
                                                            <i class="fas fa-map-marker-alt"></i> Masuk
                                                        </button>
                                                    <?php endif; ?>
                                                    <?php if ($row['lat_keluar'] && $row['lng_keluar']): ?>
                                                        <button type="button" class="btn btn-sm btn-danger" onclick="showLocation(<?= $row['lat_keluar'] ?>, <?= $row['lng_keluar'] ?>, 'Lokasi Keluar')">
                                                            <i class="fas fa-map-marker-alt"></i> Keluar
                                                        </button>
                                                    <?php endif; ?>
                                                    <?php if ((!$row['lat_masuk'] || !$row['lng_masuk']) && (!$row['lat_keluar'] || !$row['lng_keluar'])): ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                            <?php 
                                                endwhile;
                                            else:
                                            ?>
                                            <tr>
                                                <td colspan="9" class="text-center">Tidak ada data presensi</td>
                                            </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                                
                                <!-- Pagination -->
                                <?php if ($total_pages > 1): ?>
                                <div class="row mt-3">
                                    <div class="col-sm-12 col-md-5">
                                        <div class="dataTables_info">
                                            Menampilkan <?= $offset + 1 ?> sampai <?= min($offset + $limit, $total_data) ?> dari <?= $total_data ?> data
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-7">
                                        <div class="dataTables_paginate paging_simple_numbers">
                                            <ul class="pagination">
                                                <?php if ($page > 1): ?>
                                                <li class="paginate_button page-item previous">
                                                    <a href="?page=<?= $page - 1 ?>&bulan=<?= $bulan ?>&status=<?= $status_filter ?>" class="page-link">Previous</a>
                                                </li>
                                                <?php endif; ?>
                                                
                                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                                <li class="paginate_button page-item <?= $i == $page ? 'active' : '' ?>">
                                                    <a href="?page=<?= $i ?>&bulan=<?= $bulan ?>&status=<?= $status_filter ?>" class="page-link"><?= $i ?></a>
                                                </li>
                                                <?php endfor; ?>
                                                
                                                <?php if ($page < $total_pages): ?>
                                                <li class="paginate_button page-item next">
                                                    <a href="?page=<?= $page + 1 ?>&bulan=<?= $bulan ?>&status=<?= $status_filter ?>" class="page-link">Next</a>
                                                </li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tombol Aksi -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center">
                                <a href="dashboard.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                                </a>
                                <a href="presensi/presensi.php" class="btn btn-primary">
                                    <i class="fas fa-calendar-check"></i> Presensi Hari Ini
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>
</div>

<!-- Modal Foto Presensi -->
<div class="modal fade" id="fotoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="fotoModalTitle">Foto Presensi</h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img id="fotoPresensi" src="" class="img-fluid" alt="Foto Presensi" style="max-height: 500px;">
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../js/adminlte.min.js"></script>

<script>
$(function () {
    // Auto submit form when month or status changes
    $('select[name="status"], input[name="bulan"]').change(function() {
        $(this).closest('form').submit();
    });
});

// Function to show location on map
function showLocation(lat, lng, title = 'Lokasi') {
    const url = `https://www.google.com/maps?q=${lat},${lng}`;
    window.open(url, '_blank');
}

// Function to show photo in modal
function showFoto(fotoPath, title = 'Foto Presensi') {
    $('#fotoPresensi').attr('src', '../uploads/presensi/' + fotoPath);
    $('#fotoModalTitle').text(title);
}
</script>
</body>
</html>