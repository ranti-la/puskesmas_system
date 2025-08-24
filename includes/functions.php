<?php
// Pastikan session sudah dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Path absolut ke config/database.php
$root_path = dirname(__DIR__); // naik satu level dari includes
$config_path = $root_path . '/config/database.php';

if (file_exists($config_path)) {
    require_once $config_path;
} else {
    // Error handling yang lebih baik
    error_log("Database configuration file not found: " . $config_path);
    // Jangan matikan script sepenuhnya, tapi beri tahu pengguna
    function showConfigError() {
        echo "<div class='alert alert-danger'>Error: Konfigurasi database tidak ditemukan. Silakan hubungi administrator.</div>";
    }
}

function isLoggedIn() {
    return isset($_SESSION['patient_id']);
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function generateQueueNumber($polyclinic, $date) {
    // Cek apakah koneksi database tersedia
    if (!isset($GLOBALS['pdo'])) {
        error_log("Database connection not available for queue number generation");
        return 1; // Default value
    }
    
    try {
        $stmt = $GLOBALS['pdo']->prepare("SELECT COUNT(*) as count FROM queues WHERE polyclinic = ? AND queue_date = ?");
        $stmt->execute([$polyclinic, $date]);
        $result = $stmt->fetch();
        
        return $result['count'] + 1;
    } catch (PDOException $e) {
        error_log("Database error in generateQueueNumber: " . $e->getMessage());
        return 1; // Default value jika query gagal
    }
}

function getEstimatedTime($queueNumber, $polyclinic) {
    // Estimasi 15 menit per pasien
    $estimatedMinutes = ($queueNumber - 1) * 15;
    $time = strtotime("08:00") + ($estimatedMinutes * 60);
    return date('H:i', $time);
}
?>