<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

// Filter data
$where_conditions = [];
$params = [];

if (isset($_GET['tanggal_dari']) && !empty($_GET['tanggal_dari'])) {
    $where_conditions[] = "p.tanggal >= ?";
    $params[] = $_GET['tanggal_dari'];
}

if (isset($_GET['tanggal_sampai']) && !empty($_GET['tanggal_sampai'])) {
    $where_conditions[] = "p.tanggal <= ?";
    $params[] = $_GET['tanggal_sampai'];
}

if (isset($_GET['pegawai']) && !empty($_GET['pegawai'])) {
    $where_conditions[] = "p.pegawai_id = ?";
    $params[] = $_GET['pegawai'];
}

if (isset($_GET['status']) && !empty($_GET['status'])) {
    $where_conditions[] = "p.status = ?";
    $params[] = $_GET['status'];
}

$where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

// Ambil data presensi
$query = "SELECT p.*, pg.nama, pg.nip, j.nama_jabatan as jabatan 
          FROM presensi p 
          JOIN pegawai pg ON p.pegawai_id = pg.pegawai_id 
          LEFT JOIN jabatan j ON pg.jabatan_id = j.jabatan_id 
          $where_clause 
          ORDER BY p.tanggal DESC, p.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$presensi_data = $stmt->fetchAll();

// Statistik presensi
$stats_query = "SELECT 
    COUNT(*) as total_presensi,
    SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir,
    SUM(CASE WHEN status = 'izin' THEN 1 ELSE 0 END) as izin,
    SUM(CASE WHEN status = 'sakit' THEN 1 ELSE 0 END) as sakit,
    SUM(CASE WHEN status = 'alpha' THEN 1 ELSE 0 END) as alpha
    FROM presensi p $where_clause";

$stmt_stats = $pdo->prepare($stats_query);
$stmt_stats->execute($params);
$stats = $stmt_stats->fetch();

