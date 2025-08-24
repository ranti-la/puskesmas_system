<?php
session_start();
include_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $patient_id = $_POST['patient_id'];
    $polyclinic = $_POST['polyclinic'];
    $queue_date = $_POST['queue_date'];
    
    // Generate nomor antrian
    $queue_number = generateQueueNumber($polyclinic, $queue_date);
    $estimated_time = getEstimatedTime($queue_number, $polyclinic);
    
    $stmt = $pdo->prepare("INSERT INTO queues (patient_id, polyclinic, queue_date, queue_number, estimated_time) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$patient_id, $polyclinic, $queue_date, $queue_number, $estimated_time])) {
        $_SESSION['success'] = "Pendaftaran berhasil. Nomor antrian Anda: $polyclinic-$queue_number";
        header("Location: ../patient/queue.php");
        exit();
    } else {
        $_SESSION['error'] = "Pendaftaran gagal. Silakan coba lagi.";
        header("Location: ../patient/register.php");
        exit();
    }
}

function generateQueueNumber($polyclinic, $date) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM queues WHERE polyclinic = ? AND queue_date = ?");
    $stmt->execute([$polyclinic, $date]);
    $result = $stmt->fetch();
    
    return $result['count'] + 1;
}

function getEstimatedTime($queueNumber, $polyclinic) {
    // Estimasi 15 menit per pasien
    $estimatedMinutes = ($queueNumber - 1) * 15;
    $time = strtotime("08:00") + ($estimatedMinutes * 60);
    return date('H:i', $time);
}
?>