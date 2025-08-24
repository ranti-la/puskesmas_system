/**
 * Handle login form submission with AJAX
 */
document.addEventListener('DOMContentLoaded', function() {
    // Handle patient login form
    const patientLoginForm = document.getElementById('patientLoginForm');
    const adminLoginForm = document.getElementById('adminLoginForm');
    
    if (patientLoginForm) {
        patientLoginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleLoginForm(this, '../process/login.php');
        });
    }
    
    if (adminLoginForm) {
        adminLoginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            handleLoginForm(this, '../process/admin_login.php');
        });
    }
    
    function handleLoginForm(form, url) {
        // Get form data
        const formData = new FormData(form);
        
        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...';
        submitBtn.disabled = true;
        
        // Send AJAX request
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
                
                // Redirect after delay
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1000);
            } else {
                showAlert(data.message, 'danger');
                
                // Redirect if specified
                if (data.redirect) {
                    setTimeout(() => {
                        if (confirm(data.message + ' Apakah Anda ingin mendaftar?')) {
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
            
            // Show error message
            showAlert('Terjadi kesalahan jaringan. Silakan coba lagi.', 'danger');
            console.error('Error:', error);
        });
    }
    
    // Function to show alert
    function showAlert(message, type) {
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.alert-dismissible');
        existingAlerts.forEach(alert => alert.remove());
        
        // Create alert element
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        // Insert alert
        const form = document.querySelector('form');
        if (form) {
            form.parentNode.insertBefore(alertDiv, form);
        }
        
        // Auto dismiss after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                const bsAlert = new bootstrap.Alert(alertDiv);
                bsAlert.close();
            }
        }, 5000);
    }
});