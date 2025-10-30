<?php
// dashboard.php
require_once 'config.php';
// Amankan halaman: hanya bisa diakses setelah login
check_login(); 
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda Utama</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-container">
        <header>
            <h1>Selamat Datang di Sistem Prediksi Penjualan!</h1>
        </header>

        <main class="dashboard-content">
            <nav class="sidebar">
                <h2>Menu Navigasi</h2>
                <ul>
                    <li><a href="dashboard.php" class="active">Beranda Utama</a></li>
                    <li><a href="halaman_menu/prediksi.php">Prediksi Penjualan</a></li>
                    <li><a href="halaman_menu/data_penjualan.php">Data Penjualan</a></li>
                    <li><a href="halaman_menu/perhitungan.php">Perhitungan</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </nav>

            <section class="main-section">
                <h2>Ringkasan</h2>
                <p>Halo **<?php echo htmlspecialchars($_SESSION["username"]); ?>**. Sistem ini memungkinkan Anda untuk memprediksi jumlah unit terjual berdasarkan model regresi linier berganda yang dilatih dari data historis Anda. </p>
                <p>Silakan gunakan menu di samping kiri untuk mengakses fitur utama.</p>
                
            </section>
        </main>
    </div>
</body>
</html>