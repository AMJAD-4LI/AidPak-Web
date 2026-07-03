<?php
$pageTitle = 'Edit Emergency Card';
require_once '../includes/auth.php';
$auth = new Auth();
$auth->requireLogin();

$db = new Database();
$conn = $db->getConnection();

if (!isset($_GET['id'])) {
    header("Location: emergency-cards.php");
    exit();
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM emergency_help_cards WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$card = $result->fetch_assoc();
$stmt->close();

if (!$card) {
    header("Location: emergency-cards.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $subtitle = $_POST['subtitle'];
    $button_text = $_POST['button_text'];
    $button_link = $_POST['button_link'];
    $icon_class = $_POST['icon_class'];
    $bg_color = $_POST['bg_color'];
    $border_color = $_POST['border_color'];
    $bg_opacity = $_POST['bg_opacity'];
    $sort_order = (int)$_POST['sort_order'];
    $onclick_event = !empty($_POST['onclick_event']) ? $_POST['onclick_event'] : null;
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    $stmt = $conn->prepare("UPDATE emergency_help_cards SET title = ?, subtitle = ?, button_text = ?, button_link = ?, icon_class = ?, bg_color = ?, border_color = ?, bg_opacity = ?, sort_order = ?, onclick_event = ?, is_active = ? WHERE id = ?");
    $stmt->bind_param("ssssssssisii", $title, $subtitle, $button_text, $button_link, $icon_class, $bg_color, $border_color, $bg_opacity, $sort_order, $onclick_event, $is_active, $id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Emergency card updated successfully.";
        header("Location: emergency-cards.php");
        exit();
    } else {
        $error = "Error updating card: " . $conn->error;
    }
    $stmt->close();
}

require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="header-content">
        <h1 class="page-title">Edit Emergency Card</h1>
        <p class="page-subtitle">Update details for "<?php echo htmlspecialchars($card['title']); ?>".</p>
    </div>
    <div class="header-actions">
        <a href="emergency-cards.php" class="btn btn-secondary">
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
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Subtitle/Description</label>
                <textarea name="subtitle" class="form-control" rows="2"><?php echo htmlspecialchars($card['subtitle']); ?></textarea>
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

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Background Color (Hex)</label>
                    <input type="color" name="bg_color" class="form-control form-control-color" value="<?php echo $card['bg_color']; ?>" style="width: 100%;">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Border Color (RGBA)</label>
                    <input type="text" name="border_color" class="form-control" value="<?php echo htmlspecialchars($card['border_color']); ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Background Opacity</label>
                    <input type="text" name="bg_opacity" class="form-control" value="<?php echo htmlspecialchars($card['bg_opacity']); ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Onclick Event (Javascript)</label>
                    <input type="text" name="onclick_event" class="form-control" value="<?php echo htmlspecialchars($card['onclick_event']); ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?php echo $card['sort_order']; ?>">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-check">
                    <input type="checkbox" name="is_active" class="form-check-input" <?php echo $card['is_active'] ? 'checked' : ''; ?>>
                    <span class="form-check-label">Active (Visible on site)</span>
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Emergency Card</button>
                <a href="emergency-cards.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
