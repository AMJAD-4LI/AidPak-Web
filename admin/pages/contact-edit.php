<?php
$pageTitle = 'Edit Contact Card';
require_once '../includes/header.php';

$db = new Database();
$conn = $db->getConnection();

if (!isset($_GET['id'])) {
    header("Location: contacts.php");
    exit();
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM contact_info WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$card = $result->fetch_assoc();
$stmt->close();

if (!$card) {
    header("Location: contacts.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $value_text = $_POST['value_text'];
    $button_text = $_POST['button_text'];
    $button_link = $_POST['button_link'];
    $icon_class = $_POST['icon_class'];
    $sort_order = (int)$_POST['sort_order'];
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE contact_info SET title = ?, description = ?, value_text = ?, button_text = ?, button_link = ?, icon_class = ?, sort_order = ?, is_active = ? WHERE id = ?");
    $stmt->bind_param("ssssssiii", $title, $description, $value_text, $button_text, $button_link, $icon_class, $sort_order, $is_active, $id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Contact card updated successfully.";
        header("Location: contacts.php");
        exit();
    } else {
        $error = "Error updating card: " . $conn->error;
    }
    $stmt->close();
}
?>

<div class="page-header">
    <div class="header-content">
        <h1 class="page-title">Edit Contact Card</h1>
        <p class="page-subtitle">Update the details for "<?php echo htmlspecialchars($card['title']); ?>".</p>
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
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($card['title']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Icon Class (Bootstrap Icons) *</label>
                    <input type="text" name="icon_class" class="form-control" value="<?php echo htmlspecialchars($card['icon_class']); ?>" required>
                    <small class="text-muted">Example: bi-telephone-fill, bi-envelope-fill, bi-geo-alt-fill</small>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="2"><?php echo htmlspecialchars($card['description']); ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Value/Display Text</label>
                    <input type="text" name="value_text" class="form-control" value="<?php echo htmlspecialchars($card['value_text']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?php echo $card['sort_order']; ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Button Text</label>
                    <input type="text" name="button_text" class="form-control" value="<?php echo htmlspecialchars($card['button_text']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Button Link</label>
                    <input type="text" name="button_link" class="form-control" value="<?php echo htmlspecialchars($card['button_link']); ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" <?php echo $card['is_active'] ? 'checked' : ''; ?>>
                    <span class="form-check-label">Active (Visible on site)</span>
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Contact Card</button>
                <a href="contacts.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
