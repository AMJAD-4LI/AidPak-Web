<?php
require_once 'config.php';
require_once 'includes/functions.php';

// Handle language switch
handleLanguageSwitch();

// Get the guide ID from URL parameter
$guideId = isset($_GET['id']) ? (int)$_GET['id'] : null;
$viewMode = $guideId ? 'detail' : 'list';

// Fetch guides from database only
$guides = [];
$sql = "SELECT g.*, c.name as category_name FROM guides g LEFT JOIN categories c ON g.category_id = c.id WHERE g.status = 'active' ORDER BY g.created_at DESC";
$res = $conn->query($sql);

if ($res) {
    while($row = $res->fetch_assoc()) {
        // Decode steps JSON
        $steps = [];
        if (!empty($row['steps'])) {
            $stepsData = json_decode($row['steps'], true);
            if (is_array($stepsData)) {
                $steps = $stepsData;
            }
        }
        
        $imageRel = $row['image'] ?? '';
        // Backward-compat: if DB contains only a filename, assume guide upload dir.
        if (!empty($imageRel) && strpos($imageRel, '/') === false && strpos($imageRel, '\\') === false) {
            $imageRel = GUIDE_UPLOAD_DIR . $imageRel;
        }
        // If not set (or legacy "default.jpg"), use standard fallback.
        if (empty($imageRel) || $imageRel === 'default.jpg') {
            $imageRel = NO_IMAGE_PATH;
        }

        $guides[$row['id']] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'title_ur' => $row['title_ur'] ?? '',
            'category' => $row['category_name'] ?: 'General',
            'category_id' => $row['category_id'],
            'badge_class' => 'bg-info text-dark',
            'image' => $imageRel,
            'alert' => $row['description'],
            'description' => $row['description'],
            'description_ur' => $row['description_ur'] ?? '',
            'video_url_en' => $row['video_url_en'] ?? '',
            'video_url_ur' => $row['video_url_ur'] ?? '',
            'steps' => $steps,
            'important_notes_en' => $row['important_notes_en'] ?? '',
            'important_notes_ur' => $row['important_notes_ur'] ?? '',
            'views' => $row['views'] ?? 0,
            'created_at' => $row['created_at'],
            'subtitle' => substr($row['description'], 0, 120) . '...'
        ];
    }
}

// Get current guide if in detail mode
$guide = $guideId && isset($guides[$guideId]) ? $guides[$guideId] : null;

// Increment views if viewing a guide
if ($guide && isset($guide['id'])) {
    $stmt = $conn->prepare("UPDATE guides SET views = views + 1 WHERE id = ?");
    $stmt->bind_param("i", $guide['id']);
    $stmt->execute();
    $stmt->close();
}

// Set page title based on view mode
if ($viewMode === 'detail' && $guide) {
    $page_title = $guide['title'] . ' - AidPak';
    $page_description = 'Step-by-step guide for ' . $guide['title'];
} else {
    $page_title = 'First Aid Guides - AidPak';
    $page_description = 'Comprehensive step-by-step first aid guides for various medical emergencies.';
}

include 'includes/header.php';
?>

