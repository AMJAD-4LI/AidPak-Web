<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Handle language switch
handleLanguageSwitch();

$pageTitle = 'Search';

$query = isset($_GET['query']) ? sanitizeInput(trim($_GET['query'])) : '';
$results = [];
$searchKeywords = [];

if (!empty($query)) {
    // Search in emergencies table (both English and Urdu)
    $sql = "SELECT e.*, c.name as category_name, c.name_ur as category_name_ur, c.icon 
            FROM emergencies e 
            LEFT JOIN categories c ON e.category_id = c.id 
            WHERE e.title LIKE ? OR e.title_ur LIKE ? 
            OR e.description LIKE ? OR e.description_ur LIKE ? 
            OR e.symptoms LIKE ? OR e.symptoms_ur LIKE ? 
            OR c.name LIKE ? OR c.name_ur LIKE ? 
            ORDER BY e.views DESC";
    
    $search_term = "%$query%";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssss", $search_term, $search_term, $search_term, $search_term, $search_term, $search_term, $search_term, $search_term);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }
    
    $stmt->close();
    
    // Log search query
    logSearch($query, count($results));
    
    // Extract keywords for highlighting
    $searchKeywords = explode(' ', $query);
}

// Fetch featured emergencies for suggestions
$featured = getFeaturedEmergencies(4);
?>

<?php include 'includes/header.php'; ?>

<!-- Page Header -->
<section class="hero-section text-center" style="padding: 80px 0 60px; margin-bottom: 40px;">
    <div class="container-fluid position-relative">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <span class="badge bg-white text-primary fs-6 px-4 py-2 rounded-pill mb-3">
                    <i class="bi bi-search me-2"></i><?php echo $_SESSION['lang'] === 'ur' ? 'فوری تلاش' : 'Quick Search'; ?>
                </span>
                <h1 class="display-4 fw-bold mb-4">
                    <?php echo $_SESSION['lang'] === 'ur' ? 'ایمرجنسیز تلاش کریں' : 'Search Emergencies'; ?>
                </h1>
                <p class="lead opacity-90">
                    <?php echo $_SESSION['lang'] === 'ur' 
                        ? 'ضروری معلومات جلدی اور آسانی سے تلاش کریں۔ ایمرجنسی کی قسم، علامات، یا زمرے کے ذریعے تلاش کریں۔' 
                        : 'Find first aid information you need quickly and easily. Search by emergency type, symptoms, or category.'; ?>
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Search Form -->
<section class="container-fluid mb-5">
    <div class="search-section">
        <form action="search.php" method="GET" class="search-form" id="searchForm">
            <div class="row g-3">
                <div class="col-md-10">
                    <input type="text" class="form-control" name="query" id="searchInput"
                           placeholder="<?php echo $_SESSION['lang'] === 'ur' 
                               ? 'ایمرجنسیز تلاش کریں (مثال: دل کا دورہ، سی پی آر، جلن، خون بہنا)...' 
                               : 'Search for emergencies (e.g., Heart Attack, CPR, Burns, Bleeding)...'; ?>" 
                           value="<?php echo htmlspecialchars($query); ?>" required autocomplete="off">
                    <div id="searchSuggestions" class="position-absolute w-100 mt-1" style="z-index: 1000;"></div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> <?php echo $_SESSION['lang'] === 'ur' ? 'تلاش' : 'Search'; ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Search Results -->
