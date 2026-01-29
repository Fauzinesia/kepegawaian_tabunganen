<?php
session_start();
require_once 'config/koneksi.php';

// Jika sudah login, redirect ke dashboard sesuai role
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: pegawai/dashboard.php');
    }
    exit();
}

$error = '';

// Proses login
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];
    
    // Query untuk mencari user
    $query = "SELECT * FROM users WHERE username = '$username' AND aktif = 1";
    $result = mysqli_query($koneksi, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            // Set session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['login_time'] = date('Y-m-d H:i:s');
            
            // Redirect berdasarkan role
            if ($user['role'] == 'admin') {
                header('Location: admin/dashboard.php');
            } else {
                header('Location: pegawai/dashboard.php');
            }
            exit();
        } else {
            $error = 'Username atau password salah!';
        }
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!doctype html>
<html lang="id">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Login - Sistem Kepegawaian Kecamatan Tabunganen</title>
    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->
    <!--begin::Primary Meta Tags-->
    <meta name="title" content="Login - Sistem Kepegawaian Kecamatan Tabunganen" />
    <meta name="author" content="Kecamatan Tabunganen" />
    <meta name="description" content="Sistem Informasi Kepegawaian Kecamatan Tabunganen Kabupaten Barito Kuala" />
    <!--end::Primary Meta Tags-->
    <!--begin::Accessibility Features-->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->
    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
      media="print"
      onload="this.media='all'"
    />
    <!--end::Fonts-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="css/adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->
    <style>
      body {
        background: linear-gradient(135deg, #4a90e2 0%, #7bb3f0 50%, #50c878 100%);
        min-height: 100vh;
        font-family: 'Source Sans Pro', sans-serif;
      }
      
      .header-section {
        position: absolute;
        top: 20px;
        left: 20px;
        right: 20px;
        display: flex;
        align-items: flex-start;
        color: white;
      }
      
      .header-logo {
        width: 80px;
        height: 80px;
        margin-right: 20px;
        flex-shrink: 0;
      }
      
      .header-text {
        flex: 1;
      }
      
      .header-text h1 {
        font-size: 24px;
        font-weight: bold;
        margin: 0 0 5px 0;
        line-height: 1.2;
      }
      
      .header-text p {
        font-size: 12px;
        margin: 0;
        opacity: 0.9;
      }
      
      .login-container {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 400px;
        max-width: 90%;
      }
      
      .login-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        overflow: hidden;
      }
      
      .login-header {
        background: #2980b9;
        color: white;
        text-align: center;
        padding: 15px;
        font-size: 18px;
        font-weight: 600;
      }
      
      .login-body {
        padding: 30px;
      }
      
      .form-group {
        margin-bottom: 20px;
        position: relative;
      }
      
      .form-group label {
        display: block;
        margin-bottom: 5px;
        color: #333;
        font-weight: 500;
      }
      
      .form-group input {
        width: 100%;
        padding: 12px 40px 12px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        box-sizing: border-box;
      }
      
      .form-group .input-icon {
        position: absolute;
        right: 12px;
        top: 32px;
        color: #666;
      }
      
      .btn-login {
        width: 100%;
        background: #2980b9;
        color: white;
        border: none;
        padding: 12px;
        border-radius: 4px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        margin-bottom: 20px;
      }
      
      .btn-login:hover {
        background: #21618c;
      }
      
      .login-links {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
      }
      
      .login-links a {
        color: #2980b9;
        text-decoration: none;
        font-size: 14px;
      }
      
      .social-icons {
        display: flex;
        justify-content: center;
        gap: 10px;
      }
      
      .social-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
        font-size: 18px;
      }
      
      .social-icon.facebook { background: #3b5998; }
      .social-icon.twitter { background: #1da1f2; }
      .social-icon.google { background: #dd4b39; }
      .social-icon.whatsapp { background: #25d366; }
      
      .alert {
        border-radius: 4px;
        margin-bottom: 20px;
      }
    </style>
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body>
    <!-- Header Section -->
    <div class="header-section">
      <img src="assets/img/logo_batola.png" alt="Logo Barito Kuala" class="header-logo" />
      <div class="header-text">
        <h1>SISTEM ADMINISTRASI KEPEGAWAIAN DAN PENGGAJIAN PEGAWAI BERBASIS WEB PADA KANTOR KECAMATAN TABUNGANEN</h1>
        <h1>PEMERINTAH KABUPATEN BARITO KUALA</h1>
        <p>Jalan Kerokah No.72 RT.6 Desa Tabunganen Kecil, Kec.Tabunganen Kode Pos 70567</p>
      </div>
    </div>
    
    <!-- Login Container -->
    <div class="login-container">
      <div class="login-card">
        <div class="login-header">
          Form Login
        </div>
        <div class="login-body">
          <?php if ($error): ?>
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          <?php endif; ?>
          
          <form action="login.php" method="post">
            <div class="form-group">
              <label for="username">Username</label>
              <input type="text" id="username" name="username" placeholder="Username" required />
              <span class="input-icon"><i class="bi bi-person-fill"></i></span>
            </div>
            
            <div class="form-group">
              <label for="password">Password</label>
              <input type="password" id="password" name="password" placeholder="Password" required />
              <span class="input-icon"><i class="bi bi-lock-fill"></i></span>
            </div>
            
            <button type="submit" class="btn-login">Masuk</button>
          </form>
          
          <div class="login-links">
            <a href="#" onclick="alert('Silakan hubungi administrator untuk buat akun')">Buat Akun</a>
            <a href="#" onclick="alert('Silakan hubungi administrator untuk reset password')">lupa Password ?!</a>
          </div>
          
          <div class="social-icons">
            <a href="#" class="social-icon facebook"><i class="bi bi-facebook"></i></a>
            <a href="#" class="social-icon twitter"><i class="bi bi-twitter"></i></a>
            <a href="#" class="social-icon google"><i class="bi bi-google"></i></a>
            <a href="#" class="social-icon whatsapp"><i class="bi bi-whatsapp"></i></a>
          </div>
        </div>
      </div>
    </div>
    
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    
    <script>
      // Auto hide alert after 5 seconds
      setTimeout(function() {
        const alert = document.querySelector('.alert');
        if (alert) {
          const bsAlert = new bootstrap.Alert(alert);
          bsAlert.close();
        }
      }, 5000);
      
      // Focus on username field
      document.addEventListener('DOMContentLoaded', function() {
        const usernameField = document.querySelector('input[name="username"]');
        if (usernameField) {
          usernameField.focus();
        }
      });
    </script>
  </body>
  <!--end::Body-->
</html>