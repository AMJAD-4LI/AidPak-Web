<?php
$page_title = 'Saved Guides - AidPak';
require_once 'includes/auth_helper.php';

// Require user to be logged in
requireLogin();

$currentUser = getCurrentUser();

include 'includes/header.php';
?>

<section class="py-5 bg-light" style="min-height: 80vh;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 mb-4">
                <!-- Sidebar identical to profile.php -->
                <div class="card border-0 shadow-sm">
                    <div class="list-group list-group-flush">
                        <a href="profile.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-person-lines-fill me-2"></i> Profile
                        </a>
                        <a href="saved.php" class="list-group-item list-group-item-action active bg-primary border-primary">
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
            
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="mb-4">Saved Guides & Articles</h3>
                        
                        <div class="row g-4">
                            <!-- Saved Guide 1 -->
                            <div class="col-md-6">
                                <div class="card h-100 shadow-sm border-0 position-relative">
                                    <button class="btn btn-light position-absolute top-0 end-0 m-2 rounded-circle text-danger" style="z-index: 10;">
                                        <i class="bi bi-heart-fill"></i>
                                    </button>
                                    <img src="assets/images/cpr-guide.jpg" class="card-img-top" alt="CPR Guide" onerror="this.src='https://via.placeholder.com/400x200?text=CPR+Guide'">
                                    <div class="card-body">
                                        <h5 class="card-title">CPR - Cardiopulmonary Resuscitation</h5>
                                        <p class="card-text text-muted small">Saved on May 1, 2026</p>
                                        <a href="guides.php?id=1" class="btn btn-outline-primary btn-sm">Read Guide</a>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Saved Guide 2 -->
                            <div class="col-md-6">
                                <div class="card h-100 shadow-sm border-0 position-relative">
                                    <button class="btn btn-light position-absolute top-0 end-0 m-2 rounded-circle text-danger" style="z-index: 10;">
                                        <i class="bi bi-heart-fill"></i>
                                    </button>
                                    <img src="assets/images/first-aid-kit.jpg" class="card-img-top" alt="First Aid Kit" onerror="this.src='https://via.placeholder.com/400x200?text=First+Aid+Kit'">
                                    <div class="card-body">
                                        <h5 class="card-title">Building the Ultimate Home First Aid Kit</h5>
                                        <p class="card-text text-muted small">Saved on April 28, 2026</p>
                                        <a href="blog-detail.php?id=3" class="btn btn-outline-primary btn-sm">Read Article</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
