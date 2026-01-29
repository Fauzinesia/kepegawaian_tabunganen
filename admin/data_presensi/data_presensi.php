<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../login.php');
    exit();
}

$pageTitle = 'Data Presensi';

// Proses tambah/edit presensi manual
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $pegawai_id = $_POST['pegawai_id'];
            $tanggal = $_POST['tanggal'];
            $jam_masuk = $_POST['jam_masuk'] ?? null;
            $jam_keluar = $_POST['jam_keluar'] ?? null;
            $status = $_POST['status'];
            $keterangan = $_POST['keterangan'] ?? '';
            
            $stmt = $pdo->prepare("INSERT INTO presensi (pegawai_id, tanggal, jam_masuk, jam_keluar, status, keterangan) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$pegawai_id, $tanggal, $jam_masuk, $jam_keluar, $status, $keterangan]);
            
            $success = "Data presensi berhasil ditambahkan.";
        } elseif ($_POST['action'] == 'edit') {
            $id = $_POST['id'];
            $jam_masuk = $_POST['jam_masuk'];
            $jam_keluar = $_POST['jam_keluar'] ?? null;
            $status = $_POST['status'];
            $keterangan = $_POST['keterangan'] ?? '';
            
            $stmt = $pdo->prepare("UPDATE presensi SET jam_masuk = ?, jam_keluar = ?, status = ?, keterangan = ? WHERE id = ?");
            $stmt->execute([$jam_masuk, $jam_keluar, $status, $keterangan, $id]);
            
            $success = "Data presensi berhasil diperbarui.";
        } elseif ($_POST['action'] == 'delete') {
            $id = $_POST['id'];
            
            $stmt = $pdo->prepare("DELETE FROM presensi WHERE id = ?");
            $stmt->execute([$id]);
            
            $success = "Data presensi berhasil dihapus.";
        }
    }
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

// Ambil data pegawai untuk dropdown
$stmt_pegawai = $pdo->prepare("SELECT pg.pegawai_id, pg.nama, pg.nip FROM pegawai pg WHERE pg.aktif = 1 ORDER BY pg.nama");
$stmt_pegawai->execute();
$pegawai_list = $stmt_pegawai->fetchAll();

