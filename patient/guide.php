<?php
include_once '../includes/header.php';
include_once '../includes/functions.php';

if (!isLoggedIn()) {
    header("Location: ../index.php");
    exit();
}
?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Panduan Penggunaan Sistem</h5>
                </div>
                <div class="card-body">
                    <h5>Cara Mendaftar:</h5>
                    <ol>
                        <li>Login dengan nomor HP dan tanggal lahir</li>
                        <li>Pilih menu "Pendaftaran"</li>
                        <li>Pilih poliklinik dan tanggal kunjungan</li>
                        <li>Klik tombol "Daftar"</li>
                        <li>Simpan nomor antrian yang diberikan</li>
                    </ol>
                    
                    <h5>Cara Melihat Antrian:</h5>
                    <ol>
                        <li>Login dengan nomor HP dan tanggal lahir</li>
                        <li>Pilih menu "Antrian"</li>
                        <li>Lihat status antrian Anda</li>
                    </ol>
                    
                    <h5>Kontak Admin:</h5>
                    <p>Jika mengalami kendala, hubungi admin puskesmas di:</p>
                    <ul>
                        <li>Telepon: (021) 1234567</li>
                        <li>Email: admin@puskesmassehat.com</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>