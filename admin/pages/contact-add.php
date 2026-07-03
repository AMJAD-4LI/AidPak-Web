<?php
$pageTitle = 'Add Contact Card';
require_once '../includes/header.php';

$db = new Database();
$conn = $db->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $value_text = $_POST['value_text'];
    $button_text = $_POST['button_text'];
    $button_link = $_POST['button_link'];
    $icon_class = $_POST['icon_class'];
    $sort_order = (int)$_POST['sort_order'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    $stmt = $conn->prepare("INSERT INTO contact_info (title, description, value_text, button_text, button_link, icon_class, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssii", $title, $description, $value_text, $button_text, $button_link, $icon_class, $sort_order, $is_active);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Contact card added successfully.";
        header("Location: contacts.php");
        exit();
    } else {
        $error = "Error adding card: " . $conn->error;
    }
    $stmt->close();
}
?>

<div class="page-header">
    <div class="header-content">
        <h1 class="page-title">Add Contact Card</h1>
        <p class="page-subtitle">Create a new contact information card.</p>
    </div>
    <div class="header-actions">
        <a href="contacts.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
</div>

<?php if (isset($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form action="" method="POST" class="admin-form">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" placeholder="e.g. Emergency Call" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Icon Class (Bootstrap Icons) *</label>
                    <input type="text" name="icon_class" class="form-control" placeholder="e.g. bi-telephone-fill" required>
                    <small class="text-muted">Example: bi-telephone-fill, bi-envelope-fill, bi-geo-alt-fill</small>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2" placeholder="Brief explanation of this contact method"></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Value/Display Text</label>
                    <input type="text" name="value_text" class="form-control" placeholder="e.g. 1122 or support@aidpak.com">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Button Text</label>
                    <input type="text" name="button_text" class="form-control" placeholder="e.g. Call 1122">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Button Link</label>
                    <input type="text" name="button_link" class="form-control" placeholder="e.g. tel:1122 or mailto:info@aidpak.pk">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" checked>
                    <span class="form-check-label">Active (Visible on site)</span>
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Contact Card</button>
                <a href="contacts.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
