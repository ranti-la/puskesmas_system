<?php
include_once '../includes/header.php';
include_once '../includes/functions.php';

if (!isLoggedIn()) {
    header("Location: ../index.php");
    exit();
}

$patient_id = $_SESSION['patient_id'];

// Ambil antrian aktif
$stmt = $pdo->prepare("SELECT * FROM queues WHERE patient_id = ? AND status != 'selesai' ORDER BY created_at DESC LIMIT 1");
$stmt->execute([$patient_id]);
$active_queue = $stmt->fetch();
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5>Status Antrian</h5>
                </div>
                <div class="card-body text-center">
                    <?php if ($active_queue): ?>
                        <div class="queue-number">
                            <?= $active_queue['polyclinic'] ?>-<?= str_pad($active_queue['queue_number'], 3, '0', STR_PAD_LEFT) ?>
                        </div>
                        <div class="estimated-time">
                            Estimasi: <?= $active_queue['estimated_time'] ?>
                        </div>
                        <div class="status-badge mt-3">
                            Status: 
                            <span class="badge bg-<?= 
                                $active_queue['status'] == 'menunggu' ? 'warning' : 
                                ($active_queue['status'] == 'dipanggil' ? 'success' : 'secondary') 
                            ?>">
                                <?= ucfirst($active_queue['status']) ?>
                            </span>
                        </div>
                    <?php else: ?>
                        <p>Anda tidak memiliki antrian aktif.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>