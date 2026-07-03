<?php
require_once __DIR__ . '/../../config.php';
// Use the shared mysqli connection from config.php to avoid class name collisions.
// (config/database.php also defines a Database class, which can cause "Cannot declare class Database" fatals.)
if (!isset($conn) || !($conn instanceof mysqli)) {
    throw new RuntimeException('Database connection is not available.');
}

// Function to generate unique slug
function generateUniqueSlug($title, $conn, $excludeId = null) {
    $slug = strtolower(str_replace(' ', '-', $title));
    $slug = preg_replace('/[^a-z0-9-]/', '', $slug);
    $originalSlug = $slug;
    $counter = 1;
    
    while (true) {
        $sql = "SELECT id FROM guides WHERE slug = ?";
        $params = [$slug];
        
        // If editing, exclude current guide from check
        if ($excludeId) {
            $sql = "SELECT id FROM guides WHERE slug = ? AND id != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $conn->prepare($sql);
        if ($excludeId) {
            $stmt->bind_param("si", ...$params);
        } else {
            $stmt->bind_param("s", ...$params);
        }
        $stmt->execute();
        
        if ($stmt->get_result()->num_rows == 0) {
            return $slug;
        }
        
        $slug = $originalSlug . '-' . $counter;
        $counter++;
    }
}

// Handle AJAX request for getting guide data
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get') {
    $id = $_GET['id'] ?? 0;
    $stmt = $conn->prepare("SELECT * FROM guides WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $guide = $stmt->get_result()->fetch_assoc();
    
    header('Content-Type: application/json');
    echo json_encode($guide);
    exit();
}

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $title = $_POST['title'] ?? '';
                $category_id = $_POST['category_id'] ?? null;
                $description = $_POST['description'] ?? '';
                $steps = json_encode($_POST['steps'] ?? []);
                $video_url_en = $_POST['video_url_en'] ?? '';
                $video_url_ur = $_POST['video_url_ur'] ?? '';
                $important_notes_en = $_POST['important_notes_en'] ?? '';
                $important_notes_ur = $_POST['important_notes_ur'] ?? '';
                $status = $_POST['status'] ?? 'inactive';
                
                // Handle image upload (store RELATIVE path in DB)
                $image = '';
                if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, ALLOWED_FILE_TYPES, true) && $_FILES['image']['size'] <= MAX_FILE_SIZE) {
                        $projectRoot = realpath(__DIR__ . '/../../');
                        $uploadDirAbs = $projectRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, GUIDE_UPLOAD_DIR);
                        if (!is_dir($uploadDirAbs)) {
                            @mkdir($uploadDirAbs, 0775, true);
                        }
                        $fileName = 'guide_' . uniqid() . '.' . $ext;
                        $uploadFileAbs = $uploadDirAbs . DIRECTORY_SEPARATOR . $fileName;
                        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFileAbs)) {
                            $image = GUIDE_UPLOAD_DIR . $fileName;
                        }
                    }
                }
                
                $slug = generateUniqueSlug($title, $conn);
                
                $stmt = $conn->prepare("INSERT INTO guides (title, slug, category_id, description, steps, image, video_url_en, video_url_ur, important_notes_en, important_notes_ur, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssissssssss", $title, $slug, $category_id, $description, $steps, $image, $video_url_en, $video_url_ur, $important_notes_en, $important_notes_ur, $status);
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Guide added successfully!";
                } else {
                    $_SESSION['error_message'] = "Error adding guide.";
                }
                header("Location: guides.php");
                exit();
                break;
                
            case 'edit':
                $id = $_POST['id'] ?? 0;
                $title = $_POST['title'] ?? '';
                $category_id = $_POST['category_id'] ?? null;
                $description = $_POST['description'] ?? '';
                $steps = json_encode($_POST['steps'] ?? []);
                $video_url_en = $_POST['video_url_en'] ?? '';
                $video_url_ur = $_POST['video_url_ur'] ?? '';
                $important_notes_en = $_POST['important_notes_en'] ?? '';
                $important_notes_ur = $_POST['important_notes_ur'] ?? '';
                $status = $_POST['status'] ?? 'inactive';
                
                // Generate unique slug for edit
                $slug = generateUniqueSlug($title, $conn, $id);
                
                // Default update (no image change)
                $stmt = $conn->prepare("UPDATE guides SET title = ?, slug = ?, category_id = ?, description = ?, steps = ?, video_url_en = ?, video_url_ur = ?, important_notes_en = ?, important_notes_ur = ?, status = ? WHERE id = ?");
                $stmt->bind_param("ssisssssssi", $title, $slug, $category_id, $description, $steps, $video_url_en, $video_url_ur, $important_notes_en, $important_notes_ur, $status, $id);

                // Optional: replace image (store RELATIVE path in DB)
                if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
                    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                    if (in_array($ext, ALLOWED_FILE_TYPES, true) && $_FILES['image']['size'] <= MAX_FILE_SIZE) {
                        $projectRoot = realpath(__DIR__ . '/../../');
                        $uploadDirAbs = $projectRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, GUIDE_UPLOAD_DIR);
                        if (!is_dir($uploadDirAbs)) {
                            @mkdir($uploadDirAbs, 0775, true);
                        }

                        $fileName = 'guide_' . uniqid() . '.' . $ext;
                        $uploadFileAbs = $uploadDirAbs . DIRECTORY_SEPARATOR . $fileName;

                        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadFileAbs)) {
                            $image = GUIDE_UPLOAD_DIR . $fileName;

                            // Delete old image if exists
                            $oldImageQuery = $conn->prepare("SELECT image FROM guides WHERE id = ?");
                            $oldImageQuery->bind_param("i", $id);
                            $oldImageQuery->execute();
                            $oldImage = $oldImageQuery->get_result()->fetch_assoc()['image'] ?? '';
                            if ($oldImage) {
                                $oldAbs = $projectRoot . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($oldImage, '/\\'));
                                if (file_exists($oldAbs)) {
                                    @unlink($oldAbs);
                                }
                            }

                            $stmt = $conn->prepare("UPDATE guides SET title = ?, slug = ?, category_id = ?, description = ?, steps = ?, image = ?, video_url_en = ?, video_url_ur = ?, important_notes_en = ?, important_notes_ur = ?, status = ? WHERE id = ?");
                            $stmt->bind_param("ssissssssssi", $title, $slug, $category_id, $description, $steps, $image, $video_url_en, $video_url_ur, $important_notes_en, $important_notes_ur, $status, $id);
                        }
                    }
                }
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Guide updated successfully!";
                } else {
                    $_SESSION['error_message'] = "Error updating guide.";
                }
                header("Location: guides.php");
                exit();
                break;
                
            case 'delete':
                $id = $_POST['id'] ?? 0;
                $stmt = $conn->prepare("DELETE FROM guides WHERE id = ?");
                $stmt->bind_param("i", $id);
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Guide deleted successfully!";
                } else {
                    $_SESSION['error_message'] = "Error deleting guide.";
                }
                header("Location: guides.php");
                exit();
                break;
        }
    }
}

