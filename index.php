<?php
// Include authentication helper
require_once 'includes/auth_helper.php';
// Include database class
require_once 'config/database.php';

// Homepage is publicly accessible - no login required

// Set page specific variables
$page_title = 'AidPak - Pakistan\'s Quick First Aid Guide';
$page_description = 'AidPak - Pakistan\'s comprehensive first aid guide. Emergency medical assistance, step-by-step guides, and emergency numbers for Pakistan.';
$page_keywords = 'first aid, Pakistan, emergency, medical help, ambulance, hospital, health guide';

// Get current user
$currentUser = getCurrentUser();

// Include header
include 'includes/header.php';

// Fetch dynamic content from database
try {
    $db = new Database();
    $db_conn = $db->getConnection();
    
    // Fetch site settings
    $settings_res = [];
    $settings_query = $db_conn->query("SELECT setting_key, setting_value FROM site_settings");
    if ($settings_query) {
        $settings_res = $settings_query->fetch_all(MYSQLI_ASSOC);
    }
    $s = [];
    foreach ($settings_res as $row) { $s[$row['setting_key']] = $row['setting_value']; }
    
    // Fetch feature cards
    $features = [];
    $features_query = $db_conn->query("SELECT * FROM feature_cards ORDER BY sort_order ASC");
    if ($features_query) {
        $features = $features_query->fetch_all(MYSQLI_ASSOC);
    }
    
    // Fetch popular guides (featured or most viewed)
    $popular_guides = [];
    $popular_guides_query = $db_conn->query("SELECT * FROM guides WHERE status = 'active' ORDER BY views DESC, created_at DESC LIMIT 5");
    if ($popular_guides_query) {
        $popular_guides = $popular_guides_query->fetch_all(MYSQLI_ASSOC);
    }
    
    // Fetch stats
    $stats_res = [];
    $stats_query = $db_conn->query("SELECT * FROM stats ORDER BY sort_order ASC");
    if ($stats_query) {
        $stats_res = $stats_query->fetch_all(MYSQLI_ASSOC);
    }
    
} catch (Exception $e) {
    // Fallback handled in the view
}
?>

<!-- Custom CSS for Premium Dark Theme -->
<style>
/* Custom Animations */
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

@keyframes pulse-glow {
    0%, 100% { opacity: 0.3; }
    50% { opacity: 0.8; }
}

@keyframes slide-in-up {
    from { 
        opacity: 0;
        transform: translateY(30px);
    }
    to { 
        opacity: 1;
        transform: translateY(0);
    }
}

/* Hero Section Animations */
.hero-content {
    animation: slide-in-up 1s ease-out;
}

.hero-badge {
    animation: pulse-glow 2s ease-in-out infinite;
}

/* Button Hover Effects */
.btn-primary-hero:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(59,130,246,0.5);
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
}

.btn-secondary-hero:hover {
    transform: translateY(-2px);
    background: rgba(59,130,246,0.1);
    border-color: rgba(59,130,246,0.8);
    box-shadow: 0 8px 30px rgba(59,130,246,0.2);
}

/* Search Box Effects */
.search-box:hover {
    border-color: rgba(59,130,246,0.6);
    box-shadow: 0 0 20px rgba(59,130,246,0.2);
}

.search-box:focus-within {
    border-color: rgba(59,130,246,0.8);
    box-shadow: 0 0 30px rgba(59,130,246,0.3);
}

.search-btn:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    transform: scale(1.05);
}

/* Tag Hover Effects */
.tag:hover {
    background: rgba(59,130,246,0.3);
    border-color: rgba(59,130,246,0.6);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(59,130,246,0.3);
}

/* Feature Card Hover Effects */
.feature-card:hover {
    transform: translateY(-8px);
    border-color: rgba(59,130,246,0.3);
    box-shadow: 0 20px 40px rgba(0,0,0,0.4);
}

.feature-card:hover .card-glow {
    opacity: 1;
}

.feature-icon {
    transition: all 0.3s ease;
}

.feature-card:hover .feature-icon {
    transform: scale(1.1);
    box-shadow: 0 10px 30px rgba(59,130,246,0.4);
}

/* Guide Card Hover Effects */
.guide-card:hover {
    transform: scale(1.05);
    box-shadow: 0 15px 35px rgba(0,0,0,0.5);
}

