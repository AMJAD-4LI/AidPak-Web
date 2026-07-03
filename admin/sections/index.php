<?php
include '../includes/header.php';

$db = PdoDatabase::getInstance()->getConnection();

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    
    if ($type === 'site_settings') {
        foreach ($_POST['settings'] as $key => $value) {
            $stmt = $db->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$key, $value, $value]);
        }
        $success = "General settings updated!";
    }
    
    if ($type === 'feature_card') {
        $id = $_POST['id'] ?? null;
        $title = sanitizeInput($_POST['title']);
        $description = sanitizeInput($_POST['description']);
        $icon = sanitizeInput($_POST['icon']);
        
        if ($id) {
            $stmt = $db->prepare("UPDATE feature_cards SET title = ?, description = ?, icon = ? WHERE id = ?");
            $stmt->execute([$title, $description, $icon, $id]);
        } else {
            $stmt = $db->prepare("INSERT INTO feature_cards (title, description, icon) VALUES (?, ?, ?)");
            $stmt->execute([$title, $description, $icon]);
        }
        $success = "Feature card updated!";
    }
}

// Fetch all settings
$settings_res = $db->query("SELECT * FROM site_settings")->fetchAll();
$settings = [];
foreach ($settings_res as $s) { $settings[$s['setting_key']] = $s['setting_value']; }

// Fetch feature cards
$feature_cards = $db->query("SELECT * FROM feature_cards ORDER BY sort_order ASC")->fetchAll();

// Fetch stats
$stats = $db->query("SELECT * FROM stats ORDER BY sort_order ASC")->fetchAll();
?>

<div class="container-fluid">
    <?php if (isset($success)): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 bg-success bg-opacity-10 text-success mb-4">
            <i class="bi bi-check-circle-fill me-2"></i><?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <ul class="nav nav-pills mb-4 gap-2" id="sectionTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill px-4" id="hero-tab" data-bs-toggle="pill" data-bs-target="#hero-content" type="button" role="tab">Hero Section</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill px-4" id="features-tab" data-bs-toggle="pill" data-bs-target="#features-content" type="button" role="tab">Feature Cards</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill px-4" id="stats-tab" data-bs-toggle="pill" data-bs-target="#stats-content" type="button" role="tab">Statistics</button>
        </li>
    </ul>

    <div class="tab-content" id="sectionTabsContent">
        <!-- Hero Section Tab -->
        <div class="tab-pane fade show active" id="hero-content" role="tabpanel">
            <div class="admin-card">
                <form method="POST" action="" class="admin-form">
                    <input type="hidden" name="type" value="site_settings">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">HERO BADGE</label>
                            <input type="text" name="settings[hero_badge]" class="form-control" value="<?php echo $settings['hero_badge'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">HERO TITLE (HTML ALLOWED)</label>
                            <input type="text" name="settings[hero_title]" class="form-control" value="<?php echo htmlspecialchars($settings['hero_title'] ?? ''); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small fw-bold">HERO DESCRIPTION</label>
                            <textarea name="settings[hero_description]" class="form-control" rows="3"><?php echo $settings['hero_description'] ?? ''; ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">PRIMARY CTA TEXT</label>
                            <input type="text" name="settings[hero_cta_primary_text]" class="form-control" value="<?php echo $settings['hero_cta_primary_text'] ?? ''; ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">PRIMARY CTA LINK</label>
                            <input type="text" name="settings[hero_cta_primary_link]" class="form-control" value="<?php echo $settings['hero_cta_primary_link'] ?? ''; ?>">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary-admin px-5">Save Hero Settings</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Features Tab -->
        <div class="tab-pane fade" id="features-content" role="tabpanel">
            <div class="row g-4">
                <?php foreach ($feature_cards as $card): ?>
                <div class="col-md-6">
                    <div class="admin-card h-100">
                        <form method="POST" action="" class="admin-form">
                            <input type="hidden" name="type" value="feature_card">
                            <input type="hidden" name="id" value="<?php echo $card['id']; ?>">
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">ICON</label>
                                <input type="text" name="icon" class="form-control" value="<?php echo $card['icon']; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">TITLE</label>
                                <input type="text" name="title" class="form-control" value="<?php echo $card['title']; ?>">
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">DESCRIPTION</label>
                                <textarea name="description" class="form-control" rows="2"><?php echo $card['description']; ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-4">Update Card</button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Stats Tab -->
        <div class="tab-pane fade" id="stats-content" role="tabpanel">
            <div class="admin-card">
                <p class="text-muted">Manage homepage statistics here.</p>
                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Icon</th>
                                <th>Number</th>
                                <th>Label</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stats as $s): ?>
                            <tr>
                                <td><i class="bi <?php echo $s['icon']; ?> text-primary"></i></td>
                                <td><span class="fw-bold"><?php echo $s['number']; ?></span></td>
                                <td><?php echo $s['label']; ?></td>
                                <td><button class="btn btn-sm btn-link text-primary"><i class="bi bi-pencil"></i></button></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .nav-pills .nav-link { color: var(--text-muted); background: var(--card-bg); border: 1px solid var(--border-color); }
    .nav-pills .nav-link.active { background: var(--primary-color); color: white; border-color: var(--primary-color); }
</style>

<?php include '../includes/footer.php'; ?>
