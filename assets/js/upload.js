// Upload form JavaScript functionality
document.addEventListener('DOMContentLoaded', function() {
    const uploadForm = document.getElementById('uploadForm');
    const fileInput = document.getElementById('excel_file');
    const uploadBtn = document.getElementById('uploadBtn');
    
    // File validation
    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        
        if (file) {
            // Check file size (5MB limit)
            if (file.size > 5 * 1024 * 1024) {
                showAlert('File size exceeds 5MB limit. Please choose a smaller file.', 'danger');
                this.value = '';
                return;
            }
            
            // Check file extension
            const allowedExtensions = ['xlsx', 'xls'];
            const fileExtension = file.name.split('.').pop().toLowerCase();
            
            if (!allowedExtensions.includes(fileExtension)) {
                showAlert('Please select a valid Excel file (.xlsx or .xls)', 'danger');
                this.value = '';
                return;
            }
            
            // Show file info
            showFileInfo(file);
        }
    });
    
    // Form submission with loading state
    uploadForm.addEventListener('submit', function(e) {
        const file = fileInput.files[0];
        
        if (!file) {
            e.preventDefault();
            showAlert('Please select a file to upload.', 'warning');
            return;
        }
        
        // Show loading state
        showLoadingState();
    });
    
    // Helper functions
    function showAlert(message, type = 'info') {
        const existingAlerts = document.querySelectorAll('.alert:not([data-server-message])');
        existingAlerts.forEach(alert => alert.remove());
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        const cardBody = document.querySelector('.card-body');
        cardBody.insertBefore(alertDiv, cardBody.firstChild);
    }
    
    function showFileInfo(file) {
        const fileSize = (file.size / 1024 / 1024).toFixed(2);
        const message = `
            <strong>File selected:</strong> ${file.name}<br>
            <strong>Size:</strong> ${fileSize} MB<br>
            <strong>Type:</strong> ${file.type || 'Excel file'}
        `;
        showAlert(message, 'info');
    }
    
    function showLoadingState() {
        uploadBtn.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2" role="status"></span>
            Processing...
        `;
        uploadBtn.disabled = true;
    }
});