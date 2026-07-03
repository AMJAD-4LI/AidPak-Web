<?php
require_once __DIR__ . '/../../config/database.php';
$db = new Database();
$conn = $db->getConnection();

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'update_settings') {
        $settings = [
            'site_name' => $_POST['site_name'] ?? '',
            'site_email' => $_POST['site_email'] ?? '',
            'site_phone' => $_POST['site_phone'] ?? '',
            'site_address' => $_POST['site_address'] ?? '',
            'site_description' => $_POST['site_description'] ?? '',
            'meta_keywords' => $_POST['meta_keywords'] ?? '',
            'maintenance_mode' => $_POST['maintenance_mode'] ?? '0',
            'allow_registration' => $_POST['allow_registration'] ?? '1',
            'email_notifications' => $_POST['email_notifications'] ?? '1'
        ];
        
        foreach ($settings as $key => $value) {
            $stmt = $conn->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
            $stmt->bind_param("ss", $value, $key);
            $stmt->execute();
        }
        
        // Handle logo upload
        if (isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] === 0) {
            $uploadDir = '../uploads/';
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            
            if (in_array($_FILES['site_logo']['type'], $allowedTypes)) {
                $fileName = 'logo_' . time() . '.' . pathinfo($_FILES['site_logo']['name'], PATHINFO_EXTENSION);
                $uploadFile = $uploadDir . $fileName;
                
                if (move_uploaded_file($_FILES['site_logo']['tmp_name'], $uploadFile)) {
                    $stmt = $conn->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = 'site_logo'");
                    $stmt->bind_param("s", $fileName);
                    $stmt->execute();
                }
            }
        }
        
        $_SESSION['success_message'] = "Settings updated successfully!";
        header("Location: settings.php");
        exit();
    }
}

$pageTitle = 'Settings';
require_once '../includes/header.php';

