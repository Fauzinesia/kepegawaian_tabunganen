<?php
session_start();
require_once '../../config/koneksi.php';

// Cek apakah user sudah login dan memiliki role pegawai
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pegawai') {
    header('Location: ../../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// Proses update profil
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $tanggal_lahir = mysqli_real_escape_string($conn, $_POST['tanggal_lahir']);
    $jenis_kelamin = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    
    // Proses upload foto
    $foto_name = '';
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $max_size = 2 * 1024 * 1024; // 2MB
        
        if (in_array($_FILES['foto']['type'], $allowed_types) && $_FILES['foto']['size'] <= $max_size) {
            $upload_dir = '../../uploads/foto_profil/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
            $foto_name = 'foto_' . $user_id . '_' . time() . '.' . $file_extension;
            $upload_path = $upload_dir . $foto_name;
            
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
                // Hapus foto lama jika ada
                $old_foto_query = "SELECT foto FROM pegawai WHERE pegawai_id = (SELECT pegawai_id FROM users WHERE user_id = $user_id)";
                $old_foto_result = mysqli_query($conn, $old_foto_query);
                $old_foto = mysqli_fetch_assoc($old_foto_result);
                
                if ($old_foto['foto'] && file_exists($upload_dir . $old_foto['foto'])) {
                    unlink($upload_dir . $old_foto['foto']);
                }
            } else {
                $message = 'Gagal mengupload foto!';
                $message_type = 'danger';
            }
        } else {
            $message = 'Format foto tidak valid atau ukuran terlalu besar (max 2MB)!';
            $message_type = 'danger';
        }
    }
    
    // Validasi email
    $email_check = "SELECT pegawai_id FROM pegawai WHERE email = '$email' AND pegawai_id != (SELECT pegawai_id FROM users WHERE user_id = $user_id)";
    $email_result = mysqli_query($conn, $email_check);
    
    if (mysqli_num_rows($email_result) > 0) {
        $message = 'Email sudah digunakan oleh pengguna lain!';
        $message_type = 'danger';
    } else {
        // Update data pegawai
        $update_query = "UPDATE pegawai SET 
                        nama = '$nama',
                        email = '$email',
                        no_hp = '$telepon',
                        alamat = '$alamat',
                        tanggal_lahir = '$tanggal_lahir',
                        jenis_kelamin = '$jenis_kelamin',
                        updated_at = NOW()";
        
        // Tambahkan foto jika ada upload
        if ($foto_name) {
            $update_query .= ", foto = '$foto_name'";
        }
        
        $update_query .= " WHERE pegawai_id = (SELECT pegawai_id FROM users WHERE user_id = $user_id)";
        
        if (mysqli_query($conn, $update_query)) {
            $message = 'Profil berhasil diperbarui!';
            $message_type = 'success';
            $_SESSION['nama'] = $nama; // Update session
        } else {
            $message = 'Gagal memperbarui profil: ' . mysqli_error($conn);
            $message_type = 'danger';
        }
    }
}

