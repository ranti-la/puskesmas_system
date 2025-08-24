<?php
include_once '../includes/header.php';
include_once '../includes/functions.php';

if (!isAdminLoggedIn()) {
    header("Location: ../index.php");
    exit();
}

// Handle actions (add, edit, delete)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action == 'add_schedule') {
            $polyclinic = $_POST['polyclinic'];
            $day = $_POST['day'];
            $start_time = $_POST['start_time'];
            $end_time = $_POST['end_time'];
            
            // Check if schedule already exists
            $stmt = $pdo->prepare("SELECT * FROM schedules WHERE polyclinic = ? AND day = ?");
            $stmt->execute([$polyclinic, $day]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                $_SESSION['error'] = "Jadwal untuk $polyclinic pada hari $day sudah ada.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO schedules (polyclinic, day, start_time, end_time) VALUES (?, ?, ?, ?)");
                if ($stmt->execute([$polyclinic, $day, $start_time, $end_time])) {
                    $_SESSION['success'] = "Jadwal berhasil ditambahkan.";
                } else {
                    $_SESSION['error'] = "Gagal menambahkan jadwal.";
                }
            }
        } 
        elseif ($action == 'update_schedule') {
            $schedule_id = $_POST['schedule_id'];
            $polyclinic = $_POST['polyclinic'];
            $day = $_POST['day'];
            $start_time = $_POST['start_time'];
            $end_time = $_POST['end_time'];
            
            $stmt = $pdo->prepare("UPDATE schedules SET polyclinic = ?, day = ?, start_time = ?, end_time = ? WHERE id = ?");
            if ($stmt->execute([$polyclinic, $day, $start_time, $end_time, $schedule_id])) {
                $_SESSION['success'] = "Jadwal berhasil diperbarui.";
            } else {
                $_SESSION['error'] = "Gagal memperbarui jadwal.";
            }
        }
        
        header("Location: schedule.php");
        exit();
    }
}

// Handle delete action
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    $stmt = $pdo->prepare("DELETE FROM schedules WHERE id = ?");
    if ($stmt->execute([$delete_id])) {
        $_SESSION['success'] = "Jadwal berhasil dihapus.";
    } else {
        $_SESSION['error'] = "Gagal menghapus jadwal.";
    }
    
    header("Location: schedule.php");
    exit();
}

// Get all schedules
$stmt = $pdo->query("SELECT * FROM schedules ORDER BY 
    FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'),
    start_time");
$schedules = $stmt->fetchAll();

// Define days of week for dropdown
$days_of_week = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
?>

<div class="container mt-4">
    <h2>Manajemen Jadwal Layanan</h2>
    
    <!-- Add Schedule Form -->
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <h5>Tambah Jadwal Baru</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="schedule.php">
                <input type="hidden" name="action" value="add_schedule">
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="polyclinic" class="form-label">Poliklinik</label>
                            <input type="text" class="form-control" id="polyclinic" name="polyclinic" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="day" class="form-label">Hari</label>
                            <select class="form-select" id="day" name="day" required>
                                <option value="">Pilih Hari</option>
                                <?php foreach ($days_of_week as $day): ?>
                                    <option value="<?= $day ?>"><?= $day ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="start_time" class="form-label">Jam Mulai</label>
                            <input type="time" class="form-control" id="start_time" name="start_time" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="end_time" class="form-label">Jam Selesai</label>
                            <input type="time" class="form-control" id="end_time" name="end_time" required>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="mb-3 d-grid">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-success">Tambah</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Schedules List -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <h5>Daftar Jadwal Layanan</h5>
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
                            <th>Poliklinik</th>
                            <th>Hari</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($schedules) > 0): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($schedules as $schedule): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($schedule['polyclinic']) ?></td>
                                    <td><?= $schedule['day'] ?></td>
                                    <td><?= date('H:i', strtotime($schedule['start_time'])) ?></td>
                                    <td><?= date('H:i', strtotime($schedule['end_time'])) ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editScheduleModal<?= $schedule['id'] ?>">
                                            Edit
                                        </button>
                                        <a href="schedule.php?delete_id=<?= $schedule['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')">Hapus</a>
                                    </td>
                                </tr>
                                
                                <!-- Edit Schedule Modal -->
                                <div class="modal fade" id="editScheduleModal<?= $schedule['id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Jadwal</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="POST" action="schedule.php">
                                                <input type="hidden" name="action" value="update_schedule">
                                                <input type="hidden" name="schedule_id" value="<?= $schedule['id'] ?>">
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="edit_polyclinic<?= $schedule['id'] ?>" class="form-label">Poliklinik</label>
                                                        <input type="text" class="form-control" id="edit_polyclinic<?= $schedule['id'] ?>" name="polyclinic" value="<?= htmlspecialchars($schedule['polyclinic']) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="edit_day<?= $schedule['id'] ?>" class="form-label">Hari</label>
                                                        <select class="form-select" id="edit_day<?= $schedule['id'] ?>" name="day" required>
                                                            <?php foreach ($days_of_week as $day): ?>
                                                                <option value="<?= $day ?>" <?= $schedule['day'] == $day ? 'selected' : '' ?>><?= $day ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="edit_start_time<?= $schedule['id'] ?>" class="form-label">Jam Mulai</label>
                                                        <input type="time" class="form-control" id="edit_start_time<?= $schedule['id'] ?>" name="start_time" value="<?= $schedule['start_time'] ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="edit_end_time<?= $schedule['id'] ?>" class="form-label">Jam Selesai</label>
                                                        <input type="time" class="form-control" id="edit_end_time<?= $schedule['id'] ?>" name="end_time" value="<?= $schedule['end_time'] ?>" required>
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
                                <td colspan="6" class="text-center">Belum ada jadwal yang ditambahkan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>