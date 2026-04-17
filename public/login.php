<?php
// =============================================
// public/login.php - ADMIN LOGIN PAGE (VIEW ONLY)
// =============================================

$current_page = 'login';
$page_title = 'Admin Login';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if already logged in
if (isset($_SESSION['admin_id'])) {
    header("Location: " . APP_URL . "/admin/index.php");
    exit();
}

// Get messages from session
$error = $_SESSION['login_error'] ?? '';
$logout_msg = $_SESSION['logout_message'] ?? '';

// Clear messages after reading
unset($_SESSION['login_error']);
unset($_SESSION['logout_message']);

require_once '../includes/header.php';
?>

<div class="container" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 50px 0;">
    <div class="row justify-content-center w-100">
        <div class="col-md-6 col-lg-5">
            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-white border-0 text-center pt-5">
                    <div class="bg-warning rounded-circle d-inline-flex p-3 mb-3">
                        <i class="fas fa-user-shield text-dark fs-1"></i>
                    </div>
                    <h3 class="fw-bold">Admin Login</h3>
                    <p class="text-muted">Enter your credentials to access dashboard</p>
                </div>
                <div class="card-body p-4 p-lg-5 pt-0">
                    <?php if ($logout_msg): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($logout_msg) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form action="<?= APP_URL ?>/auth/login.php" method="POST">
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted">USERNAME OR EMAIL</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-user text-muted"></i>
                                </span>
                                <input type="text" name="username" class="form-control border-start-0" 
                                       placeholder="Enter username or email"  autofocus>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-muted">PASSWORD</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-lock text-muted"></i>
                                </span>
                                <input type="password" name="password" class="form-control border-start-0" 
                                       placeholder="Enter password" >
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-warning w-100 py-2 fw-bold rounded-pill">
                            <i class="fas fa-sign-in-alt me-2"></i> Login to Dashboard
                        </button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i> Secure Admin Access
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>