.guide-card:hover .guide-overlay {
    background: linear-gradient(to bottom, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.9) 100%);
}

.guide-card:hover img {
    transform: scale(1.1);
    transition: transform 0.3s ease;
}

.guide-link:hover {
    transform: translateX(5px);
    color: #60a5fa;
}

/* Step Circle Hover Effects */
.step-circle {
    transition: all 0.3s ease;
}

.step-item:hover .step-circle {
    transform: scale(1.15);
    box-shadow: 0 0 40px rgba(59,130,246,0.7);
}

.step-item:hover .step-glow {
    opacity: 1;
    transform: translate(-50%, -50%) scale(1.2);
}

/* Stat Card Hover Effects */
.stat-card:hover {
    transform: translateY(-8px);
    border-color: rgba(59,130,246,0.3);
    box-shadow: 0 20px 40px rgba(0,0,0,0.4);
}

.stat-icon {
    transition: all 0.3s ease;
}

.stat-card:hover .stat-icon {
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 10px 30px rgba(59,130,246,0.4);
}

/* Newsletter Form Effects */
.subscribe-form input:focus {
    border-color: rgba(59,130,246,0.6);
    box-shadow: 0 0 20px rgba(59,130,246,0.2);
}

.subscribe-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(59,130,246,0.5);
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
}

/* Newsletter Image Hover */
.newsletter-image:hover img {
    transform: scale(1.02);
    transition: transform 0.3s ease;
}

.floating-light {
    animation: float 3s ease-in-out infinite, pulse-glow 2s ease-in-out infinite;
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2rem !important;
    }
    
    .hero-description {
        font-size: 1rem !important;
    }
    
    .hero-buttons {
        flex-direction: column;
        width: 100%;
    }
    
    .btn-primary-hero,
    .btn-secondary-hero {
        width: 100%;
        justify-content: center;
    }
    
    .search-card {
        padding: 30px 20px !important;
    }
    
    .subscribe-form {
        flex-direction: column !important;
    }
    
    .subscribe-form input,
    .subscribe-form button {
        width: 100%;
    }
    
    .steps-timeline {
        flex-direction: column;
        gap: 40px;
    }
    
    .timeline-line {
        display: none;
    }
    
    .step-item {
        max-width: 200px;
        margin: 0 auto;
    }
    
    .newsletter-title {
        font-size: 1.8rem !important;
    }
    
    .features-title,
    .guides-title,
    .steps-title,
    .stats-title {
        font-size: 1.8rem !important;
    }
}

@media (max-width: 576px) {
    .hero-section {
        min-height: auto;
        padding: 60px 0;
    }
    
    .search-section,
    .features-section,
    .guides-section,
    .emergency-steps-section,
    .stats-section,
    .newsletter-section {
        padding: 60px 0 !important;
    }
    
    .feature-card,
    .stat-card {
        padding: 25px 20px !important;
    }
    
    .guide-card {
        height: 280px !important;
    }
    
    .guide-overlay {
        padding: 20px !important;
    }
    
    .guide-title {
        font-size: 1.2rem !important;
    }
    
    .newsletter-content {
        text-align: center;
    }
    
    .newsletter-image {
        margin-top: 30px;
    }
}

/* Smooth Scroll */
html {
    scroll-behavior: smooth;
}

/* Custom Scrollbar */
::-webkit-scrollbar {
    width: 10px;
}

::-webkit-scrollbar-track {
    background: #0a0e27;
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    border-radius: 5px;
}

::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
}

/* Selection Color */
::selection {
    background: rgba(59,130,246,0.3);
    color: white;
}

/* Focus States for Accessibility */
button:focus,
input:focus,
[tabindex]:focus {
    outline: 2px solid rgba(59,130,246,0.6);
    outline-offset: 2px;
}

/* Loading Animation */
@keyframes shimmer {
    0% { background-position: -1000px 0; }
    100% { background-position: 1000px 0; }
}

.loading {
    background: linear-gradient(90deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.1) 50%, rgba(255,255,255,0.05) 100%);
    background-size: 1000px 100%;
    animation: shimmer 2s infinite;
}

