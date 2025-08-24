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
$name = trim($_POST['name'] ?? '');
$address = trim($_POST['address'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$birth_date = $_POST['birth_date'] ?? '';

// Validate input
if (empty($name) || empty($address) || empty($phone) || empty($birth_date)) {
    $response['message'] = 'Semua field harus diisi.';
    echo json_encode($response);
    exit();
}

// Validate phone number format
if (!preg_match('/^[0-9]{10,13}$/', $phone)) {
    $response['message'] = 'Format nomor HP tidak valid. Harus terdiri dari 10-13 digit angka.';
    echo json_encode($response);
    exit();
}

// Validate date format
if (!DateTime::createFromFormat('Y-m-d', $birth_date)) {
    $response['message'] = 'Format tanggal lahir tidak valid.';
    echo json_encode($response);
    exit();
}

// Check if birth date is not in the future
if (strtotime($birth_date) > time()) {
    $response['message'] = 'Tanggal lahir tidak boleh lebih dari hari ini.';
    echo json_encode($response);
    exit();
}

try {
    // Check if phone number already exists
    $stmt = $pdo->prepare("SELECT * FROM patients WHERE phone = ?");
    $stmt->execute([$phone]);
    $existingPatient = $stmt->fetch();

    if ($existingPatient) {
        $response['message'] = 'Nomor HP sudah terdaftar. Silakan login dengan nomor HP dan tanggal lahir Anda.';
        $response['redirect'] = '../index.php';
    } else {
        // Insert new patient
        $stmt = $pdo->prepare("INSERT INTO patients (name, address, phone, birth_date) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $address, $phone, $birth_date]);
        
        // Get the new patient ID
        $patient_id = $pdo->lastInsertId();
        
        // Set session variables
        $_SESSION['patient_id'] = $patient_id;
        $_SESSION['patient_name'] = $name;
        $_SESSION['patient_phone'] = $phone;
        $_SESSION['last_login'] = time();
        
        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);
        
        // Set success response
        $response['success'] = true;
        $response['message'] = 'Pendaftaran berhasil! Selamat datang ' . htmlspecialchars($name) . '.';
        $response['redirect'] = '../patient/dashboard.php';
        
        // Log registration activity
        error_log("Patient registered: " . $phone . " - " . date('Y-m-d H:i:s'));
    }
} catch (PDOException $e) {
    error_log("Database error: " . $e->getMessage());
    $response['message'] = 'Terjadi kesalahan sistem. Silakan coba lagi nanti.';
}

// Send JSON response
echo json_encode($response);
exit();
?>