// Ambil data user
$user_query = "SELECT u.*, p.*, j.nama_jabatan, j.gaji_pokok, j.tunjangan_tetap 
               FROM users u 
               LEFT JOIN pegawai p ON u.pegawai_id = p.pegawai_id 
               LEFT JOIN jabatan j ON p.jabatan_id = j.jabatan_id 
               WHERE u.user_id = $user_id";
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil Saya | Sistem Kepegawaian</title>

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
    <?php include '../../includes/sidebar.php'; ?>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Profil Saya</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">Profil</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <?php if ($message): ?>
                <div class="alert alert-<?= $message_type ?> alert-dismissible">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <?= $message ?>
                </div>
                <?php endif; ?>
                
                <div class="row">
                    <!-- Informasi Pegawai -->
                    <div class="col-md-4">
                        <div class="card card-primary card-outline">
                            <div class="card-body box-profile">
                                <div class="text-center">
                                    <?php 
                                    $foto_path = '../../uploads/foto_profil/' . ($user['foto'] ?? '');
                                    $default_avatar = '../../img/avatar.svg';
                                    $display_foto = ($user['foto'] && file_exists($foto_path)) ? $foto_path : $default_avatar;
                                    ?>
                                    <img class="profile-user-img img-fluid img-circle"
                                         src="<?= $display_foto ?>"
                                         alt="User profile picture"
                                         style="width: 100px; height: 100px; object-fit: cover;">
                                </div>

                                <h3 class="profile-username text-center"><?= htmlspecialchars($user['nama']) ?></h3>

                                <p class="text-muted text-center"><?= htmlspecialchars($user['nama_jabatan'] ?? 'Belum ada jabatan') ?></p>

                                <ul class="list-group list-group-unbordered mb-3">
                                    <li class="list-group-item">
                                        <b>NIP</b> <span class="float-right"><?= htmlspecialchars($user['nip']) ?></span>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Status</b> 
                                        <span class="float-right">
                                            <?php if (isset($user['aktif']) && $user['aktif'] == 1): ?>
                                                <span class="badge badge-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger">Non-Aktif</span>
                                            <?php endif; ?>
                                        </span>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Bergabung</b> 
                                        <span class="float-right"><?= date('d F Y', strtotime($user['created_at'])) ?></span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        
                        <!-- Informasi Gaji -->
                        <?php if ($user['nama_jabatan']): ?>
                        <div class="card card-info">
                            <div class="card-header">
                                <h3 class="card-title">Informasi Gaji</h3>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="info-box">
                                            <span class="info-box-icon bg-success"><i class="fas fa-money-bill-wave"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Gaji Pokok</span>
                                                <span class="info-box-number">Rp <?= number_format($user['gaji_pokok'], 0, ',', '.') ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="info-box">
                                            <span class="info-box-icon bg-info"><i class="fas fa-plus"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Tunjangan</span>
                                                <span class="info-box-number">Rp <?= number_format($user['tunjangan_tetap'], 0, ',', '.') ?></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="info-box">
                                            <span class="info-box-icon bg-warning"><i class="fas fa-calculator"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Total Gaji</span>
                                                <span class="info-box-number">Rp <?= number_format($user['gaji_pokok'] + $user['tunjangan_tetap'], 0, ',', '.') ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Form Edit Profil -->
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Edit Profil</h3>
                            </div>
                            <form method="POST" enctype="multipart/form-data">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="nama">Nama Lengkap <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" id="nama" name="nama" 
                                                       value="<?= htmlspecialchars($user['nama']) ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="email">Email <span class="text-danger">*</span></label>
                                                <input type="email" class="form-control" id="email" name="email" 
                                                       value="<?= htmlspecialchars($user['email']) ?>" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="telepon">Nomor Telepon</label>
                                                <input type="text" class="form-control" id="telepon" name="telepon" 
                                                       value="<?= htmlspecialchars($user['telepon'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="tanggal_lahir">Tanggal Lahir</label>
                                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" 
                                                       value="<?= $user['tanggal_lahir'] ?>">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="jenis_kelamin">Jenis Kelamin</label>
                                                <select class="form-control" id="jenis_kelamin" name="jenis_kelamin">
                                                    <option value="">Pilih Jenis Kelamin</option>
                                                    <option value="L" <?= $user['jenis_kelamin'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                                    <option value="P" <?= $user['jenis_kelamin'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>NIP (Tidak dapat diubah)</label>
                                                <input type="text" class="form-control" value="<?= htmlspecialchars($user['nip']) ?>" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="alamat">Alamat</label>
                                        <textarea class="form-control" id="alamat" name="alamat" rows="3"><?= htmlspecialchars($user['alamat'] ?? '') ?></textarea>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="foto">Foto Profil</label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="foto" name="foto" accept="image/*">
                                                <label class="custom-file-label" for="foto">Pilih foto...</label>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">Format: JPG, JPEG, PNG, GIF. Maksimal 2MB.</small>
                                        <?php if ($user['foto']): ?>
                                            <small class="form-text text-info">Foto saat ini: <?= htmlspecialchars($user['foto']) ?></small>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Jabatan (Tidak dapat diubah)</label>
                                        <input type="text" class="form-control" value="<?= htmlspecialchars($user['nama_jabatan'] ?? 'Belum ada jabatan') ?>" readonly>
                                    </div>
                                </div>
                                
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Simpan Perubahan
                                    </button>
                                    <a href="../dashboard.php" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </form>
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
// Format nomor telepon
$('#telepon').on('input', function() {
    let value = $(this).val().replace(/\D/g, '');
    $(this).val(value);
});

// Handle file input untuk foto
$('#foto').on('change', function() {
    const fileName = $(this).val().split('\\').pop();
    $(this).next('.custom-file-label').html(fileName || 'Pilih foto...');
    
    // Preview foto
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('.profile-user-img').attr('src', e.target.result);
        };
        reader.readAsDataURL(this.files[0]);
    }
});

// Validasi form
$('form').on('submit', function(e) {
    let nama = $('#nama').val().trim();
    let email = $('#email').val().trim();
    
    if (nama === '') {
        alert('Nama lengkap harus diisi!');
        e.preventDefault();
        return false;
    }
    
    if (email === '') {
        alert('Email harus diisi!');
        e.preventDefault();
        return false;
    }
    
    // Validasi format email
    let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Format email tidak valid!');
        e.preventDefault();
        return false;
    }
    
    // Validasi file foto jika ada
    const fotoFile = $('#foto')[0].files[0];
    if (fotoFile) {
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        const maxSize = 2 * 1024 * 1024; // 2MB
        
        if (!allowedTypes.includes(fotoFile.type)) {
            alert('Format foto tidak valid! Gunakan JPG, JPEG, PNG, atau GIF.');
            e.preventDefault();
            return false;
        }
        
        if (fotoFile.size > maxSize) {
            alert('Ukuran foto terlalu besar! Maksimal 2MB.');
            e.preventDefault();
            return false;
        }
    }
});
</script>
</body>
</html>