// Set page title and include header after all processing
$pageTitle = 'Guides Management';
require_once '../includes/header.php';

// Get categories for dropdown
$categories = [];
$result = $conn->query("SELECT * FROM categories ORDER BY name");
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

// Get guides with pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

$search = $_GET['search'] ?? '';
$categoryFilter = $_GET['category'] ?? '';
$statusFilter = $_GET['status'] ?? '';

$whereClause = "WHERE 1=1";
$params = [];
$types = "";

if (!empty($search)) {
    $whereClause .= " AND (g.title LIKE ? OR g.description LIKE ?)";
    $searchParam = "%$search%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $types .= "ss";
}

if (!empty($categoryFilter)) {
    $whereClause .= " AND g.category_id = ?";
    $params[] = $categoryFilter;
    $types .= "i";
}

if (!empty($statusFilter)) {
    $whereClause .= " AND g.status = ?";
    $params[] = $statusFilter;
    $types .= "s";
}

// Get total count
$countQuery = "SELECT COUNT(*) as total FROM guides g $whereClause";
$stmt = $conn->prepare($countQuery);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$totalRecords = $stmt->get_result()->fetch_assoc()['total'];
$totalPages = ceil($totalRecords / $perPage);

// Get guides
$query = "SELECT g.*, c.name as category_name FROM guides g LEFT JOIN categories c ON g.category_id = c.id $whereClause ORDER BY g.created_at DESC LIMIT $perPage OFFSET $offset";
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$guides = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<div class="page-header">
    <div class="header-content">
        <h1 class="page-title">Guides Management</h1>
        <p class="page-subtitle">Manage first aid guides and tutorials</p>
    </div>
    <div class="header-actions">
        <button class="btn btn-primary" onclick="showGuideForm()">
            <i class="fas fa-plus"></i> Add New Guide
        </button>
    </div>