// Statistik presensi hari ini
$today = date('Y-m-d');
$stmt_stats = $pdo->prepare("SELECT 
    COUNT(*) as total_presensi,
    SUM(CASE WHEN status = 'hadir' THEN 1 ELSE 0 END) as hadir,
    SUM(CASE WHEN status = 'izin' THEN 1 ELSE 0 END) as izin,
    SUM(CASE WHEN status = 'sakit' THEN 1 ELSE 0 END) as sakit,
    SUM(CASE WHEN status = 'alpha' THEN 1 ELSE 0 END) as alpha
    FROM presensi WHERE tanggal = ?");
$stmt_stats->execute([$today]);
$stats = $stmt_stats->fetch();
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
            
            <?php if (isset($success)): ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <?= $success ?>
            </div>
            <?php endif; ?>
            
            <!-- Statistik Hari Ini -->
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?= $stats['total_presensi'] ?? 0 ?></h3>
                            <p>Total Presensi Hari Ini</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?= $stats['hadir'] ?? 0 ?></h3>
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
                            <h3><?= $stats['izin'] ?? 0 ?></h3>
                            <p>Izin</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3><?= ($stats['sakit'] ?? 0) + ($stats['alpha'] ?? 0) ?></h3>
                            <p>Sakit/Alpha</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-times"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Filter dan Tambah Data -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Filter Data Presensi</h3>
                            <div class="card-tools">
                                <a href="tambah_presensi.php" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Tambah Presensi Manual
                                </a>
                                <a href="cetak_presensi.php<?= !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '' ?>" class="btn btn-success" target="_blank">
                                    <i class="fas fa-print"></i> Cetak Laporan
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <form method="GET" class="row">
                                <div class="col-md-2">
                                    <label>Tanggal Dari:</label>
                                    <input type="date" name="tanggal_dari" class="form-control" value="<?= $_GET['tanggal_dari'] ?? '' ?>">
                                </div>
                                <div class="col-md-2">
                                    <label>Tanggal Sampai:</label>
                                    <input type="date" name="tanggal_sampai" class="form-control" value="<?= $_GET['tanggal_sampai'] ?? '' ?>">
                                </div>
                                <div class="col-md-3">
                                    <label>Pegawai:</label>
                                    <select name="pegawai" class="form-control">
                                        <option value="">Semua Pegawai</option>
                                        <?php foreach ($pegawai_list as $pegawai): ?>
                                        <option value="<?= $pegawai['pegawai_id'] ?>" <?= (isset($_GET['pegawai']) && $_GET['pegawai'] == $pegawai['pegawai_id']) ? 'selected' : '' ?>>
                                            <?= $pegawai['nip'] ? $pegawai['nip'] . ' - ' : '' ?><?= $pegawai['nama'] ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label>Status:</label>
                                    <select name="status" class="form-control">
                                        <option value="">Semua Status</option>
                                        <option value="hadir" <?= (isset($_GET['status']) && $_GET['status'] == 'hadir') ? 'selected' : '' ?>>Hadir</option>
                                        <option value="izin" <?= (isset($_GET['status']) && $_GET['status'] == 'izin') ? 'selected' : '' ?>>Izin</option>
                                        <option value="sakit" <?= (isset($_GET['status']) && $_GET['status'] == 'sakit') ? 'selected' : '' ?>>Sakit</option>
                                        <option value="alpha" <?= (isset($_GET['status']) && $_GET['status'] == 'alpha') ? 'selected' : '' ?>>Alpha</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>&nbsp;</label><br>
                                    <button type="submit" class="btn btn-info"><i class="fas fa-search"></i> Filter</button>
                                    <a href="data_presensi.php" class="btn btn-secondary"><i class="fas fa-refresh"></i> Reset</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tabel Data Presensi -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Data Presensi Pegawai</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="datatable table table-bordered table-striped">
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
                                            <th>Foto Masuk</th>
                                            <th>Foto Keluar</th>
                                            <th>Lokasi Masuk</th>
                                            <th>Lokasi Keluar</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1; foreach ($presensi_data as $presensi): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td><?= date('d/m/Y', strtotime($presensi['tanggal'])) ?></td>
                                            <td><?= $presensi['nip'] ?? '-' ?></td>
                                            <td><?= $presensi['nama'] ?></td>
                                            <td><?= $presensi['jabatan'] ?? '-' ?></td>
                                            <td>
                                                <?php if ($presensi['jam_masuk']): ?>
                                                    <?= date('H:i', strtotime($presensi['jam_masuk'])) ?>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($presensi['jam_keluar']): ?>
                                                    <?= date('H:i', strtotime($presensi['jam_keluar'])) ?>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php 
                                                $status = strtoupper($presensi['status']);
                                                if ($status == 'HADIR') {
                                                    echo "<span class='badge' style='background-color: #28a745; color: white; font-weight: bold;'>Hadir</span>";
                                                } elseif ($status == 'IZIN') {
                                                    echo "<span class='badge' style='background-color: #ffc107; color: black; font-weight: bold;'>Izin</span>";
                                                } elseif ($status == 'SAKIT') {
                                                    echo "<span class='badge' style='background-color: #17a2b8; color: white; font-weight: bold;'>Sakit</span>";
                                                } elseif ($status == 'ALFA' || $status == 'ALPHA') {
                                                    echo "<span class='badge' style='background-color: #dc3545; color: white; font-weight: bold;'>Alpha</span>";
                                                } else {
                                                    echo "<span class='badge' style='background-color: #6c757d; color: white; font-weight: bold;'>" . $status . "</span>";
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php if ($presensi['foto_masuk']): ?>
                                                    <img src="../../<?= $presensi['foto_masuk'] ?>" alt="Foto Masuk" style="width: 50px; height: 50px; object-fit: cover;" class="img-thumbnail" onclick="showFoto('<?= $presensi['foto_masuk'] ?>', 'Foto Masuk')">
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($presensi['foto_keluar']): ?>
                                                    <img src="../../<?= $presensi['foto_keluar'] ?>" alt="Foto Keluar" style="width: 50px; height: 50px; object-fit: cover;" class="img-thumbnail" onclick="showFoto('<?= $presensi['foto_keluar'] ?>', 'Foto Keluar')">
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($presensi['lat_masuk'] && $presensi['lng_masuk']): ?>
                                                    <button class="btn btn-info btn-sm" onclick="showLocation(<?= $presensi['lat_masuk'] ?>, <?= $presensi['lng_masuk'] ?>, 'Lokasi Masuk')" title="Lihat Lokasi Masuk">
                                                        <i class="fas fa-map-marker-alt"></i> Masuk
                                                    </button>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($presensi['lat_keluar'] && $presensi['lng_keluar']): ?>
                                                    <button class="btn btn-warning btn-sm" onclick="showLocation(<?= $presensi['lat_keluar'] ?>, <?= $presensi['lng_keluar'] ?>, 'Lokasi Keluar')" title="Lihat Lokasi Keluar">
                                                        <i class="fas fa-map-marker-alt"></i> Keluar
                                                    </button>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="edit_presensi.php?id=<?= $presensi['presensi_id'] ?>" class="btn btn-warning btn-sm" title="Edit Presensi">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <button class="btn btn-danger btn-sm" onclick="if(confirm('Yakin ingin menghapus data presensi ini?')) deletePresensi(<?= $presensi['presensi_id'] ?>)" title="Hapus Presensi">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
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

<!-- Modal Tambah Presensi -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Tambah Presensi Manual</h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="form-group">
                        <label>Pegawai *</label>
                        <select name="pegawai_id" class="form-control" required>
                            <option value="">Pilih Pegawai</option>
                            <?php foreach ($pegawai_list as $pegawai): ?>
                                            <option value="<?= $pegawai['pegawai_id'] ?>"><?= $pegawai['nip'] ? $pegawai['nip'] . ' - ' : '' ?><?= $pegawai['nama'] ?></option>
                                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Tanggal *</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" class="form-control" required>
                            <option value="hadir">Hadir</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                            <option value="alpha">Alpha</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Jam Masuk</label>
                        <input type="time" name="jam_masuk" class="form-control" value="08:00">
                    </div>
                    
                    <div class="form-group">
                        <label>Jam Keluar</label>
                        <input type="time" name="jam_keluar" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Presensi -->
<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Presensi</h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form method="POST" id="formEdit">
                <div class="modal-body">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit_id">
                    
                    <div class="form-group">
                        <label>Pegawai</label>
                        <input type="text" id="edit_pegawai" class="form-control" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="text" id="edit_tanggal" class="form-control" readonly>
                    </div>
                    
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" id="edit_status" class="form-control" required>
                            <option value="hadir">Hadir</option>
                            <option value="izin">Izin</option>
                            <option value="sakit">Sakit</option>
                            <option value="alpha">Alpha</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Jam Masuk</label>
                        <input type="time" name="jam_masuk" id="edit_jam_masuk" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label>Jam Keluar</label>
                        <input type="time" name="jam_keluar" id="edit_jam_keluar" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" id="edit_keterangan" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </section>
</div>

    <!-- Footer -->
    <?php include '../../includes/footer.php'; ?>
</div>

<!-- Modal Foto -->
<div class="modal fade" id="modalFoto" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="fotoTitle">Foto Presensi</h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img id="fotoImage" src="" alt="Foto Presensi" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<!-- Modal Lokasi -->
<div class="modal fade" id="modalLokasi" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="lokasiTitle">Lokasi Presensi</h4>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="mapContainer" style="height: 400px; width: 100%;"></div>
                <div class="mt-3">
                    <strong>Koordinat:</strong> <span id="koordinatText"></span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="../../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="../../js/adminlte.min.js"></script>

<script>
function editPresensi(data) {
    $('#edit_id').val(data.id);
    $('#edit_pegawai').val(data.nip + ' - ' + data.nama);
    $('#edit_tanggal').val(new Date(data.tanggal).toLocaleDateString('id-ID'));
    $('#edit_status').val(data.status);
    $('#edit_jam_masuk').val(data.jam_masuk ? data.jam_masuk.substring(0, 5) : '');
    $('#edit_jam_keluar').val(data.jam_keluar ? data.jam_keluar.substring(0, 5) : '');
    $('#edit_keterangan').val(data.keterangan || '');
    $('#modalEdit').modal('show');
}

function deletePresensi(id) {
    if (confirm('Apakah Anda yakin ingin menghapus data presensi ini?')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = '<input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="' + id + '">';
        document.body.appendChild(form);
        form.submit();
    }
}

function showFoto(fotoPath, title) {
    $('#fotoTitle').text(title);
    $('#fotoImage').attr('src', '../../' + fotoPath);
    $('#modalFoto').modal('show');
}

function showLocation(lat, lng, title) {
    $('#lokasiTitle').text(title);
    $('#koordinatText').text(lat + ', ' + lng);
    
    // Buat iframe untuk Google Maps
    var mapUrl = 'https://www.google.com/maps?q=' + lat + ',' + lng + '&hl=id&z=16&output=embed';
    $('#mapContainer').html('<iframe src="' + mapUrl + '" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>');
    
    $('#modalLokasi').modal('show');
}
</script>
</body>
</html>