<!-- Hero Section - Always Visible -->
<section class="guides-hero" style="position: relative; min-height: 100vh; background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.7)), url('assets/images/guideherobg.jpg') center/cover no-repeat; display: flex; align-items: center; width: 100%; margin: 0; padding: 0;">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content" style="color: white;">
                    <h1 style="font-size: 3.5rem; font-weight: 800; margin-bottom: 1.5rem; text-shadow: 0 2px 20px rgba(0,0,0,0.5);">
                        First Aid Guides
                    </h1>
                    <p style="font-size: 1.3rem; margin-bottom: 2rem; opacity: 0.9; line-height: 1.6;">
                        Learn life-saving skills step by step<br>
                        <span style="font-family: 'Noto Nastaliq Urdu', serif; font-size: 1.1rem;">زندگی بچانے کے ہنر قدم بہ قدم سیکھیں</span>
                    </p>
                    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <div class="stat-badge" style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.3); padding: 0.5rem 1rem; border-radius: 25px; color: white; font-weight: 600;">
                            <i class="bi bi-book-fill me-2"></i><?php echo count($guides); ?>+ Guides
                        </div>
                        <div class="stat-badge" style="background: rgba(59, 130, 246, 0.2); border: 1px solid rgba(59, 130, 246, 0.3); padding: 0.5rem 1rem; border-radius: 25px; color: white; font-weight: 600;">
                            <i class="bi bi-play-circle-fill me-2"></i>Video Tutorials
                        </div>
                        <div class="stat-badge" style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.3); padding: 0.5rem 1rem; border-radius: 25px; color: white; font-weight: 600;">
                            <i class="bi bi-translate me-2"></i>English + Urdu
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image">
                    <img src="assets/images/guideleft.png" alt="First Aid Guides" style="width: 100%; height: auto;">
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($viewMode === 'list'): ?>
<!-- LIST VIEW - Main Content Section -->
<main style="background: linear-gradient(135deg, #0a0e27 0%, #151932 100%); padding: 3rem 0; width: 100%; margin: 0;">
    <div class="container-fluid">
        <div class="row">
            <!-- LEFT SIDEBAR -->
            <div class="col-lg-3 col-md-4 col-sm-12 mb-4">
                <div class="sidebar-card" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px);">
                    <!-- Title -->
                    <h3 style="color: white; font-size: 1.3rem; font-weight: 700; margin-bottom: 1.5rem;">
                        <i class="bi bi-list-ul me-2" style="color: #60a5fa;"></i>All Guides
                    </h3>
                    
                    <!-- Search Bar -->
                    <div class="search-container mb-4">
                        <input type="text" id="guideSearch" placeholder="Search guides..." style="width: 100%; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 10px; padding: 0.75rem 1rem; color: white; font-size: 0.9rem; outline: none;">
                    </div>
                    
                    <!-- Guide List -->
                    <div class="guide-list" id="guideList">
                        <?php if (empty($guides)): ?>
                        <div style="text-align: center; padding: 2rem; color: #94a3b8;">
                            <i class="bi bi-inbox" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                            <p>No guides available</p>
                        </div>
                        <?php else: ?>
                        <?php foreach ($guides as $id => $guideItem): ?>
                        <div class="guide-item <?php echo ($id == $guideId) ? 'active' : ''; ?>" onclick="window.location.href='guides.php?id=<?php echo $id; ?>'" data-id="<?php echo $id; ?>" style="background: <?php echo ($id == $guideId) ? 'rgba(59,130,246,0.2)' : 'rgba(255,255,255,0.05)'; ?>; border: 1px solid <?php echo ($id == $guideId) ? 'rgba(59,130,246,0.4)' : 'rgba(255,255,255,0.1)'; ?>; border-radius: 12px; padding: 1rem; margin-bottom: 0.75rem; cursor: pointer; transition: all 0.3s ease;">
                            <div class="d-flex align-items-center">
                                <img src="<?php echo htmlspecialchars(buildAppUrl($guideItem['image'])); ?>" alt="<?php echo htmlspecialchars($guideItem['title']); ?>" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover; margin-right: 0.75rem;" onerror="this.src='<?php echo htmlspecialchars(buildAppUrl(NO_IMAGE_PATH)); ?>'">
                                <div>
                                    <h4 style="color: white; font-size: 0.95rem; font-weight: 600; margin: 0;"><?php echo htmlspecialchars($guideItem['title']); ?></h4>
                                    <p style="color: #94a3b8; font-size: 0.8rem; margin: 0;"><?php echo htmlspecialchars($guideItem['category']); ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Bottom Box -->
                    <div class="bottom-box mt-4" style="background: rgba(59,130,246,0.1); border: 1px solid rgba(59,130,246,0.3); border-radius: 12px; padding: 1rem; text-align: center;">
                        <p style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 1rem;">Can't find what you need?</p>
                        <button class="btn btn-primary" onclick="window.location.href='guides.php'" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border: none; color: white; padding: 0.75rem 1.5rem; border-radius: 10px; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: all 0.3s ease;">
                            Explore All Guides
                        </button>
                    </div>
                    
                    <!-- Share Section -->
                    <div class="sidebar-card mt-4" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px);">
                        <h4 style="color: white; font-size: 1.1rem; font-weight: 600; margin-bottom: 1rem;">
                            <i class="bi bi-share-fill me-2" style="color: #60a5fa;"></i>Share This Guide
                        </h4>
                        <div class="social-buttons" style="display: flex; gap: 0.75rem;">
                            <button class="social-btn" style="background: #1877f2; border: none; color: white; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease;">
                                <i class="bi bi-facebook"></i>
                            </button>
                            <button class="social-btn" style="background: #1da1f2; border: none; color: white; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease;">
                                <i class="bi bi-twitter"></i>
                            </button>
                            <button class="social-btn" style="background: #25d366; border: none; color: white; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease;">
                                <i class="bi bi-whatsapp"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- CENTER CONTENT - LIST VIEW -->
            <div class="col-lg-6 col-md-8 col-sm-12 mb-4">
                <div class="content-card" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 16px; padding: 2rem; backdrop-filter: blur(20px);">
                    <!-- Welcome Content for List View -->
                    <h2 style="color: white; font-size: 2rem; font-weight: 700; margin-bottom: 1.5rem;">Select a Guide to Get Started</h2>
                    <p style="color: #94a3b8; font-size: 1.1rem; line-height: 1.6; margin-bottom: 2rem;">
                        Choose from our comprehensive collection of first aid guides. Each guide provides step-by-step instructions with both English and Urdu translations to help you handle medical emergencies confidently.
                    </p>
                    
                    <?php if (empty($guides)): ?>
                    <!-- No guides available message -->
                    <div style="text-align: center; padding: 3rem;">
                        <i class="bi bi-inbox" style="font-size: 4rem; color: #94a3b8; margin-bottom: 1.5rem;"></i>
                        <h2 style="color: white; font-size: 1.8rem; margin-bottom: 1rem;">No Guides Available</h2>
                        <p style="color: #94a3b8; font-size: 1.1rem;">We're working on adding comprehensive first aid guides. Please check back soon!</p>
                    </div>
                    <?php else: ?>
                    <!-- Featured Guides Grid -->
                    <h3 style="color: white; font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem;">
                        <i class="bi bi-star-fill me-2" style="color: #fbbf24;"></i>Featured Guides
                    </h3>
                    
                    <div class="row g-3 mb-4">
                        <?php $featuredGuides = array_slice($guides, 0, 4, true); ?>
                        <?php foreach ($featuredGuides as $id => $guideItem): ?>
                        <div class="col-md-6">
                            <div class="featured-guide-card youtube-thumbnail-card" onclick="window.location.href='guides.php?id=<?php echo $id; ?>'" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; overflow: hidden; cursor: pointer; transition: all 0.3s ease;">
                                <!-- Thumbnail Image -->
                                <div class="thumbnail-container" style="position: relative; width: 100%; padding-bottom: 56.25%; overflow: hidden;">
                                    <img src="<?php echo htmlspecialchars(buildAppUrl($guideItem['image'])); ?>" 
                                         alt="<?php echo htmlspecialchars($guideItem['title']); ?>" 
                                         class="thumbnail-image"
                                         style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease;"
                                         onerror="this.src='<?php echo htmlspecialchars(buildAppUrl(NO_IMAGE_PATH)); ?>'">
                                    <div class="thumbnail-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.7) 100%); opacity: 0; transition: opacity 0.3s ease;"></div>
                                </div>
                                
                                <!-- Guide Info -->
                                <div class="guide-info" style="padding: 1rem;">
                                    <h4 style="color: white; font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; line-height: 1.3;"><?php echo htmlspecialchars($guideItem['title']); ?></h4>
                                    <span class="badge <?php echo $guideItem['badge_class']; ?>" style="font-size: 0.75rem; padding: 0.25rem 0.5rem; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($guideItem['category']); ?></span>
                                    <p style="color: #94a3b8; font-size: 0.85rem; margin: 0; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?php echo htmlspecialchars($guideItem['subtitle']); ?></p>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <!-- Quick Stats -->
                    <div class="quick-stats" style="background: rgba(59,130,246,0.1); border: 1px solid rgba(59,130,246,0.3); border-radius: 12px; padding: 1.5rem;">
                        <h4 style="color: white; font-size: 1.2rem; font-weight: 600; margin-bottom: 1rem;">Why Learn First Aid?</h4>
                        <div class="row text-center">
                            <div class="col-4">
                                <div style="color: #60a5fa; font-size: 2rem; font-weight: 700;"><?php echo count($guides); ?>+</div>
                                <div style="color: #94a3b8; font-size: 0.9rem;">Guides</div>
                            </div>
                            <div class="col-4">
                                <div style="color: #10b981; font-size: 2rem; font-weight: 700;">24/7</div>
                                <div style="color: #94a3b8; font-size: 0.9rem;">Available</div>
                            </div>
                            <div class="col-4">
                                <div style="color: #f59e0b; font-size: 2rem; font-weight: 700;">2</div>
                                <div style="color: #94a3b8; font-size: 0.9rem;">Languages</div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Quick Stats -->
                    <div class="quick-stats" style="background: rgba(59,130,246,0.1); border: 1px solid rgba(59,130,246,0.3); border-radius: 12px; padding: 1.5rem;">
                        <h4 style="color: white; font-size: 1.2rem; font-weight: 600; margin-bottom: 1rem;">Why Learn First Aid?</h4>
                        <div class="row text-center">
                            <div class="col-4">
                                <div style="color: #60a5fa; font-size: 2rem; font-weight: 700;"><?php echo count($guides); ?>+</div>
                                <div style="color: #94a3b8; font-size: 0.9rem;">Guides</div>
                            </div>
                            <div class="col-4">
                                <div style="color: #10b981; font-size: 2rem; font-weight: 700;">24/7</div>
                                <div style="color: #94a3b8; font-size: 0.9rem;">Available</div>
                            </div>
                            <div class="col-4">
                                <div style="color: #f59e0b; font-size: 2rem; font-weight: 700;">2</div>
                                <div style="color: #94a3b8; font-size: 0.9rem;">Languages</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- RIGHT SIDEBAR -->
            <div class="col-lg-3 col-md-12 col-sm-12 mb-4">
                <!-- Language Toggle -->
                <div class="sidebar-card mb-4" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px);">
                    <h4 style="color: white; font-size: 1.1rem; font-weight: 600; margin-bottom: 1rem;">Language</h4>
                    <div class="language-toggle" style="display: flex; background: rgba(255,255,255,0.1); border-radius: 10px; padding: 0.25rem;">
                        <button class="lang-btn active" style="flex: 1; padding: 0.5rem; border: none; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border-radius: 8px; font-weight: 600; font-size: 0.85rem; cursor: pointer;">English</button>
                        <button class="lang-btn" style="flex: 1; padding: 0.5rem; border: none; background: transparent; color: #94a3b8; border-radius: 8px; font-weight: 600; font-size: 0.85rem; cursor: pointer;">Urdu</button>
                        <button class="lang-btn" style="flex: 1; padding: 0.5rem; border: none; background: transparent; color: #94a3b8; border-radius: 8px; font-weight: 600; font-size: 0.85rem; cursor: pointer;">Both</button>
                    </div>
                </div>
                
                <!-- Related Guides -->
                <div class="sidebar-card mb-4" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px);">
                    <h4 style="color: white; font-size: 1.1rem; font-weight: 600; margin-bottom: 1rem;">
                        <i class="bi bi-book me-2" style="color: #60a5fa;"></i>Related Guides
                    </h4>
                    
                    <?php if (empty($guides)): ?>
                    <p style="color: #94a3b8; font-size: 0.9rem; text-align: center;">No guides available</p>
                    <?php else: ?>
                    <!-- Related Guide Items -->
                    <?php 
                    $sideGuides = array_slice($guides, 0, 4, true);
                    foreach ($sideGuides as $id => $sideGuide): 
                    ?>
                    <div class="related-guide mb-3" onclick="window.location.href='guides.php?id=<?php echo $id; ?>'" style="display: flex; align-items: center; padding: 0.75rem; background: rgba(255,255,255,0.05); border-radius: 10px; cursor: pointer; transition: all 0.3s ease;">
                        <img src="<?php echo htmlspecialchars(buildAppUrl($sideGuide['image'])); ?>" alt="<?php echo htmlspecialchars($sideGuide['title']); ?>" style="width: 50px; height: 50px; border-radius: 8px; object-fit: cover; margin-right: 0.75rem;" onerror="this.src='<?php echo htmlspecialchars(buildAppUrl(NO_IMAGE_PATH)); ?>'">
                        <div>
                            <h5 style="color: white; font-size: 0.9rem; font-weight: 600; margin: 0;"><?php echo htmlspecialchars($sideGuide['title']); ?></h5>
                            <p style="color: #94a3b8; font-size: 0.8rem; margin: 0;"><?php echo htmlspecialchars($sideGuide['category']); ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php endif; ?>
                    
                    <button class="btn btn-outline-primary w-100 mt-3" style="background: transparent; border: 1px solid #3b82f6; color: #3b82f6; padding: 0.75rem; border-radius: 10px; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: all 0.3s ease;">
                        View All Guides
                    </button>
                </div>
                
                <!-- EMERGENCY BOX -->
                <div class="sidebar-card mb-4" style="background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px);">
                    <h4 style="color: #ef4444; font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem;">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>In An Emergency?
                    </h4>
                    <div class="emergency-number text-center mb-3">
                        <div style="font-size: 2.5rem; font-weight: 800; color: white; margin-bottom: 1rem;">1122</div>
                        <button class="btn btn-danger w-100" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; color: white; padding: 1rem; border-radius: 12px; font-weight: 700; font-size: 1.1rem; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 5px 20px rgba(239, 68, 68, 0.4);">
                            <i class="bi bi-telephone-fill me-2"></i>Call 1122 Now
                        </button>
                    </div>
                </div>
                
                <!-- Quick Tips -->
                <div class="sidebar-card mb-4" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); border-radius: 16px; padding: 1.5rem; backdrop-filter: blur(20px);">
                    <h4 style="color: white; font-size: 1.1rem; font-weight: 600; margin-bottom: 1rem;">
                        <i class="bi bi-lightbulb-fill me-2" style="color: #fbbf24;"></i>Quick Tips
                    </h4>
                    <ul class="tips-list" style="list-style: none; padding: 0; margin: 0;">
                        <li style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                            <i class="bi bi-check-circle-fill" style="color: #10b981; position: absolute; left: 0; top: 2px;"></i>
                            Stay calm and assess the situation
                        </li>
                        <li style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                            <i class="bi bi-check-circle-fill" style="color: #10b981; position: absolute; left: 0; top: 2px;"></i>
                            Ensure your safety first
                        </li>
                        <li style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                            <i class="bi bi-check-circle-fill" style="color: #10b981; position: absolute; left: 0; top: 2px;"></i>
                            Do not move the injured person
                        </li>
                        <li style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 0.75rem; padding-left: 1.5rem; position: relative;">
                            <i class="bi bi-check-circle-fill" style="color: #10b981; position: absolute; left: 0; top: 2px;"></i>
                            Call emergency services
                        </li>
                        <li style="color: #94a3b8; font-size: 0.9rem; margin-bottom: 0; padding-left: 1.5rem; position: relative;">
                            <i class="bi bi-check-circle-fill" style="color: #10b981; position: absolute; left: 0; top: 2px;"></i>
                            Provide first aid if trained
                        </li>
                    </ul>
                </div>
                
                            </div>
        </div>
    </div>
