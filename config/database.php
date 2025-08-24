<?php
// Konfigurasi database
$host = 'localhost';
$dbname = 'puskesmas_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Simpan koneksi di global variable untuk akses mudah
    $GLOBALS['pdo'] = $pdo;
} catch (PDOException $e) {
    // Tangani error dengan lebih baik
    error_log("Database connection failed: " . $e->getMessage());
    
    // Tampilkan pesan error yang user-friendly
    function showDatabaseError() {
        echo "<div class='alert alert-danger'>Error: Tidak dapat terhubung ke database. Silakan coba lagi nanti atau hubungi administrator.</div>";
    }
}
?>