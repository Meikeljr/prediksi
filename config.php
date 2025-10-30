<?php
// config.php
// Mulai Sesi PHP
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Konfigurasi Database
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); 
define('DB_PASSWORD', '');     
define('DB_NAME', 'db_prediksi'); 

// Buat koneksi
$koneksi = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Cek koneksi
if($koneksi === false){
    die("ERROR: Gagal terhubung ke database. " . mysqli_connect_error());
}

/**
 * Fungsi untuk mengamankan akses halaman
 * Jika pengguna belum login, arahkan ke halaman login
 */
function check_login() {
    if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
        header("location: index.php");
        exit;
    }
}
?>