/**
 * Script JavaScript untuk Sistem Antrian Puskesmas
 * Berisi fungsi-fungsi untuk interaktivitas dan validasi
 */

document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi tooltip Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    // Inisialisasi popover Bootstrap
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'))
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl)
    });

    // Validasi form pendaftaran pasien
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const phone = document.getElementById('phone').value;
            const birthDate = document.getElementById('birth_date').value;
            
            // Validasi nomor HP
            if (!isValidPhone(phone)) {
                e.preventDefault();
                showAlert('Nomor HP harus terdiri dari 10-13 digit angka.', 'danger');
                return;
            }
            
            // Validasi tanggal lahir (tidak boleh lebih dari hari ini)
            if (new Date(birthDate) > new Date()) {
                e.preventDefault();
                showAlert('Tanggal lahir tidak boleh lebih dari hari ini.', 'danger');
                return;
            }
        });
    }

    // Validasi form pendaftaran antrian
    const queueForm = document.getElementById('queueForm');
    if (queueForm) {
        queueForm.addEventListener('submit', function(e) {
            const queueDate = document.getElementById('queue_date').value;
            const selectedDate = new Date(queueDate);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            // Validasi tanggal antrian (tidak boleh kurang dari hari ini)
            if (selectedDate < today) {
                e.preventDefault();
                showAlert('Tanggal kunjungan tidak boleh kurang dari hari ini.', 'danger');
                return;
            }
            
            // Validasi hari Minggu
            if (selectedDate.getDay() === 0) { // 0 adalah Minggu
                e.preventDefault();
                showAlert('Puskesmas tutup pada hari Minggu. Silakan pilih tanggal lain.', 'danger');
                return;
            }
        });
    }

    // Auto-format nomor telepon
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '');
        });
    });

    // Fitur pencarian real-time
    const searchInputs = document.querySelectorAll('.search-input');
    searchInputs.forEach(input => {
        input.addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const tableId = this.getAttribute('data-table');
            const table = document.getElementById(tableId);
            
            if (table) {
                const rows = table.getElementsByTagName('tr');
                
                for (let i = 1; i < rows.length; i++) {
                    const row = rows[i];
                    let found = false;
                    const cells = row.getElementsByTagName('td');
                    
                    for (let j = 0; j < cells.length; j++) {
                        const cellText = cells[j].textContent.toLowerCase();
                        if (cellText.indexOf(searchValue) > -1) {
                            found = true;
                            break;
                        }
                    }
                    
                    row.style.display = found ? '' : 'none';
                }
            }
        });
    });

    // Fitur auto-refresh untuk halaman antrian
    if (window.location.pathname.includes('queue')) {
        setInterval(function() {
            // Hanya refresh jika halaman antrian aktif dan status masih menunggu
            const statusBadge = document.querySelector('.badge.bg-warning');
            if (statusBadge && statusBadge.textContent.includes('menunggu')) {
                window.location.reload();
            }
        }, 30000); // Refresh setiap 30 detik
    }

    // Notifikasi toast
    const toastEl = document.getElementById('liveToast');
    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    }

    // Konfirmasi sebelum menghapus
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });

    // Toggle password visibility
    const togglePasswordButtons = document.querySelectorAll('.toggle-password');
    togglePasswordButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const targetInput = document.getElementById(targetId);
            
            if (targetInput.type === 'password') {
                targetInput.type = 'text';
                this.innerHTML = '<i class="bi bi-eye-slash"></i>';
            } else {
                targetInput.type = 'password';
                this.innerHTML = '<i class="bi bi-eye"></i>';
            }
        });
    });

    // Fungsi untuk menampilkan alert
    window.showAlert = function(message, type = 'info') {
        // Hapus alert sebelumnya jika ada
        const existingAlert = document.querySelector('.alert-dismissible');
        if (existingAlert) {
            existingAlert.remove();
        }
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        // Temukan container yang tepat untuk menampilkan alert
        const container = document.querySelector('.container.mt-4') || document.querySelector('.container');
        if (container) {
            container.insertBefore(alertDiv, container.firstChild);
            
            // Auto-hide alert setelah 5 detik
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    const bsAlert = new bootstrap.Alert(alertDiv);
                    bsAlert.close();
                }
            }, 5000);
        }
    };

    // Fungsi validasi nomor telepon
    function isValidPhone(phone) {
        const phoneRegex = /^[0-9]{10,13}$/;
        return phoneRegex.test(phone);
    }

    // Fitur hitung mundur untuk estimasi antrian
    const estimateTimeElements = document.querySelectorAll('.estimated-time');
    estimateTimeElements.forEach(element => {
        const timeText = element.textContent;
        if (timeText.includes(':')) {
            const [hours, minutes] = timeText.split(':');
            const estimateTime = new Date();
            estimateTime.setHours(parseInt(hours), parseInt(minutes), 0, 0);
            
            // Update countdown setiap menit
            setInterval(() => {
                const now = new Date();
                const diffMs = estimateTime - now;
                
                if (diffMs > 0) {
                    const diffMins = Math.floor(diffMs / 60000);
                    element.textContent = `Estimasi: ${diffMins} menit lagi`;
                } else {
                    element.textContent = 'Sedang diproses';
                }
            }, 60000); // Update setiap menit
        }
    });

    // Fitur print untuk laporan
    const printButtons = document.querySelectorAll('.btn-print');
    printButtons.forEach(button => {
        button.addEventListener('click', function() {
            window.print();
        });
    });

    // Dark mode toggle (jika diperlukan)
    const darkModeToggle = document.getElementById('darkModeToggle');
    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', function() {
            document.body.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', document.body.classList.contains('dark-mode'));
        });

        // Load dark mode preference
        if (localStorage.getItem('darkMode') === 'true') {
            document.body.classList.add('dark-mode');
        }
    }
});

// Fungsi untuk format tanggal Indonesia
function formatIndonesianDate(dateString) {
    const date = new Date(dateString);
    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    
    const dayName = days[date.getDay()];
    const day = date.getDate();
    const monthName = months[date.getMonth()];
    const year = date.getFullYear();
    
    return `${dayName}, ${day} ${monthName} ${year}`;
}

// Fungsi untuk format waktu
function formatTime(timeString) {
    const [hours, minutes] = timeString.split(':');
    return `${hours}:${minutes}`;
}

// Fungsi untuk menghitung usia berdasarkan tanggal lahir
function calculateAge(birthDate) {
    const today = new Date();
    const birth = new Date(birthDate);
    let age = today.getFullYear() - birth.getFullYear();
    const monthDiff = today.getMonth() - birth.getMonth();
    
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
        age--;
    }
    
    return age;
}

// Fungsi untuk memeriksa apakah hari ini adalah hari kerja
function isWeekday(date) {
    const day = date.getDay();
    return day !== 0 && day !== 6; // 0 = Minggu, 6 = Sabtu
}

// Fungsi untuk mendapatkan hari kerja berikutnya
function getNextWeekday(date) {
    const result = new Date(date);
    result.setDate(result.getDate() + 1);
    
    while (!isWeekday(result)) {
        result.setDate(result.getDate() + 1);
    }
    
    return result;
}

// Fungsi untuk memvalidasi form dengan kelas 'needs-validation'
(function () {
    'use strict'
    
    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.querySelectorAll('.needs-validation')
    
    // Loop over them and prevent submission
    Array.prototype.slice.call(forms)
        .forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                
                form.classList.add('was-validated')
            }, false)
        })
})()