</main>
<?php endif; ?>

<?php if ($viewMode === 'detail' && $guide): ?>
<!-- DETAIL VIEW - Main Content Section -->
<section class="guide-detail-section py-4" style="width: 100%; margin: 0; padding: 4rem 0 2rem 0; background: linear-gradient(135deg, #0a0e27 0%, #151932 100%);">
    <div class="container-fluid">
        <div class="row g-4">
            
            <!-- LEFT SIDEBAR - All Guides -->
            <div class="col-lg-3 col-md-4">
                <div class="sidebar-card glassmorphism">
                    <h3 class="sidebar-title">All Guides</h3>
                    
                    <!-- Search Bar -->
                    <div class="search-sidebar mb-4">
                        <div class="search-input-wrapper">
                            <input type="text" class="search-input-sidebar" placeholder="Search guides...">
                            <button class="search-btn-sidebar">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Guide List -->
                    <div class="guides-list">
                        <?php if (empty($guides)): ?>
                        <div style="text-align: center; padding: 2rem; color: #94a3b8;">
                            <i class="bi bi-inbox" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                            <p>No guides available</p>
                        </div>
                        <?php else: ?>
                        <?php foreach ($guides as $id => $guideItem): ?>
                        <div class="guide-item <?php echo ($id == $guideId) ? 'active' : ''; ?>" onclick="location.href='guides.php?id=<?php echo $id; ?>'">
                            <div class="guide-item-image">
                                <img src="<?php echo htmlspecialchars(buildAppUrl($guideItem['image'])); ?>" alt="<?php echo htmlspecialchars($guideItem['title']); ?>" onerror="this.src='<?php echo htmlspecialchars(buildAppUrl(NO_IMAGE_PATH)); ?>'">
                            </div>
                            <div class="guide-item-content">
                                <h4 class="guide-item-title"><?php echo htmlspecialchars($guideItem['title']); ?></h4>
                                <p class="guide-item-desc"><?php echo htmlspecialchars($guideItem['category']); ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Explore All Button -->
                    <div class="explore-box mt-4">
                        <p class="explore-text">Can't find what you need?</p>
                        <button class="btn-explore-all" onclick="window.location.href='guides.php'">Back to All Guides</button>
                    </div>
                </div>
            </div>
            
            <!-- CENTER CONTENT - Main Guide -->
            <div class="col-lg-6 col-md-8">
                <div class="main-content">
                    
                    <!-- Breadcrumb -->
                    <nav class="breadcrumb-nav mb-4">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item"><a href="guides.php">Guides</a></li>
                            <li class="breadcrumb-item active"><?php echo htmlspecialchars($guide['title']); ?></li>
                        </ol>
                    </nav>
                    
                    <!-- Title and Subtitle -->
                    <div class="guide-header mb-4">
                        <h1 class="guide-title"><?php echo htmlspecialchars($guide['title']); ?></h1>
                        <p class="guide-subtitle"><?php echo htmlspecialchars($guide['subtitle'] ?? 'Learn essential life-saving techniques for emergency situations.'); ?></p>
                    </div>
                    
                    <!-- Video Section -->
                    <?php if (!empty($guide['video_url_en'])): ?>
                    <div class="video-section mb-5">
                        <div class="video-container">
                            <iframe src="<?php echo $guide['video_url_en']; ?>" frameborder="0" allowfullscreen class="guide-video"></iframe>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Step-by-Step Guide -->
                    <?php if (!empty($guide['steps'])): ?>
                    <div class="step-guide mb-5">
                        <h3 class="step-guide-title">Step-by-Step Guide</h3>
                        <div class="steps-timeline">
                            <?php foreach ($guide['steps'] as $index => $step): ?>
                            <div class="step-item">
                                <div class="step-number">
                                    <span class="step-num"><?php echo $index + 1; ?></span>
                                    <div class="step-icon">
                                        <i class="bi bi-check-circle-fill"></i>
                                    </div>
                                </div>
                                <div class="step-content">
                                    <div class="step-texts">
                                        <div class="step-text-en">
                                            <h4 class="step-title"><?php echo htmlspecialchars($step['title_en'] ?? 'Step ' . ($index + 1)); ?></h4>
                                            <p class="step-desc"><?php echo htmlspecialchars($step['description_en'] ?? $step['desc_en'] ?? ''); ?></p>
                                        </div>
                                        <div class="step-text-ur">
                                            <h4 class="step-title-ur"><?php echo htmlspecialchars($step['title_ur'] ?? 'مرحلہ ' . ($index + 1)); ?></h4>
                                            <p class="step-desc-ur"><?php echo htmlspecialchars($step['description_ur'] ?? $step['desc_ur'] ?? ''); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Important Info Box -->
                    <?php if (!empty($guide['important_notes_en'])): ?>
                    <div class="important-box">
                        <div class="important-icon">
                            <i class="bi bi-info-circle-fill"></i>
                        </div>
                        <div class="important-content">
                            <h4>Important Information</h4>
                            <p><?php echo htmlspecialchars($guide['important_notes_en']); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                </div>
            </div>
            
            <!-- RIGHT SIDEBAR -->
            <div class="col-lg-3">
                <div class="sidebar-card glassmorphism">
                    
                    <!-- Language Toggle -->
                    <div class="language-toggle mb-4">
                        <div class="lang-tabs">
                            <button class="lang-tab active" data-lang="en">English</button>
                            <button class="lang-tab" data-lang="ur">Urdu</button>
                            <button class="lang-tab" data-lang="both">Both</button>
                        </div>
                    </div>
                    
                    <!-- Related Guides -->
                    <div class="related-guides mb-4">
                        <h3 class="sidebar-subtitle">Related Guides</h3>
                        <div class="related-grid">
                            <?php 
                            $relatedGuides = array_slice($guides, 0, 4, true);
                            foreach ($relatedGuides as $id => $relatedGuide): 
                                if ($id != $guideId):
                            ?>
                            <div class="related-item" onclick="location.href='guides.php?id=<?php echo $id; ?>'">
                                <img src="<?php echo htmlspecialchars(buildAppUrl($relatedGuide['image'])); ?>" alt="<?php echo htmlspecialchars($relatedGuide['title']); ?>" class="related-image" onerror="this.src='<?php echo htmlspecialchars(buildAppUrl(NO_IMAGE_PATH)); ?>'">
                                <span class="related-title"><?php echo htmlspecialchars($relatedGuide['title']); ?></span>
                            </div>
                            <?php 
                                endif;
                                endforeach; 
                            ?>
                        </div>
                        <button class="btn-view-all" onclick="window.location.href='guides.php'">View All Guides</button>
                    </div>
                    
                    <!-- Emergency Box -->
                    <div class="emergency-box mb-4">
                        <div class="emergency-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <div class="emergency-content">
                            <h3>In An Emergency?</h3>
                            <div class="emergency-number">1122</div>
                            <a href="tel:1122" class="btn-emergency-call">
                                <i class="bi bi-telephone-fill"></i>
                                Call 1122 Now
                            </a>
                        </div>
                    </div>
                    
                    <!-- Quick Tips -->
                    <div class="quick-tips mb-4">
                        <h3 class="sidebar-subtitle">Quick Tips</h3>
                        <ul class="tips-list">
                            <li><i class="bi bi-check-circle-fill"></i> Stay calm</li>
                            <li><i class="bi bi-check-circle-fill"></i> Ensure safety</li>
                            <li><i class="bi bi-check-circle-fill"></i> Do not move person</li>
                            <li><i class="bi bi-check-circle-fill"></i> Call emergency</li>
                            <li><i class="bi bi-check-circle-fill"></i> Provide first aid</li>
                        </ul>
                    </div>
                    
                    <!-- Share Section -->
                    <div class="share-section">
                        <h3 class="sidebar-subtitle">Share This Guide</h3>
                        <div class="social-icons">
                            <a href="#" class="social-icon facebook"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="social-icon twitter"><i class="bi bi-twitter"></i></a>
                            <a href="#" class="social-icon whatsapp"><i class="bi bi-whatsapp"></i></a>
                        </div>
                    </div>
                    
                </div>
            </div>
            
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>

