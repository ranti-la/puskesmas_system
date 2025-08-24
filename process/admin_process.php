<?php
session_start();
include_once '../config/database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'update_patient') {
        $patient_id = $_POST['patient_id'];
        $name = $_POST['name'];
        $phone = $_POST['phone'];
        $birth_date = $_POST['birth_date'];
        $address = $_POST['address'];
        
        $stmt = $pdo->prepare("UPDATE patients SET name = ?, phone = ?, birth_date = ?, address = ? WHERE id = ?");
        if ($stmt->execute([$name, $phone, $birth_date, $address, $patient_id])) {
            $_SESSION['success'] = "Data pasien berhasil diperbarui.";
        } else {
            $_SESSION['error'] = "Gagal memperbarui data pasien.";
        }
        header("Location: ../admin/patients.php");
        exit();
    }
    
    // Add other admin actions here as needed
}
?>