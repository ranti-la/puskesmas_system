<?php
// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Redirect jika sudah login
if (isset($_SESSION['patient_id'])) {
    header("Location: dashboard.php");
    exit();
}

if (isset($_SESSION['admin_id'])) {
    header("Location: ../admin/dashboard.php");
    exit();
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<?php include_once '../includes/header.php'; ?>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Pendaftaran Pasien Baru</h5>
                </div>
                <div class="card-body">
                    <form id="registerForm" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="phone" class="form-label">No. HP</label>
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   pattern="[0-9]{10,13}" title="Masukkan 10-13 digit angka" required>
                            <div class="form-text">Contoh: 081234567890</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="birth_date" class="form-label">Tanggal Lahir</label>
                            <input type="date" class="form-control" id="birth_date" name="birth_date" 
                                   max="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">Daftar</button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <p>Sudah terdaftar? <a href="../index.php">Login di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk alert -->
<div class="modal fade" id="alertModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Notifikasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="alertMessage"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
// Handle form pendaftaran dengan AJAX
document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    
    // Tampilkan loading state
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...';
    submitBtn.disabled = true;
    
    // Kirim request AJAX
    fetch('../process/register_process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        // Reset button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        
        // Tampilkan alert
        const alertModal = new bootstrap.Modal(document.getElementById('alertModal'));
        const alertMessage = document.getElementById('alertMessage');
        
        if (data.success) {
            alertMessage.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
            alertModal.show();
            
            // Redirect setelah 2 detik
            setTimeout(() => {
                window.location.href = data.redirect;
            }, 2000);
        } else {
            alertMessage.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
            alertModal.show();
            
            // Jika sudah terdaftar, tawarkan untuk redirect ke halaman login
            if (data.redirect) {
                setTimeout(() => {
                    if (confirm('Akun sudah terdaftar. Apakah Anda ingin login?')) {
                        window.location.href = data.redirect;
                    }
                }, 1500);
            }
        }
    })
    .catch(error => {
        // Reset button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        
        // Tampilkan error
        const alertModal = new bootstrap.Modal(document.getElementById('alertModal'));
        const alertMessage = document.getElementById('alertMessage');
        alertMessage.innerHTML = '<div class="alert alert-danger">Terjadi kesalahan jaringan. Silakan coba lagi.</div>';
        alertModal.show();
        console.error('Error:', error);
    });
});
</script>

<?php include_once '../includes/footer.php'; ?>