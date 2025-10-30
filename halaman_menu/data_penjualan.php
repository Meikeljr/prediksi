<?php
// halaman_menu/data_penjualan.php
require_once '../config.php';
require_once '../model_config.php'; 
check_login(); 

$message = '';

// --- Tampilkan Status Pesan dari Redirect ---
if (isset($_GET['status']) && $_GET['status'] == 'added') {
    $message = "<div class='success-message'>Data penjualan baru berhasil ditambahkan.</div>";
}

// --- 1. LOGIKA HAPUS (DELETE) ---
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    // ... (Logika DELETE tetap sama) ...
    $id_hapus = (int)$_GET['id'];
    $sql_delete = "DELETE FROM penjualan WHERE id = ?";
    if ($stmt = mysqli_prepare($koneksi, $sql_delete)) {
        mysqli_stmt_bind_param($stmt, "i", $id_hapus);
        if (mysqli_stmt_execute($stmt)) {
            $message = "<div class='success-message'>Data penjualan berhasil dihapus.</div>";
        } else {
            $message = "<div class='error-message'>ERROR: Gagal menghapus data.</div>";
        }
        mysqli_stmt_close($stmt);
    }
}

// --- 2. LOGIKA EDIT (UPDATE) ---
$id_edit = null;
$data_edit = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Logika ini hanya untuk EDIT (UPDATE)
    $tahun = (int)$_POST['tahun'];
    $periode = $_POST['periode'];
    $jenis_kue = $_POST['jenis_kue'];
    $ukuran = $_POST['ukuran'];
    $jumlah_terjual = (int)$_POST['jumlah_terjual'];
    $harga = (int)$_POST['harga'];
    $id_post = isset($_POST['id_post']) ? (int)$_POST['id_post'] : null;

    if ($id_post) {
        $sql = "UPDATE penjualan SET tahun=?, periode=?, jenis_kue=?, ukuran=?, jumlah_terjual=?, harga=? WHERE id=?";
        if ($stmt = mysqli_prepare($koneksi, $sql)) {
            mysqli_stmt_bind_param($stmt, "issisii", $tahun, $periode, $jenis_kue, $ukuran, $jumlah_terjual, $harga, $id_post);
            if (mysqli_stmt_execute($stmt)) {
                $message = "<div class='success-message'>Data penjualan berhasil diperbarui.</div>";
            } else {
                $message = "<div class='error-message'>ERROR: Gagal memperbarui data.</div>";
            }
            mysqli_stmt_close($stmt);
        }
    }
} 
// Logika Memuat Data untuk Form Edit
elseif (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $id_edit = (int)$_GET['id'];
    $sql_load = "SELECT * FROM penjualan WHERE id = ?";
    if ($stmt = mysqli_prepare($koneksi, $sql_load)) {
        mysqli_stmt_bind_param($stmt, "i", $id_edit);
        mysqli_stmt_execute($stmt);
        $result_load = mysqli_stmt_get_result($stmt);
        if ($data_edit = mysqli_fetch_assoc($result_load)) {
            // Data ditemukan, akan diisi di form
        } else {
            $message = "<div class='error-message'>Data tidak ditemukan.</div>";
            $id_edit = null;
        }
        mysqli_stmt_close($stmt);
    }
}