/* FORCED MOBILE LAYOUT FIX */
@media (max-width: 992px) {
    html, body {
        height: 100% !important;
        display: flex !important;
        flex-direction: column !important;
    }
    body {
        min-height: 100vh !important;
    }
    main, .main-content {
        flex: 1 0 auto !important;
        display: block !important;
        width: 100% !important;
        position: relative !important;
    }
    footer, .professional-footer {
        flex-shrink: 0 !important;
        margin-top: auto !important;
        position: relative !important;
        width: 100% !important;
    }
    .premium-emergency-header {
        position: relative !important;
        top: auto !important;
        left: auto !important;
        width: 100% !important;
        z-index: 1001 !important;
    }
}
</style>

<!-- HERO SECTION -->
<section class="hero-section" style="position: relative; display: flex; align-items: center; background: linear-gradient(135deg, #0a0e27 0%, #151932 50%, #0a0e27 100%); overflow: hidden;">
    <!-- Cinematic Background -->
    <div class="hero-background" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; opacity: 0.3;"></div>
    
    <!-- Dark Overlay -->
    <div class="hero-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(10,14,39,0.9) 0%, rgba(21,25,50,0.8) 50%, rgba(10,14,39,0.9) 100%);"></div>
    
    <!-- Blue Glow Effect -->
    <div class="hero-glow" style="position: absolute; top: 50%; left: 0; right: 0; height: 400px; background: radial-gradient(ellipse at center, rgba(59,130,246,0.15) 0%, transparent 70%); transform: translateY(-50%);"></div>
    
    <div class="container-fluid" style="position: relative; z-index: 10;">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-content" data-aos="fade-right">
                    <!-- Badge -->
                    <div class="hero-badge mb-4" style="display: inline-block; background: rgba(59,130,246,0.2); border: 1px solid rgba(59,130,246,0.3); backdrop-filter: blur(10px); padding: 8px 20px; border-radius: 50px; color: #60a5fa; font-weight: 600; font-size: 14px; letter-spacing: 1px;">
                        <i class="bi bi-shield-check me-2"></i><?php echo $s['hero_badge'] ?? 'EMERGENCY READY'; ?>
                    </div>

                    <!-- Main Heading -->
                    <h1 class="hero-title" style="font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 800; line-height: 1.1; margin-bottom: 24px; background: linear-gradient(135deg, #ffffff 0%, #60a5fa 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        <?php echo $s['hero_title'] ?? 'Be Prepared.<br>Save Lives.'; ?>
                    </h1>

                    <!-- Supporting Paragraph -->
                    <p class="hero-description" style="font-size: 1.25rem; line-height: 1.6; color: #94a3b8; margin-bottom: 40px; max-width: 500px;">
                        <?php echo $s['hero_description'] ?? 'Access life-saving first aid guides instantly. Be the hero in emergency situations with step-by-step medical instructions designed for Pakistan.'; ?>
                    </p>

                    <!-- CTA Buttons -->
                    <div class="hero-buttons" style="display: flex; gap: 16px; flex-wrap: wrap;">
                        <a href="<?php echo $s['hero_cta_primary_link'] ?? 'signup.php'; ?>" class="btn-primary-hero" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; padding: 16px 32px; border-radius: 12px; font-weight: 600; font-size: 16px; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 4px 20px rgba(59,130,246,0.3); text-decoration: none; display: inline-flex; align-items: center;">
                            <i class="bi bi-play-circle me-2"></i><?php echo $s['hero_cta_primary_text'] ?? 'Get Started'; ?>
                        </a>
                        <a href="<?php echo $s['hero_cta_secondary_link'] ?? 'guides.php'; ?>" class="btn-secondary-hero" style="background: transparent; color: #60a5fa; border: 2px solid rgba(59,130,246,0.5); padding: 14px 30px; border-radius: 12px; font-weight: 600; font-size: 16px; cursor: pointer; transition: all 0.3s ease; backdrop-filter: blur(10px); text-decoration: none; display: inline-flex; align-items: center;">
                            <i class="bi bi-book me-2"></i><?php echo $s['hero_cta_secondary_text'] ?? 'Explore Guides'; ?>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="hero-image" data-aos="fade-left" style="animation: float 6s ease-in-out infinite; text-align: center;">
                    <img src="<?php echo $s['hero_image'] ?? 'assets/images/right2.png'; ?>" alt="Emergency First Aid" style="width: 85%; max-width: 450px; height: auto; filter: drop-shadow(0 20px 50px rgba(0,0,0,0.5));">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FEATURE CARDS SECTION -->
