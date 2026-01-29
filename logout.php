<?php
session_start();

// Hapus semua session
session_unset();
session_destroy();
?>
<!doctype html>
<html lang="id">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Logout - Sistem Kepegawaian Kecamatan Tabunganen</title>
    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->
    <!--begin::Primary Meta Tags-->
    <meta name="title" content="Logout - Sistem Kepegawaian Kecamatan Tabunganen" />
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
      
      .logout-container {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 400px;
        max-width: 90%;
      }
      
      .logout-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        overflow: hidden;
        animation: fadeInUp 0.6s ease-out;
      }
      
      .logout-header {
        background: #2980b9;
        color: white;
        text-align: center;
        padding: 15px;
        font-size: 18px;
        font-weight: 600;
      }
      
      .logout-body {
        padding: 30px;
        text-align: center;
      }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .logout-icon {
            font-size: 4rem;
            color: #28a745;
            margin-bottom: 20px;
            animation: checkmark 0.8s ease-in-out 0.3s both;
        }
        
        @keyframes checkmark {
            0% {
                transform: scale(0);
                opacity: 0;
            }
            50% {
                transform: scale(1.2);
            }
            100% {
                transform: scale(1);
                opacity: 1;
            }
        }
        
      .logout-title {
        color: #2c3e50;
        font-size: 1.8rem;
        font-weight: 600;
        margin-bottom: 15px;
      }
      
      .logout-message {
        color: #6c757d;
        font-size: 1rem;
        margin-bottom: 25px;
        line-height: 1.5;
      }
        
      .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid #f3f3f3;
        border-top: 3px solid #2980b9;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-right: 10px;
      }
      
      @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
      }
      
      .redirect-info {
        color: #2980b9;
        font-size: 0.9rem;
        margin-top: 20px;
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
    
    <!-- Logout Container -->
    <div class="logout-container">
      <div class="logout-card">
        <div class="logout-header">
          Logout Berhasil
        </div>
        <div class="logout-body">
          <div class="logout-icon">
            <i class="fas fa-check-circle"></i>
          </div>
          
          <h2 class="logout-title">Logout Berhasil!</h2>
          
          <p class="logout-message">
            Terima kasih telah menggunakan Sistem Kepegawaian Kecamatan Tabunganen. 
            Anda telah berhasil keluar dari sistem.
          </p>
          
          <div class="redirect-info">
            <div class="loading-spinner"></div>
            Mengalihkan ke halaman login dalam <span id="countdown">3</span> detik...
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
      // Countdown dan redirect
      let countdown = 3;
      const countdownElement = document.getElementById('countdown');
      
      const timer = setInterval(() => {
        countdown--;
        countdownElement.textContent = countdown;
        
        if (countdown <= 0) {
          clearInterval(timer);
          window.location.href = 'login.php';
        }
      }, 1000);
      
      // Fallback redirect jika JavaScript disabled
      setTimeout(() => {
        window.location.href = 'login.php';
      }, 3500);
    </script>
  </body>
  <!--end::Body-->
</html>