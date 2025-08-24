<?php
include_once '../includes/header.php';
include_once '../includes/functions.php';

if (!isAdminLoggedIn()) {
    header("Location: ../index.php");
    exit();
}

// Check if user is admin (only admin can manage users)
if ($_SESSION['admin_level'] != 'admin') {
    $_SESSION['error'] = "Anda tidak memiliki akses untuk mengelola user.";
    header("Location: dashboard.php");
    exit();
}

// Handle actions (add, edit, delete, reset password)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action == 'add_user') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $fullname = $_POST['fullname'];
            $level = $_POST['level'];
            
            // Check if username already exists
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                $_SESSION['error'] = "Username sudah digunakan.";
            } else {
                // In production, use password_hash(): password_hash($password, PASSWORD_DEFAULT)
                $stmt = $pdo->prepare("INSERT INTO admins (username, password, fullname, level) VALUES (?, ?, ?, ?)");
                if ($stmt->execute([$username, $password, $fullname, $level])) {
                    $_SESSION['success'] = "User berhasil ditambahkan.";
                } else {
                    $_SESSION['error'] = "Gagal menambahkan user.";
                }
            }
        } 
        elseif ($action == 'update_user') {
            $user_id = $_POST['user_id'];
            $username = $_POST['username'];
            $fullname = $_POST['fullname'];
            $level = $_POST['level'];
            
            $stmt = $pdo->prepare("UPDATE admins SET username = ?, fullname = ?, level = ? WHERE id = ?");
            if ($stmt->execute([$username, $fullname, $level, $user_id])) {
                $_SESSION['success'] = "User berhasil diperbarui.";
            } else {
                $_SESSION['error'] = "Gagal memperbarui user.";
            }
        }
        elseif ($action == 'reset_password') {
            $user_id = $_POST['user_id'];
            $new_password = $_POST['new_password'];
            
            // In production, use password_hash(): password_hash($new_password, PASSWORD_DEFAULT)
            $stmt = $pdo->prepare("UPDATE admins SET password = ? WHERE id = ?");
            if ($stmt->execute([$new_password, $user_id])) {
                $_SESSION['success'] = "Password berhasil direset.";
            } else {
                $_SESSION['error'] = "Gagal mereset password.";
            }
        }
        
        header("Location: users.php");
        exit();
    }
}

// Handle delete action
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    
    // Prevent self-deletion
    if ($delete_id == $_SESSION['admin_id']) {
        $_SESSION['error'] = "Tidak dapat menghapus akun sendiri.";
    } else {
        $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
        if ($stmt->execute([$delete_id])) {
            $_SESSION['success'] = "User berhasil dihapus.";
        } else {
            $_SESSION['error'] = "Gagal menghapus user.";
        }
    }
    
    header("Location: users.php");
    exit();
}

// Get all users
$stmt = $pdo->query("SELECT * FROM admins ORDER BY level, username");
$users = $stmt->fetchAll();

// Define user levels for dropdown
$user_levels = ['admin' => 'Administrator', 'petugas' => 'Petugas'];
?>

<div class="container mt-4">
    <h2>Manajemen User Admin/Petugas</h2>
    
    <!-- Add User Form -->
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <h5>Tambah User Baru</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="users.php">
                <input type="hidden" name="action" value="add_user">
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="fullname" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="fullname" name="fullname" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="level" class="form-label">Level</label>
                            <select class="form-select" id="level" name="level" required>
                                <option value="">Pilih Level</option>
                                <?php foreach ($user_levels as $value => $label): ?>
                                    <option value="<?= $value ?>"><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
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
    
    <!-- Users List -->
    <div class="card mt-4">
        <div class="card-header bg-info text-white">
            <h5>Daftar User</h5>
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
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Level</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($users) > 0): ?>
                            <?php $no = 1; ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($user['username']) ?></td>
                                    <td><?= htmlspecialchars($user['fullname']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $user['level'] == 'admin' ? 'danger' : 'warning' ?>">
                                            <?= $user_levels[$user['level']] ?>
                                        </span>
                                    </td>
                                    <td><?= date('d-m-Y H:i', strtotime($user['created_at'])) ?></td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editUserModal<?= $user['id'] ?>">
                                            Edit
                                        </button>
                                        <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#resetPasswordModal<?= $user['id'] ?>">
                                            Reset Password
                                        </button>
                                        <?php if ($user['id'] != $_SESSION['admin_id']): ?>
                                            <a href="users.php?delete_id=<?= $user['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus user ini?')">Hapus</a>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-secondary" disabled>Hapus</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                
                                <!-- Edit User Modal -->
                                <div class="modal fade" id="editUserModal<?= $user['id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit User</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="POST" action="users.php">
                                                <input type="hidden" name="action" value="update_user">
                                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="edit_username<?= $user['id'] ?>" class="form-label">Username</label>
                                                        <input type="text" class="form-control" id="edit_username<?= $user['id'] ?>" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="edit_fullname<?= $user['id'] ?>" class="form-label">Nama Lengkap</label>
                                                        <input type="text" class="form-control" id="edit_fullname<?= $user['id'] ?>" name="fullname" value="<?= htmlspecialchars($user['fullname']) ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="edit_level<?= $user['id'] ?>" class="form-label">Level</label>
                                                        <select class="form-select" id="edit_level<?= $user['id'] ?>" name="level" required>
                                                            <?php foreach ($user_levels as $value => $label): ?>
                                                                <option value="<?= $value ?>" <?= $user['level'] == $value ? 'selected' : '' ?>><?= $label ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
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
                                
                                <!-- Reset Password Modal -->
                                <div class="modal fade" id="resetPasswordModal<?= $user['id'] ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Reset Password</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form method="POST" action="users.php">
                                                <input type="hidden" name="action" value="reset_password">
                                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="new_password<?= $user['id'] ?>" class="form-label">Password Baru</label>
                                                        <input type="password" class="form-control" id="new_password<?= $user['id'] ?>" name="new_password" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="confirm_password<?= $user['id'] ?>" class="form-label">Konfirmasi Password</label>
                                                        <input type="password" class="form-control" id="confirm_password<?= $user['id'] ?>" name="confirm_password" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Reset Password</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada user yang ditambahkan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
// JavaScript untuk validasi konfirmasi password
document.addEventListener('DOMContentLoaded', function() {
    // Untuk setiap modal reset password
    <?php foreach ($users as $user): ?>
    const form<?= $user['id'] ?> = document.querySelector('#resetPasswordModal<?= $user['id'] ?> form');
    if (form<?= $user['id'] ?>) {
        form<?= $user['id'] ?>.addEventListener('submit', function(e) {
            const newPassword = document.getElementById('new_password<?= $user['id'] ?>').value;
            const confirmPassword = document.getElementById('confirm_password<?= $user['id'] ?>').value;
            
            if (newPassword !== confirmPassword) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak cocok.');
            }
        });
    }
    <?php endforeach; ?>
});
</script>

<?php include_once '../includes/footer.php'; ?>