<section class="features-section" style="background: linear-gradient(135deg, #151932 0%, #0a0e27 100%);">
    <div class="container-fluid">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="features-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 16px;">Why Choose AidPak</h2>
            <p class="features-subtitle" style="color: #94a3b8; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">Everything you need for emergency medical response in one platform</p>
        </div>
        
        <!-- Feature Cards Grid -->
        <div class="row g-4">
            <?php foreach ($features as $feature): ?>
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; height: 100%; transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="card-glow" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at center, rgba(59,130,246,0.1) 0%, transparent 70%); opacity: 0; transition: opacity 0.3s ease;"></div>
                    <div class="feature-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 20px; position: relative; z-index: 1;">
                        <i class="bi <?php echo $feature['icon']; ?>" style="font-size: 24px; color: white;"></i>
                    </div>
                    <div style="position: relative; z-index: 1;">
                        <h3 class="feature-title" style="font-size: 1.25rem; font-weight: 600; color: white; margin-bottom: 12px;"><?php echo htmlspecialchars($feature['title']); ?></h3>
                        <p class="feature-description" style="color: #94a3b8; line-height: 1.6;"><?php echo htmlspecialchars($feature['description']); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- POPULAR FIRST AID GUIDES -->
<section class="guides-section" style="background: linear-gradient(135deg, #0a0e27 0%, #151932 100%);">
    <div class="container-fluid">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="guides-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 16px;">Popular First Aid Guides</h2>
            <p class="guides-subtitle" style="color: #94a3b8; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">Essential life-saving skills everyone should know</p>
        </div>
        
        <!-- Guide Cards -->
        <div class="row g-4 justify-content-center">
            <?php foreach ($popular_guides as $guide): ?>
            <div class="col-md-6 col-lg-4">
                <div class="guide-card" onclick="window.location.href='guides.php?id=<?php echo $guide['id']; ?>'" style="position: relative; border-radius: 20px; overflow: hidden; height: 320px; cursor: pointer; transition: all 0.3s ease; background: #1a1f3a;">
                    <?php if (!empty($guide['image'])): ?>
                    <img src="assets/images/<?php echo $guide['image']; ?>" alt="<?php echo htmlspecialchars($guide['title']); ?>" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.style.display='none'">
                    <?php endif; ?>
                    <div class="guide-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.8) 100%); display: flex; flex-direction: column; justify-content: flex-end; padding: 30px; transition: all 0.3s ease;">
                        <?php if ($guide['priority'] === 'CRITICAL'): ?>
                            <span class="guide-category" style="background: rgba(239,68,68,0.2); color: #ef4444; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; width: fit-content; margin-bottom: 12px;">CRITICAL</span>
                        <?php endif; ?>
                        <h3 class="guide-title" style="font-size: 1.5rem; font-weight: 700; color: white; margin-bottom: 8px;"><?php echo htmlspecialchars($guide['title']); ?></h3>
                        <p class="guide-description" style="color: #94a3b8; margin-bottom: 16px;"><?php echo htmlspecialchars(substr($guide['description'], 0, 80)) . '...'; ?></p>
                        <span class="guide-link" style="color: #3b82f6; font-weight: 600; display: inline-flex; align-items: center;">
                            Read Guide →
                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- EMERGENCY STEPS SECTION -->
