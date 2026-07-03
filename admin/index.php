<?php
$pageTitle = 'Dashboard';
require_once 'includes/header.php';

require_once __DIR__ . '/../config/database.php';
$db = new Database();
$conn = $db->getConnection();

// Get dashboard statistics
$stats = [
    'total_users' => 0,
    'total_guides' => 0,
    'support_tickets' => 0,
    'emergency_contacts' => 0
];

// Fetch statistics
$result = $conn->query("SELECT COUNT(*) as count FROM admin_users");
$stats['total_users'] = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM guides");
$stats['total_guides'] = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM support_tickets WHERE status = 'open'");
$stats['support_tickets'] = $result->fetch_assoc()['count'];

$result = $conn->query("SELECT COUNT(*) as count FROM emergency_numbers WHERE status = 'active'");
$stats['emergency_contacts'] = $result->fetch_assoc()['count'];

// Get recent guides
$recent_guides = [];
$result = $conn->query("SELECT g.*, c.name as category_name FROM guides g LEFT JOIN categories c ON g.category_id = c.id ORDER BY g.created_at DESC LIMIT 5");
while ($row = $result->fetch_assoc()) {
    $recent_guides[] = $row;
}

// Get recent tickets
$recent_tickets = [];
$result = $conn->query("SELECT st.*, u.full_name as user_name FROM support_tickets st LEFT JOIN admin_users u ON st.user_id = u.id ORDER BY st.created_at DESC LIMIT 5");
while ($row = $result->fetch_assoc()) {
    $recent_tickets[] = $row;
}
?>

<div class="dashboard-header">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Welcome back! Here's what's happening with your AIDPAK platform today.</p>
</div>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon primary">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-value"><?php echo number_format($stats['total_users']); ?></div>
        <div class="stat-label">Total Users</div>
        <div class="stat-change positive">
            <i class="fas fa-arrow-up"></i> 12% from last month
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon success">
            <i class="fas fa-book-medical"></i>
        </div>
        <div class="stat-value"><?php echo number_format($stats['total_guides']); ?></div>
        <div class="stat-label">Total Guides</div>
        <div class="stat-change positive">
            <i class="fas fa-arrow-up"></i> 8% from last month
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon warning">
            <i class="fas fa-ticket-alt"></i>
        </div>
        <div class="stat-value"><?php echo number_format($stats['support_tickets']); ?></div>
        <div class="stat-label">Open Support Tickets</div>
        <div class="stat-change negative">
            <i class="fas fa-arrow-down"></i> 3% from last week
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon danger">
            <i class="fas fa-phone-alt"></i>
        </div>
        <div class="stat-value"><?php echo number_format($stats['emergency_contacts']); ?></div>
        <div class="stat-label">Emergency Contacts</div>
        <div class="stat-change positive">
            <i class="fas fa-arrow-up"></i> 2 new this week
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="charts-section">
    <div class="chart-row">
        <div class="chart-container">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">User Activity</h3>
                    <div class="chart-actions">
                        <select class="form-control form-control-sm" id="activityPeriod">
                            <option value="7">Last 7 days</option>
                            <option value="30">Last 30 days</option>
                            <option value="90">Last 90 days</option>
                        </select>
                    </div>
                </div>
                <div class="chart-content">
                    <canvas id="userActivityChart" height="100"></canvas>
                </div>
            </div>
        </div>
        
        <div class="chart-container">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Categories Distribution</h3>
                    <button class="btn btn-sm btn-secondary">
                        <i class="fas fa-download"></i> Export
                    </button>
                </div>
                <div class="chart-content">
                    <canvas id="categoriesChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity Section -->
