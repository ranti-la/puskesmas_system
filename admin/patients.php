<?php
include_once '../includes/header.php';
include_once '../includes/functions.php';

if (!isAdminLoggedIn()) {
    header("Location: ../index.php");
    exit();
}

// Handle delete patient
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    // First delete related queues
    $stmt = $pdo->prepare("DELETE FROM queues WHERE patient_id = ?");
    $stmt->execute([$delete_id]);
    
    // Then delete patient
    $stmt = $pdo->prepare("DELETE FROM patients WHERE id = ?");
    if ($stmt->execute([$delete_id])) {
        $_SESSION['success'] = "Pasien berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus pasien.";
    }
    header("Location: patients.php");
    exit();
}

// Handle search
$search = '';
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $stmt = $pdo->prepare("SELECT * FROM patients WHERE name LIKE ? OR phone LIKE ? ORDER BY created_at DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM patients ORDER BY created_at DESC");
    $stmt->execute();
}

$patients = $stmt->fetchAll();
?>

<div class="container mt-4">
    <h2>Manajemen Data Pasien</h2>
    
    <div class="card mt-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5>Daftar Pasien</h5>
            <form class="d-flex" method="GET" action="patients.php">
                <input class="form-control me-2" type="search" name="search" placeholder="Cari nama atau no. HP" value="<?= htmlspecialchars($search) ?>">
                <button class="btn btn-light" type="submit">Cari</button>
            </form>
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
                            <th>Nama</th>
                            <th>No. HP</th>
                            <th>Tanggal Lahir</th>
                            <th>Alamat</th>
                            <th>Tanggal Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($patients) > 0): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($patients as $patient): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($patient['name']) ?></td>
                                    <td><?= htmlspecialchars($patient['phone']) ?></td>
                                    <td><?= date('d-m-Y', strtotime($patient['birth_date'])) ?></td>
                                    <td><?= htmlspecialchars($patient['address']) ?></td>
                                    <td><?= date('d-m-Y H:i', strtotime($patient['created_at'])) ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editPatientModal<?= $patient['id'] ?>">
                                            Edit
                                        </button>
                                        <a href="patients.php?delete_id=<?= $patient['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pasien ini?')">Hapus</a>
                                    </td>
                                </tr>
                                
                                <!-- Edit Patient Modal -->
                                <div class="modal fade" id="editPatientModal<?= $patient['id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Data Pasien</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="../process/admin_process.php" method="POST">
                                                <input type="hidden" name="action" value="update_patient">
                                                <input type="hidden" name="patient_id" value="<?= $patient['id'] ?>">
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="name<?= $patient['id'] ?>" class="form-label">Nama</label>
                                                        <input type="text" class="form-control" id="name<?= $patient['id'] ?>" name="name" value="<?= htmlspecialchars($patient['name']) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="phone<?= $patient['id'] ?>" class="form-label">No. HP</label>
                                                        <input type="text" class="form-control" id="phone<?= $patient['id'] ?>" name="phone" value="<?= htmlspecialchars($patient['phone']) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="birth_date<?= $patient['id'] ?>" class="form-label">Tanggal Lahir</label>
                                                        <input type="date" class="form-control" id="birth_date<?= $patient['id'] ?>" name="birth_date" value="<?= $patient['birth_date'] ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="address<?= $patient['id'] ?>" class="form-label">Alamat</label>
                                                        <textarea class="form-control" id="address<?= $patient['id'] ?>" name="address" rows="3" required><?= htmlspecialchars($patient['address']) ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data pasien.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>