<?php if (!empty($query)): ?>
<section class="container-fluid mb-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <?php if (!empty($results)): ?>
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold">
                        <?php echo $_SESSION['lang'] === 'ur' ? 'تلاش کے نتائج' : 'Search Results'; ?>
                        <span class="badge bg-primary ms-2"><?php echo count($results); ?></span>
                    </h3>
                    <p class="text-muted mb-0">
                        "<?php echo htmlspecialchars($query); ?>"
                    </p>
                </div>
                
                <div class="row g-4">
                    <?php foreach($results as $emergency): ?>
                        <div class="col-md-6">
                            <div class="emergency-card">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <?php echo highlightKeywords(getField($emergency, 'title'), $searchKeywords); ?>
                                    </h5>
                                    <p class="card-text text-muted">
                                        <?php echo highlightKeywords(truncateText(getField($emergency, 'description'), 100), $searchKeywords); ?>...
                                    </p>
                                    <span class="badge bg-primary mb-2">
                                        <?php echo getField($emergency, 'category_name'); ?>
                                    </span>
                                    <br>
                                    <a href="guides.php?id=<?php echo $emergency['id']; ?>" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-arrow-right"></i> <?php echo $_SESSION['lang'] === 'ur' ? 'تفصیلات دیکھیں' : 'View Details'; ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="bi bi-search" style="font-size: 4rem; color: var(--text-muted);"></i>
                    </div>
                    <h3 class="fw-bold mb-3">
                        <?php echo $lang === 'ur' ? 'کوئی نتیجہ نہیں ملا' : 'No Results Found'; ?>
                    </h3>
                    <p class="text-muted mb-4">
                        <?php echo $lang === 'ur' 
                            ? 'ہم "' . htmlspecialchars($query) . '" کے لیے کوئی نتیجہ نہیں ڈھونڈ سکے۔' 
                            : 'We couldn\'t find any results for "' . htmlspecialchars($query) . '".'; ?>
                    </p>
                    <div class="alert alert-info d-inline-block">
                        <i class="bi bi-lightbulb me-2"></i>
                        <?php echo $lang === 'ur' 
                            ? 'تجویز: مختلف الفاظ استعمال کریں یا زمرے براؤز کریں۔' 
                            : 'Tip: Try different keywords or browse categories.'; ?>
                    </div>
                    <div class="mt-4">
                        <a href="categories.php" class="btn btn-primary">
                            <i class="bi bi-grid me-2"></i><?php echo $lang === 'ur' ? 'زمرے براؤز کریں' : 'Browse Categories'; ?>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Quick Access / Suggestions -->
<?php if (empty($query) && !empty($featured)): ?>
<section class="container-fluid mb-5">
    <div class="text-center mb-4">
        <h3 class="fw-bold">
            <?php echo $lang === 'ur' ? 'فوری رسائی' : 'Quick Access'; ?>
        </h3>
        <p class="text-muted">
            <?php echo $lang === 'ur' ? 'عام ایمرجنسیز کے لیے فرسٹ ایڈ' : 'First aid for common emergencies'; ?>
        </p>
    </div>
    <div class="row g-4">
        <?php foreach($featured as $emergency): ?>
            <div class="col-md-6 col-lg-3">
                <div class="emergency-card">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo getField($emergency, 'title'); ?></h5>
                        <p class="card-text text-muted small">
                            <?php echo truncateText(getField($emergency, 'description'), 60); ?>...
                        </p>
                        <a href="guides.php?id=<?php echo $emergency['id']; ?>" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-arrow-right"></i> <?php echo $lang === 'ur' ? 'تفصیلات دیکھیں' : 'View Details'; ?>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Instant Search JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchSuggestions = document.getElementById('searchSuggestions');
    let searchTimeout;
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const query = this.value.trim();
        
        if (query.length < 2) {
            searchSuggestions.innerHTML = '';
            return;
        }
        
        searchTimeout = setTimeout(function() {
            fetch('api/search.php?q=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        let html = '<div class="card shadow-sm mt-1"><div class="card-body p-2">';
                        data.forEach(item => {
                            html += '<a href="guides.php?id=' + item.id + '" class="d-block p-2 text-decoration-none text-dark hover-bg-light rounded" style="border-bottom: 1px solid #eee;">';
                            html += '<strong>' + item.title + '</strong>';
                            html += '<br><small class="text-muted">' + item.category + '</small>';
                            html += '</a>';
                        });
                        html += '</div></div>';
                        searchSuggestions.innerHTML = html;
                    } else {
                        searchSuggestions.innerHTML = '';
                    }
                })
                .catch(error => console.error('Error:', error));
        }, 300);
    });
    
    // Hide suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !searchSuggestions.contains(e.target)) {
            searchSuggestions.innerHTML = '';
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>

<?php
$conn->close();
?>