</div>

<!-- Guides List Section -->
<div id="guidesListSection" class="content-section">
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="filter-form">
                <div class="filter-row">
                    <div class="filter-group">
                        <input type="text" name="search" placeholder="Search guides..." value="<?php echo htmlspecialchars($search); ?>" class="form-control">
                    </div>
                    <div class="filter-group">
                        <select name="category" class="form-control">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>" <?php echo $categoryFilter == $category['id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($category['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="filter-group">
                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="active" <?php echo $statusFilter == 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo $statusFilter == 'inactive' ? 'selected' : ''; ?>>Non Active</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <button type="submit" class="btn btn-secondary">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="guides.php" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i> Clear
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Guides Table -->
    <div class="card">
        <div class="card-body">
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($guides)): ?>
                            <tr>
                                <td colspan="7" class="text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-book-medical"></i>
                                        <p>No guides found</p>
                                    </div>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($guides as $guide): ?>
                                <tr>
                                    <td>
                                        <?php if ($guide['image']): ?>
                                            <img src="<?php echo htmlspecialchars(buildAppUrl($guide['image'])); ?>" alt="Guide" class="guide-thumbnail" onerror="this.src='<?php echo htmlspecialchars(buildAppUrl(NO_IMAGE_PATH)); ?>'">
                                        <?php else: ?>
                                            <div class="guide-placeholder">
                                                <i class="fas fa-image"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="guide-info">
                                            <h4><?php echo htmlspecialchars($guide['title']); ?></h4>
                                            <p><?php echo htmlspecialchars(substr($guide['description'], 0, 100)); ?>...</p>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="category-badge">
                                            <?php echo htmlspecialchars($guide['category_name'] ?? 'Uncategorized'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo $guide['status']; ?>">
                                            <?php echo ucfirst($guide['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo number_format($guide['views']); ?></td>
                                    <td><?php echo date('M j, Y', strtotime($guide['created_at'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button class="btn btn-sm btn-secondary" onclick="editGuide(<?php echo $guide['id']; ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="deleteGuide(<?php echo $guide['id']; ?>)">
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
                        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&category=<?php echo urlencode($categoryFilter); ?>&status=<?php echo urlencode($statusFilter); ?>" 
                           class="pagination-link <?php echo $i == $page ? 'active' : ''; ?>">
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Guide Form Section -->
<div id="guideFormSection" class="content-section" style="display: none;">
    <div class="form-header">
        <div class="form-header-content">
            <h2 class="form-title" id="formTitle">Add New Guide</h2>
            <p class="form-subtitle">Fill in the details below to create a new guide</p>
        </div>
        <div class="form-header-actions">
            <button class="btn btn-outline-secondary" onclick="showGuidesList()">
                <i class="fas fa-arrow-left"></i> Back to List
            </button>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form id="guideForm" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="guideId">
                
                <div class="form-group">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-control">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>"><?php echo htmlspecialchars($category['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"></textarea>
                </div>
                
                <div class="form-section">
                    <h4 class="section-title">Video URLs</h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">English Video URL (YouTube)</label>
                            <input type="url" name="video_url_en" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Urdu Video URL (YouTube)</label>
                            <input type="url" name="video_url_ur" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h4 class="section-title">Steps</h4>
                    <div id="stepsContainer">
                        <div class="step-card" data-step="1">
                            <div class="step-header">
                                <span class="step-number">Step 1</span>
                                <button type="button" class="btn btn-sm btn-danger" onclick="removeStep(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <div class="step-content">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">Step Title (English)</label>
                                        <input type="text" name="steps[0][title_en]" class="form-control" placeholder="Enter step title in English...">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Step Title (Urdu)</label>
                                        <input type="text" name="steps[0][title_ur]" class="form-control" placeholder="Enter step title in Urdu...">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">Step Description (English)</label>
                                        <textarea name="steps[0][description_en]" class="form-control" rows="3" placeholder="Enter step description in English..."></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Step Description (Urdu)</label>
                                        <textarea name="steps[0][description_ur]" class="form-control" rows="3" placeholder="Enter step description in Urdu..."></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary" onclick="addStep()">
                        <i class="fas fa-plus"></i> Add Step
                    </button>
                </div>
                
                <div class="form-section">
                    <h4 class="section-title">Important Information</h4>
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Important Notes (English)</label>
                            <textarea name="important_notes_en" class="form-control" rows="4" placeholder="Enter important notes in English..."></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Important Notes (Urdu)</label>
                            <textarea name="important_notes_ur" class="form-control" rows="4" placeholder="Enter important notes in Urdu..."></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Image</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="inactive">Non Active</option>
                        <option value="active">Active</option>
                    </select>
                </div>
            <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="showGuidesList()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Guide</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Guides specific styles */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
    gap: 1rem;
}

/* Content Section Toggle */
.content-section {
    opacity: 1;
    transform: translateY(0);
    transition: all 0.3s ease;
}

.content-section.hidden {
    opacity: 0;
    transform: translateY(20px);
    pointer-events: none;
    position: absolute;
    width: 100%;
}

/* Form Header */
.form-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 12px;
}

.form-header-content h2 {
    color: var(--text-primary);
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0 0 0.5rem 0;
}

.form-header-content p {
    color: var(--text-muted);
    margin: 0;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 1px solid var(--border-color);
}

/* Smooth transitions */
.fade-enter {
    opacity: 0;
    transform: translateY(20px);
}

.fade-enter-active {
    opacity: 1;
    transform: translateY(0);
    transition: all 0.3s ease;
}

.fade-exit {
    opacity: 1;
    transform: translateY(0);
}

.fade-exit-active {
    opacity: 0;
    transform: translateY(-20px);
    transition: all 0.3s ease;
}

.header-content h1 {
    font-size: 1.8rem;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 0.5rem;
}

.header-content p {
    color: var(--text-muted);
    margin: 0;
}

.filter-form {
    margin: 0;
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

.guide-thumbnail {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.guide-placeholder {
    width: 60px;
    height: 60px;
    background: rgba(59, 130, 246, 0.1);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-muted);
}

.guide-info h4 {
    margin: 0 0 0.5rem 0;
    color: var(--text-primary);
    font-weight: 600;
}

.guide-info p {
    margin: 0;
    color: var(--text-muted);
    font-size: 0.9rem;
}

.category-badge {
    background: rgba(59, 130, 246, 0.1);
    color: var(--primary-color);
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.step-item {
    display: flex;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
}

.step-item input {
    flex: 1;
}

/* Bilingual form styles */
.form-section {
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: rgba(255, 255, 255, 0.02);
    border-radius: 12px;
    border: 1px solid var(--border-color);
}

.section-title {
    color: var(--text-primary);
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0 0 1.5rem 0;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid var(--primary-color);
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

.step-card {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    margin-bottom: 1rem;
    overflow: hidden;
    transition: all 0.3s ease;
}

.step-card:hover {
    border-color: var(--primary-color);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
}

.step-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.5rem;
    background: rgba(59, 130, 246, 0.05);
    border-bottom: 1px solid var(--border-color);
}

.step-number {
    color: var(--primary-color);
    font-weight: 600;
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.step-content {
    padding: 1.5rem;
}

.step-content .form-row {
    margin-bottom: 1rem;
}

.step-content .form-row:last-child {
    margin-bottom: 0;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
    
    .form-section {
        padding: 1rem;
    }
    
    .step-header {
        padding: 0.75rem 1rem;
    }
    
    .step-content {
        padding: 1rem;
    }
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
    .page-header {
        flex-direction: column;
    }
    
    .filter-row {
        grid-template-columns: 1fr;
    }
    
    .filter-group {
        flex-direction: column;
    }
}
</style>

<script>
// Toggle functionality
function showGuideForm() {
    const listSection = document.getElementById('guidesListSection');
    const formSection = document.getElementById('guideFormSection');
    const formTitle = document.getElementById('formTitle');
    const formSubtitle = document.querySelector('.form-subtitle');
    const formAction = document.getElementById('formAction');
    
    // Hide list with fade out
    listSection.style.opacity = '0';
    listSection.style.transform = 'translateY(-20px)';
    
    setTimeout(() => {
        listSection.style.display = 'none';
        
        // Reset form for add mode
        document.getElementById('guideForm').reset();
        formAction.value = 'add';
        document.getElementById('guideId').value = '';
        formTitle.textContent = 'Add New Guide';
        formSubtitle.textContent = 'Fill in the details below to create a new guide';
        
        // Reset steps to one empty step
        resetStepsToDefault();
        
        // Show form with fade in
        formSection.style.display = 'block';
        setTimeout(() => {
            formSection.style.opacity = '1';
            formSection.style.transform = 'translateY(0)';
        }, 50);
    }, 300);
}

function showGuidesList() {
    const listSection = document.getElementById('guidesListSection');
    const formSection = document.getElementById('guideFormSection');
    
    // Hide form with fade out
    formSection.style.opacity = '0';
    formSection.style.transform = 'translateY(20px)';
    
    setTimeout(() => {
        formSection.style.display = 'none';
        
        // Show list with fade in
        listSection.style.display = 'block';
        setTimeout(() => {
            listSection.style.opacity = '1';
            listSection.style.transform = 'translateY(0)';
        }, 50);
    }, 300);
}

function resetStepsToDefault() {
    const container = document.getElementById('stepsContainer');
    container.innerHTML = `
        <div class="step-card" data-step="1">
            <div class="step-header">
                <span class="step-number">Step 1</span>
                <button type="button" class="btn btn-sm btn-danger" onclick="removeStep(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            <div class="step-content">
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Step Title (English)</label>
                        <input type="text" name="steps[0][title_en]" class="form-control" placeholder="Enter step title in English...">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Step Title (Urdu)</label>
                        <input type="text" name="steps[0][title_ur]" class="form-control" placeholder="Enter step title in Urdu...">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Step Description (English)</label>
                        <textarea name="steps[0][description_en]" class="form-control" rows="3" placeholder="Enter step description in English..."></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Step Description (Urdu)</label>
                        <textarea name="steps[0][description_ur]" class="form-control" rows="3" placeholder="Enter step description in Urdu..."></textarea>
                    </div>
                </div>
            </div>
        </div>
    `;
    stepCount = 1;
}

let stepCount = 1;

function addStep() {
    stepCount++;
    const container = document.getElementById('stepsContainer');
    const stepCard = document.createElement('div');
    stepCard.className = 'step-card';
    stepCard.setAttribute('data-step', stepCount);
    stepCard.innerHTML = `
        <div class="step-header">
            <span class="step-number">Step ${stepCount}</span>
            <button type="button" class="btn btn-sm btn-danger" onclick="removeStep(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
        <div class="step-content">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Step Title (English)</label>
                    <input type="text" name="steps[${stepCount - 1}][title_en]" class="form-control" placeholder="Enter step title in English...">
                </div>
                <div class="form-group">
                    <label class="form-label">Step Title (Urdu)</label>
                    <input type="text" name="steps[${stepCount - 1}][title_ur]" class="form-control" placeholder="Enter step title in Urdu...">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Step Description (English)</label>
                    <textarea name="steps[${stepCount - 1}][description_en]" class="form-control" rows="3" placeholder="Enter step description in English..."></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Step Description (Urdu)</label>
                    <textarea name="steps[${stepCount - 1}][description_ur]" class="form-control" rows="3" placeholder="Enter step description in Urdu..."></textarea>
                </div>
            </div>
        </div>
    `;
    container.appendChild(stepCard);
    updateStepNumbers();
}

function removeStep(button) {
    const stepCard = button.closest('.step-card');
    stepCard.remove();
    updateStepNumbers();
}

function updateStepNumbers() {
    const steps = document.querySelectorAll('.step-card');
    steps.forEach((step, index) => {
        step.setAttribute('data-step', index + 1);
        step.querySelector('.step-number').textContent = `Step ${index + 1}`;
        
        // Update input names to maintain sequential order
        const inputs = step.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            const name = input.getAttribute('name');
            if (name && name.includes('steps[')) {
                const newName = name.replace(/steps\[\d+\]/, `steps[${index}]`);
                input.setAttribute('name', newName);
            }
        });
    });
    stepCount = steps.length;
}

function convertYouTubeUrl(url) {
    if (!url) return '';
    
    // Handle different YouTube URL formats
    const patterns = [
        /(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([^&\n?#]+)/,
        /youtube\.com\/watch\?.*v=([^&\n?#]+)/
    ];
    
    for (const pattern of patterns) {
        const match = url.match(pattern);
        if (match && match[1]) {
            return `https://www.youtube.com/embed/${match[1]}`;
        }
    }
    
    return url; // Return original if no match
}

function editGuide(id) {
    const listSection = document.getElementById('guidesListSection');
    const formSection = document.getElementById('guideFormSection');
    const formTitle = document.getElementById('formTitle');
    const formSubtitle = document.querySelector('.form-subtitle');
    const formAction = document.getElementById('formAction');
    
    // Hide list with fade out
    listSection.style.opacity = '0';
    listSection.style.transform = 'translateY(-20px)';
    
    setTimeout(() => {
        listSection.style.display = 'none';
        
        // Fetch guide data and populate form
        fetch(`guides.php?action=get&id=${id}`)
            .then(response => response.json())
            .then(data => {
                // Set edit mode
                formAction.value = 'edit';
                document.getElementById('guideId').value = data.id;
                formTitle.textContent = 'Edit Guide';
                formSubtitle.textContent = 'Update the guide information below';
                
                // Populate form fields
                document.querySelector('input[name="title"]').value = data.title;
                document.querySelector('select[name="category_id"]').value = data.category_id || '';
                document.querySelector('textarea[name="description"]').value = data.description;
                document.querySelector('input[name="video_url_en"]').value = data.video_url_en || '';
                document.querySelector('input[name="video_url_ur"]').value = data.video_url_ur || '';
                document.querySelector('textarea[name="important_notes_en"]').value = data.important_notes_en || '';
                document.querySelector('textarea[name="important_notes_ur"]').value = data.important_notes_ur || '';
                document.querySelector('select[name="status"]').value = data.status;
                
                // Populate steps
                const stepsContainer = document.getElementById('stepsContainer');
                stepsContainer.innerHTML = '';
                const steps = JSON.parse(data.steps || '[]');
                
                if (steps.length === 0) {
                    // Add empty step if no steps exist
                    addStep();
                } else {
                    steps.forEach((step, index) => {
                        const stepCard = document.createElement('div');
                        stepCard.className = 'step-card';
                        stepCard.setAttribute('data-step', index + 1);
                        stepCard.innerHTML = `
                            <div class="step-header">
                                <span class="step-number">Step ${index + 1}</span>
                                <button type="button" class="btn btn-sm btn-danger" onclick="removeStep(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                            <div class="step-content">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">Step Title (English)</label>
                                        <input type="text" name="steps[${index}][title_en]" class="form-control" placeholder="Enter step title in English..." value="${step.title_en || ''}">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Step Title (Urdu)</label>
                                        <input type="text" name="steps[${index}][title_ur]" class="form-control" placeholder="Enter step title in Urdu..." value="${step.title_ur || ''}">
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label">Step Description (English)</label>
                                        <textarea name="steps[${index}][description_en]" class="form-control" rows="3" placeholder="Enter step description in English...">${step.description_en || ''}</textarea>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Step Description (Urdu)</label>
                                        <textarea name="steps[${index}][description_ur]" class="form-control" rows="3" placeholder="Enter step description in Urdu...">${step.description_ur || ''}</textarea>
                                    </div>
                                </div>
                            </div>
                        `;
                        stepsContainer.appendChild(stepCard);
                    });
                    stepCount = steps.length;
                }
                
                // Show form with fade in
                formSection.style.display = 'block';
                setTimeout(() => {
                    formSection.style.opacity = '1';
                    formSection.style.transform = 'translateY(0)';
                }, 50);
            });
    }, 300);
}

function deleteGuide(id) {
    if (confirm('Are you sure you want to delete this guide?')) {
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
