<?php
// halaman_menu/prediksi.php
require_once '../config.php';
require_once '../model_config.php';
check_login(); 

// ... (Inisialisasi variabel dan error handling tetap sama)
$prediction_result = null;
$input_values = [
    'tahun' => date('Y') + 1,
    'periode' => 'idul fitri',
    'jenis_kue' => 'Nastar',
    'ukuran' => 'sedang',
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tahun = (int)$_POST['tahun'];
    $periode = $_POST['periode'];
    $jenis_kue = $_POST['jenis_kue'];
    $ukuran = $_POST['ukuran'];

    $input_values = compact('tahun', 'periode', 'jenis_kue', 'ukuran');

    $prediksi = $koefisien_model['const'];

    // 1. EFEK TAHUN KONTINU (LOGIKA BARU!)
    // Hitung tahun_numeric = Tahun Prediksi - Tahun Referensi (2021)
    $tahun_numeric_val = $tahun - 2021; 
    
    // Tambahkan kontribusi tahun: coef * (Tahun - 2021)
    $prediksi += $koefisien_model['tahun_numeric'] * $tahun_numeric_val;
    
    // 2. EFEK PERIODE (sama seperti sebelumnya)
    if ($periode == 'idul fitri') {
        $prediksi += $koefisien_model['periode_idul_fitri'];
    }

    // 3. EFEK JENIS KUE (sama seperti sebelumnya)
    $kue_key = 'nama_kue_' . strtolower(str_replace([' ', ' vanilla'], ['', 'vanilla'], $jenis_kue));
    if (isset($koefisien_model[$kue_key])) {
        $prediksi += $koefisien_model[$kue_key];
    }
    
    // 4. EFEK UKURAN (sama seperti sebelumnya)
    if ($ukuran == 'sedang') {
        $prediksi += $koefisien_model['ukuran_simplified_sedang'];
    }
    
    // 5. EFEK HARGA (0)
    $prediksi += $koefisien_model['harga_scaled']; 

    // Finalisasi
    $prediction_result = max(0, round($prediksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Prediksi Penjualan</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="dashboard-container">
        <header><h1>Prediksi Penjualan Unit</h1></header>
        <main class="dashboard-content">
            <nav class="sidebar">
                <h2>Menu Navigasi</h2>
                <ul>
                    <li><a href="../dashboard.php">Beranda Utama</a></li>
                    <li><a href="prediksi.php" class="active">Prediksi Penjualan</a></li>
                    <li><a href="data_penjualan.php">Data Penjualan</a></li>
                    <li><a href="perhitungan.php">Perhitungan</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>

            <section class="main-section">
                <h2>Formulir Prediksi</h2>
                <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" class="prediction-form">
                    
                    <label for="tahun">Tahun Prediksi:</label>
                    <select id="tahun" name="tahun" required>
                        <option value="">Pilih Tahun</option>
                        <?php
                        $start_year = 2026;
                        $end_year = 2030;

                        for ($y = $start_year; $y <= $end_year; $y++): ?>
                            <option value="<?php echo $y; ?>" <?php echo ($input_values['tahun'] == $y) ? 'selected' : ''; ?>>
                                <?php echo $y; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                    
                    <label for="periode">Periode Penjualan:</label>
                    <select id="periode" name="periode" required>
                        <?php foreach ($periode_options as $key => $val): ?>
                            <option value="<?php echo $key; ?>" <?php echo ($input_values['periode'] == $key) ? 'selected' : ''; ?>>
                                <?php echo $val; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="jenis_kue">Jenis Kue:</label>
                    <select id="jenis_kue" name="jenis_kue" required>
                        <?php foreach ($kue_options as $key => $val): ?>
                            <option value="<?php echo $key; ?>" <?php echo ($input_values['jenis_kue'] == $key) ? 'selected' : ''; ?>>
                                <?php echo $val; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="ukuran">Ukuran Kue:</label>
                    <select id="ukuran" name="ukuran" required>
                        <?php foreach ($ukuran_options as $key => $val): ?>
                            <option value="<?php echo $key; ?>" <?php echo ($input_values['ukuran'] == $key) ? 'selected' : ''; ?>>
                                <?php echo $val; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <input type="submit" value="Hitung Prediksi">
                </form>

                <?php if ($prediction_result !== null): ?>
                    <div class="result">
                        <h3>Hasil Prediksi Unit Terjual:</h3>
                        <h2><?php echo number_format($prediction_result, 0, ',', '.'); ?> Unit</h2>
                        <small>Prediksi didasarkan pada model regresi OLS.</small>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>