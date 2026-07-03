<?php
$pageTitle = 'Support Tickets Management';
require_once '../includes/header.php';

require_once __DIR__ . '/../../config/database.php';
$db = new Database();
$conn = $db->getConnection();

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $user_id = $_POST['user_id'] ?? null;
                $subject = $_POST['subject'] ?? '';
                $message = $_POST['message'] ?? '';
                $priority = $_POST['priority'] ?? 'medium';
                $status = $_POST['status'] ?? 'open';
                
                // Generate ticket ID
                $ticket_id = 'TKT' . date('Y') . str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
                
                $stmt = $conn->prepare("INSERT INTO support_tickets (ticket_id, user_id, subject, message, priority, status) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("sissss", $ticket_id, $user_id, $subject, $message, $priority, $status);
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Support ticket created successfully!";
                } else {
                    $_SESSION['error_message'] = "Error creating support ticket.";
                }
                header("Location: support-tickets.php");
                exit();
                break;
                
            case 'edit':
                $id = $_POST['id'] ?? 0;
                $subject = $_POST['subject'] ?? '';
                $message = $_POST['message'] ?? '';
                $priority = $_POST['priority'] ?? 'medium';
                $status = $_POST['status'] ?? 'open';
                $admin_reply = $_POST['admin_reply'] ?? '';
                
                $stmt = $conn->prepare("UPDATE support_tickets SET subject = ?, message = ?, priority = ?, status = ?, admin_reply = ? WHERE id = ?");
                $stmt->bind_param("sssssi", $subject, $message, $priority, $status, $admin_reply, $id);
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Support ticket updated successfully!";
                } else {
                    $_SESSION['error_message'] = "Error updating support ticket.";
                }
                header("Location: support-tickets.php");
                exit();
                break;
                
            case 'delete':
                $id = $_POST['id'] ?? 0;
                $stmt = $conn->prepare("DELETE FROM support_tickets WHERE id = ?");
                $stmt->bind_param("i", $id);
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Support ticket deleted successfully!";
                } else {
                    $_SESSION['error_message'] = "Error deleting support ticket.";
                }
                header("Location: support-tickets.php");
                exit();
                break;
        }
    }
}

// Get support tickets with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

$search = $_GET['search'] ?? '';
$statusFilter = $_GET['status'] ?? '';
$priorityFilter = $_GET['priority'] ?? '';

$whereClause = "WHERE 1=1";
$params = [];
$types = "";

if (!empty($search)) {
    $whereClause .= " AND (st.subject LIKE ? OR st.message LIKE ? OR st.ticket_id LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= "sss";
}

if (!empty($statusFilter)) {
    $whereClause .= " AND st.status = ?";
    $params[] = $statusFilter;
    $types .= "s";
}

if (!empty($priorityFilter)) {
    $whereClause .= " AND st.priority = ?";
    $params[] = $priorityFilter;
    $types .= "s";
}

// Get total count
$countQuery = "SELECT COUNT(*) as total FROM support_tickets st $whereClause";
$stmt = $conn->prepare($countQuery);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$totalRecords = $stmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRecords / $perPage);

// Get tickets
$query = "SELECT st.*, u.full_name as user_name, u.email as user_email FROM support_tickets st LEFT JOIN admin_users u ON st.user_id = u.id $whereClause ORDER BY st.created_at DESC LIMIT $perPage OFFSET $offset";
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$tickets = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Get users for dropdown
$users = [];
$result = $conn->query("SELECT id, full_name as name, email FROM admin_users ORDER BY full_name");
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
?>