<style>
/* ============================================
   GUIDE DETAIL PAGE STYLING (for detail view)
   ============================================ */

/* Main Section Background - Combined with full screen styles */
.guide-detail-section {
    background: linear-gradient(135deg, #0a1929 0%, #1e3a5f 50%, #2c5282 100%);
    position: relative;
    overflow: hidden;
}

.guide-detail-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 20%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(37, 99, 235, 0.1) 0%, transparent 50%);
    pointer-events: none;
}

/* Glassmorphism Base */
.glassmorphism {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 16px;
    box-shadow: 
        0 8px 32px rgba(0, 0, 0, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
    padding: 24px;
    position: relative;
    overflow: hidden;
}

.glassmorphism::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
}

/* ============================================
   LEFT SIDEBAR STYLING (detail view)
   ============================================ */

.sidebar-title {
    color: #ffffff;
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 20px;
    text-align: center;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

/* Search Sidebar */
.search-sidebar .search-input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 12px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.search-sidebar .search-input-wrapper:hover {
    background: rgba(255, 255, 255, 0.12);
    border-color: rgba(255, 255, 255, 0.25);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.search-input-sidebar {
    flex: 1;
    background: transparent;
    border: none;
    padding: 12px 16px;
    color: #ffffff;
    font-size: 0.9rem;
    outline: none;
}

.search-input-sidebar::placeholder {
    color: rgba(255, 255, 255, 0.6);
}

.search-btn-sidebar {
    background: rgba(59, 130, 246, 0.3);
    border: none;
    padding: 10px 12px;
    color: #ffffff;
    cursor: pointer;
    transition: all 0.3s ease;
    border-left: 1px solid rgba(255, 255, 255, 0.1);
}

.search-btn-sidebar:hover {
    background: rgba(59, 130, 246, 0.5);
}

/* Guide List */
.guides-list {
    max-height: 500px;
    overflow-y: auto;
    padding-right: 8px;
}

.guides-list::-webkit-scrollbar {
    width: 6px;
}

.guides-list::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.05);
    border-radius: 3px;
}

