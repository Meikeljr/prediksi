<?php
// halaman_menu/tambah_data.php
require_once '../config.php';
require_once '../model_config.php';
check_login(); 

$message = '';
$form_title = 'Tambah Data Penjualan Baru';

// --- LOGIKA TAMBAH (CREATE) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tahun = (int)$_POST['tahun'];
    $periode = $_POST['periode'];
    $jenis_kue = $_POST['jenis_kue'];
    $ukuran = $_POST['ukuran'];
    $jumlah_terjual = (int)$_POST['jumlah_terjual'];
    $harga = (int)$_POST['harga'];

    // Logika TAMBAH (CREATE)
    $sql = "INSERT INTO penjualan (tahun, periode, jenis_kue, ukuran, jumlah_terjual, harga) VALUES (?, ?, ?, ?, ?, ?)";
    if ($stmt = mysqli_prepare($koneksi, $sql)) {
        // Parameter binding: i=integer, s=string
        mysqli_stmt_bind_param($stmt, "issisi", $tahun, $periode, $jenis_kue, $ukuran, $jumlah_terjual, $harga);
        if (mysqli_stmt_execute($stmt)) {
            // Arahkan kembali ke halaman data setelah sukses
            header("Location: data_penjualan.php?status=added");
            exit();
        } else {
            $message = "<div class='error-message'>ERROR: Gagal menambahkan data.</div>";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Penjualan</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .form-crud input[type="number"], .form-crud select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .form-crud input[type="submit"] { margin-top: 15px; }
        .success-message { color: green; padding: 10px; border: 1px solid green; background-color: #e6ffe6; margin-bottom: 15px; border-radius: 4px; }
        .error-message { color: red; padding: 10px; border: 1px solid red; background-color: #ffe6e6; margin-bottom: 15px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header><h1>Tambah Data Penjualan</h1></header>
        <main class="dashboard-content">
            <nav class="sidebar">
                <h2>Menu Navigasi</h2>
                <ul>
                    <li><a href="../dashboard.php">Beranda Utama</a></li>
                    <li><a href="prediksi.php">Prediksi Penjualan</a></li>
                    <li><a href="data_penjualan.php" class="active">Data Penjualan</a></li>
                    <li><a href="perhitungan.php">Perhitungan</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>

            <section class="main-section">
                <h2>Tambah Data Penjualan Baru</h2>
                <?php echo $message; ?>

                <div class="form-crud">
                    <form method="post" action="tambah_data.php">

                        <label>Tahun:</label>
                        <input type="number" name="tahun" required min="2021" max="2030" value="<?php echo date('Y'); ?>">

                        <label>Periode:</label>
                        <select name="periode" required>
                            <?php foreach ($periode_options as $key => $val): ?>
                                <option value="<?php echo $key; ?>"><?php echo $val; ?></option>
                            <?php endforeach; ?>
                        </select>

                        <label>Jenis Kue:</label>
                        <select name="jenis_kue" required>
                            <?php foreach ($kue_options as $key => $val): ?>
                                <option value="<?php echo $key; ?>"><?php echo $val; ?></option>
                            <?php endforeach; ?>
                        </select>

                        <label>Ukuran:</label>
                        <select name="ukuran" required>
                            <?php foreach ($ukuran_options as $key => $val): ?>
                                <option value="<?php echo $key; ?>"><?php echo $val; ?></option>
                            <?php endforeach; ?>
                        </select>
                        
                        <label>Jumlah Terjual (Unit):</label>
                        <input type="number" name="jumlah_terjual" required min="0">

                        <label>Harga Jual (Rp):</label>
                        <input type="number" name="harga" required min="0">
                        
                        <input type="submit" value="Tambahkan Data">
                        <a href="data_penjualan.php" style="display: block; text-align: center; margin-top: 10px;">Kembali ke Data Penjualan</a>
                    </form>
                </div>
            </section>
        </main>
    </div>
</body>
</html>