<section class="emergency-steps-section" style="background: linear-gradient(135deg, #151932 0%, #0a0e27 100%); position: relative;">
    <!-- Background Glow -->
    <div class="steps-glow" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 1000px; height: 400px; background: radial-gradient(ellipse at center, rgba(59,130,246,0.08) 0%, transparent 70%);"></div>
    
    <div class="container-fluid" style="position: relative; z-index: 10;">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="steps-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 16px;">In Emergency, Every Second Counts</h2>
            <p class="steps-subtitle" style="color: #94a3b8; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">Follow these critical steps to save lives</p>
        </div>
        
        <!-- Steps Timeline -->
        <div class="steps-timeline" style="display: flex; justify-content: space-between; align-items: center; position: relative; max-width: 1000px; margin: 0 auto;">
            <!-- Connecting Line -->
            <div class="timeline-line" style="position: absolute; top: 50%; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, rgba(59,130,246,0.3) 0%, rgba(59,130,246,0.6) 50%, rgba(59,130,246,0.3) 100%); transform: translateY(-50%);"></div>
            
            <!-- Step 1: Stay Calm -->
            <div class="step-item" style="text-align: center; position: relative; z-index: 1;">
                <div class="step-circle" style="width: 80px; height: 80px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; box-shadow: 0 0 30px rgba(59,130,246,0.5); position: relative;">
                    <i class="bi bi-emoji-smile" style="font-size: 28px; color: white;"></i>
                    <div class="step-glow" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100px; height: 100px; background: radial-gradient(circle at center, rgba(59,130,246,0.3) 0%, transparent 70%);"></div>
                </div>
                <h3 class="step-title" style="font-size: 1.1rem; font-weight: 600; color: white; margin-bottom: 8px;">Stay Calm</h3>
                <p class="step-description" style="color: #94a3b8; font-size: 0.9rem; max-width: 120px; margin: 0 auto;">Keep emotions under control</p>
            </div>
            
            <!-- Step 2: Assess -->
            <div class="step-item" style="text-align: center; position: relative; z-index: 1;">
                <div class="step-circle" style="width: 80px; height: 80px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; box-shadow: 0 0 30px rgba(16,185,129,0.5); position: relative;">
                    <i class="bi bi-search" style="font-size: 28px; color: white;"></i>
                    <div class="step-glow" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100px; height: 100px; background: radial-gradient(circle at center, rgba(16,185,129,0.3) 0%, transparent 70%);"></div>
                </div>
                <h3 class="step-title" style="font-size: 1.1rem; font-weight: 600; color: white; margin-bottom: 8px;">Assess</h3>
                <p class="step-description" style="color: #94a3b8; font-size: 0.9rem; max-width: 120px; margin: 0 auto;">Check the situation</p>
            </div>
            
            <!-- Step 3: Provide Aid -->
            <div class="step-item" style="text-align: center; position: relative; z-index: 1;">
                <div class="step-circle" style="width: 80px; height: 80px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; box-shadow: 0 0 30px rgba(245,158,11,0.5); position: relative;">
                    <i class="bi bi-heart-pulse" style="font-size: 28px; color: white;"></i>
                    <div class="step-glow" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100px; height: 100px; background: radial-gradient(circle at center, rgba(245,158,11,0.3) 0%, transparent 70%);"></div>
                </div>
                <h3 class="step-title" style="font-size: 1.1rem; font-weight: 600; color: white; margin-bottom: 8px;">Provide Aid</h3>
                <p class="step-description" style="color: #94a3b8; font-size: 0.9rem; max-width: 120px; margin: 0 auto;">Give first assistance</p>
            </div>
            
            <!-- Step 4: Call for Help -->
            <div class="step-item" style="text-align: center; position: relative; z-index: 1;">
                <div class="step-circle" style="width: 80px; height: 80px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; box-shadow: 0 0 30px rgba(239,68,68,0.5); position: relative;">
                    <i class="bi bi-telephone-fill" style="font-size: 28px; color: white;"></i>
                    <div class="step-glow" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100px; height: 100px; background: radial-gradient(circle at center, rgba(239,68,68,0.3) 0%, transparent 70%);"></div>
                </div>
                <h3 class="step-title" style="font-size: 1.1rem; font-weight: 600; color: white; margin-bottom: 8px;">Call for Help</h3>
                <p class="step-description" style="color: #94a3b8; font-size: 0.9rem; max-width: 120px; margin: 0 auto;">Contact emergency services</p>
            </div>
            
            <!-- Step 5: Stay with Them -->
            <div class="step-item" style="text-align: center; position: relative; z-index: 1;">
                <div class="step-circle" style="width: 80px; height: 80px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; box-shadow: 0 0 30px rgba(139,92,246,0.5); position: relative;">
                    <i class="bi bi-person-heart" style="font-size: 28px; color: white;"></i>
                    <div class="step-glow" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100px; height: 100px; background: radial-gradient(circle at center, rgba(139,92,246,0.3) 0%, transparent 70%);"></div>
                </div>
                <h3 class="step-title" style="font-size: 1.1rem; font-weight: 600; color: white; margin-bottom: 8px;">Stay with Them</h3>
                <p class="step-description" style="color: #94a3b8; font-size: 0.9rem; max-width: 120px; margin: 0 auto;">Provide comfort & support</p>
            </div>
        </div>
    </div>