.guides-list::-webkit-scrollbar-thumb {
    background: rgba(59, 130, 246, 0.3);
    border-radius: 3px;
}

.guide-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    margin-bottom: 8px;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.guide-item:hover {
    background: rgba(255, 255, 255, 0.08);
    border-color: rgba(59, 130, 246, 0.3);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.guide-item.active {
    background: rgba(59, 130, 246, 0.15);
    border-color: rgba(59, 130, 246, 0.5);
    box-shadow: 
        0 0 20px rgba(59, 130, 246, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 0.1);
}

.guide-item.active::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 3px;
    background: linear-gradient(135deg, #3b82f6, #60a5fa);
    border-radius: 0 2px 2px 0;
}

.guide-item-image {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    overflow: hidden;
    flex-shrink: 0;
}

.guide-item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.guide-item-content {
    flex: 1;
    min-width: 0;
}

.guide-item-title {
    color: #ffffff;
    font-size: 0.9rem;
    font-weight: 600;
    margin: 0 0 4px 0;
    line-height: 1.3;
}

.guide-item-desc {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.8rem;
    margin: 0;
    line-height: 1.3;
}

/* Explore Box */
.explore-box {
    background: rgba(59, 130, 246, 0.1);
    border: 1px solid rgba(59, 130, 246, 0.2);
    border-radius: 12px;
    padding: 16px;
    text-align: center;
}

.explore-text {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
    margin: 0 0 12px 0;
}

.btn-explore-all {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    border: none;
    color: #ffffff;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

.btn-explore-all:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
}

/* ============================================
   CENTER CONTENT STYLING (detail view)
   ============================================ */

.main-content {
    background: rgba(255, 255, 255, 0.03);
    border-radius: 16px;
    padding: 32px;
    border: 1px solid rgba(255, 255, 255, 0.08);
}

/* Breadcrumb */
.breadcrumb-nav .breadcrumb {
    background: transparent;
    padding: 0;
    margin: 0;
}

.breadcrumb-nav .breadcrumb-item {
    color: rgba(255, 255, 255, 0.7);
    font-size: 0.9rem;
}

.breadcrumb-nav .breadcrumb-item a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb-nav .breadcrumb-item a:hover {
    color: #60a5fa;
}

.breadcrumb-nav .breadcrumb-item.active {
    color: #ffffff;
}

.breadcrumb-nav .breadcrumb-item + .breadcrumb-item::before {
    content: ">";
    color: rgba(255, 255, 255, 0.5);
}

/* Guide Header */
.guide-title {
    color: #ffffff;
    font-size: 2rem;
    font-weight: 800;
    margin: 0 0 12px 0;
    line-height: 1.2;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
}

.guide-subtitle {
    color: rgba(255, 255, 255, 0.8);
    font-size: 1.1rem;
    margin: 0;
    line-height: 1.5;
}

/* Video Section */
.video-section {
    margin: 32px 0;
}

.video-container {
    position: relative;
    border-radius: 16px;
    overflow: hidden;
    background: #000;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
}

.guide-video {
    width: 100%;
    height: 400px;
    border: none;
    display: block;
}

/* Step Guide */
.step-guide-title {
    color: #ffffff;
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0 0 24px 0;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.steps-timeline {
    position: relative;
}

.steps-timeline::before {
    content: '';
    position: absolute;
    left: 30px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: linear-gradient(180deg, rgba(59, 130, 246, 0.5), rgba(59, 130, 246, 0.2));
}

.step-item {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 32px;
    position: relative;
}

.step-number {
    position: relative;
    flex-shrink: 0;
}

.step-num {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: #ffffff;
    font-size: 1.2rem;
    font-weight: 700;
    border-radius: 50%;
    box-shadow: 
        0 4px 16px rgba(59, 130, 246, 0.4),
        0 0 20px rgba(59, 130, 246, 0.2);
    position: relative;
    z-index: 2;
}

.step-icon {
    position: absolute;
    bottom: -8px;
    right: -8px;
    width: 24px;
    height: 24px;
    background: #10b981;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 12px;
    box-shadow: 0 2px 8px rgba(16, 185, 129, 0.4);
}

.step-content {
    flex: 1;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    padding: 20px;
    backdrop-filter: blur(10px);
}

.step-texts {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}

.step-text-en,
.step-text-ur {
    padding: 0;
}

.step-title {
    color: #ffffff;
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0 0 8px 0;
}

.step-title-ur {
    color: #ffffff;
    font-size: 1rem;
    font-weight: 600;
    margin: 0 0 8px 0;
    font-family: 'Noto Sans Urdu', sans-serif;
}

.step-desc,
.step-desc-ur {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
    margin: 0;
    line-height: 1.5;
}

/* Important Box */
.important-box {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    background: linear-gradient(135deg, rgba(59, 130, 246, 0.15), rgba(37, 99, 235, 0.1));
    border: 1px solid rgba(59, 130, 246, 0.3);
    border-radius: 12px;
    padding: 20px;
    margin-top: 32px;
}

.important-icon {
    flex-shrink: 0;
    width: 40px;
    height: 40px;
    background: rgba(59, 130, 246, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #60a5fa;
    font-size: 20px;
}

.important-content h4 {
    color: #ffffff;
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0 0 8px 0;
}

.important-content p {
    color: rgba(255, 255, 255, 0.9);
    margin: 0;
    line-height: 1.5;
}

/* ============================================
   RIGHT SIDEBAR STYLING (detail view)
   ============================================ */

.sidebar-subtitle {
    color: #ffffff;
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0 0 16px 0;
}

/* Language Toggle */
.lang-tabs {
    display: flex;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    padding: 4px;
    gap: 4px;
}

.lang-tab {
    flex: 1;
    background: transparent;
    border: none;
    color: rgba(255, 255, 255, 0.7);
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 0.85rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.lang-tab:hover {
    color: rgba(255, 255, 255, 0.9);
}

.lang-tab.active {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: #ffffff;
    box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
}

/* Related Guides */
.related-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 16px;
}

.related-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    padding: 12px;
    background: rgba(255, 255, 255, 0.03);
    border: 1px solid rgba(255, 255, 255, 0.08);
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.related-item:hover {
    background: rgba(255, 255, 255, 0.08);
    border-color: rgba(59, 130, 246, 0.3);
    transform: translateY(-2px);
}

.related-image {
    width: 60px;
    height: 60px;
    border-radius: 8px;
    object-fit: cover;
}

.related-title {
    color: #ffffff;
    font-size: 0.75rem;
    font-weight: 500;
    text-align: center;
    line-height: 1.3;
}

.btn-view-all {
    width: 100%;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.15);
    color: #ffffff;
    padding: 10px;
    border-radius: 8px;
    font-size: 0.85rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-view-all:hover {
    background: rgba(255, 255, 255, 0.12);
    border-color: rgba(59, 130, 246, 0.3);
}

/* Emergency Box */
.emergency-box {
    background: linear-gradient(135deg, rgba(239, 68, 68, 0.15), rgba(220, 38, 38, 0.1));
    border: 1px solid rgba(239, 68, 68, 0.3);
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.emergency-box::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, rgba(239, 68, 68, 0.5), transparent);
}

.emergency-icon {
    width: 50px;
    height: 50px;
    background: rgba(239, 68, 68, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #f87171;
    font-size: 24px;
    margin: 0 auto 16px auto;
    box-shadow: 0 0 20px rgba(239, 68, 68, 0.3);
}

.emergency-content h3 {
    color: #ffffff;
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0 0 8px 0;
}

.emergency-number {
    color: #ffffff;
    font-size: 2.5rem;
    font-weight: 800;
    margin: 0 0 16px 0;
    text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
}

.btn-emergency-call {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #ffffff;
    text-decoration: none;
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 16px rgba(239, 68, 68, 0.4);
}

.btn-emergency-call:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(239, 68, 68, 0.5);
    color: #ffffff;
}

/* Quick Tips */
.tips-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.tips-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
    margin-bottom: 8px;
    padding: 8px;
    background: rgba(255, 255, 255, 0.03);
    border-radius: 6px;
}

.tips-list li i {
    color: #10b981;
    font-size: 14px;
    flex-shrink: 0;
}

/* Share Section */
.social-icons {
    display: flex;
    gap: 12px;
    justify-content: center;
}

.social-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 50%;
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    transition: all 0.3s ease;
}

