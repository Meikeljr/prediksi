<?php
// model_config.php

$koefisien_model = [
    'const' => -11.384355,
    
    // Tahun
    'tahun_numeric' => 3.990613,
    
    // Periode
    'periode_idul_fitri' => 9.270764, // Nilai Baru
    
    // Nama Kue (yang signifikan) - Beberapa nilai berubah sedikit
    'nama_kue_bengbeng' => 9.575580,
    'nama_kue_lidahkucing' => 14.640227,
    'nama_kue_nastar' => 11.403863,
    'nama_kue_putrisaljuvanilla' => 8.766103,
    'nama_kue_rambutan' => 8.524178,
    'nama_kue_sagukeju' => 11.250883,
    'nama_kue_sempritsusu' => 8.421872,
    'nama_kue_lainlain' => -0.672801,
    
    // Koefisien Ukuran BARU: Hanya 'sedang'
    'ukuran_simplified_sedang' => 4.601773, // NILAI BARU
    
    // Harga Scaled (Kontribusi 0)
    'harga_scaled' => 0.0
];

// Opsi untuk Frontend - Kategori Kue TIDAK BERUBAH
$kue_options = [
    'Almond Cookies' => 'Almond Cookies (Referensi)', 
    'Beng-beng' => 'Beng-beng', 
    'Lidah Kucing' => 'Lidah Kucing', 
    'Nastar' => 'Nastar',
    'Putri Salju Vanilla' => 'Putri Salju Vanilla', 
    'Rambutan' => 'Rambutan', 
    'Sagu Keju' => 'Sagu Keju', 
    'Semprit Susu' => 'Semprit Susu',
    'Lain-lain' => 'Lain-lain (Kue Non-Signifikan)'
];

$periode_options = [
    'idul adha' => 'Idul Adha', 
    'idul fitri' => 'Idul Fitri'
];

// Opsi Ukuran BARU
$ukuran_options = [
    'lainnya' => 'Lainnya (Kecil & Besar)', 
    'sedang' => 'Sedang'
];
?>