</section>

<!-- STATS SECTION -->
<section class="stats-section" style="background: linear-gradient(135deg, #0a0e27 0%, #151932 100%);">
    <div class="container-fluid">
        <div class="row g-4">
            <?php foreach ($stats_res as $stat): ?>
            <div class="col-md-6 col-lg-3">
                <div class="stat-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 40px 30px; text-align: center; transition: all 0.3s ease; position: relative; overflow: hidden;">
                    <div class="stat-glow" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at center, rgba(59,130,246,0.1) 0%, transparent 70%);"></div>
                    <div class="stat-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; position: relative; z-index: 1;">
                        <i class="bi <?php echo $stat['icon']; ?>" style="font-size: 24px; color: white;"></i>
                    </div>
                    <div style="position: relative; z-index: 1;">
                        <h3 class="stat-number" style="font-size: 2.5rem; font-weight: 800; color: white; margin-bottom: 8px;"><?php echo htmlspecialchars($stat['number']); ?></h3>
                        <p class="stat-label" style="color: #94a3b8; font-size: 1rem; margin: 0;"><?php echo htmlspecialchars($stat['label']); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- NEWSLETTER / SUBSCRIBE SECTION -->
<section class="newsletter-section" style="background: linear-gradient(135deg, #151932 0%, #0a0e27 100%); position: relative;">
    <!-- Background Glow -->
    <div class="newsletter-glow" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 1200px; height: 600px; background: radial-gradient(ellipse at center, rgba(59,130,246,0.08) 0%, transparent 70%);"></div>
    
    <div class="container-fluid" style="position: relative; z-index: 10;">
        <div class="row align-items-center">
            <!-- Left Content -->
            <div class="col-lg-6">
                <div class="newsletter-content">
                    <!-- Badge -->
                    <div class="newsletter-badge mb-4" style="display: inline-block; background: rgba(59,130,246,0.2); border: 1px solid rgba(59,130,246,0.3); backdrop-filter: blur(10px); padding: 8px 20px; border-radius: 50px; color: #60a5fa; font-weight: 600; font-size: 14px; letter-spacing: 1px;">
                        <i class="bi bi-bell me-2"></i>STAY UPDATED
                    </div>
                    
                    <!-- Heading -->
                    <h2 class="newsletter-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 20px; line-height: 1.2;">
                        Get Life-Saving Tips Delivered to Your Inbox
                    </h2>
                    
                    <!-- Description -->
                    <p class="newsletter-description" style="color: #94a3b8; font-size: 1.1rem; line-height: 1.6; margin-bottom: 40px;">
                        Join thousands of Pakistanis who receive emergency preparedness tips, first aid updates, and critical health alerts. Be ready when it matters most.
                    </p>
                    
                    <!-- Subscribe Form -->
                    <div class="subscribe-form" style="display: flex; gap: 16px; margin-bottom: 20px;">
                        <input type="email" placeholder="Enter your email address" style="flex: 1; background: rgba(255,255,255,0.08); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 16px 20px; color: white; font-size: 16px; outline: none; backdrop-filter: blur(10px);">
                        <button class="subscribe-btn" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; padding: 16px 32px; border-radius: 12px; font-weight: 600; font-size: 16px; cursor: pointer; transition: all 0.3s ease; white-space: nowrap;">
                            Subscribe
                        </button>
                    </div>
                    
                    <!-- Privacy Note -->
                    <p class="privacy-note" style="color: #64748b; font-size: 0.9rem;">
                        <i class="bi bi-lock me-1"></i>We respect your privacy. Unsubscribe at any time.
                    </p>
                </div>
            </div>
            
            <!-- Right Image -->
            <div class="col-lg-6">
                <div class="newsletter-image" style="position: relative;">
                    <img src="assets/images/firstaidkit.png" alt="First Aid Kit" style="width: 100%; height: auto;">
                    
                    <!-- Floating Light Effect -->
                    <div class="floating-light" style="position: absolute; top: 20px; right: 20px; width: 60px; height: 60px; background: radial-gradient(circle at center, rgba(59,130,246,0.6) 0%, transparent 70%); border-radius: 50%; animation: float 3s ease-in-out infinite;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Include footer
require_once 'includes/footer.php';
?>
