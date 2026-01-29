<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

$pageTitle = 'Hitung Gaji';

// Ambil parameter bulan dan tahun
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');
$periode = $tahun . '-' . $bulan . '-01';

// Proses perhitungan gaji
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $selected_pegawai = $_POST['pegawai'] ?? [];
    $success_count = 0;
    $error_count = 0;
    
    foreach ($selected_pegawai as $user_id) {
        // Cek apakah gaji untuk periode ini sudah ada
        $check_query = "SELECT gaji_id FROM gaji WHERE pegawai_id = $user_id AND periode_bulan = '$bulan' AND periode_tahun = '$tahun'";
        $check_result = mysqli_query($conn, $check_query);
        
        if (mysqli_num_rows($check_result) == 0) {
            // Ambil data pegawai dan jabatan
            $pegawai_query = "SELECT u.*, p.nama, p.nip, j.gaji_pokok, j.tunjangan_tetap 
                             FROM users u 
                             LEFT JOIN pegawai p ON u.pegawai_id = p.pegawai_id
                             LEFT JOIN jabatan j ON p.jabatan_id = j.jabatan_id 
                             WHERE u.user_id = $user_id";
            $pegawai_result = mysqli_query($conn, $pegawai_query);
            $pegawai = mysqli_fetch_assoc($pegawai_result);
            
            // Hitung hari kerja (asumsi 22 hari kerja per bulan)
            $hari_kerja = 22;
            
            // Hitung total gaji
            $gaji_pokok = $pegawai['gaji_pokok'] ?? 0;
            $tunjangan = $pegawai['tunjangan_tetap'] ?? 0;
            $total_gaji = $gaji_pokok + $tunjangan;
            
            // Hitung gaji bersih (gaji pokok + tunjangan - potongan)
            $potongan = 0; // Default tidak ada potongan
            $gaji_bersih = $gaji_pokok + $tunjangan - $potongan;
            
            // Insert data gaji
            $insert_query = "INSERT INTO gaji (pegawai_id, periode_bulan, periode_tahun, gaji_pokok, tunjangan_tetap, potongan, gaji_bersih, status, created_at) 
                            VALUES ({$pegawai['pegawai_id']}, '$bulan', '$tahun', $gaji_pokok, $tunjangan, $potongan, $gaji_bersih, 'draft', NOW())";
            
            if (mysqli_query($conn, $insert_query)) {
                $success_count++;
            } else {
                $error_count++;
            }
        }
    }
    
    if ($success_count > 0) {
        $_SESSION['success'] = "Berhasil menghitung gaji untuk $success_count pegawai";
    }
    if ($error_count > 0) {
        $_SESSION['error'] = "Gagal menghitung gaji untuk $error_count pegawai";
    }
    
    header('Location: data_gaji.php?bulan=' . $bulan . '&tahun=' . $tahun);
    exit();
}

// Ambil data pegawai yang belum dihitung gajinya untuk periode ini
$pegawai_query = "SELECT u.*, p.nama, p.nip, j.nama_jabatan, j.gaji_pokok, j.tunjangan_tetap
                 FROM users u
                 LEFT JOIN pegawai p ON u.pegawai_id = p.pegawai_id
                 LEFT JOIN jabatan j ON p.jabatan_id = j.jabatan_id
                 LEFT JOIN gaji g ON u.pegawai_id = g.pegawai_id AND g.periode_bulan = '$bulan' AND g.periode_tahun = '$tahun'
                 WHERE u.role = 'pegawai' AND u.aktif = 1 AND g.gaji_id IS NULL
                 ORDER BY p.nama ASC";
$pegawai_result = mysqli_query($conn, $pegawai_query);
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
                            <li class="breadcrumb-item"><a href="data_gaji.php">Data Gaji</a></li>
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
                                <h3 class="card-title">Hitung Gaji Periode <?= date('F Y', strtotime($periode)) ?></h3>
                            </div>
                            <div class="card-body">
                                <?php if (mysqli_num_rows($pegawai_result) > 0): ?>
                                    <form method="POST">
                                        <div class="form-group">
                                            <label>
                                                <input type="checkbox" id="select-all"> Pilih Semua
                                            </label>
                                        </div>
                                        
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th width="50">Pilih</th>
                                                        <th>NIP</th>
                                                        <th>Nama Pegawai</th>
                                                        <th>Jabatan</th>
                                                        <th>Gaji Pokok</th>
                                                        <th>Tunjangan</th>
                                                        <th>Total Gaji</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php while ($pegawai = mysqli_fetch_assoc($pegawai_result)): ?>
                                                        <?php $total_gaji = ($pegawai['gaji_pokok'] ?? 0) + ($pegawai['tunjangan_tetap'] ?? 0); ?>
                                                        <tr>
                                                            <td>
                                                                <input type="checkbox" name="pegawai[]" value="<?= $pegawai['user_id'] ?>" class="pegawai-checkbox">
                                                            </td>
                                                            <td><?= htmlspecialchars($pegawai['nip']) ?></td>
                                                            <td><?= htmlspecialchars($pegawai['nama']) ?></td>
                                                            <td><?= htmlspecialchars($pegawai['nama_jabatan'] ?? '-') ?></td>
                                                            <td>Rp <?= number_format($pegawai['gaji_pokok'] ?? 0, 0, ',', '.') ?></td>
                                                            <td>Rp <?= number_format($pegawai['tunjangan_tetap'] ?? 0, 0, ',', '.') ?></td>
                                                            <td><strong>Rp <?= number_format($total_gaji, 0, ',', '.') ?></strong></td>
                                                        </tr>
                                                    <?php endwhile; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        
                                        <div class="form-group mt-3">
                                            <button type="submit" class="btn btn-success" onclick="return confirm('Yakin ingin menghitung gaji untuk pegawai yang dipilih?')">
                                                <i class="fas fa-calculator"></i> Hitung Gaji
                                            </button>
                                            <a href="data_gaji.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>" class="btn btn-secondary">
                                                <i class="fas fa-arrow-left"></i> Kembali
                                            </a>
                                        </div>
                                    </form>
                                <?php else: ?>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i>
                                        Semua pegawai sudah dihitung gajinya untuk periode ini, atau tidak ada pegawai aktif.
                                    </div>
                                    <a href="data_gaji.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali ke Data Gaji
                                    </a>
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
<!-- AdminLTE App -->
<script src="../../js/adminlte.min.js"></script>

<script>
// Script untuk select all checkbox
$('#select-all').change(function() {
    $('.pegawai-checkbox').prop('checked', this.checked);
});

$('.pegawai-checkbox').change(function() {
    if (!this.checked) {
        $('#select-all').prop('checked', false);
    } else {
        var allChecked = $('.pegawai-checkbox:checked').length === $('.pegawai-checkbox').length;
        $('#select-all').prop('checked', allChecked);
    }
});
</script>
</body>
</html>