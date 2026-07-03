<?php
$pageTitle = 'Admin Profile';

require_once __DIR__ . '/../../config/database.php';
require_once '../includes/auth.php';

$db = new Database();
$conn = $db->getConnection();

$auth = new Auth();
$auth->requireLogin();
$currentUser = $auth->getCurrentUser();

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_profile':
                $full_name = $_POST['full_name'] ?? '';
                $email = $_POST['email'] ?? '';
                
                $stmt = $conn->prepare("UPDATE admin_users SET full_name = ?, email = ? WHERE id = ?");
                $stmt->bind_param("ssi", $full_name, $email, $currentUser['id']);
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Profile updated successfully!";
                } else {
                    $_SESSION['error_message'] = "Error updating profile.";
                }
                header("Location: profile.php");
                exit();
                break;
                
            case 'change_password':
                $current_password = $_POST['current_password'] ?? '';
                $new_password = $_POST['new_password'] ?? '';
                $confirm_password = $_POST['confirm_password'] ?? '';
                
                // Verify current password
                $stmt = $conn->prepare("SELECT password FROM admin_users WHERE id = ?");
                $stmt->bind_param("i", $currentUser['id']);
                $stmt->execute();
                $stored_password = $stmt->get_result()->fetch_assoc()['password'];
                
                if (password_verify($current_password, $stored_password)) {
                    if ($new_password === $confirm_password) {
                        if (strlen($new_password) >= 6) {
                            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                            $stmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
                            $stmt->bind_param("si", $hashed_password, $currentUser['id']);
                            
                            if ($stmt->execute()) {
                                $_SESSION['success_message'] = "Password changed successfully!";
                            } else {
                                $_SESSION['error_message'] = "Error changing password.";
                            }
                        } else {
                            $_SESSION['error_message'] = "New password must be at least 6 characters long.";
                        }
                    } else {
                        $_SESSION['error_message'] = "New passwords do not match.";
                    }
                } else {
                    $_SESSION['error_message'] = "Current password is incorrect.";
                }
                header("Location: profile.php");
                exit();
                break;
                
            case 'upload_avatar':
                if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
                    $uploadDir = '../uploads/';
                    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    
                    if (in_array($_FILES['profile_image']['type'], $allowedTypes)) {
                        $fileName = 'avatar_' . $currentUser['id'] . '_' . time() . '.' . pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
                        $uploadFile = $uploadDir . $fileName;
                        
                        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $uploadFile)) {
                            $stmt = $conn->prepare("UPDATE admin_users SET profile_image = ? WHERE id = ?");
                            $stmt->bind_param("si", $fileName, $currentUser['id']);
                            
                            if ($stmt->execute()) {
                                $_SESSION['success_message'] = "Profile image updated successfully!";
                            } else {
                                $_SESSION['error_message'] = "Error updating profile image.";
                            }
                        } else {
                            $_SESSION['error_message'] = "Error uploading profile image.";
                        }
                    } else {
                        $_SESSION['error_message'] = "Invalid file type. Only images are allowed.";
                    }
                }
                header("Location: profile.php");
                exit();
                break;
        }
    }
}

// Get fresh user data
$stmt = $conn->prepare("SELECT * FROM admin_users WHERE id = ?");
$stmt->bind_param("i", $currentUser['id']);
$stmt->execute();
$currentUser = $stmt->get_result()->fetch_assoc();

$memberSince = 'Unknown';
if (!empty($currentUser['created_at']) && strtotime($currentUser['created_at']) !== false) {
    $memberSince = date('F Y', strtotime($currentUser['created_at']));
}

$lastLogin = 'Never';
if (!empty($currentUser['last_login']) && strtotime($currentUser['last_login']) !== false) {
    $lastLogin = date('M j, Y H:i', strtotime($currentUser['last_login']));
}

require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="header-content">
        <h1 class="page-title">Admin Profile</h1>
        <p class="page-subtitle">Manage your account settings and preferences</p>
    </div>
</div>

