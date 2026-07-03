<?php
include '../includes/header.php';

try {
    $db = PdoDatabase::getInstance()->getConnection();
    
    // Search functionality
    $search = $_GET['search'] ?? '';
    $category_id = $_GET['category'] ?? '';
    
    $query = "SELECT g.*, c.name as category_name FROM guides g LEFT JOIN categories c ON g.category_id = c.id WHERE 1=1";
    $params = [];
    
    if ($search) {
        $query .= " AND (g.title LIKE ? OR g.description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }
    
    if ($category_id) {
        $query .= " AND g.category_id = ?";
        $params[] = $category_id;
    }
    
    $query .= " ORDER BY g.created_at DESC";
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $guides = $stmt->fetchAll();
    
    // Fetch categories for filter
    $categories = $db->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
    
} catch (PDOException $e) {
    $error = "Error fetching guides.";
}
?>

<div class="container-fluid">
    <!-- Header Actions -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <form class="d-flex" method="GET">
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control bg-dark border-secondary text-white" placeholder="Search guides..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <select name="category" class="form-select bg-dark border-secondary text-white ms-2" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $category_id == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($search || $category_id): ?>
                    <a href="index.php" class="btn btn-link text-muted">Clear</a>
                <?php endif; ?>
            </form>
        </div>
        <a href="add.php" class="btn btn-primary-admin">
            <i class="bi bi-plus-lg me-2"></i> Add New Guide
        </a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 bg-success bg-opacity-10 text-success mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php 
                switch($_GET['msg']) {
                    case 'added': echo 'Guide added successfully!'; break;
                    case 'updated': echo 'Guide updated successfully!'; break;
                    case 'deleted': echo 'Guide deleted successfully!'; break;
                }
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="admin-card">
        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Guide</th>
                        <th>Category</th>
                        <th>Featured</th>
                        <th>Views</th>
                        <th>Last Updated</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($guides as $guide): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <?php if ($guide['image']): ?>
                                    <img src="<?php echo APP_URL; ?>/assets/images/<?php echo $guide['image']; ?>" class="rounded me-3" width="50" height="50" style="object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-secondary rounded me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                        <i class="bi bi-image text-white-50 fs-4"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($guide['title']); ?></h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($guide['title_ur']); ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary fw-normal">
                                <?php echo htmlspecialchars($guide['category_name'] ?? 'Uncategorized'); ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($guide['is_featured']): ?>
                                <span class="text-warning"><i class="bi bi-star-fill"></i></span>
                            <?php else: ?>
                                <span class="text-muted"><i class="bi bi-star"></i></span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo number_format($guide['views']); ?></td>
                        <td class="text-muted small"><?php echo date('M d, Y', strtotime($guide['updated_at'])); ?></td>
                        <td class="text-end">
                            <div class="dropdown">
                                <button class="btn btn-link text-white text-decoration-none dropdown-toggle no-caret" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark border-secondary">
                                    <li><a class="dropdown-item" href="edit.php?id=<?php echo $guide['id']; ?>"><i class="bi bi-pencil me-2"></i> Edit</a></li>
                                    <li><a class="dropdown-item" href="<?php echo APP_URL; ?>/guides.php?id=<?php echo $guide['id']; ?>" target="_blank"><i class="bi bi-eye me-2"></i> View on Site</a></li>
                                    <li><hr class="dropdown-divider border-secondary"></li>
                                    <li><a class="dropdown-item text-danger" href="delete.php?id=<?php echo $guide['id']; ?>" onclick="return confirm('Are you sure you want to delete this guide?')"><i class="bi bi-trash me-2"></i> Delete</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($guides)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-inbox text-muted fs-1 mb-3 d-block"></i>
                            <p class="text-muted">No guides found. Click "Add New Guide" to create one.</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .no-caret::after { display: none; }
</style>

<?php include '../includes/footer.php'; ?>