<div class="page-header">
    <div class="header-content">
        <h1 class="page-title">Support Tickets</h1>
        <p class="page-subtitle">Manage user support requests and inquiries</p>
    </div>
    <div class="header-actions">
        <button class="btn btn-primary" onclick="openModal('addTicketModal')">
            <i class="fas fa-plus"></i> Create Ticket
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="stats-grid mb-4">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-ticket-alt"></i>
        </div>
        <div class="stat-value"><?php 
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM support_tickets WHERE status = 'open'");
            $stmt->execute();
            echo $stmt->get_result()->fetch_assoc()['count']; 
        ?></div>
        <div class="stat-label">Open Tickets</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-value"><?php 
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM support_tickets WHERE status = 'in_progress'");
            $stmt->execute();
            echo $stmt->get_result()->fetch_assoc()['count']; 
        ?></div>
        <div class="stat-label">In Progress</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-value"><?php 
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM support_tickets WHERE status = 'closed'");
            $stmt->execute();
            echo $stmt->get_result()->fetch_assoc()['count']; 
        ?></div>
        <div class="stat-label">Closed Today</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon danger">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stat-value"><?php 
            $stmt = $conn->prepare("SELECT COUNT(*) as count FROM support_tickets WHERE priority = 'high' AND status != 'closed'");
            $stmt->execute();
            echo $stmt->get_result()->fetch_assoc()['count']; 
        ?></div>
        <div class="stat-label">High Priority</div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="filter-form">
            <div class="filter-row">
                <div class="filter-group">
                    <input type="text" name="search" placeholder="Search tickets..." value="<?php echo htmlspecialchars($search); ?>" class="form-control">
                </div>
                <div class="filter-group">
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="open" <?php echo $statusFilter == 'open' ? 'selected' : ''; ?>>Open</option>
                        <option value="in_progress" <?php echo $statusFilter == 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                        <option value="closed" <?php echo $statusFilter == 'closed' ? 'selected' : ''; ?>>Closed</option>
                    </select>
                </div>
                <div class="filter-group">
                    <select name="priority" class="form-control">
                        <option value="">All Priority</option>
                        <option value="low" <?php echo $priorityFilter == 'low' ? 'selected' : ''; ?>>Low</option>
                        <option value="medium" <?php echo $priorityFilter == 'medium' ? 'selected' : ''; ?>>Medium</option>
                        <option value="high" <?php echo $priorityFilter == 'high' ? 'selected' : ''; ?>>High</option>
                    </select>
                </div>
                <div class="filter-group">
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="support-tickets.php" class="btn btn-outline-secondary">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tickets Table -->
<div class="card">
    <div class="card-body">
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ticket ID</th>
                        <th>Subject</th>
                        <th>User</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($tickets)): ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                <div class="empty-state">
                                    <i class="fas fa-ticket-alt"></i>
                                    <p>No tickets found</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($tickets as $ticket): ?>
                            <tr>
                                <td>
                                    <span class="ticket-id">
                                        <?php echo htmlspecialchars($ticket['ticket_id']); ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="ticket-subject">
                                        <h4><?php echo htmlspecialchars($ticket['subject']); ?></h4>
                                        <p><?php echo htmlspecialchars(substr($ticket['message'], 0, 100)); ?>...</p>
                                    </div>
                                </td>
                                <td>
                                    <div class="user-info">
                                        <div class="user-avatar">
                                            <?php echo strtoupper(substr($ticket['user_name'] ?: 'Unknown', 0, 2)); ?>
                                        </div>
                                        <div>
                                            <h4><?php echo htmlspecialchars($ticket['user_name'] ?: 'Anonymous'); ?></h4>
                                            <span class="user-email"><?php echo htmlspecialchars($ticket['user_email'] ?: ''); ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="priority-badge priority-<?php echo $ticket['priority']; ?>">
                                        <?php echo ucfirst($ticket['priority']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $ticket['status']; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $ticket['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($ticket['created_at'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-sm btn-secondary" onclick="editTicket(<?php echo htmlspecialchars(json_encode($ticket)); ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteTicket(<?php echo $ticket['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&status=<?php echo urlencode($statusFilter); ?>&priority=<?php echo urlencode($priorityFilter); ?>" 
                       class="pagination-link <?php echo $i == $page ? 'active' : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add/Edit Ticket Modal -->
<div class="modal" id="ticketModal">
    <div class="modal-overlay" onclick="closeModal('ticketModal')"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" id="modalTitle">Create Support Ticket</h3>
            <button class="modal-close" onclick="closeModal('ticketModal')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <form id="ticketForm" method="POST">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="ticketId">
                
                <div class="form-group">
                    <label class="form-label">User</label>
                    <select name="user_id" class="form-control">
                        <option value="">Select User (Optional)</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['name']); ?> (<?php echo htmlspecialchars($user['email']); ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Subject *</label>
                    <input type="text" name="subject" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Message *</label>
                    <textarea name="message" class="form-control" rows="4" required></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-control">
                        <option value="low">Low</option>
                        <option value="medium" selected>Medium</option>
                        <option value="high">High</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="open">Open</option>
                        <option value="in_progress">In Progress</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
                
                <div class="form-group" id="adminReplyGroup" style="display: none;">
                    <label class="form-label">Admin Reply</label>
                    <textarea name="admin_reply" class="form-control" rows="3"></textarea>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('ticketModal')">Cancel</button>
            <button type="submit" form="ticketForm" class="btn btn-primary">Save Ticket</button>
        </div>
    </div>
</div>

<style>
.ticket-id {
    background: rgba(59, 130, 246, 0.1);
    color: var(--primary-color);
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    font-family: monospace;
}

.ticket-subject h4 {
    margin: 0 0 0.5rem 0;
    color: var(--text-primary);
    font-weight: 600;
}

.ticket-subject p {
    margin: 0;
    color: var(--text-muted);
    font-size: 0.9rem;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.user-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 0.8rem;
}

.user-info h4 {
    margin: 0 0 0.25rem 0;
    color: var(--text-primary);
    font-weight: 600;
    font-size: 0.9rem;
}

.user-email {
    color: var(--text-muted);
    font-size: 0.8rem;
}

.priority-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
}

.priority-low {
    background: rgba(16, 185, 129, 0.1);
    color: var(--success-color);
}

.priority-medium {
    background: rgba(245, 158, 11, 0.1);
    color: var(--warning-color);
}

.priority-high {
    background: rgba(239, 68, 68, 0.1);
    color: var(--danger-color);
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.filter-row {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 1rem;
    align-items: end;
}

.filter-group {
    display: flex;
    gap: 0.5rem;
}

.pagination {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
    margin-top: 2rem;
}

.pagination-link {
    padding: 0.5rem 0.75rem;
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 8px;
    color: var(--text-secondary);
    text-decoration: none;
    transition: all 0.3s ease;
}

.pagination-link:hover {
    background: rgba(59, 130, 246, 0.1);
    color: var(--primary-color);
}

.pagination-link.active {
    background: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

@media (max-width: 768px) {
    .filter-row {
        grid-template-columns: 1fr;
    }
    
    .filter-group {
        flex-direction: column;
    }
    
    .user-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
}
</style>

<script>
function openModal(modalId) {
    document.getElementById(modalId).classList.add('show');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('show');
    document.getElementById('ticketForm').reset();
    document.getElementById('adminReplyGroup').style.display = 'none';
}

function editTicket(ticket) {
    document.getElementById('modalTitle').textContent = 'Edit Support Ticket';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('ticketId').value = ticket.id;
    document.querySelector('select[name="user_id"]').value = ticket.user_id || '';
    document.querySelector('input[name="subject"]').value = ticket.subject;
    document.querySelector('textarea[name="message"]').value = ticket.message;
    document.querySelector('select[name="priority"]').value = ticket.priority;
    document.querySelector('select[name="status"]').value = ticket.status;
    document.querySelector('textarea[name="admin_reply"]').value = ticket.admin_reply || '';
    
    // Show admin reply field for editing
    document.getElementById('adminReplyGroup').style.display = 'block';
    
    openModal('ticketModal');
}

function deleteTicket(id) {
    if (confirm('Are you sure you want to delete this support ticket?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = `
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="${id}">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>
