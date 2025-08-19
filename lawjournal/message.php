<?php
// Must be at the very top of the file
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
    /* Add these styles for the backdrop blur effect */
    .toast-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(5px);
        z-index: 1090;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
    }
    
    .toast-backdrop.show {
        opacity: 1;
        pointer-events: auto;
    }
    
    /* Make the toast larger and position higher */
    .toast-container {
        top: 20% !important; /* Moved higher from center */
        transform: translate(-50%, 0) !important; /* Adjusted translate */
    }
    
    .toast-container .toast {
        min-width: 450px;
        transform: scale(1.1);
        transition: transform 0.3s ease;
    }
    
    .toast-body {
        font-size: 1.1rem;
    }
    
    .toast-icon {
        padding: 1.25rem !important;
    }
    
    .toast-icon i {
        font-size: 1.75rem !important;
    }
</style>

<!-- Backdrop element -->
<div class="toast-backdrop"></div>

<!-- Toast Container -->
<div class="toast-container position-fixed start-50 p-3" style="z-index: 1100; min-width: 350px;">
    <!-- Success Toast Template -->
    <div id="successToastTemplate" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
        <div class="d-flex">
            <div class="toast-icon bg-white bg-opacity-25 p-3 d-flex align-items-center">
                <i class="fas fa-check-circle fs-3"></i>
            </div>
            <div class="toast-body flex-grow-1">
                <strong class="fs-5">Success</strong>
                <div class="toast-message"></div>
            </div>
            <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>

    <!-- Error Toast Template -->
    <div id="errorToastTemplate" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
        <div class="d-flex">
            <div class="toast-icon bg-white bg-opacity-25 p-3 d-flex align-items-center">
                <i class="fas fa-exclamation-circle fs-3"></i>
            </div>
            <div class="toast-body flex-grow-1">
                <strong class="fs-5">Error</strong>
                <div class="toast-message"></div>
            </div>
            <button type="button" class="btn-close btn-close-white me-3 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap Toasts
    const toastContainer = document.querySelector('.toast-container');
    const backdrop = document.querySelector('.toast-backdrop');
    
    function createToast(type, message) {
        const template = document.getElementById(`${type}ToastTemplate`).cloneNode(true);
        template.id = '';
        template.querySelector('.toast-message').textContent = message;
        toastContainer.appendChild(template);
        
        const toast = new bootstrap.Toast(template, {
            animation: true,
            autohide: type === 'success' // Auto-hide only success messages
        });
        
        // Show backdrop when toast shows
        template.addEventListener('show.bs.toast', function() {
            backdrop.classList.add('show');
        });
        
        // Hide backdrop when toast hides
        template.addEventListener('hide.bs.toast', function() {
            backdrop.classList.remove('show');
        });
        
        toast.show();
        
        template.addEventListener('hidden.bs.toast', function() {
            template.remove();
        });
    }
    
    <?php if (isset($_SESSION['message'])): ?>
        createToast('success', <?= json_encode($_SESSION['message']) ?>);
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['failed_message'])): ?>
        createToast('error', <?= json_encode($_SESSION['failed_message']) ?>);
        <?php unset($_SESSION['failed_message']); ?>
    <?php endif; ?>
});
</script>