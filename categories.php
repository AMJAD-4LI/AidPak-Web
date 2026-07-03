<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Handle language switch
handleLanguageSwitch();

$pageTitle = 'Categories';

// Fetch all categories
$sql_categories = "SELECT * FROM categories ORDER BY name ASC";
$result_categories = $conn->query($sql_categories);

// Fetch all emergencies grouped by category
$sql_emergencies = "SELECT e.*, c.name as category_name, c.name_ur as category_name_ur, c.icon 
                    FROM emergencies e 
                    LEFT JOIN categories c ON e.category_id = c.id 
                    ORDER BY c.name, e.title";
$result_emergencies = $conn->query($sql_emergencies);

// Group emergencies by category
$emergencies_by_category = [];
if ($result_emergencies->num_rows > 0) {
    while($row = $result_emergencies->fetch_assoc()) {
        $category_id = $row['category_id'];
        if (!isset($emergencies_by_category[$category_id])) {
            $emergencies_by_category[$category_id] = [];
        }
        $emergencies_by_category[$category_id][] = $row;
    }
}
?>

<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="hero-section text-center" style="padding: 80px 0 60px; margin-bottom: 40px;">
    <div class="container-fluid position-relative">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <span class="badge bg-white text-primary fs-6 px-4 py-2 rounded-pill mb-3">
                    <i class="bi bi-grid-fill me-2"></i><?php echo $lang === 'ur' ? 'زمرے کے مطابق براؤز کریں' : 'Browse by Category'; ?>
                </span>
                <h1 class="display-4 fw-bold mb-4">
                    <?php echo $lang === 'ur' ? 'ایمرجنسی زمرے' : 'Emergency Categories'; ?>
                </h1>
                <p class="lead opacity-90 mb-4">
                    <?php echo $lang === 'ur' 
                        ? 'ایمرجنسی کی قسم کے مطابق فرسٹ ایڈ ہدایات تلاش کریں' 
                        : 'Find first aid instructions by emergency type'; ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Categories Grid -->
<section class="container-fluid mb-5">
    <div class="row g-4">
        <?php if ($result_categories->num_rows > 0): ?>
            <?php while($cat = $result_categories->fetch_assoc()): ?>
                <div class="col-md-4 col-lg-3">
                    <a href="#category-<?php echo $cat['id']; ?>" class="category-card">
                        <div class="card-body">
                            <div class="category-icon">
                                <i class="bi <?php echo $cat['icon'] ?? 'bi-exclamation-triangle-fill'; ?>"></i>
                            </div>
                            <h5 class="fw-bold"><?php echo getField($cat, 'name'); ?></h5>
                            <p class="text-muted small mb-0">
                                <?php echo truncateText(getField($cat, 'description'), 60); ?>
                            </p>
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Emergencies by Category -->
<section class="container-fluid mb-5">
    <?php if ($result_categories->num_rows > 0): ?>
        <?php $result_categories->data_seek(0); ?>
        <?php while($cat = $result_categories->fetch_assoc()): ?>
            <div id="category-<?php echo $cat['id']; ?>" class="mb-5">
                <div class="d-flex align-items-center mb-4">
                    <div class="emergency-icon me-3" style="width: 60px; height: 60px; font-size: 1.5rem;">
                        <i class="bi <?php echo $cat['icon'] ?? 'bi-exclamation-triangle-fill'; ?>"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-1"><?php echo getField($cat, 'name'); ?></h2>
                        <p class="text-muted mb-0"><?php echo getField($cat, 'description'); ?></p>
                    </div>
                </div>
                
                <div class="row g-4">
                    <?php if (isset($emergencies_by_category[$cat['id']])): ?>
                        <?php foreach($emergencies_by_category[$cat['id']] as $emergency): ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="emergency-card">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo getField($emergency, 'title'); ?></h5>
                                        <p class="card-text text-muted">
                                            <?php echo truncateText(getField($emergency, 'description'), 80); ?>...
                                        </p>
                                        <a href="guides.php?id=<?php echo $emergency['id']; ?>" class="btn btn-outline-primary btn-sm">
                                            <i class="bi bi-arrow-right"></i> <?php echo $lang === 'ur' ? 'تفصیلات دیکھیں' : 'View Details'; ?>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle me-2"></i>
                                <?php echo $lang === 'ur' ? 'اس زمرے میں کوئی ایمرجنسی نہیں ملی۔' : 'No emergencies found in this category.'; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>

<?php
$conn->close();
?>