.social-icon:hover {
    background: rgba(255, 255, 255, 0.12);
    color: #ffffff;
    transform: translateY(-2px);
}

.social-icon.facebook:hover {
    background: #1877f2;
    border-color: #1877f2;
}

.social-icon.twitter:hover {
    background: #1da1f2;
    border-color: #1da1f2;
}

.social-icon.whatsapp:hover {
    background: #25d366;
    border-color: #25d366;
}

/* ============================================
   LIST VIEW STYLING (existing styles)
   ============================================ */

/* Hover Effects */
.guide-item:hover {
    background: rgba(59,130,246,0.2) !important;
    border-color: rgba(59,130,246,0.4) !important;
    transform: translateY(-2px);
}

.featured-guide-card:hover {
    background: rgba(59,130,246,0.1) !important;
    transform: translateY(-2px);
}

.related-guide:hover {
    background: rgba(59,130,246,0.1) !important;
    transform: translateY(-1px);
}

.lang-btn:hover {
    background: rgba(59,130,246,0.2) !important;
    color: white !important;
}

.social-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.3);
}

.btn-danger:hover {
    background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%) !important;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(239, 68, 68, 0.5) !important;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(59, 130, 246, 0.4) !important;
}

.btn-outline-primary:hover {
    background: #3b82f6 !important;
    color: white !important;
    transform: translateY(-2px);
}