<div class="recent-section">
    <div class="recent-row">
        <div class="recent-guides">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Guides</h3>
                    <a href="pages/guides.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-content">
                    <div class="recent-list">
                        <?php if (empty($recent_guides)): ?>
                            <div class="empty-state">
                                <i class="fas fa-book-medical"></i>
                                <p>No guides found</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($recent_guides as $guide): ?>
                                <div class="recent-item">
                                    <div class="recent-icon">
                                        <i class="fas fa-file-medical"></i>
                                    </div>
                                    <div class="recent-content">
                                        <h4><?php echo htmlspecialchars($guide['title']); ?></h4>
                                        <p class="recent-meta">
                                            <span class="category"><?php echo htmlspecialchars($guide['category_name'] ?? 'Uncategorized'); ?></span>
                                            <span class="date"><?php echo date('M j, Y', strtotime($guide['created_at'])); ?></span>
                                        </p>
                                    </div>
                                    <div class="recent-status">
                                        <span class="status-badge status-<?php echo $guide['status']; ?>">
                                            <?php echo ucfirst($guide['status']); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="recent-tickets">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Recent Support Tickets</h3>
                    <a href="pages/support-tickets.php" class="btn btn-sm btn-primary">View All</a>
                </div>
                <div class="card-content">
                    <div class="recent-list">
                        <?php if (empty($recent_tickets)): ?>
                            <div class="empty-state">
                                <i class="fas fa-ticket-alt"></i>
                                <p>No support tickets found</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($recent_tickets as $ticket): ?>
                                <div class="recent-item">
                                    <div class="recent-icon">
                                        <i class="fas fa-ticket-alt"></i>
                                    </div>
                                    <div class="recent-content">
                                        <h4><?php echo htmlspecialchars($ticket['subject']); ?></h4>
                                        <p class="recent-meta">
                                            <span class="user"><?php echo htmlspecialchars($ticket['user_name'] ?? 'Anonymous'); ?></span>
                                            <span class="date"><?php echo date('M j, Y', strtotime($ticket['created_at'])); ?></span>
                                        </p>
                                    </div>
                                    <div class="recent-status">
                                        <span class="status-badge status-<?php echo $ticket['status']; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $ticket['status'])); ?>
                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Quick Actions</h3>
        </div>
        <div class="card-content">
            <div class="action-grid">
                <a href="pages/guides.php?action=add" class="action-item">
                    <div class="action-icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <span>Add New Guide</span>
                </a>
                <a href="pages/categories.php?action=add" class="action-item">
                    <div class="action-icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <span>Add Category</span>
                </a>
                <a href="pages/emergency-numbers.php?action=add" class="action-item">
                    <div class="action-icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <span>Add Emergency Number</span>
                </a>
                <a href="pages/media.php" class="action-item">
                    <div class="action-icon">
                        <i class="fas fa-upload"></i>
                    </div>
                    <span>Upload Media</span>
                </a>
                <a href="pages/users.php" class="action-item">
                    <div class="action-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <span>Manage Users</span>
                </a>
                <a href="pages/settings.php" class="action-item">
                    <div class="action-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <span>Settings</span>
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* Dashboard specific styles */
.dashboard-header {
    margin-bottom: 2rem;
}

.page-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.page-subtitle {
    color: var(--text-muted);
    font-size: 1rem;
    margin: 0;
}

.stat-change {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    font-size: 0.8rem;
    margin-top: 0.5rem;
}

.stat-change.positive {
    color: var(--success-color);
}

.stat-change.negative {
    color: var(--danger-color);
}

.charts-section {
    margin-bottom: 2rem;
}

.chart-row {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 1.5rem;
}

.chart-container {
    min-height: 300px;
}

.chart-actions {
    display: flex;
    gap: 0.5rem;
}

.form-control-sm {
    padding: 0.5rem;
    font-size: 0.8rem;
}

.chart-content {
    padding: 1rem 0;
}

.recent-section {
    margin-bottom: 2rem;
}

.recent-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.5rem;
}

.recent-list {
    max-height: 400px;
    overflow-y: auto;
}

.recent-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    border-bottom: 1px solid var(--border-color);
    transition: all 0.3s ease;
}

.recent-item:hover {
    background: rgba(59, 130, 246, 0.05);
}

.recent-item:last-child {
    border-bottom: none;
}

.recent-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: rgba(59, 130, 246, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
    flex-shrink: 0;
}

.recent-content {
    flex: 1;
    min-width: 0;
}

.recent-content h4 {
    margin: 0 0 0.25rem 0;
    color: var(--text-primary);
    font-size: 0.9rem;
    font-weight: 600;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.recent-meta {
    display: flex;
    gap: 1rem;
    margin: 0;
    font-size: 0.8rem;
    color: var(--text-muted);
}

.recent-status {
    flex-shrink: 0;
}

.status-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.status-published {
    background: rgba(16, 185, 129, 0.1);
    color: var(--success-color);
}

.status-draft {
    background: rgba(245, 158, 11, 0.1);
    color: var(--warning-color);
}

.status-open {
    background: rgba(59, 130, 246, 0.1);
    color: var(--primary-color);
}

.status-in_progress {
    background: rgba(245, 158, 11, 0.1);
    color: var(--warning-color);
}

.status-closed {
    background: rgba(107, 114, 128, 0.1);
    color: var(--text-muted);
}

.empty-state {
    text-align: center;
    padding: 3rem 1rem;
    color: var(--text-muted);
}

.empty-state i {
    font-size: 3rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.quick-actions {
    margin-bottom: 2rem;
}

.action-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 1rem;
}

.action-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.75rem;
    padding: 1.5rem;
    background: rgba(59, 130, 246, 0.05);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    text-decoration: none;
    color: var(--text-secondary);
    transition: all 0.3s ease;
}

.action-item:hover {
    background: rgba(59, 130, 246, 0.1);
    border-color: var(--primary-color);
    color: var(--primary-color);
    transform: translateY(-2px);
}

.action-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
}

.action-item span {
    font-size: 0.9rem;
    font-weight: 500;
    text-align: center;
}

@media (max-width: 1024px) {
    .chart-row,
    .recent-row {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .action-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .recent-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
    
    .recent-meta {
        flex-direction: column;
        gap: 0.25rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?>
