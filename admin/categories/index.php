<?php
include '../includes/header.php';

try {
    $db = PdoDatabase::getInstance()->getConnection();
    $categories = $db->query("SELECT c.*, (SELECT COUNT(*) FROM emergencies WHERE category_id = c.id) as guides_count FROM categories c ORDER BY name ASC")->fetchAll();
} catch (PDOException $e) {
    $error = "Error fetching categories.";
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold">Manage Categories</h4>
        <a href="add.php" class="btn btn-primary-admin">
            <i class="bi bi-plus-lg me-2"></i> Add New Category
        </a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 bg-success bg-opacity-10 text-success mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php 
                switch($_GET['msg']) {
                    case 'added': echo 'Category added successfully!'; break;
                    case 'updated': echo 'Category updated successfully!'; break;
                    case 'deleted': echo 'Category deleted successfully!'; break;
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
                        <th>Icon</th>
                        <th>Category Name</th>
                        <th>Name (Urdu)</th>
                        <th>Guides</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td>
                            <div class="stat-icon-wrapper bg-primary bg-opacity-10 text-primary mb-0" style="width: 40px; height: 40px; font-size: 1.1rem;">
                                <i class="bi <?php echo $cat['icon'] ?: 'bi-tag'; ?>"></i>
                            </div>
                        </td>
                        <td><span class="fw-bold"><?php echo htmlspecialchars($cat['name']); ?></span></td>
                        <td><span class="text-muted" dir="rtl"><?php echo htmlspecialchars($cat['name_ur']); ?></span></td>
                        <td><span class="badge bg-dark border border-secondary"><?php echo $cat['guides_count']; ?> Guides</span></td>
                        <td class="text-end">
                            <a href="edit.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-link text-primary"><i class="bi bi-pencil-square"></i></a>
                            <a href="delete.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-link text-danger" onclick="return confirm('Are you sure? This will not delete the guides in this category.')"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