/* ============================================
   RESPONSIVE DESIGN
   ============================================ */

/* Tablet and Mobile Responsive */
@media (max-width: 992px) {
    .guide-detail-section .container-fluid {
        padding-left: 20px;
        padding-right: 20px;
    }
    
    .main-content {
        padding: 24px;
    }
    
    .guide-title {
        font-size: 1.75rem;
    }
    
    .step-texts {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .step-text-ur {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 16px;
        margin-top: 16px;
    }
}

@media (max-width: 768px) {
    /* Stack all columns */
    .guide-detail-section .col-lg-3,
    .guide-detail-section .col-lg-6,
    .guide-detail-section .col-md-4,
    .guide-detail-section .col-md-8,
    .guide-detail-section .col-md-12 {
        width: 100% !important;
        margin-bottom: 1.5rem;
    }
    
    /* Adjust main content */
    .main-content {
        padding: 20px;
    }
    
    .guide-title {
        font-size: 1.5rem;
    }
    
    .guide-subtitle {
        font-size: 1rem;
    }
    
    /* Video responsive */
    .guide-video {
        height: 250px;
    }
    
    /* Step timeline adjustments */
    .steps-timeline::before {
        left: 20px;
    }
    
    .step-num {
        width: 40px;
        height: 40px;
        font-size: 1rem;
    }
    
    .step-icon {
        width: 20px;
        height: 20px;
        font-size: 10px;
        bottom: -6px;
        right: -6px;
    }
    
    .step-content {
        padding: 16px;
    }
    
    /* Related guides grid */
    .related-grid {
        grid-template-columns: 1fr;
    }
    
    /* Emergency box */
    .emergency-number {
        font-size: 2rem;
    }
}

@media (max-width: 576px) {
    /* Mobile specific adjustments */
    .guide-detail-section {
        padding: 20px 0;
    }
    
    .guide-detail-section .container-fluid {
        padding-left: 15px;
        padding-right: 15px;
    }
    
    .main-content {
        padding: 16px;
    }
    
    .guide-title {
        font-size: 1.3rem;
    }
    
    .guide-subtitle {
        font-size: 0.9rem;
    }
    
    /* Video mobile */
    .guide-video {
        height: 200px;
    }
    
    /* Step items mobile */
    .step-item {
        gap: 12px;
    }
    
    .step-content {
        padding: 12px;
    }
    
    .step-title {
        font-size: 1rem;
    }
    
    .step-title-ur {
        font-size: 0.9rem;
    }
    
    .step-desc,
    .step-desc-ur {
        font-size: 0.85rem;
    }
    
    /* Sidebar adjustments */
    .glassmorphism {
        padding: 16px;
    }
    
    .sidebar-title {
        font-size: 1.1rem;
    }
    
    /* Language toggle mobile */
    .lang-tab {
        font-size: 0.75rem;
        padding: 6px 8px;
    }
    
    /* Emergency box mobile */
    .emergency-number {
        font-size: 1.8rem;
    }
    
    .btn-emergency-call {
        padding: 10px 20px;
        font-size: 0.85rem;
    }
    
    /* Important box mobile */
    .important-box {
        flex-direction: column;
        text-align: center;
    }
    
    .important-icon {
        margin: 0 auto 12px auto;
    }
}

/* List View Responsive */
@media (max-width: 768px) {
    .hero-content h1 {
        font-size: 2.5rem !important;
    }
    
    .content-card {
        padding: 1.5rem !important;
    }
    
    .sidebar-card {
        padding: 1rem !important;
    }
    
    .featured-guide-card {
        padding: 1rem !important;
    }
}

@media (max-width: 576px) {
    .hero-content h1 {
        font-size: 2rem !important;
    }
    
    .content-card h1 {
        font-size: 1.8rem !important;
    }
    
    .step-content {
        flex-direction: column !important;
        text-align: center;
    }
    
    .step-number {
        margin: 0 auto 1rem auto !important;
    }
}

/* Print Styles */
@media print {
    .sidebar-card, .breadcrumb-nav, .video-section, .share-section, .language-toggle, .emergency-box {
        display: none !important;
    }
    
    .main-content {
        background: white !important;
        color: black !important;
        box-shadow: none !important;
        border: none !important;
        padding: 20px !important;
    }
    
    .guide-title, .step-title, .step-title-ur {
        color: black !important;
    }
    
    .step-desc, .step-desc-ur {
        color: #333 !important;
    }
    
    .step-texts {
        grid-template-columns: 1fr !important;
    }
    
    .step-text-en, .step-text-ur {
        display: block !important;
        page-break-inside: avoid;
    }
    
    .important-box {
        background: #f5f5f5 !important;
        border: 1px solid #ddd !important;
        color: black !important;
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .col-lg-3, .col-lg-6, .col-md-4, .col-md-8, .col-md-12 {
        width: 100% !important;
        margin-bottom: 1.5rem;
    }
    
    .hero-content h1 {
        font-size: 2.5rem !important;
    }
    
    .content-card {
        padding: 1.5rem !important;
    }
    
    .sidebar-card {
        padding: 1rem !important;
    }
}

@media (max-width: 576px) {
    .hero-content h1 {
        font-size: 2rem !important;
    }
    
    .content-card h1 {
        font-size: 1.8rem !important;
    }
    
    .step-content {
        flex-direction: column !important;
        text-align: center;
    }
    
    .step-number {
        margin: 0 auto 1rem auto !important;
    }
}
</style>

<script>
// Combined JavaScript for both list and detail views

document.addEventListener('DOMContentLoaded', function() {
    
    // Search functionality for list view
    const searchInput = document.getElementById('guideSearch');
    const guideItems = document.querySelectorAll('#guideList .guide-item');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            guideItems.forEach(item => {
                const title = item.querySelector('h4').textContent.toLowerCase();
                const desc = item.querySelector('p').textContent.toLowerCase();
                
                if (title.includes(searchTerm) || desc.includes(searchTerm)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }
    
    // Guide item click handling for list view
    document.querySelectorAll('#guideList .guide-item').forEach(item => {
        item.addEventListener('click', function() {
            const guideId = this.getAttribute('data-id');
            window.location.href = 'guides.php?id=' + guideId;
        });
    });
    
    // Language Toggle for detail view
    const langTabs = document.querySelectorAll('.lang-tab');
    const stepTextEn = document.querySelectorAll('.step-text-en');
    const stepTextUr = document.querySelectorAll('.step-text-ur');
    
    if (langTabs.length > 0) {
        langTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                // Remove active class from all tabs
                langTabs.forEach(t => t.classList.remove('active'));
                // Add active class to clicked tab
                this.classList.add('active');
                
                const lang = this.getAttribute('data-lang');
                
                // Show/hide language content based on selection
                stepTextEn.forEach(text => {
                    if (lang === 'en') {
                        text.style.display = 'block';
                    } else if (lang === 'ur') {
                        text.style.display = 'none';
                    } else if (lang === 'both') {
                        text.style.display = 'block';
                    }
                });
                
                stepTextUr.forEach(text => {
                    if (lang === 'en') {
                        text.style.display = 'none';
                    } else if (lang === 'ur') {
                        text.style.display = 'block';
                    } else if (lang === 'both') {
                        text.style.display = 'block';
                    }
                });
                
                // Adjust grid layout for 'both' option
                const stepTexts = document.querySelectorAll('.step-texts');
                stepTexts.forEach(texts => {
                    if (lang === 'both') {
                        texts.style.gridTemplateColumns = '1fr 1fr';
                    } else {
                        texts.style.gridTemplateColumns = '1fr';
                    }
                });
            });
        });
    }
    
    // Language Toggle for list view
    const langBtns = document.querySelectorAll('.lang-btn');
    if (langBtns.length > 0) {
        langBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.lang-btn').forEach(b => {
                    b.classList.remove('active');
                    b.style.background = 'transparent';
                    b.style.color = '#94a3b8';
                });
                this.classList.add('active');
                this.style.background = 'linear-gradient(135deg, #3b82f6 0%, #2563eb 100%)';
                this.style.color = 'white';
            });
        });
    }
    
    // Emergency Call
    const emergencyBtn = document.querySelector('.btn-danger, .btn-emergency-call');
    if (emergencyBtn) {
        emergencyBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if(confirm('Are you sure you want to call 1122? This is an emergency number.')) {
                window.location.href = 'tel:1122';
            }
        });
    }
    
    // Social Share
    const socialBtns = document.querySelectorAll('.social-btn, .social-icon');
    socialBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const url = window.location.href;
            const title = document.querySelector('h1')?.textContent || 'First Aid Guides - AidPak';
            
            if(this.querySelector('.bi-facebook') || this.classList.contains('facebook')) {
                window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}`, '_blank');
            } else if(this.querySelector('.bi-twitter') || this.classList.contains('twitter')) {
                window.open(`https://twitter.com/intent/tweet?url=${encodeURIComponent(url)}&text=${encodeURIComponent(title)}`, '_blank');
            } else if(this.querySelector('.bi-whatsapp') || this.classList.contains('whatsapp')) {
                window.open(`https://wa.me/?text=${encodeURIComponent(title + ' ' + url)}`, '_blank');
            }
        });
    });
    
    // Featured guide cards click handling
    const featuredCards = document.querySelectorAll('.featured-guide-card');
    featuredCards.forEach(card => {
        card.addEventListener('click', function() {
            // The onclick attribute will handle navigation
        });
    });
    
    // Related guide items click handling
    const relatedItems = document.querySelectorAll('.related-guide, .related-item');
    relatedItems.forEach(item => {
        item.addEventListener('click', function() {
            // The onclick attribute will handle navigation
        });
    });
    
    // Add hover effects
    const hoverableItems = document.querySelectorAll('.guide-item, .featured-guide-card, .related-guide, .related-item');
    hoverableItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
});
</script>