// Get current settings
$settings = [];
$result = $conn->query("SELECT * FROM settings");
while ($row = $result->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>

<div class="page-header">
    <div class="header-content">
        <h1 class="page-title">Settings</h1>
        <p class="page-subtitle">Configure website settings and preferences</p>
    </div>
</div>

<div class="settings-container">
    <form method="POST" enctype="multipart/form-data" id="settingsForm">
        <input type="hidden" name="action" value="update_settings">
        
        <!-- General Settings -->
        <div class="settings-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-cog"></i>
                    General Settings
                </h3>
            </div>
            <div class="section-content">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Site Name *</label>
                        <input type="text" name="site_name" class="form-control" value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Site Email *</label>
                        <input type="email" name="site_email" class="form-control" value="<?php echo htmlspecialchars($settings['site_email'] ?? ''); ?>" required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Site Phone</label>
                        <input type="tel" name="site_phone" class="form-control" value="<?php echo htmlspecialchars($settings['site_phone'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Site Address</label>
                        <input type="text" name="site_address" class="form-control" value="<?php echo htmlspecialchars($settings['site_address'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Site Description</label>
                    <textarea name="site_description" class="form-control" rows="3"><?php echo htmlspecialchars($settings['site_description'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Meta Keywords</label>
                    <input type="text" name="meta_keywords" class="form-control" value="<?php echo htmlspecialchars($settings['meta_keywords'] ?? ''); ?>" placeholder="Separate with commas">
                </div>
            </div>
        </div>
        
        <!-- Logo Settings -->
        <div class="settings-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-image"></i>
                    Logo Settings
                </h3>
            </div>
            <div class="section-content">
                <div class="logo-upload">
                    <div class="current-logo">
                        <h4>Current Logo</h4>
                        <?php if (!empty($settings['site_logo'])): ?>
                            <img src="../uploads/<?php echo htmlspecialchars($settings['site_logo']); ?>" alt="Site Logo" class="logo-preview">
                        <?php else: ?>
                            <div class="logo-placeholder">
                                <i class="fas fa-image"></i>
                                <p>No logo uploaded</p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="upload-section">
                        <h4>Upload New Logo</h4>
                        <div class="upload-area">
                            <input type="file" name="site_logo" id="siteLogo" accept="image/*">
                            <label for="siteLogo" class="upload-label">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <span>Choose Logo File</span>
                            </label>
                        </div>
                        <p class="upload-info">Recommended size: 200x60px. Formats: JPG, PNG, GIF, WebP</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- System Settings -->
        <div class="settings-section">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-sliders-h"></i>
                    System Settings
                </h3>
            </div>
            <div class="section-content">
                <div class="toggle-group">
                    <div class="toggle-item">
                        <label class="toggle-label">
                            <input type="checkbox" name="maintenance_mode" value="1" <?php echo ($settings['maintenance_mode'] ?? '0') === '1' ? 'checked' : ''; ?>>
                            <span class="toggle-slider"></span>
                            <span class="toggle-text">Maintenance Mode</span>
                        </label>
                        <p class="toggle-description">Enable maintenance mode to temporarily disable the website</p>
                    </div>
                    
                    <div class="toggle-item">
                        <label class="toggle-label">
                            <input type="checkbox" name="allow_registration" value="1" <?php echo ($settings['allow_registration'] ?? '1') === '1' ? 'checked' : ''; ?>>
                            <span class="toggle-slider"></span>
                            <span class="toggle-text">Allow User Registration</span>
                        </label>
                        <p class="toggle-description">Allow new users to register on the platform</p>
                    </div>
                    
                    <div class="toggle-item">
                        <label class="toggle-label">
                            <input type="checkbox" name="email_notifications" value="1" <?php echo ($settings['email_notifications'] ?? '1') === '1' ? 'checked' : ''; ?>>
                            <span class="toggle-slider"></span>
                            <span class="toggle-text">Email Notifications</span>
                        </label>
                        <p class="toggle-description">Send email notifications for important events</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Save Button -->
        <div class="settings-actions">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save Settings
            </button>
            <button type="reset" class="btn btn-secondary">
                <i class="fas fa-undo"></i> Reset Changes
            </button>
        </div>
    </form>
</div>

<style>
.settings-container {
    max-width: 900px;
    margin: 0 auto;
}

.settings-section {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    margin-bottom: 2rem;
    overflow: hidden;
}

.section-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--border-color);
    background: rgba(15, 23, 42, 0.6);
}

.section-title {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin: 0;
    color: var(--text-primary);
    font-size: 1.2rem;
    font-weight: 600;
}

.section-title i {
    color: var(--primary-color);
}

.section-content {
    padding: 2rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
    margin-bottom: 1.5rem;
}

.form-row:last-child {
    margin-bottom: 0;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-group:last-child {
    margin-bottom: 0;
}

.logo-upload {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 2rem;
}

.current-logo h4,
.upload-section h4 {
    margin: 0 0 1rem 0;
    color: var(--text-primary);
    font-weight: 600;
}

.logo-preview {
    max-width: 200px;
    max-height: 60px;
    border-radius: 8px;
    border: 1px solid var(--border-color);
}

.logo-placeholder {
    width: 200px;
    height: 60px;
    border: 2px dashed var(--border-color);
    border-radius: 8px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: var(--text-muted);
}

.logo-placeholder i {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.logo-placeholder p {
    margin: 0;
    font-size: 0.8rem;
}

.upload-area {
    position: relative;
    margin-bottom: 1rem;
}

#siteLogo {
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
    border-radius: 8px;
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
    margin: 0;
    color: var(--text-muted);
    font-size: 0.8rem;
}

.toggle-group {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.toggle-item {
    padding: 1.5rem;
    background: rgba(15, 23, 42, 0.6);
    border-radius: 12px;
    border: 1px solid var(--border-color);
}

.toggle-label {
    display: flex;
    align-items: center;
    gap: 1rem;
    cursor: pointer;
    margin-bottom: 0.5rem;
}

.toggle-label input[type="checkbox"] {
    display: none;
}

.toggle-slider {
    position: relative;
    width: 50px;
    height: 26px;
    background: var(--dark-tertiary);
    border-radius: 13px;
    transition: all 0.3s ease;
}

.toggle-slider::before {
    content: '';
    position: absolute;
    top: 3px;
    left: 3px;
    width: 20px;
    height: 20px;
    background: white;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.toggle-label input:checked + .toggle-slider {
    background: var(--primary-color);
}

.toggle-label input:checked + .toggle-slider::before {
    transform: translateX(24px);
}

.toggle-text {
    color: var(--text-primary);
    font-weight: 600;
}

.toggle-description {
    margin: 0;
    color: var(--text-muted);
    font-size: 0.9rem;
    margin-left: 77px;
}

.settings-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    padding: 2rem;
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 16px;
}

@media (max-width: 768px) {
    .form-row,
    .logo-upload {
        grid-template-columns: 1fr;
    }
    
    .settings-actions {
        flex-direction: column;
    }
    
    .toggle-description {
        margin-left: 0;
        margin-top: 0.5rem;
    }
}
</style>

<script>
// Preview logo upload
document.getElementById('siteLogo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.querySelector('.logo-preview');
            if (preview) {
                preview.src = e.target.result;
            } else {
                const currentLogo = document.querySelector('.current-logo');
                const placeholder = currentLogo.querySelector('.logo-placeholder');
                if (placeholder) {
                    placeholder.innerHTML = `<img src="${e.target.result}" alt="Logo Preview" class="logo-preview">`;
                }
            }
        };
        reader.readAsDataURL(file);
    }
});

// Form validation
document.getElementById('settingsForm').addEventListener('submit', function(e) {
    const siteName = document.querySelector('input[name="site_name"]').value.trim();
    const siteEmail = document.querySelector('input[name="site_email"]').value.trim();
    
    if (!siteName) {
        e.preventDefault();
        alert('Site name is required');
        return;
    }
    
    if (!siteEmail) {
        e.preventDefault();
        alert('Site email is required');
        return;
    }
    
    if (!isValidEmail(siteEmail)) {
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