// --- 3. AMBIL SEMUA DATA PENJUALAN UNTUK TABEL ---
$sql_select_all = "SELECT * FROM penjualan ORDER BY id ASC"; 
$result_all = mysqli_query($koneksi, $sql_select_all);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Penjualan</title>
    <link rel="stylesheet" href="../style.css">
    
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
    
    <style>
        .dataTables_wrapper { margin-top: 20px; }
        .data-table th, .data-table td { font-size: 0.9em; }
        .action-links a { margin-right: 10px; text-decoration: none; color: #007bff; }
        .action-links a:hover { text-decoration: underline; }
        .success-message { color: green; padding: 10px; border: 1px solid green; background-color: #e6ffe6; margin-bottom: 15px; border-radius: 4px; }
        .error-message { color: red; padding: 10px; border: 1px solid red; background-color: #ffe6e6; margin-bottom: 15px; border-radius: 4px; }
        
        /* Styling untuk Form Edit */
        .form-crud { margin-bottom: 30px; border: 1px solid #ddd; padding: 20px; border-radius: 8px; background-color: #f9f9f9; }
        .form-crud input[type="number"], .form-crud select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .btn-tambah { background-color: #00838f; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; margin-bottom: 20px; display: inline-block; }
        .btn-tambah:hover { background-color: #006064; }
        .btn-cancel { background-color: #dc3545; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; margin-left: 10px; }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <header><h1>Data Penjualan Historis</h1></header>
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
                <h2>Manajemen Data Penjualan (CRUD)</h2>
                
                <?php echo $message; ?>

                <a href="tambah_data.php" class="btn-tambah">➕ Tambah Data Baru</a>

                <?php if ($id_edit): ?>
                <div class="form-crud">
                    <h3>Edit Data Penjualan (ID: <?php echo $id_edit; ?>)</h3>
                    <form method="post" action="data_penjualan.php">
                        <input type="hidden" name="id_post" value="<?php echo $id_edit; ?>">

                        <label>Tahun:</label>
                        <input type="number" name="tahun" required min="2021" max="2030" value="<?php echo htmlspecialchars($data_edit['tahun']); ?>">

                        <label>Periode:</label>
                        <select name="periode" required>
                            <?php foreach ($periode_options as $key => $val): ?>
                                <option value="<?php echo $key; ?>" <?php echo ($data_edit['periode'] == $key) ? 'selected' : ''; ?>><?php echo $val; ?></option>
                            <?php endforeach; ?>
                        </select>

                        <label>Jenis Kue:</label>
                        <select name="jenis_kue" required>
                            <?php foreach ($kue_options as $key => $val): ?>
                                <option value="<?php echo $key; ?>" <?php echo ($data_edit['jenis_kue'] == $key) ? 'selected' : ''; ?>><?php echo $val; ?></option>
                            <?php endforeach; ?>
                        </select>

                        <label>Ukuran:</label>
                        <select name="ukuran" required>
                            <?php foreach ($ukuran_options as $key => $val): ?>
                                <option value="<?php echo $key; ?>" <?php echo ($data_edit['ukuran'] == $key) ? 'selected' : ''; ?>><?php echo $val; ?></option>
                            <?php endforeach; ?>
                        </select>
                        
                        <label>Jumlah Terjual (Unit):</label>
                        <input type="number" name="jumlah_terjual" required min="0" value="<?php echo htmlspecialchars($data_edit['jumlah_terjual']); ?>">

                        <label>Harga Jual (Rp):</label>
                        <input type="number" name="harga" required min="0" value="<?php echo htmlspecialchars($data_edit['harga']); ?>">
                        
                        <input type="submit" value="Simpan Perubahan">
                        <a href="data_penjualan.php" class="btn-cancel">Batal Edit</a>
                    </form>
                </div>
                <hr style="margin-top: 30px;">
                <?php endif; ?>
                
                <h3>Data Penjualan Historis</h3>
                <?php if (mysqli_num_rows($result_all) > 0): ?>
                <table id="dataTable" class="data-table display"> 
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tahun</th>
                            <th>Periode</th>
                            <th>Jenis Kue</th>
                            <th>Ukuran</th>
                            <th>Unit Terjual</th>
                            <th>Harga (Rp)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result_all)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['tahun']; ?></td>
                            <td><?php echo $row['periode']; ?></td>
                            <td><?php echo $row['jenis_kue']; ?></td>
                            <td><?php echo $row['ukuran']; ?></td>
                            <td><?php echo number_format($row['jumlah_terjual']); ?></td>
                            <td><?php echo number_format($row['harga']); ?></td>
                            <td class="action-links">
                                <a href="data_penjualan.php?action=edit&id=<?php echo $row['id']; ?>">Edit</a> | 
                                <a href="data_penjualan.php?action=delete&id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?');">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <p>Belum ada data penjualan yang tersimpan.</p>
                <?php endif; ?>

            </section>
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
    
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "language": { 
                    "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/id.json"
                },
                "paging": true,
                "searching": true,
                "ordering": true,
                "info": true
            });
        });
    </script>
</body>
</html>
<?php mysqli_close($koneksi); ?>