<?php
include_once '../includes/header.php';
include_once '../includes/functions.php';

if (!isLoggedIn()) {
    header("Location: ../index.php");
    exit();
}

$patient_id = $_SESSION['patient_id'];

// Ambil riwayat kunjungan
$stmt = $pdo->prepare("SELECT * FROM queues WHERE patient_id = ? ORDER BY created_at DESC");
$stmt->execute([$patient_id]);
$history = $stmt->fetchAll();
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Riwayat Kunjungan</h5>
                </div>
                <div class="card-body">
                    <?php if ($history): ?>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Poliklinik</th>
                                        <th>No. Antrian</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($history as $visit): ?>
                                        <tr>
                                            <td><?= date('d-m-Y', strtotime($visit['queue_date'])) ?></td>
                                            <td><?= $visit['polyclinic'] ?></td>
                                            <td><?= $visit['polyclinic'] ?>-<?= str_pad($visit['queue_number'], 3, '0', STR_PAD_LEFT) ?></td>
                                            <td>
                                                <span class="badge bg-<?= 
                                                    $visit['status'] == 'menunggu' ? 'warning' : 
                                                    ($visit['status'] == 'dipanggil' ? 'success' : 'secondary') 
                                                ?>">
                                                    <?= ucfirst($visit['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p>Belum ada riwayat kunjungan.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>