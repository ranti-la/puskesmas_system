<?php
// Pastikan session sudah dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Path absolut ke functions.php
$functions_path = __DIR__ . '/functions.php';

if (file_exists($functions_path)) {
    require_once $functions_path;
} else {
    // Fallback jika functions.php tidak ditemukan
    function isLoggedIn() { return isset($_SESSION['patient_id']); }
    function isAdminLoggedIn() { return isset($_SESSION['admin_id']); }
    error_log("Functions file not found: " . $functions_path);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Antrian Puskesmas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo getBaseUrl(); ?>assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand" href="<?php echo getBaseUrl(); ?>index.php">Puskesmas Sehat</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo getBaseUrl(); ?>patient/dashboard.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo getBaseUrl(); ?>patient/register.php">Pendaftaran</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo getBaseUrl(); ?>patient/queue.php">Antrian</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo getBaseUrl(); ?>patient/history.php">Riwayat</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo getBaseUrl(); ?>patient/guide.php">Bantuan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo getBaseUrl(); ?>process/logout.php">Logout</a></li>
                <?php elseif (isAdminLoggedIn()): ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo getBaseUrl(); ?>admin/dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo getBaseUrl(); ?>admin/patients.php">Pasien</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo getBaseUrl(); ?>admin/queue_manage.php">Antrian</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo getBaseUrl(); ?>admin/schedule.php">Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo getBaseUrl(); ?>admin/reports.php">Laporan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo getBaseUrl(); ?>admin/users.php">User</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo getBaseUrl(); ?>process/logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo getBaseUrl(); ?>index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#loginModal" data-bs-toggle="modal">Login</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<?php
// Fungsi untuk mendapatkan base URL
function getBaseUrl() {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
    $host = $_SERVER['HTTP_HOST'];
    $path = dirname($_SERVER['SCRIPT_NAME']);
    
    // Jika path adalah root, return hanya slash
    if ($path === '/' || $path === '\\') {
        return $protocol . $host . '/';
    }
    
    return $protocol . $host . $path . '/';
}
?>