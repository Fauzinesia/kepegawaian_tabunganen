<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

// Ambil ID gaji dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: data_gaji.php');
    exit();
}

$gaji_id = (int)$_GET['id'];

// Ambil data gaji
$gaji_query = "SELECT g.*, u.nip, u.nama, u.alamat, u.telepon, j.nama_jabatan
               FROM gaji g
               JOIN users u ON g.user_id = u.id
               LEFT JOIN jabatan j ON u.jabatan_id = j.id
               WHERE g.id = $gaji_id";
$gaji_result = mysqli_query($conn, $gaji_query);

if (mysqli_num_rows($gaji_result) == 0) {
    header('Location: data_gaji.php');
    exit();
}

$gaji = mysqli_fetch_assoc($gaji_result);
$bulan_tahun = date('F Y', strtotime($gaji['periode']));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Slip Gaji - <?= htmlspecialchars($gaji['nama']) ?> | Sistem Kepegawaian</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../../plugins/fontawesome-free/css/all.min.css">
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
        }
        
        .slip-header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .slip-content {
            font-size: 14px;
        }
        
        .info-table {
            width: 100%;
            margin-bottom: 30px;
        }
        
        .info-table td {
            padding: 8px 0;
            vertical-align: top;
        }
        
        .gaji-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        
        .gaji-table th,
        .gaji-table td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }
        
        .gaji-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .total-row {
            background-color: #e9ecef;
            font-weight: bold;
        }
        
        .signature-section {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            text-align: center;
            width: 200px;
        }
        
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 80px;
            padding-top: 5px;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <!-- Header -->
    <div class="no-print">
        <?php include '../../includes/header.php'; ?>
        <?php include '../../includes/sidebar.php'; ?>
    </div>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Print Button -->
        <div class="no-print" style="padding: 20px;">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print"></i> Cetak Slip Gaji
            </button>
            <a href="data_gaji.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- Slip Gaji Content -->
        <div class="slip-content" style="padding: 20px; background: white; margin: 20px;">
            <!-- Header -->
            <div class="slip-header">
                <h2 style="margin: 0; color: #000;">SLIP GAJI PEGAWAI</h2>
                <h3 style="margin: 5px 0; color: #000;">KECAMATAN TABUNGANEN</h3>
                <p style="margin: 0; font-size: 12px;">Periode: <?= $bulan_tahun ?></p>
            </div>

            <!-- Informasi Pegawai -->
            <table class="info-table">
                <tr>
                    <td width="150"><strong>NIP</strong></td>
                    <td width="20">:</td>
                    <td><?= htmlspecialchars($gaji['nip']) ?></td>
                </tr>
                <tr>
                    <td><strong>Nama</strong></td>
                    <td>:</td>
                    <td><?= htmlspecialchars($gaji['nama']) ?></td>
                </tr>
                <tr>
                    <td><strong>Jabatan</strong></td>
                    <td>:</td>
                    <td><?= htmlspecialchars($gaji['nama_jabatan'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td><strong>Alamat</strong></td>
                    <td>:</td>
                    <td><?= htmlspecialchars($gaji['alamat'] ?? '-') ?></td>
                </tr>
                <tr>
                    <td><strong>Telepon</strong></td>
                    <td>:</td>
                    <td><?= htmlspecialchars($gaji['telepon'] ?? '-') ?></td>
                </tr>
            </table>

            <!-- Detail Gaji -->
            <table class="gaji-table">
                <thead>
                    <tr>
                        <th>Keterangan</th>
                        <th width="150">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Gaji Pokok</td>
                        <td>Rp <?= number_format($gaji['gaji_pokok'], 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <td>Tunjangan</td>
                        <td>Rp <?= number_format($gaji['tunjangan'], 0, ',', '.') ?></td>
                    </tr>
                    <tr>
                        <td>Hari Kerja</td>
                        <td><?= $gaji['hari_kerja'] ?> hari</td>
                    </tr>
                    <tr class="total-row">
                        <td><strong>TOTAL GAJI</strong></td>
                        <td><strong>Rp <?= number_format($gaji['total_gaji'], 0, ',', '.') ?></strong></td>
                    </tr>
                </tbody>
            </table>

            <!-- Status Pembayaran -->
            <div style="margin-bottom: 30px;">
                <p><strong>Status Pembayaran:</strong> 
                    <?php if ($gaji['status'] == 'dibayar'): ?>
                        <span style="color: green;">SUDAH DIBAYAR</span>
                    <?php else: ?>
                        <span style="color: orange;">BELUM DIBAYAR</span>
                    <?php endif; ?>
                </p>
                <p><strong>Tanggal Cetak:</strong> <?= date('d F Y, H:i') ?> WIB</p>
            </div>

            <!-- Tanda Tangan -->
            <div class="signature-section">
                <div class="signature-box">
                    <p>Mengetahui,</p>
                    <p><strong>Kepala Bagian Keuangan</strong></p>
                    <div class="signature-line">
                        <p>(_____________________)</p>
                    </div>
                </div>
                
                <div class="signature-box">
                    <p>Tabunganen, <?= date('d F Y') ?></p>
                    <p><strong>Penerima</strong></p>
                    <div class="signature-line">
                        <p><?= htmlspecialchars($gaji['nama']) ?></p>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div style="margin-top: 50px; text-align: center; font-size: 12px; color: #666;">
                <p>Slip gaji ini dicetak secara otomatis oleh Sistem Kepegawaian Kecamatan Tabunganen</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="no-print">
        <?php include '../../includes/footer.php'; ?>
    </div>
</div>

<!-- jQuery -->
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../../js/adminlte.min.js"></script>
</body>
</html>