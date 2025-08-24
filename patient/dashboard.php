<?php
include_once '../includes/header.php';
include_once '../includes/functions.php';

if (!isLoggedIn()) {
    header("Location: ../index.php");
    exit();
}

$patient_id = $_SESSION['patient_id'];
$stmt = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmt->execute([$patient_id]);
$patient = $stmt->fetch();

// Ambil antrian aktif
$stmt = $pdo->prepare("SELECT * FROM queues WHERE patient_id = ? AND status != 'selesai' ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$patient_id]);
$active_queue = $stmt->fetch();
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Profil Pasien</h5>
                </div>
                <div class="card-body">
                    <p><strong>Nama:</strong> <?= $patient['name'] ?></p>
                    <p><strong>No. HP:</strong> <?= $patient['phone'] ?></p>
                    <p><strong>Tanggal Lahir:</strong> <?= date('d-m-Y', strtotime($patient['birth_date'])) ?></p>
                    <p><strong>Alamat:</strong> <?= $patient['address'] ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5>Antrian Aktif</h5>
                </div>
                <div class="card-body">
                    <?php if ($active_queue): ?>
                        <div class="alert alert-info">
                            <h4>Nomor Antrian: <?= $active_queue['polyclinic'] ?>-<?= str_pad($active_queue['queue_number'], 3, '0', STR_PAD_LEFT) ?></h4>
                            <p><strong>Status:</strong> 
                                <span class="badge bg-<?= 
                                    $active_queue['status'] == 'menunggu' ? 'warning' : 
                                    ($active_queue['status'] == 'dipanggil' ? 'success' : 'secondary') 
                                ?>">
                                    <?= ucfirst($active_queue['status']) ?>
                                </span>
                            </p>
                            <p><strong>Estimasi Waktu:</strong> <?= $active_queue['estimated_time'] ?></p>
                            <p><strong>Tanggal:</strong> <?= date('d-m-Y', strtotime($active_queue['queue_date'])) ?></p>
                        </div>
                    <?php else: ?>
                        <p>Anda tidak memiliki antrian aktif. <a href="register.php">Daftar antrian baru</a></p>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card mt-4">
                <div class="card-header bg-success text-white">
                    <h5>Layanan Tersedia</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5>Poli Umum</h5>
                                    <p>Senin - Jumat<br>08.00 - 12.00</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5>Poli Gigi</h5>
                                    <p>Senin, Rabu, Jumat<br>09.00 - 13.00</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <h5>Poli KIA</h5>
                                    <p>Selasa & Kamis<br>08.00 - 12.00</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>