<div class="profile-container">
    <div class="profile-grid">
        <!-- Profile Card -->
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php if (!empty($currentUser['profile_image'])): ?>
                        <img src="../uploads/<?php echo htmlspecialchars($currentUser['profile_image']); ?>" alt="Profile">
                    <?php else: ?>
                        <i class="fas fa-user-circle"></i>
                    <?php endif; ?>
                </div>
                <div class="profile-info">
                    <h2><?php echo htmlspecialchars($currentUser['full_name']); ?></h2>
                    <p class="role"><?php echo ucfirst($currentUser['role']); ?></p>
                    <p class="email"><?php echo htmlspecialchars($currentUser['email']); ?></p>
                </div>
            </div>
            
            <div class="profile-stats">
                <div class="stat-item">
                    <i class="fas fa-calendar"></i>
                    <div>
                        <span class="stat-value">Member Since</span>
                        <span class="stat-label"><?php echo htmlspecialchars($memberSince); ?></span>
                    </div>
                </div>
                <div class="stat-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <span class="stat-value">Last Login</span>
                        <span class="stat-label"><?php echo htmlspecialchars($lastLogin); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Update Profile Form -->
        <div class="form-card">
            <div class="card-header">
                <h3 class="card-title">Update Profile</h3>
            </div>
            <div class="card-body">
                <form method="POST" id="profileForm">
                    <input type="hidden" name="action" value="update_profile">
                    
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($currentUser['full_name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($currentUser['email']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($currentUser['username']); ?>" readonly>
                        <small class="form-text">Username cannot be changed</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Profile
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Change Password -->
    <div class="form-card">
        <div class="card-header">
            <h3 class="card-title">Change Password</h3>
        </div>
        <div class="card-body">
            <form method="POST" id="passwordForm">
                <input type="hidden" name="action" value="change_password">
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" minlength="6" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="confirm_password" class="form-control" minlength="6" required>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-key"></i> Change Password
                </button>
            </form>
        </div>
    </div>
    
    <!-- Profile Image -->
    <div class="form-card">
        <div class="card-header">
            <h3 class="card-title">Profile Image</h3>
        </div>
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" id="avatarForm">
                <input type="hidden" name="action" value="upload_avatar">
                
                <div class="avatar-upload">
                    <div class="current-avatar">
                        <h4>Current Avatar</h4>
                        <div class="avatar-preview">
                            <?php if (!empty($currentUser['profile_image'])): ?>
                                <img src="../uploads/<?php echo htmlspecialchars($currentUser['profile_image']); ?>" alt="Current Avatar">
                            <?php else: ?>
                                <div class="avatar-placeholder">
                                    <i class="fas fa-user-circle"></i>
                                    <p>No avatar</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="upload-section">
                        <h4>Upload New Avatar</h4>
                        <div class="upload-area">
                            <input type="file" name="profile_image" id="profileImage" accept="image/*">
                            <label for="profileImage" class="upload-label">
                                <i class="fas fa-camera"></i>
                                <span>Choose Avatar</span>
                            </label>
                        </div>
                        <p class="upload-info">Recommended size: 150x150px. Formats: JPG, PNG, GIF, WebP</p>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Upload Avatar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.profile-container {
    max-width: 1200px;
    margin: 0 auto;
}

.profile-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
    margin-bottom: 2rem;
}

.profile-card {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 2rem;
}

.profile-header {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.profile-avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    overflow: hidden;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.profile-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.profile-avatar i {
    font-size: 3rem;
    color: white;
}

.profile-info h2 {
    margin: 0 0 0.5rem 0;
    color: var(--text-primary);
    font-size: 1.5rem;
    font-weight: 700;
}

.profile-info .role {
    margin: 0 0 0.25rem 0;
    color: var(--primary-color);
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.9rem;
}

.profile-info .email {
    margin: 0;
    color: var(--text-muted);
    font-size: 0.9rem;
}

.profile-stats {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(15, 23, 42, 0.6);
    border-radius: 12px;
}

.stat-item i {
    width: 40px;
    height: 40px;
    background: rgba(59, 130, 246, 0.1);
    color: var(--primary-color);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.stat-item div {
    display: flex;
    flex-direction: column;
}

.stat-value {
    color: var(--text-primary);
    font-weight: 600;
    font-size: 0.9rem;
}

.stat-label {
    color: var(--text-muted);
    font-size: 0.8rem;
}

.form-card {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    margin-bottom: 2rem;
    overflow: hidden;
}

.card-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--border-color);
    background: rgba(15, 23, 42, 0.6);
}

.card-title {
    margin: 0;
    color: var(--text-primary);
    font-size: 1.2rem;
    font-weight: 600;
}

.card-body {
    padding: 2rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.form-text {
    color: var(--text-muted);
    font-size: 0.8rem;
    margin-top: 0.25rem;
}

.avatar-upload {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
}

.current-avatar h4,
.upload-section h4 {
    margin: 0 0 1rem 0;
    color: var(--text-primary);
    font-weight: 600;
}

.avatar-preview {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid var(--border-color);
}

.avatar-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.avatar-placeholder {
    width: 150px;
    height: 150px;
    border: 3px dashed var(--border-color);
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: var(--text-muted);
}

.avatar-placeholder i {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.avatar-placeholder p {
    margin: 0;
    font-size: 0.8rem;
}

.upload-area {
    position: relative;
    margin-bottom: 1rem;
}

#profileImage {
    position: absolute;
    opacity: 0;
    width: 100%;
    height: 100%;
    cursor: pointer;
}

.upload-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    border: 2px dashed var(--border-color);
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.upload-label:hover {
    border-color: var(--primary-color);
    background: rgba(59, 130, 246, 0.05);
}

.upload-label i {
    font-size: 2rem;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
}

.upload-info {
    margin: 1rem 0;
    color: var(--text-muted);
    font-size: 0.8rem;
}

@media (max-width: 768px) {
    .profile-grid,
    .avatar-upload {
        grid-template-columns: 1fr;
    }
    
    .profile-header {
        flex-direction: column;
        text-align: center;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
// Preview avatar upload
document.getElementById('profileImage').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.querySelector('.avatar-preview img');
            if (preview) {
                preview.src = e.target.result;
            } else {
                const placeholder = document.querySelector('.avatar-placeholder');
                if (placeholder) {
                    placeholder.innerHTML = `<img src="${e.target.result}" alt="Avatar Preview" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">`;
                }
            }
        };
        reader.readAsDataURL(file);
    }
});

// Form validation
document.getElementById('passwordForm').addEventListener('submit', function(e) {
    const newPassword = document.querySelector('input[name="new_password"]').value;
    const confirmPassword = document.querySelector('input[name="confirm_password"]').value;
    
    if (newPassword !== confirmPassword) {
        e.preventDefault();
        alert('New passwords do not match');
        return;
    }
    
    if (newPassword.length < 6) {
        e.preventDefault();
        alert('Password must be at least 6 characters long');
        return;
    }
});

document.getElementById('profileForm').addEventListener('submit', function(e) {
    const email = document.querySelector('input[name="email"]').value;
    
    if (!isValidEmail(email)) {
        e.preventDefault();
        alert('Please enter a valid email address');
        return;
    }
});

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}
</script>

<?php require_once '../includes/footer.php'; ?>
