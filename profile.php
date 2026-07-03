<?php
$page_title = 'My Profile - AidPak';
require_once 'includes/auth_helper.php';

// Require user to be logged in
requireLogin();

$currentUser = getCurrentUser();

include 'includes/header.php';
?>

<section class="py-5 bg-light" style="min-height: 80vh;">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 80px; height: 80px; font-size: 2rem;">
                            <i class="bi bi-person"></i>
                        </div>
                        <h5 class="fw-bold">Demo User</h5>
                        <p class="text-muted small">demo@example.com</p>
                    </div>
                    <div class="list-group list-group-flush border-top">
                        <a href="profile.php" class="list-group-item list-group-item-action active bg-primary border-primary">
                            <i class="bi bi-person-lines-fill me-2"></i> Profile
                        </a>
                        <a href="saved.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-bookmark-fill me-2"></i> Saved Guides
                        </a>
                        <a href="settings.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-gear-fill me-2"></i> Settings
                        </a>
                        <a href="logout.php" class="list-group-item list-group-item-action text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="mb-4">Personal Information</h3>
                        
                        <form>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label text-muted">First Name</label>
                                    <input type="text" class="form-control bg-light" value="Demo" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Last Name</label>
                                    <input type="text" class="form-control bg-light" value="User" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Email Address</label>
                                    <input type="email" class="form-control bg-light" value="demo@example.com" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label text-muted">Phone Number</label>
                                    <input type="text" class="form-control bg-light" value="+92 300 1234567" readonly>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="button" class="btn btn-outline-primary"><i class="bi bi-pencil-square me-2"></i> Edit Profile</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
