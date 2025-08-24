<?php
/**
 * File: includes/auth.php
 * Fungsi otentikasi dan keamanan untuk sistem antrian puskesmas
 */

// Pastikan session sudah started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Cek apakah pasien sudah login
 * @return bool
 */
function isPatientLoggedIn() {
    return isset($_SESSION['patient_id']);
}

/**
 * Cek apakah admin sudah login
 * @return bool
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

/**
 * Redirect ke halaman login jika pasien belum login
 */
function requirePatientLogin() {
    if (!isPatientLoggedIn()) {
        $_SESSION['error'] = "Silakan login terlebih dahulu.";
        header("Location: ../index.php");
        exit();
    }
}

/**
 * Redirect ke halaman login jika admin belum login
 */
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        $_SESSION['error'] = "Silakan login sebagai admin terlebih dahulu.";
        header("Location: ../index.php");
        exit();
    }
}

/**
 * Redirect ke halaman dashboard jika sudah login (mencegah akses halaman login)
 */
function redirectIfLoggedIn() {
    if (isPatientLoggedIn()) {
        header("Location: patient/dashboard.php");
        exit();
    }
    
    if (isAdminLoggedIn()) {
        header("Location: admin/dashboard.php");
        exit();
    }
}

/**
 * Cek level admin (hanya admin yang bisa akses fitur tertentu)
 * @return bool
 */
function isAdmin() {
    return isset($_SESSION['admin_level']) && $_SESSION['admin_level'] === 'admin';
}

/**
 * Redirect jika bukan admin
 */
function requireAdmin() {
    if (!isAdmin()) {
        $_SESSION['error'] = "Anda tidak memiliki izin untuk mengakses halaman ini.";
        header("Location: admin/dashboard.php");
        exit();
    }
}

/**
 * Validasi input untuk mencegah XSS
 * @param string $data
 * @return string
 */
function sanitizeInput($data) {
    return htmlspecialchars(stripslashes(trim($data)), ENT_QUOTES, 'UTF-8');
}

/**
 * Validasi email
 * @param string $email
 * @return bool
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validasi nomor telepon Indonesia
 * @param string $phone
 * @return bool
 */
function isValidPhone($phone) {
    // Format nomor telepon Indonesia: 08xx, +628xx, 628xx
    $pattern = '/^(\+62|62|0)8[1-9][0-9]{6,9}$/';
    return preg_match($pattern, $phone) === 1;
}

/**
 * Generate token CSRF
 * @return string
 */
function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validasi token CSRF
 * @param string $token
 * @return bool
 */
function validateCsrfToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Cek kekuatan password
 * @param string $password
 * @return array
 */
function checkPasswordStrength($password) {
    $errors = [];
    
    if (strlen($password) < 8) {
        $errors[] = "Password minimal 8 karakter";
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password harus mengandung huruf kapital";
    }
    
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Password harus mengandung huruf kecil";
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password harus mengandung angka";
    }
    
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = "Password harus mengandung karakter khusus";
    }
    
    return $errors;
}

/**
 * Hash password (untuk admin)
 * @param string $password
 * @return string
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Verifikasi password (untuk admin)
 * @param string $password
 * @param string $hash
 * @return bool
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Log aktivitas admin
 * @param string $action
 * @param int $admin_id
 * @param string $description
 * @return bool
 */
function logAdminAction($action, $admin_id, $description = '') {
    global $pdo;
    
    $stmt = $pdo->prepare("INSERT INTO admin_logs (admin_id, action, description, ip_address, user_agent) 
                          VALUES (?, ?, ?, ?, ?)");
    
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    
    return $stmt->execute([$admin_id, $action, $description, $ip_address, $user_agent]);
}

/**
 * Cek apakah request adalah AJAX request
 * @return bool
 */
function isAjaxRequest() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Redirect dengan pesan flash
 * @param string $url
 * @param string $type
 * @param string $message
 */
function redirectWithMessage($url, $type, $message) {
    $_SESSION[$type] = $message;
    header("Location: $url");
    exit();
}

/**
 * Dapatkan pesan flash dan hapus dari session
 * @param string $type
 * @return string
 */
function getFlashMessage($type) {
    if (isset($_SESSION[$type])) {
        $message = $_SESSION[$type];
        unset($_SESSION[$type]);
        return $message;
    }
    return '';
}

/**
 * Validasi tanggal
 * @param string $date
 * @param string $format
 * @return bool
 */
function isValidDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Validasi waktu
 * @param string $time
 * @return bool
 */
function isValidTime($time) {
    return preg_match('/^([0-1]?[0-9]|2[0-3]):[0-5][0-9]$/', $time) === 1;
}

/**
 * Format tanggal Indonesia
 * @param string $date
 * @return string
 */
function formatIndonesianDate($date) {
    $months = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    
    $days = [
        'Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'
    ];
    
    $timestamp = strtotime($date);
    $day = $days[date('w', $timestamp)];
    $date_num = date('j', $timestamp);
    $month = $months[date('n', $timestamp) - 1];
    $year = date('Y', $timestamp);
    
    return "$day, $date_num $month $year";
}

/**
 * Prevent brute force attack dengan membatasi percobaan login
 * @param string $username
 * @return bool
 */
function isLoginAttemptAllowed($username) {
    $key = 'login_attempts_' . md5($username);
    $attempts = $_SESSION[$key] ?? 0;
    $last_attempt = $_SESSION[$key . '_time'] ?? 0;
    
    // Reset setelah 15 menit
    if (time() - $last_attempt > 900) {
        $_SESSION[$key] = 0;
        $_SESSION[$key . '_time'] = time();
        return true;
    }
    
    // Maksimal 5 percobaan dalam 15 menit
    return $attempts < 5;
}

/**
 * Tambah counter percobaan login
 * @param string $username
 */
function addLoginAttempt($username) {
    $key = 'login_attempts_' . md5($username);
    $_SESSION[$key] = ($_SESSION[$key] ?? 0) + 1;
    $_SESSION[$key . '_time'] = time();
}

/**
 * Reset counter percobaan login
 * @param string $username
 */
function resetLoginAttempts($username) {
    $key = 'login_attempts_' . md5($username);
    unset($_SESSION[$key]);
    unset($_SESSION[$key . '_time']);
}