<?php
$pageTitle = 'Categories Management';
require_once '../includes/header.php';

require_once __DIR__ . '/../../config/database.php';
$db = new Database();
$conn = $db->getConnection();

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $name = $_POST['name'] ?? '';
                $description = $_POST['description'] ?? '';
                $icon = $_POST['icon'] ?? '';
                $status = $_POST['status'] ?? 'active';
                
                $slug = strtolower(str_replace(' ', '-', $name));
                $slug = preg_replace('/[^a-z0-9-]/', '', $slug);
                
                $stmt = $conn->prepare("INSERT INTO categories (name, description, slug, icon, status) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("sssss", $name, $description, $slug, $icon, $status);
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Category added successfully!";
                } else {
                    $_SESSION['error_message'] = "Error adding category.";
                }
                header("Location: categories.php");
                exit();
                break;
                
            case 'edit':
                $id = $_POST['id'] ?? 0;
                $name = $_POST['name'] ?? '';
                $description = $_POST['description'] ?? '';
                $icon = $_POST['icon'] ?? '';
                $status = $_POST['status'] ?? 'active';
                
                $slug = strtolower(str_replace(' ', '-', $name));
                $slug = preg_replace('/[^a-z0-9-]/', '', $slug);
                
                $stmt = $conn->prepare("UPDATE categories SET name = ?, description = ?, slug = ?, icon = ?, status = ? WHERE id = ?");
                $stmt->bind_param("sssssi", $name, $description, $slug, $icon, $status, $id);
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Category updated successfully!";
                } else {
                    $_SESSION['error_message'] = "Error updating category.";
                }
                header("Location: categories.php");
                exit();
                break;
                
            case 'delete':
                $id = $_POST['id'] ?? 0;
                $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
                $stmt->bind_param("i", $id);
                
                if ($stmt->execute()) {
                    $_SESSION['success_message'] = "Category deleted successfully!";
                } else {
                    $_SESSION['error_message'] = "Error deleting category.";
                }
                header("Location: categories.php");
                exit();
                break;
        }
    }
}

// Get categories
$categories = [];
$result = $conn->query("SELECT * FROM categories ORDER BY name");
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

// Get category statistics
foreach ($categories as &$category) {
    $stmt = $conn->prepare("SELECT COUNT(*) as guide_count FROM guides WHERE category_id = ?");
    $stmt->bind_param("i", $category['id']);
    $stmt->execute();
    $category['guide_count'] = $stmt->get_result()->fetch_assoc()['guide_count'];
}
?>

<div class="page-header">
    <div class="header-content">
        <h1 class="page-title">Categories Management</h1>
        <p class="page-subtitle">Manage guide categories and organization</p>
    </div>
    <div class="header-actions">
        <button class="btn btn-primary" onclick="openModal('addCategoryModal')">
            <i class="fas fa-plus"></i> Add New Category
        </button>
    </div>
</div>

<!-- Categories Grid -->
<div class="categories-grid">
    <?php if (empty($categories)): ?>
        <div class="empty-state">
            <i class="fas fa-tags"></i>
            <p>No categories found</p>
            <button class="btn btn-primary" onclick="openModal('addCategoryModal')">Add First Category</button>
        </div>
    <?php else: ?>
        <?php foreach ($categories as $category): ?>
            <div class="category-card">
                <div class="category-header">
                    <div class="category-icon">
                        <i class="fas <?php echo $category['icon'] ?: 'fa-folder'; ?>"></i>
                    </div>
                    <div class="category-status">
                        <span class="status-badge status-<?php echo $category['status']; ?>">
                            <?php echo ucfirst($category['status']); ?>
                        </span>
                    </div>
                </div>
                <div class="category-content">
                    <h3><?php echo htmlspecialchars($category['name']); ?></h3>
                    <p><?php echo htmlspecialchars($category['description']); ?></p>
                    <div class="category-stats">
                        <span class="stat-item">
                            <i class="fas fa-book-medical"></i>
                            <?php echo $category['guide_count']; ?> Guides
                        </span>
                        <span class="stat-item">
                            <i class="fas fa-calendar"></i>
                            <?php echo date('M j, Y', strtotime($category['created_at'])); ?>
                        </span>
                    </div>
                </div>
                <div class="category-actions">
                    <button class="btn btn-sm btn-secondary" onclick="editCategory(<?php echo htmlspecialchars(json_encode($category)); ?>)">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteCategory(<?php echo $category['id']; ?>)">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Add/Edit Category Modal -->
<div class="modal" id="categoryModal">
    <div class="modal-overlay" onclick="closeModal('categoryModal')"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title" id="modalTitle">Add New Category</h3>
            <button class="modal-close" onclick="closeModal('categoryModal')">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <form id="categoryForm" method="POST">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="categoryId">
                
                <div class="form-group">
                    <label class="form-label">Name *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Icon</label>
                    <select name="icon" class="form-control">
                        <option value="">Select Icon</option>
                        <option value="fa-heart-pulse">Heart Pulse</option>
                        <option value="fa-fire">Fire</option>
                        <option value="fa-bone">Bone</option>
                        <option value="fa-bandage">Bandage</option>
                        <option value="fa-skull-crossbones">Skull Crossbones</option>
                        <option value="fa-wind">Wind</option>
                        <option value="fa-pills">Pills</option>
                        <option value="fa-eye">Eye</option>
                        <option value="fa-brain">Brain</option>
                        <option value="fa-lungs">Lungs</option>
                        <option value="fa-tooth">Tooth</option>
                        <option value="fa-hand-holding-medical">Medical</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeModal('categoryModal')">Cancel</button>
            <button type="submit" form="categoryForm" class="btn btn-primary">Save Category</button>
        </div>
    </div>
</div>

<style>
.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
}

.category-card {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    padding: 1.5rem;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
}

.category-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 1rem;
}

.category-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
}

.category-content h3 {
    margin: 0 0 0.5rem 0;
    color: var(--text-primary);
    font-size: 1.2rem;
    font-weight: 600;
}

.category-content p {
    margin: 0 0 1rem 0;
    color: var(--text-muted);
    font-size: 0.9rem;
    line-height: 1.5;
}

.category-stats {
    display: flex;
    gap: 1rem;
    margin-bottom: 1rem;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--text-muted);
    font-size: 0.8rem;
}

.stat-item i {
    color: var(--primary-color);
}

.category-actions {
    display: flex;
    gap: 0.5rem;
}

.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 4rem 2rem;
    color: var(--text-muted);
}

.empty-state i {
    font-size: 4rem;
    margin-bottom: 1rem;
    opacity: 0.5;
}

.empty-state p {
    font-size: 1.2rem;
    margin-bottom: 2rem;
}

@media (max-width: 768px) {
    .categories-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
function openModal(modalId) {
    document.getElementById(modalId).classList.add('show');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('show');
    document.getElementById('categoryForm').reset();
}

function editCategory(category) {
    document.getElementById('modalTitle').textContent = 'Edit Category';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('categoryId').value = category.id;
    document.querySelector('input[name="name"]').value = category.name;
    document.querySelector('textarea[name="description"]').value = category.description;
    document.querySelector('select[name="icon"]').value = category.icon || '';
    document.querySelector('select[name="status"]').value = category.status;
    
    openModal('categoryModal');
}

function deleteCategory(id) {
    if (confirm('Are you sure you want to delete this category? This will also affect guides in this category.')) {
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
