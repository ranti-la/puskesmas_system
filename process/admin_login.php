<?php
// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database configuration
require_once __DIR__ . '/../config/database.php';

// Set content type to JSON
header('Content-Type: application/json');

// Initialize response array
$response = [
    'success' => false,
    'message' => '',
    'redirect' => ''
];

// Check if request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Metode request tidak diizinkan.';
    echo json_encode($response);
    exit();
}

// Validate CSRF token
if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
    $response['message'] = 'Token keamanan tidak valid. Silakan refresh halaman dan coba lagi.';
    echo json_encode($response);
    exit();
}

// Get and sanitize input data
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validate input
if (empty($username) || empty($password)) {
    $response['message'] = 'Username dan password harus diisi.';
    echo json_encode($response);
    exit();
}

try {
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin) {
        // Verify password (in production, use password_hash() and password_verify())
        if ($password === $admin['password']) {
            // Set session variables
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_level'] = $admin['level'];
            $_SESSION['admin_name'] = $admin['fullname'];
            $_SESSION['last_login'] = time();
            
            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);
            
            // Set success response
            $response['success'] = true;
            $response['message'] = 'Login berhasil. Selamat datang ' . htmlspecialchars($admin['fullname']) . '.';
            $response['redirect'] = '../admin/dashboard.php';
            
            // Log login activity
            error_log("Admin login successful: " . $username . " - " . date('Y-m-d H:i:s'));
        } else {
            $response['message'] = 'Username atau password salah.';
        }
    } else {
        $response['message'] = 'Username atau password salah.';
    }
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    $response['message'] = 'Terjadi kesalahan sistem. Silakan coba lagi nanti.';
}

// Send JSON response
echo json_encode($response);
exit();
?>