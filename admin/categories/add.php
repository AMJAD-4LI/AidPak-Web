<?php
include '../includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $name_ur = sanitizeInput($_POST['name_ur']);
    $description = sanitizeInput($_POST['description']);
    $description_ur = sanitizeInput($_POST['description_ur']);
    $icon = sanitizeInput($_POST['icon']);

    if (empty($name)) {
        $error = "Category name is required.";
    } else {
        try {
            $db = PdoDatabase::getInstance()->getConnection();
            $stmt = $db->prepare("INSERT INTO categories (name, name_ur, description, description_ur, icon) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $name_ur, $description, $description_ur, $icon]);
            
            header("Location: index.php?msg=added");
            exit();
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="admin-card">
                <?php if ($error): ?>
                    <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger mb-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i><?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" class="admin-form">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">CATEGORY NAME (ENGLISH)</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Trauma & Injury" required>
                        </div>
                        <div class="col-md-6 text-end" dir="rtl">
                            <label class="form-label text-muted small fw-bold">نام (اردو)</label>
                            <input type="text" name="name_ur" class="form-control text-end" placeholder="مثلاً ٹراوما اور زخم">
                        </div>

                        <div class="col-12">
                            <label class="form-label text-muted small fw-bold">ICON (BOOTSTRAP ICON CLASS)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-secondary text-white"><i class="bi bi-tag" id="icon-preview"></i></span>
                                <input type="text" name="icon" id="icon-input" class="form-control" placeholder="bi-bandaid-fill">
                            </div>
                            <small class="text-muted">Example: bi-heart-pulse-fill, bi-fire, bi-bandaid-fill</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">DESCRIPTION (ENGLISH)</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-md-6 text-end" dir="rtl">
                            <label class="form-label text-muted small fw-bold">تفصیل (اردو)</label>
                            <textarea name="description_ur" class="form-control text-end" rows="3"></textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <div class="d-flex gap-3">
                                <button type="submit" class="btn btn-primary-admin px-5">Add Category</button>
                                <a href="index.php" class="btn btn-outline-secondary rounded-pill px-5">Cancel</a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('icon-input').addEventListener('input', function() {
        document.getElementById('icon-preview').className = 'bi ' + this.value;
    });
</script>

<?php include '../includes/footer.php'; ?>
