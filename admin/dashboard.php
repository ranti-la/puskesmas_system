<?php
include_once '../includes/header.php';
include_once '../includes/functions.php';

if (!isAdminLoggedIn()) {
    header("Location: ../index.php");
    exit();
}

// Hitung jumlah pasien hari ini
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM queues WHERE queue_date = CURDATE()");
$stmt->execute();
$today_patients = $stmt->fetch()['total'];

// Hitung antrian menunggu
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM queues WHERE queue_date = CURDATE() AND status = 'menunggu'");
$stmt->execute();
$waiting = $stmt->fetch()['total'];

// Hitung antrian dipanggil
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM queues WHERE queue_date = CURDATE() AND status = 'dipanggil'");
$stmt->execute();
$called = $stmt->fetch()['total'];

// Hitung antrian selesai
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM queues WHERE queue_date = CURDATE() AND status = 'selesai'");
$stmt->execute();
$done = $stmt->fetch()['total'];
?>

<div class="container mt-4">
    <h2>Dashboard Admin</h2>
    
    <div class="row mt-4">
        <div class="col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Pasien Hari Ini</h5>
                    <h2><?= $today_patients ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h5 class="card-title">Menunggu</h5>
                    <h2><?= $waiting ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Dipanggil</h5>
                    <h2><?= $called ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class