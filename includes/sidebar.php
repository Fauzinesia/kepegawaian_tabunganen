<?php
// Tentukan role pengguna untuk menampilkan menu yang sesuai
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : 'pegawai';
$current_page = basename($_SERVER['PHP_SELF'], '.php');

// Deteksi level direktori untuk path yang tepat
$base_path = '';
if (file_exists('../assets/img/AdminLTELogo.png')) {
    $base_path = '../';
} elseif (file_exists('../../assets/img/AdminLTELogo.png')) {
    $base_path = '../../';
} else {
    $base_path = '../';
}
?>
<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <!--begin::Sidebar Brand-->
  <div class="sidebar-brand">
    <!--begin::Brand Link-->
    <a href="<?php echo ($user_role == 'admin') ? $base_path.'admin/dashboard.php' : $base_path.'pegawai/dashboard.php'; ?>" class="brand-link">
      <!--begin::Brand Image-->
      <img src="<?php echo $base_path; ?>assets/img/logo_batola.png" alt="Logo Kecamatan" class="brand-image opacity-75 shadow" />
      <!--end::Brand Image-->
      <!--begin::Brand Text-->
      <span class="brand-text fw-light">Kec. Tabunganen</span>
      <!--end::Brand Text-->
    </a>
    <!--end::Brand Link-->
  </div>
  <!--end::Sidebar Brand-->
  <!--begin::Sidebar Wrapper-->
  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <!--begin::Sidebar Menu-->
      <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
        
        <!-- Dashboard Menu -->
        <li class="nav-item">
          <a href="<?php echo ($user_role == 'admin') ? $base_path.'admin/dashboard.php' : $base_path.'pegawai/dashboard.php'; ?>" class="nav-link <?php echo ($current_page == 'dashboard') ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-speedometer2"></i>
            <p>Dashboard</p>
          </a>
        </li>
        
        <?php if ($user_role == 'admin'): ?>
        <!-- Menu untuk Admin -->
        <li class="nav-header">MANAJEMEN DATA</li>
        
        <!-- Data Pegawai -->
        <li class="nav-item">
          <a href="<?php echo $base_path; ?>admin/data_pegawai/data_pegawai.php" class="nav-link <?php echo (in_array($current_page, ['data_pegawai', 'tambah_pegawai', 'edit_pegawai'])) ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-people-fill"></i>
            <p>Data Pegawai</p>
          </a>
        </li>
        
        <!-- Data Jabatan -->
        <li class="nav-item">
          <a href="<?php echo $base_path; ?>admin/data_jabatan/data_jabatan.php" class="nav-link <?php echo (in_array($current_page, ['data_jabatan', 'tambah_jabatan'])) ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-briefcase-fill"></i>
            <p>Data Jabatan</p>
          </a>
        </li>
        
        <!-- Data Presensi -->
        <li class="nav-item">
          <a href="<?php echo $base_path; ?>admin/data_presensi/data_presensi.php" class="nav-link <?php echo (in_array($current_page, ['data_presensi', 'rekap_presensi'])) ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-calendar-check-fill"></i>
            <p>Data Presensi</p>
          </a>
        </li>
        
        <li class="nav-header">PENGGAJIAN</li>
        
        <!-- Gaji -->
        <li class="nav-item <?php echo (in_array($current_page, ['data_gaji', 'hitung_gaji', 'slip_gaji'])) ? 'menu-open' : ''; ?>">
          <a href="#" class="nav-link <?php echo (in_array($current_page, ['data_gaji', 'hitung_gaji', 'slip_gaji'])) ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-cash-stack"></i>
            <p>
              Penggajian
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?php echo $base_path; ?>admin/penggajian/data_gaji.php" class="nav-link <?php echo ($current_page == 'data_gaji') ? 'active' : ''; ?>">
                <i class="nav-icon bi bi-circle"></i>
                <p>Data Gaji</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo $base_path; ?>admin/penggajian/hitung_gaji.php" class="nav-link <?php echo ($current_page == 'hitung_gaji') ? 'active' : ''; ?>">
                <i class="nav-icon bi bi-circle"></i>
                <p>Hitung Gaji</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo $base_path; ?>admin/penggajian/slip_gaji.php" class="nav-link <?php echo ($current_page == 'slip_gaji') ? 'active' : ''; ?>">
                <i class="nav-icon bi bi-circle"></i>
                <p>Cetak Slip Gaji</p>
              </a>
            </li>
          </ul>
        </li>
        
        <li class="nav-header">LAPORAN</li>
        
        <!-- Laporan -->
        <li class="nav-item <?php echo (in_array($current_page, ['laporan_pegawai', 'laporan_presensi', 'laporan_gaji'])) ? 'menu-open' : ''; ?>">
          <a href="#" class="nav-link <?php echo (in_array($current_page, ['laporan_pegawai', 'laporan_presensi', 'laporan_gaji'])) ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-file-earmark-text-fill"></i>
            <p>
              Laporan
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?php echo $base_path; ?>admin/laporan/laporan_pegawai.php" class="nav-link <?php echo ($current_page == 'laporan_pegawai') ? 'active' : ''; ?>">
                <i class="nav-icon bi bi-circle"></i>
                <p>Laporan Pegawai</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo $base_path; ?>admin/laporan/laporan_presensi.php" class="nav-link <?php echo ($current_page == 'laporan_presensi') ? 'active' : ''; ?>">
                <i class="nav-icon bi bi-circle"></i>
                <p>Laporan Presensi</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo $base_path; ?>admin/laporan/laporan_gaji.php" class="nav-link <?php echo ($current_page == 'laporan_gaji') ? 'active' : ''; ?>">
                <i class="nav-icon bi bi-circle"></i>
                <p>Laporan Gaji</p>
              </a>
            </li>
          </ul>
        </li>
        
        <li class="nav-header">PENGATURAN</li>
        
        <!-- Pengaturan -->
        <li class="nav-item">
          <a href="<?php echo $base_path; ?>admin/pengaturan.php" class="nav-link <?php echo ($current_page == 'pengaturan') ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-gear-fill"></i>
            <p>Pengaturan</p>
          </a>
        </li>
        
        <?php else: ?>
        <!-- Menu untuk Pegawai -->
        <li class="nav-header">MENU PEGAWAI</li>
        
        <!-- Profil -->
        <li class="nav-item">
          <a href="<?php echo $base_path; ?>pegawai/profil/profil.php" class="nav-link <?php echo ($current_page == 'profil') ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-person-fill"></i>
            <p>Profil Saya</p>
          </a>
        </li>
        
        <!-- Presensi -->
        <li class="nav-item <?php echo (in_array($current_page, ['presensi', 'riwayat_presensi'])) ? 'menu-open' : ''; ?>">
          <a href="#" class="nav-link <?php echo (in_array($current_page, ['presensi', 'riwayat_presensi'])) ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-calendar-check-fill"></i>
            <p>
              Presensi
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?php echo $base_path; ?>pegawai/presensi/presensi.php" class="nav-link <?php echo ($current_page == 'presensi') ? 'active' : ''; ?>">
                <i class="nav-icon bi bi-circle"></i>
                <p>Presensi Hari Ini</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?php echo $base_path; ?>pegawai/riwayat_presensi.php" class="nav-link <?php echo ($current_page == 'riwayat_presensi') ? 'active' : ''; ?>">
                <i class="nav-icon bi bi-circle"></i>
                <p>Riwayat Presensi</p>
              </a>
            </li>
          </ul>
        </li>
        
        <!-- Gaji -->
        <li class="nav-item <?php echo (in_array($current_page, ['gaji_saya', 'slip_gaji_saya'])) ? 'menu-open' : ''; ?>">
          <a href="#" class="nav-link <?php echo (in_array($current_page, ['gaji_saya', 'slip_gaji_saya'])) ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-cash-stack"></i>
            <p>
              Gaji Saya
              <i class="nav-arrow bi bi-chevron-right"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?php echo $base_path; ?>pegawai/gaji/gaji.php" class="nav-link <?php echo ($current_page == 'gaji') ? 'active' : ''; ?>">
                <i class="nav-icon bi bi-circle"></i>
                <p>Data Gaji</p>
              </a>
            </li>
          </ul>
        </li>
        
        <!-- Pengaturan -->
        <li class="nav-item">
          <a href="<?php echo $base_path; ?>pegawai/pengaturan.php" class="nav-link <?php echo ($current_page == 'pengaturan') ? 'active' : ''; ?>">
            <i class="nav-icon bi bi-gear-fill"></i>
            <p>Pengaturan</p>
          </a>
        </li>
        
        <?php endif; ?>
        
        <!-- Logout -->
        <li class="nav-header">AKUN</li>
        <li class="nav-item">
          <a href="<?php echo $base_path; ?>logout.php" class="nav-link">
            <i class="nav-icon bi bi-box-arrow-right"></i>
            <p>Keluar</p>
          </a>
        </li>
        
      </ul>
      <!--end::Sidebar Menu-->
    </nav>
  </div>
  <!--end::Sidebar Wrapper-->
</aside>
<!--end::Sidebar-->