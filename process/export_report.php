<?php
include_once '../config/database.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

// Get filter parameters
$period = $_GET['period'] ?? 'today';
$start_date = $_GET['start_date'] ?? date('Y-m-d');
$end_date = $_GET['end_date'] ?? date('Y-m-d');

// Adjust dates based on period
switch ($period) {
    case 'today':
        $start_date = date('Y-m-d');
        $end_date = date('Y-m-d');
        break;
    case 'week':
        $start_date = date('Y-m-d', strtotime('monday this week'));
        $end_date = date('Y-m-d', strtotime('sunday this week'));
        break;
    case 'month':
        $start_date = date('Y-m-01');
        $end_date = date('Y-m-t');
        break;
    case 'custom':
        // Use the provided dates
        break;
}

// Get data for export
$stmt = $pdo->prepare("
    SELECT 
        q.queue_date,
        q.polyclinic,
        q.queue_number,
        q.status,
        q.estimated_time,
        p.name as patient_name,
        p.phone
    FROM queues q
    JOIN patients p ON q.patient_id = p.id
    WHERE q.queue_date BETWEEN ? AND ?
    ORDER BY q.queue_date, q.polyclinic, q.queue_number
");
$stmt->execute([$start_date, $end_date]);
$data = $stmt->fetchAll();

// Set headers for Excel download
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="laporan_antrian_' . date('Y-m-d') . '.xls"');

// Create Excel content
echo "Laporan Antrian Puskesmas\n";
echo "Periode: " . date('d M Y', strtotime($start_date)) . " - " . date('d M Y', strtotime($end_date)) . "\n\n";

echo "Tanggal\tPoliklinik\tNo Antrian\tNama Pasien\tNo HP\tStatus\tEstimasi Waktu\n";

foreach ($data as $row) {
    echo date('d/m/Y', strtotime($row['queue_date'])) . "\t";
    echo $row['polyclinic'] . "\t";
    echo $row['polyclinic'] . "-" . str_pad($row['queue_number'], 3, '0', STR_PAD_LEFT) . "\t";
    echo $row['patient_name'] . "\t";
    echo $row['phone'] . "\t";
    echo $row['status'] . "\t";
    echo $row['estimated_time'] . "\n";
}

exit();
?>