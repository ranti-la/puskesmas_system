<?php
include_once '../includes/header.php';
include_once '../includes/functions.php';

if (!isAdminLoggedIn()) {
    header("Location: ../index.php");
    exit();
}

// Handle actions (call, done, delete)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $queue_id = $_GET['id'];
    
    switch ($action) {
        case 'call':
            $stmt = $pdo->prepare("UPDATE queues SET status = 'dipanggil' WHERE id = ?");
            if ($stmt->execute([$queue_id])) {
                $_SESSION['success'] = "Antrian berhasil dipanggil.";
            } else {
                $_SESSION['error'] = "Gagal memanggil antrian.";
            }
            break;
            
        case 'done':
            $stmt = $pdo->prepare("UPDATE queues SET status = 'selesai' WHERE id = ?");
            if ($stmt->execute([$queue_id])) {
                $_SESSION['success'] = "Antrian berhasil diselesaikan.";
            } else {
                $_SESSION['error'] = "Gagal menyelesaikan antrian.";
            }
            break;
            
        case 'delete':
            $stmt = $pdo->prepare("DELETE FROM queues WHERE id = ?");
            if ($stmt->execute([$queue_id])) {
                $_SESSION['success'] = "Antrian berhasil dihapus.";
            } else {
                $_SESSION['error'] = "Gagal menghapus antrian.";
            }
            break;
    }
    
    header("Location: queue_manage.php");
    exit();
}

// Filter options
$filter_polyclinic = isset($_GET['filter_polyclinic']) ? $_GET['filter_polyclinic'] : '';
$filter_status = isset($_GET['filter_status']) ? $_GET['filter_status'] : '';
$filter_date = isset($_GET['filter_date']) ? $_GET['filter_date'] : date('Y-m-d');

// Build query based on filters
$query = "SELECT q.*, p.name, p.phone FROM queues q 
          JOIN patients p ON q.patient_id = p.id 
          WHERE q.queue_date = ?";
$params = [$filter_date];

if (!empty($filter_polyclinic)) {
    $query .= " AND q.polyclinic = ?";
    $params[] = $filter_polyclinic;
}

if (!empty($filter_status)) {
    $query .= " AND q.status = ?";
    $params[] = $filter_status;
}

$query .= " ORDER BY q.created_at DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$queues = $stmt->fetchAll();

// Get unique polyclinics for filter dropdown
$polyclinics_stmt = $pdo->query("SELECT DISTINCT polyclinic FROM queues ORDER BY polyclinic");
$polyclinics = $polyclinics_stmt->fetchAll();
?>

<div class="container mt-4">
    <h2>Manajemen Antrian</h2>
    
    <!-- Filter Section -->
    <div class="card mt-4">
        <div class="card-header bg-secondary text-white">
            <h5>Filter Antrian</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="queue_manage.php">
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="filter_date" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="filter_date" name="filter_date" value="<?= $filter_date ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="filter_polyclinic" class="form-label">Poliklinik</label>
                            <select class="form-select" id="filter_polyclinic" name="filter_polyclinic">
                                <option value="">Semua Poli</option>
                                <?php foreach ($polyclinics as $poly): ?>
                                    <option value="<?= $poly['polyclinic'] ?>" <?= $filter_polyclinic == $poly['polyclinic'] ? 'selected' : '' ?>>
                                        <?= $poly['polyclinic'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="filter_status" class="form-label">Status</label>
                            <select class="form-select" id="filter_status" name="filter_status">
                                <option value="">Semua Status</option>
                                <option value="menunggu" <?= $filter_status == 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                <option value="dipanggil" <?= $filter_status == 'dipanggil' ? 'selected' : '' ?>>Dipanggil</option>
                                <option value="selesai" <?= $filter_status == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3 d-grid">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Queues List -->
    <div class="card mt-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5>Daftar Antrian</h5>
            <span>Total: <?= count($queues) ?> antrian</span>
        </div>
        <div class="card-body">
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor Antrian</th>
                            <th>Nama Pasien</th>
                            <th>No. HP</th>
                            <th>Poliklinik</th>
                            <th>Tanggal</th>
                            <th>Estimasi Waktu</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($queues) > 0): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($queues as $queue): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>
                                        <strong><?= $queue['polyclinic'] ?>-<?= str_pad($queue['queue_number'], 3, '0', STR_PAD_LEFT) ?></strong>
                                    </td>
                                    <td><?= htmlspecialchars($queue['name']) ?></td>
                                    <td><?= htmlspecialchars($queue['phone']) ?></td>
                                    <td><?= $queue['polyclinic'] ?></td>
                                    <td><?= date('d-m-Y', strtotime($queue['queue_date'])) ?></td>
                                    <td><?= $queue['estimated_time'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= 
                                            $queue['status'] == 'menunggu' ? 'warning' : 
                                            ($queue['status'] == 'dipanggil' ? 'info' : 'success') 
                                        ?>">
                                            <?= ucfirst($queue['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($queue['status'] == 'menunggu'): ?>
                                            <a href="queue_manage.php?action=call&id=<?= $queue['id'] ?>" class="btn btn-sm btn-info">Panggil</a>
                                        <?php elseif ($queue['status'] == 'dipanggil'): ?>
                                            <a href="queue_manage.php?action=done&id=<?= $queue['id'] ?>" class="btn btn-sm btn-success">Selesai</a>
                                        <?php endif; ?>
                                        <a href="queue_manage.php?action=delete&id=<?= $queue['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus antrian ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center">Tidak ada data antrian.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>