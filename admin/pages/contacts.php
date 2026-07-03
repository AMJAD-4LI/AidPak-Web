<?php
$pageTitle = 'Contact Information';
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
    
    $stmt = $conn->prepare("UPDATE contact_info SET is_active = ? WHERE id = ?");
    $stmt->bind_param("ii", $status, $id);
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Contact card updated successfully.";
    } else {
        $_SESSION['error_message'] = "Error updating card.";
    }
    $stmt->close();
    header("Location: contacts.php");
    exit();
}

require_once '../includes/header.php';
?>

<div class="page-header">
    <div class="header-content">
        <h1 class="page-title">Contact Information</h1>
        <p class="page-subtitle">Manage the contact cards displayed on the Contact Us page.</p>
    </div>
    <div class="header-actions">
        <a href="contact-add.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Card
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
                        <th>Card Details</th>
                        <th>Value/Text</th>
                        <th>Status</th>
                        <th style="width: 150px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM contact_info ORDER BY sort_order ASC";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0):
                        while($row = $result->fetch_assoc()):
                            // Determine status badge class
                            $statusClass = $row['is_active'] ? 'published' : 'draft';
                            $statusText = $row['is_active'] ? 'Active' : 'Inactive';
                    ?>
                    <tr>
                        <td>
                            <span class="order-number">#<?php echo $row['sort_order']; ?></span>
                        </td>
                        <td>
                            <div class="contact-icon-preview" style="width: 45px; height: 45px; background: rgba(59, 130, 246, 0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--primary-color);">
                                <i class="bi <?php echo htmlspecialchars($row['icon_class']); ?>" style="font-size: 1.4rem;"></i>
                            </div>
                        </td>
                        <td>
                            <div class="guide-info">
                                <h4 style="margin: 0; font-size: 1rem; font-weight: 600; color: var(--text-primary);">
                                    <?php echo htmlspecialchars($row['title']); ?>
                                </h4>
                                <p style="margin: 4px 0 0; font-size: 0.85rem; color: var(--text-muted);">
                                    <?php echo htmlspecialchars(substr($row['description'], 0, 80)); ?>...
                                </p>
                            </div>
                        </td>
                        <td>
                            <code style="background: rgba(0,0,0,0.2); padding: 4px 8px; border-radius: 6px; color: #60a5fa; font-size: 0.9rem;">
                                <?php echo htmlspecialchars($row['value_text']); ?>
                            </code>
                        </td>
                        <td>
                            <span class="status-badge status-<?php echo $statusClass; ?>">
                                <?php echo $statusText; ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="contact-edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-secondary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if ($row['is_active']): ?>
                                    <a href="contacts.php?action=disable&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-secondary" title="Disable">
                                        <i class="fas fa-eye-slash"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="contacts.php?action=enable&id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary" title="Enable">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                <?php endif; ?>
                                <a href="contact-delete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this contact card?')">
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
                        <td colspan="6" class="text-center">
                            <div class="empty-state" style="padding: 40px; text-align: center;">
                                <i class="fas fa-address-book" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem; display: block;"></i>
                                <p style="color: var(--text-muted);">No contact cards found.</p>
                                <a href="contact-add.php" class="btn btn-primary mt-3">Create First Card</a>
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
