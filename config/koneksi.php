<?php
/**
 * File Konfigurasi Koneksi Database
 * Aplikasi Administrasi Kepegawaian dan Penggajian
 * Kantor Kecamatan Tabunganen Kabupaten Barito Kuala
 */

// Konfigurasi Database
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'kec_tabunganen';
$port = 3306;

// Set timezone ke WITA (Waktu Indonesia Tengah)
date_default_timezone_set('Asia/Makassar');

// Membuat koneksi menggunakan MySQLi
try {
    $koneksi = new mysqli($host, $username, $password, $database, $port);
    
    // Set charset ke utf8mb4 untuk mendukung karakter Unicode
    $koneksi->set_charset("utf8mb4");
    
    // Set timezone MySQL ke WITA
    $koneksi->query("SET time_zone = '+08:00'");
    
    // Cek koneksi
    if ($koneksi->connect_error) {
        throw new Exception("Koneksi gagal: " . $koneksi->connect_error);
    }
    
    // Alias untuk kompatibilitas dengan file lama
    $conn = $koneksi;
    
} catch (Exception $e) {
    die("Error koneksi database: " . $e->getMessage());
}

// Membuat koneksi menggunakan PDO
try {
    $dsn = "mysql:host=$host;dbname=$database;port=$port;charset=utf8mb4";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
    
    // Set timezone MySQL ke WITA
    $pdo->exec("SET time_zone = '+08:00'");
    
} catch (PDOException $e) {
    die("Error koneksi PDO: " . $e->getMessage());
}

// Fungsi untuk menutup koneksi
function tutup_koneksi() {
    global $koneksi;
    if ($koneksi) {
        $koneksi->close();
    }
}

// Fungsi untuk escape string (mencegah SQL injection)
function escape_string($string) {
    global $koneksi;
    return $koneksi->real_escape_string($string);
}

// Fungsi untuk menjalankan query SELECT
function query($sql) {
    global $koneksi;
    $result = $koneksi->query($sql);
    
    if (!$result) {
        throw new Exception("Query error: " . $koneksi->error);
    }
    
    return $result;
}

// Fungsi untuk menjalankan query INSERT, UPDATE, DELETE
function execute($sql) {
    global $koneksi;
    $result = $koneksi->query($sql);
    
    if (!$result) {
        throw new Exception("Execute error: " . $koneksi->error);
    }
    
    return $result;
}

// Fungsi untuk mendapatkan ID terakhir yang di-insert
function get_last_insert_id() {
    global $koneksi;
    return $koneksi->insert_id;
}

// Fungsi untuk mendapatkan jumlah baris yang terpengaruh
function get_affected_rows() {
    global $koneksi;
    return $koneksi->affected_rows;
}

?>