// Tentukan periode laporan
$periode = 'Semua Data';
if (isset($_GET['tanggal_dari']) && isset($_GET['tanggal_sampai'])) {
    $periode = date('d/m/Y', strtotime($_GET['tanggal_dari'])) . ' - ' . date('d/m/Y', strtotime($_GET['tanggal_sampai']));
} elseif (isset($_GET['tanggal_dari'])) {
    $periode = 'Mulai ' . date('d/m/Y', strtotime($_GET['tanggal_dari']));
} elseif (isset($_GET['tanggal_sampai'])) {
    $periode = 'Sampai ' . date('d/m/Y', strtotime($_GET['tanggal_sampai']));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Presensi Pegawai</title>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #000;
            padding-bottom: 20px;
        }
        
        .logo {
            width: 80px;
            height: 80px;
            float: left;
            margin-right: 20px;
        }
        
        .header-text {
            margin-left: 100px;
            text-align: left;
        }
        
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            color: #000;
        }
        
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            font-weight: bold;
            color: #000;
        }
        
        .header p {
            margin: 2px 0;
            font-size: 12px;
            color: #000;
        }
        
        .clear {
            clear: both;
        }
        
        .title {
            text-align: center;
            margin: 30px 0;
        }
        
        .title h3 {
            margin: 0;
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
        }
        
        .info {
            margin-bottom: 20px;
        }
        
        .info table {
            width: 100%;
        }
        
        .info td {
            padding: 3px 0;
            vertical-align: top;
        }
        
        .stats {
            margin: 20px 0;
            background-color: #f8f9fa;
            padding: 15px;
            border: 1px solid #dee2e6;
        }
        
        .stats h4 {
            margin: 0 0 10px 0;
            font-size: 14px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
            text-align: center;
        }
        
        .stat-item {
            padding: 10px;
            border: 1px solid #ccc;
            background-color: white;
        }
        
        .stat-number {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
        }
        
        .stat-label {
            font-size: 11px;
            margin-top: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }
        
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        
        .text-center {
            text-align: center;
        }
        
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        
        .badge-warning {
            background-color: #ffc107;
            color: black;
        }
        
        .badge-info {
            background-color: #17a2b8;
            color: white;
        }
        
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .footer {
            margin-top: 50px;
            text-align: right;
        }
        
        .signature {
            margin-top: 80px;
            text-align: center;
        }
        
        .btn {
            padding: 8px 16px;
            margin: 5px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background-color: #007bff;
            color: white;
        }
        
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print"></i> Cetak Laporan
        </button>
        <a href="data_presensi.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="header">
        <img src="../../assets/img/logo_batola.png" alt="Logo" class="logo">
        <div class="header-text">
            <h1>PEMERINTAH KABUPATEN BARITO KUALA</h1>
            <h2>KECAMATAN TABUNGANEN</h2>
            <p>Jl. Trans Kalimantan Km. 18 Tabunganen</p>
            <p>Kode Pos: 70582 - Barito Kuala - Kalimantan Selatan</p>
            <p>Email: kec.tabunganen@baritokualakab.go.id</p>
        </div>
        <div class="clear"></div>
    </div>

    <div class="title">
        <h3>LAPORAN REKAP PRESENSI PEGAWAI</h3>
        <p>Periode: <?= $periode ?></p>
    </div>

    <div class="info">
        <table style="border: none;">
            <tr>
                <td style="border: none; width: 150px;"><strong>Tanggal Cetak</strong></td>
                <td style="border: none; width: 10px;">:</td>
                <td style="border: none;"><?= date('d/m/Y H:i:s') ?></td>
            </tr>
            <tr>
                <td style="border: none;"><strong>Dicetak Oleh</strong></td>
                <td style="border: none;">:</td>
                <td style="border: none;"><?= $_SESSION['nama'] ?? 'Administrator' ?></td>
            </tr>
            <tr>
                <td style="border: none;"><strong>Total Data</strong></td>
                <td style="border: none;">:</td>
                <td style="border: none;"><?= count($presensi_data) ?> record</td>
            </tr>
        </table>
    </div>

    <div class="stats">
        <h4>Statistik Presensi</h4>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-number"><?= $stats['total_presensi'] ?? 0 ?></div>
                <div class="stat-label">Total Presensi</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" style="color: #28a745;"><?= $stats['hadir'] ?? 0 ?></div>
                <div class="stat-label">Hadir</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" style="color: #ffc107;"><?= $stats['izin'] ?? 0 ?></div>
                <div class="stat-label">Izin</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" style="color: #17a2b8;"><?= $stats['sakit'] ?? 0 ?></div>
                <div class="stat-label">Sakit</div>
            </div>
            <div class="stat-item">
                <div class="stat-number" style="color: #dc3545;"><?= $stats['alpha'] ?? 0 ?></div>
                <div class="stat-label">Alpha</div>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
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
            <?php if (count($presensi_data) > 0): ?>
                <?php $no = 1; foreach ($presensi_data as $presensi): ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td class="text-center"><?= date('d/m/Y', strtotime($presensi['tanggal'])) ?></td>
                    <td class="text-center"><?= $presensi['nip'] ?? '-' ?></td>
                    <td><?= $presensi['nama'] ?></td>
                    <td><?= $presensi['jabatan'] ?? '-' ?></td>
                    <td class="text-center">
                        <?php if ($presensi['jam_masuk']): ?>
                            <?= date('H:i', strtotime($presensi['jam_masuk'])) ?>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php if ($presensi['jam_keluar']): ?>
                            <?= date('H:i', strtotime($presensi['jam_keluar'])) ?>
                        <?php else: ?>
                            -
                        <?php endif; ?>
                    </td>
                    <td class="text-center">
                        <?php 
                        $status = strtoupper($presensi['status']);
                        if ($status == 'HADIR') {
                            echo "<span class='badge badge-success'>Hadir</span>";
                        } elseif ($status == 'IZIN') {
                            echo "<span class='badge badge-warning'>Izin</span>";
                        } elseif ($status == 'SAKIT') {
                            echo "<span class='badge badge-info'>Sakit</span>";
                        } elseif ($status == 'ALFA' || $status == 'ALPHA') {
                            echo "<span class='badge badge-danger'>Alpha</span>";
                        } else {
                            echo "<span class='badge'>" . $status . "</span>";
                        }
                        ?>
                    </td>
                    <td><?= $presensi['keterangan'] ?? '-' ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data presensi yang ditemukan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Tabunganen, <?= date('d F Y') ?></p>
        <br>
        <p><strong>Camat Tabunganen</strong></p>
        <div class="signature">
            <br><br><br>
            <p><strong><u>_________________________</u></strong></p>
            <p>NIP. ________________________</p>
        </div>
    </div>

    <script>
        // Auto print jika parameter print=1
        if (window.location.search.includes('print=1')) {
            window.onload = function() {
                window.print();
            }
        }
    </script>
</body>
</html>