<style>
/* YouTube-style Thumbnail Cards */
.youtube-thumbnail-card {
    transition: all 0.3s ease;
    border: 1px solid rgba(255,255,255,0.1) !important;
}

.youtube-thumbnail-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    border-color: rgba(59,130,246,0.4) !important;
}

.thumbnail-container {
    position: relative;
    overflow: hidden;
    border-radius: 8px 8px 0 0;
}

.thumbnail-image {
    transition: transform 0.3s ease;
}

.youtube-thumbnail-card:hover .thumbnail-image {
    transform: scale(1.05);
}

.youtube-thumbnail-card:hover .thumbnail-overlay {
    opacity: 1;
}

/* Responsive Design */
@media (max-width: 768px) {
    .featured-guide-card {
        margin-bottom: 1rem;
    }
    
    .guide-info h4 {
        font-size: 1rem !important;
    }
    
    .guide-info p {
        font-size: 0.8rem !important;
    }
}

@media (max-width: 576px) {
    .guide-info {
        padding: 0.75rem !important;
    }
    
    .guide-info h4 {
        font-size: 0.9rem !important;
    }
    
    .guide-info p {
        font-size: 0.75rem !important;
    }
}

/* Enhanced hover effects for all guide cards */
.guide-item:hover {
    background: rgba(59,130,246,0.1) !important;
    border-color: rgba(59,130,246,0.3) !important;
    transform: translateY(-2px);
}

.related-guide:hover {
    background: rgba(59,130,246,0.1) !important;
    transform: translateY(-2px);
}

.related-item:hover {
    transform: translateY(-2px);
}

/* Image loading optimization */
.thumbnail-image {
    loading: lazy;
}

/* Smooth transitions */
* {
    transition: color 0.2s ease, background-color 0.2s ease, border-color 0.2s ease, transform 0.3s ease, box-shadow 0.3s ease;
}
</style>
