<?php
// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Set base path
define('BASE_PATH', dirname(__FILE__));

// Redirect jika sudah login
if (isset($_SESSION['patient_id'])) {
    header("Location: patient/dashboard.php");
    exit();
}

if (isset($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit();
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Antrian Puskesmas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 30px;
        }
        .feature-card {
            transition: transform 0.3s;
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
        .login-card {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border: none;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">Sistem Antrian Puskesmas Sehat</h1>
            <p class="lead">Layanan kesehatan terpadu untuk masyarakat</p>
        </div>
    </section>

    <div class="container">
        <div class="row">
            <!-- Informasi Umum -->
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h3><i class="bi bi-info-circle"></i> Informasi Umum</h3>
                    </div>
                    <div class="card-body">
                        <p>Puskesmas Sehat menyediakan layanan kesehatan terpadu untuk masyarakat. Kami buka setiap hari Senin hingga Jumat pukul 08.00 - 15.00 WIB.</p>
                        
                        <h5><i class="bi bi-calendar-event"></i> Jadwal Layanan</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card feature-card mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title">Poli Umum</h6>
                                        <p class="card-text">Senin - Jumat<br>08.00 - 12.00</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card feature-card mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title">Poli Gigi</h6>
                                        <p class="card-text">Senin, Rabu, Jumat<br>09.00 - 13.00</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card feature-card mb-3">
                                    <div class="card-body">
                                        <h6 class="card-title">Poli KIA</h6>
                                        <p class="card-text">Selasa & Kamis<br>08.00 - 12.00</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <h5><i class="bi bi-megaphone"></i> Pengumuman</h5>
                        <div class="alert alert-info">
                            <strong>Libur Nasional!</strong> Puskesmas akan tutup pada tanggal 17 Agustus 2023 dalam rangka Hari Kemerdekaan RI.
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Form Login -->
            <div class="col-md-4">
                <!-- Login Pasien -->
                <div class="card login-card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5><i class="bi bi-person"></i> Login Pasien</h5>
                    </div>
                    <div class="card-body">
                        <form id="patientLoginForm" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            
                            <div class="mb-3">
                                <label for="phone" class="form-label">No. HP</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-phone"></i></span>
                                    <input type="text" class="form-control" id="phone" name="phone" required 
                                           pattern="[0-9]{10,13}" title="Masukkan 10-13 digit angka"
                                           placeholder="Contoh: 081234567890">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="birth_date" class="form-label">Tanggal Lahir</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                                    <input type="date" class="form-control" id="birth_date" name="birth_date" required
                                           max="<?php echo date('Y-m-d'); ?>">
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </button>
                        </form>
                        
                        <hr>
                        <p class="text-center">Belum terdaftar? <a href="patient/register.php" class="fw-bold">Daftar di sini</a></p>
                    </div>
                </div>
                
                <!-- Login Admin -->
                <div class="card login-card">
                    <div class="card-header bg-warning">
                        <h5><i class="bi bi-shield-lock"></i> Login Admin/Petugas</h5>
                    </div>
                    <div class="card-body">
                        <form id="adminLoginForm" method="POST">
                            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                            
                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                    <input type="text" class="form-control" id="username" name="username" required
                                           placeholder="Masukkan username">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-key"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" required
                                           placeholder="Masukkan password">
                                    <span class="input-group-text password-toggle" id="passwordToggle">
                                        <i class="bi bi-eye"></i>
                                    </span>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="bi bi-box-arrow-in-right"></i> Login Admin
                            </button>
                        </form>
                        
                        <div class="text-center mt-3">
                            <a href="admin.php" class="text-muted">Halaman Login Admin Khusus</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Puskesmas Sehat. All rights reserved.</p>
        </div>
    </footer>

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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        document.getElementById('passwordToggle').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });

        // Handle form login pasien dengan AJAX
        document.getElementById('patientLoginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            handleLoginForm(this, 'process/login.php');
        });

        // Handle form login admin dengan AJAX
        document.getElementById('adminLoginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            handleLoginForm(this, 'process/admin_login.php');
        });

        function handleLoginForm(form, url) {
            const formData = new FormData(form);
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            // Tampilkan loading state
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...';
            submitBtn.disabled = true;
            
            // Kirim request AJAX
            fetch(url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                // Reset button state
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                if (data.success) {
                    showAlert(data.message, 'success');
                    
                    // Redirect setelah 2 detik
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 2000);
                } else {
                    showAlert(data.message, 'danger');
                    
                    // Jika tidak terdaftar, tawarkan untuk redirect ke halaman pendaftaran
                    if (data.redirect && data.message.includes('terdaftar')) {
                        setTimeout(() => {
                            if (confirm('Akun tidak ditemukan. Apakah Anda ingin mendaftar?')) {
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
                
                showAlert('Terjadi kesalahan jaringan. Silakan coba lagi.', 'danger');
                console.error('Error:', error);
            });
        }

        // Fungsi untuk menampilkan alert
        function showAlert(message, type) {
            const alertModal = new bootstrap.Modal(document.getElementById('alertModal'));
            const alertMessage = document.getElementById('alertMessage');
            
            alertMessage.innerHTML = `
                <div class="alert alert-${type}">
                    ${message}
                </div>
            `;
            
            alertModal.show();
        }
    </script>
</body>
</html>