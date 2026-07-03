<?php
$pageTitle = 'Emergency Cards';
require_once '../includes/auth.php';
$auth = new Auth();
$auth->requireLogin();

$db = new Database();
$conn = $db->getConnection();

// Handle Enable/Disable (Must be before header inclusion)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];
    $status = ($action === 'enable') ? 1 : 0;
    
    $stmt = $conn->prepare("UPDATE emergency_help_cards SET is_active = ? WHERE id = ?");
    $stmt->bind_param("ii", $status, $id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Emergency card updated successfully.";
    } else {
        $_SESSION['error_message'] = "Error updating card.";
    }
    $stmt->close();
    header("Location: emergency-cards.php");
    exit();
}

require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="header-content">
        <h1 class="page-title">Emergency Cards</h1>
        <p class="page-subtitle">Manage the "Quick Help" cards displayed on the Contact Us page.</p>
    </div>
    <div class="header-actions">
        <a href="emergency-card-add.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Emergency Card
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 80px;">Order</th>
                        <th style="width: 100px;">Icon</th>
                        <th>Emergency Card Details</th>
                        <th>Status</th>
                        <th style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM emergency_help_cards ORDER BY sort_order ASC";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0):
                        while($row = $result->fetch_assoc()):
                            $statusClass = $row['is_active'] ? 'published' : 'draft';
                            $statusText = $row['is_active'] ? 'Active' : 'Inactive';
                    ?>
                    <tr>
                        <td>
                            <span class="order-number">#<?php echo $row['sort_order']; ?></span>
                        </td>
                        <td>
                            <div class="contact-icon-preview" style="width: 45px; height: 45px; background: <?php echo $row['bg_color']; ?>; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white;">
                                <i class="bi <?php echo htmlspecialchars($row['icon_class']); ?>" style="font-size: 1.4rem;"></i>
                            </div>
                        </td>
                        <td>
                            <div class="guide-info">
                                <h4 style="margin: 0; font-size: 1rem; font-weight: 600; color: var(--text-primary);">
                                    <?php echo htmlspecialchars($row['title']); ?>
                                </h4>
                                <p style="margin: 4px 0 0; font-size: 0.85rem; color: var(--text-muted);">
                                    <?php echo htmlspecialchars($row['subtitle']); ?>
                                </p>
                                <small style="display: block; margin-top: 5px; color: #60a5fa;">
                                    Link: <?php echo htmlspecialchars($row['button_link']); ?>
                                </small>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $statusClass; ?>">
                                <?php echo $statusText; ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="emergency-card-edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-secondary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if ($row['is_active']): ?>
                                    <a href="emergency-cards.php?action=disable&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary" title="Disable">
                                        <i class="fas fa-eye-slash"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="emergency-cards.php?action=enable&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary" title="Enable">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                <?php endif; ?>
                                <a href="emergency-card-delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this emergency card?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="5" class="text-center">
                            <div class="empty-state" style="padding: 40px; text-align: center;">
                                <i class="fas fa-ambulance" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem; display: block;"></i>
                                <p style="color: var(--text-muted);">No emergency cards found.</p>
                                <a href="emergency-card-add.php" class="btn btn-primary mt-3">Create First Card</a>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.order-number {
    font-weight: 700;
    color: var(--text-muted);
    font-family: monospace;
    font-size: 1.1rem;
}
.table-container {
    overflow-x: auto;
}
.status-badge.status-published {
    background: rgba(16, 185, 129, 0.1);
    color: #10b981;
}
.status-badge.status-draft {
    background: rgba(156, 163, 175, 0.1);
    color: #9ca3af;
}
.action-buttons .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    padding: 0;
}
</style>

<?php require_once '../includes/footer.php'; ?>
