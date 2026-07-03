<?php
$page_title = 'Account Settings - AidPak';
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
                <!-- Sidebar -->
                <div class="card border-0 shadow-sm">
                    <div class="list-group list-group-flush">
                        <a href="profile.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-person-lines-fill me-2"></i> Profile
                        </a>
                        <a href="saved.php" class="list-group-item list-group-item-action">
                            <i class="bi bi-bookmark-fill me-2"></i> Saved Guides
                        </a>
                        <a href="settings.php" class="list-group-item list-group-item-action active bg-primary border-primary">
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
                        <h3 class="mb-4">Account Settings</h3>
                        
                        <div class="mb-5">
                            <h5>Preferences</h5>
                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                                <label class="form-check-label" for="emailNotifications">Receive email notifications for new guides</label>
                            </div>
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" id="smsAlerts">
                                <label class="form-check-label" for="smsAlerts">Receive SMS alerts for local emergencies</label>
                            </div>
                        </div>
                        
                        <div class="mb-5">
                            <h5>Language</h5>
                            <select class="form-select w-50 mt-3">
                                <option value="en" selected>English</option>
                                <option value="ur">Urdu (اردو)</option>
                            </select>
                        </div>
                        
                        <div>
                            <h5 class="text-danger">Danger Zone</h5>
                            <p class="text-muted small">Once you delete your account, there is no going back. Please be certain.</p>
                            <button class="btn btn-outline-danger">Delete Account</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
