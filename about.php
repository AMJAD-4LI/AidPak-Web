<?php
require_once 'config.php';
include 'includes/functions.php';

// Set language to English only
$lang = 'en';

$pageTitle = 'About';
?>
<?php include 'includes/header.php'; ?>

<!-- Custom CSS for About Page -->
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

/* Card Hover Effects */
.feature-card {
    transition: all 0.3s ease;
}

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

/* Team Card Hover Effects */
.team-card {
    transition: all 0.3s ease;
}

.team-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.4);
}

.team-card:hover img {
    transform: scale(1.05);
    transition: transform 0.3s ease;
}

/* Step Hover Effects */
.step-item {
    transition: all 0.3s ease;
}

.step-item:hover {
    transform: translateY(-4px);
}

.step-item:hover .step-circle {
    transform: scale(1.15);
    box-shadow: 0 0 40px rgba(59,130,246,0.7);
}

/* CTA Button */
.cta-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(59,130,246,0.5);
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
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
    
    .feature-card {
        margin-bottom: 20px;
    }
    
    .team-card {
        margin-bottom: 20px;
    }
}

@media (max-width: 576px) {
    .hero-section {
        padding: 100px 0;
    }
    
    .about-section,
    .mission-section,
    .features-section,
    .stats-section,
    .team-section,
    .steps-section,
    .cta-section {
        padding: 60px 0 !important;
    }
    
    .feature-card,
    .team-card {
        padding: 25px 20px !important;
    }
}
</style>

<!-- HERO SECTION -->
<section class="hero-section" style="position: relative; min-height: 60vh; display: flex; align-items: center; background: linear-gradient(135deg, #0a0e27 0%, #151932 50%, #0a0e27 100%); overflow: hidden;">
    <!-- Cinematic Background -->
    <div class="hero-background" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'); background-size: cover; background-position: center; opacity: 0.3;"></div>
    
    <!-- Dark Overlay -->
    <div class="hero-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(10,14,39,0.9) 0%, rgba(21,25,50,0.8) 50%, rgba(10,14,39,0.9) 100%);"></div>
    
    <!-- Blue Glow Effect -->
    <div class="hero-glow" style="position: absolute; top: 50%; left: 0; right: 0; height: 400px; background: radial-gradient(ellipse at center, rgba(59,130,246,0.15) 0%, transparent 70%); transform: translateY(-50%);"></div>
    
    <div class="container-fluid" style="position: relative; z-index: 10;">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <!-- Badge -->
                    <div class="hero-badge mb-4" style="display: inline-block; background: rgba(59,130,246,0.2); border: 1px solid rgba(59,130,246,0.3); backdrop-filter: blur(10px); padding: 8px 20px; border-radius: 50px; color: #60a5fa; font-weight: 600; font-size: 14px; letter-spacing: 1px;">
                        <i class="bi bi-heart-pulse-fill me-2"></i>SAVING LIVES
                    </div>
                    
                    <!-- Main Heading -->
                    <h1 class="hero-title" style="font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 800; line-height: 1.1; margin-bottom: 24px; background: linear-gradient(135deg, #ffffff 0%, #60a5fa 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        About AidPak
                    </h1>
                    
                    <!-- Supporting Paragraph -->
                    <p class="hero-description" style="font-size: 1.25rem; line-height: 1.6; color: #94a3b8; margin-bottom: 40px; max-width: 600px;">
                        Empowering people with life-saving knowledge and emergency support across Pakistan.
                    </p>
                    
                    <!-- Hero Buttons -->
                    <div class="hero-buttons" style="display: flex; gap: 16px; flex-wrap: wrap;">
                        <button class="btn-primary-hero" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; padding: 14px 30px; border-radius: 12px; font-weight: 600; font-size: 16px; cursor: pointer; transition: all 0.3s ease; backdrop-filter: blur(10px);">
                            <i class="bi bi-book me-2"></i>Explore Guides
                        </button>
                        <button class="btn-secondary-hero" style="background: transparent; color: #60a5fa; border: 2px solid rgba(59,130,246,0.5); padding: 14px 30px; border-radius: 12px; font-weight: 600; font-size: 16px; cursor: pointer; transition: all 0.3s ease; backdrop-filter: blur(10px);">
                            <i class="bi bi-headset me-2"></i>Contact Support
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image">
                    <img src="assets/images/aboutleft.png" alt="About AidPak" style="width: 100%; height: auto;">
                </div>
            </div>
        </div>
    </div>
    <!-- Decorative elements -->
    <div class="hero-decoration hero-decoration-1"></div>
    <div class="hero-decoration hero-decoration-2"></div>
</section>

<!-- WHO WE ARE SECTION -->
<section class="about-section" style="background: linear-gradient(135deg, #0a0e27 0%, #151932 100%);">
    <div class="container-fluid">
        <div class="row align-items-center">
            <!-- Left Image -->
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="about-image" style="position: relative;">
                    <img src="assets/images/about.jpg" alt="Medical Team" style="width: 100%; height: auto; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.3);">
                    
                    <!-- Floating Light Effect -->
                    <div class="floating-light" style="position: absolute; top: 20px; right: 20px; width: 60px; height: 60px; background: radial-gradient(circle at center, rgba(59,130,246,0.6) 0%, transparent 70%); border-radius: 50%; animation: float 3s ease-in-out infinite;"></div>
                </div>
            </div>
            
            <!-- Right Content -->
            <div class="col-lg-6">
                <div class="about-content">
                    <!-- Section Title -->
                    <h2 class="about-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 20px;">Who We Are</h2>
                    
                    <!-- Description -->
                    <p class="about-description" style="color: #94a3b8; font-size: 1.1rem; line-height: 1.6; margin-bottom: 20px;">
                        AidPak is Pakistan's leading first aid awareness and emergency support platform, dedicated to empowering every citizen with life-saving knowledge and skills.
                    </p>
                    
                    <p class="about-description" style="color: #94a3b8; font-size: 1.1rem; line-height: 1.6; margin-bottom: 30px;">
                        We provide comprehensive, easy-to-follow first aid guides, emergency contact information, and 24/7 support to help you respond confidently in critical situations.
                    </p>
                    
                    <!-- Key Points -->
                    <div class="key-points" style="display: flex; flex-direction: column; gap: 16px;">
                        <div class="key-point" style="display: flex; align-items: center; gap: 12px;">
                            <div class="key-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-check-circle-fill" style="color: white; font-size: 20px;"></i>
                            </div>
                            <span style="color: white; font-weight: 500;">Expert-verified first aid content</span>
                        </div>
                        
                        <div class="key-point" style="display: flex; align-items: center; gap: 12px;">
                            <div class="key-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-check-circle-fill" style="color: white; font-size: 20px;"></i>
                            </div>
                            <span style="color: white; font-weight: 500;">24/7 emergency support available</span>
                        </div>
                        
                        <div class="key-point" style="display: flex; align-items: center; gap: 12px;">
                            <div class="key-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-check-circle-fill" style="color: white; font-size: 20px;"></i>
                            </div>
                            <span style="color: white; font-weight: 500;">Accessible to all Pakistanis</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- MISSION & VISION SECTION -->
<section class="mission-section" style="padding: 100px 0; background: linear-gradient(135deg, #151932 0%, #0a0e27 100%);">
    <div class="container-fluid">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="mission-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 16px;">Our Purpose</h2>
            <p class="mission-subtitle" style="color: #94a3b8; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">Driving change through emergency education and support</p>
        </div>
        
        <!-- Mission & Vision Cards -->
        <div class="row g-4">
            <!-- Mission Card -->
            <div class="col-md-6">
                <div class="feature-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 40px; position: relative; overflow: hidden;">
                    <!-- Glow Effect -->
                    <div class="card-glow" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at center, rgba(59,130,246,0.1) 0%, transparent 70%); opacity: 0; transition: opacity 0.3s ease;"></div>
                    
                    <!-- Icon -->
                    <div class="feature-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; position: relative; z-index: 1;">
                        <i class="bi bi-bullseye" style="font-size: 24px; color: white;"></i>
                    </div>
                    
                    <!-- Content -->
                    <div style="position: relative; z-index: 1;">
                        <h3 class="feature-title" style="font-size: 1.5rem; font-weight: 600; color: white; margin-bottom: 16px;">Our Mission</h3>
                        <p class="feature-description" style="color: #94a3b8; line-height: 1.6;">
                            To help people save lives through accessible, comprehensive first aid knowledge and emergency support across Pakistan.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Vision Card -->
            <div class="col-md-6">
                <div class="feature-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 40px; position: relative; overflow: hidden;">
                    <!-- Glow Effect -->
                    <div class="card-glow" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at center, rgba(139,92,246,0.1) 0%, transparent 70%); opacity: 0; transition: opacity 0.3s ease;"></div>
                    
                    <!-- Icon -->
                    <div class="feature-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 24px; position: relative; z-index: 1;">
                        <i class="bi bi-eye" style="font-size: 24px; color: white;"></i>
                    </div>
                    
                    <!-- Content -->
                    <div style="position: relative; z-index: 1;">
                        <h3 class="feature-title" style="font-size: 1.5rem; font-weight: 600; color: white; margin-bottom: 16px;">Our Vision</h3>
                        <p class="feature-description" style="color: #94a3b8; line-height: 1.6;">
                            To build a safer world where everyone knows how to respond effectively in emergency situations and save lives.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US SECTION -->
<section class="features-section" style="padding: 100px 0; background: linear-gradient(135deg, #0a0e27 0%, #151932 100%);">
    <div class="container-fluid">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="features-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 16px;">Why Choose AidPak</h2>
            <p class="features-subtitle" style="color: #94a3b8; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">Experience the difference with our comprehensive emergency support system</p>
        </div>
        
        <!-- Feature Cards Grid -->
        <div class="row g-4">
            <!-- Easy to Follow Guides -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; text-align: center; position: relative; overflow: hidden;">
                    <!-- Glow Effect -->
                    <div class="card-glow" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at center, rgba(59,130,246,0.1) 0%, transparent 70%); opacity: 0; transition: opacity 0.3s ease;"></div>
                    
                    <!-- Icon -->
                    <div class="feature-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; position: relative; z-index: 1;">
                        <i class="bi bi-book" style="font-size: 24px; color: white;"></i>
                    </div>
                    
                    <!-- Content -->
                    <div style="position: relative; z-index: 1;">
                        <h3 class="feature-title" style="font-size: 1.25rem; font-weight: 600; color: white; margin-bottom: 12px;">Easy to Follow Guides</h3>
                        <p class="feature-description" style="color: #94a3b8; line-height: 1.6; font-size: 0.95rem;">
                            Step-by-step instructions that anyone can understand and follow in emergency situations.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Expert Verified Content -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; text-align: center; position: relative; overflow: hidden;">
                    <!-- Glow Effect -->
                    <div class="card-glow" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at center, rgba(16,185,129,0.1) 0%, transparent 70%); opacity: 0; transition: opacity 0.3s ease;"></div>
                    
                    <!-- Icon -->
                    <div class="feature-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; position: relative; z-index: 1;">
                        <i class="bi bi-shield-check" style="font-size: 24px; color: white;"></i>
                    </div>
                    
                    <!-- Content -->
                    <div style="position: relative; z-index: 1;">
                        <h3 class="feature-title" style="font-size: 1.25rem; font-weight: 600; color: white; margin-bottom: 12px;">Expert Verified</h3>
                        <p class="feature-description" style="color: #94a3b8; line-height: 1.6; font-size: 0.95rem;">
                            All content reviewed and approved by certified medical professionals for accuracy.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- 24/7 Emergency Support -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; text-align: center; position: relative; overflow: hidden;">
                    <!-- Glow Effect -->
                    <div class="card-glow" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at center, rgba(239,68,68,0.1) 0%, transparent 70%); opacity: 0; transition: opacity 0.3s ease;"></div>
                    
                    <!-- Icon -->
                    <div class="feature-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; position: relative; z-index: 1;">
                        <i class="bi bi-telephone-fill" style="font-size: 24px; color: white;"></i>
                    </div>
                    
                    <!-- Content -->
                    <div style="position: relative; z-index: 1;">
                        <h3 class="feature-title" style="font-size: 1.25rem; font-weight: 600; color: white; margin-bottom: 12px;">24/7 Support</h3>
                        <p class="feature-description" style="color: #94a3b8; line-height: 1.6; font-size: 0.95rem;">
                            Round-the-clock emergency assistance whenever you need help the most.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Life-Saving Focus -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; text-align: center; position: relative; overflow: hidden;">
                    <!-- Glow Effect -->
                    <div class="card-glow" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at center, rgba(139,92,246,0.1) 0%, transparent 70%); opacity: 0; transition: opacity 0.3s ease;"></div>
                    
                    <!-- Icon -->
                    <div class="feature-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; position: relative; z-index: 1;">
                        <i class="bi bi-heart-pulse-fill" style="font-size: 24px; color: white;"></i>
                    </div>
                    
                    <!-- Content -->
                    <div style="position: relative; z-index: 1;">
                        <h3 class="feature-title" style="font-size: 1.25rem; font-weight: 600; color: white; margin-bottom: 12px;">Life-Saving Focus</h3>
                        <p class="feature-description" style="color: #94a3b8; line-height: 1.6; font-size: 0.95rem;">
                            Every guide and resource designed with one goal: helping you save lives.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATS SECTION -->
<section class="stats-section" style="padding: 100px 0; background: linear-gradient(135deg, #151932 0%, #0a0e27 100%);">
    <div class="container-fluid">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="stats-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 16px;">Our Impact</h2>
            <p class="stats-subtitle" style="color: #94a3b8; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">Numbers that show our commitment to saving lives</p>
        </div>
        
        <!-- Stats Cards Grid -->
        <div class="row g-4">
            <!-- 10K+ Users -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; text-align: center; position: relative; overflow: hidden;">
                    <!-- Glow Effect -->
                    <div class="card-glow" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at center, rgba(59,130,246,0.1) 0%, transparent 70%); opacity: 0; transition: opacity 0.3s ease;"></div>
                    
                    <!-- Icon -->
                    <div class="feature-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; position: relative; z-index: 1;">
                        <i class="bi bi-people-fill" style="font-size: 24px; color: white;"></i>
                    </div>
                    
                    <!-- Content -->
                    <div style="position: relative; z-index: 1;">
                        <h3 class="stat-number" style="font-size: 2rem; font-weight: 700; color: white; margin-bottom: 8px;">10K+</h3>
                        <p class="stat-label" style="color: #94a3b8; font-size: 1rem; margin: 0;">Users Trained</p>
                    </div>
                </div>
            </div>
            
            <!-- 500+ Guides -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; text-align: center; position: relative; overflow: hidden;">
                    <!-- Glow Effect -->
                    <div class="card-glow" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at center, rgba(16,185,129,0.1) 0%, transparent 70%); opacity: 0; transition: opacity 0.3s ease;"></div>
                    
                    <!-- Icon -->
                    <div class="feature-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; position: relative; z-index: 1;">
                        <i class="bi bi-book-fill" style="font-size: 24px; color: white;"></i>
                    </div>
                    
                    <!-- Content -->
                    <div style="position: relative; z-index: 1;">
                        <h3 class="stat-number" style="font-size: 2rem; font-weight: 700; color: white; margin-bottom: 8px;">500+</h3>
                        <p class="stat-label" style="color: #94a3b8; font-size: 1rem; margin: 0;">First Aid Guides</p>
                    </div>
                </div>
            </div>
            
            <!-- 1122 Emergency Support -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; text-align: center; position: relative; overflow: hidden;">
                    <!-- Glow Effect -->
                    <div class="card-glow" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at center, rgba(239,68,68,0.1) 0%, transparent 70%); opacity: 0; transition: opacity 0.3s ease;"></div>
                    
                    <!-- Icon -->
                    <div class="feature-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; position: relative; z-index: 1;">
                        <i class="bi bi-telephone-fill" style="font-size: 24px; color: white;"></i>
                    </div>
                    
                    <!-- Content -->
                    <div style="position: relative; z-index: 1;">
                        <h3 class="stat-number" style="font-size: 2rem; font-weight: 700; color: white; margin-bottom: 8px;">1122</h3>
                        <p class="stat-label" style="color: #94a3b8; font-size: 1rem; margin: 0;">Emergency Support</p>
                    </div>
                </div>
            </div>
            
            <!-- 24/7 Availability -->
            <div class="col-md-6 col-lg-3">
                <div class="feature-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; text-align: center; position: relative; overflow: hidden;">
                    <!-- Glow Effect -->
                    <div class="card-glow" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at center, rgba(139,92,246,0.1) 0%, transparent 70%); opacity: 0; transition: opacity 0.3s ease;"></div>
                    
                    <!-- Icon -->
                    <div class="feature-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; position: relative; z-index: 1;">
                        <i class="bi bi-clock-fill" style="font-size: 24px; color: white;"></i>
                    </div>
                    
                    <!-- Content -->
                    <div style="position: relative; z-index: 1;">
                        <h3 class="stat-number" style="font-size: 2rem; font-weight: 700; color: white; margin-bottom: 8px;">24/7</h3>
                        <p class="stat-label" style="color: #94a3b8; font-size: 1rem; margin: 0;">Availability</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- OUR TEAM SECTION -->
<section class="team-section" style="padding: 100px 0; background: linear-gradient(135deg, #0a0e27 0%, #151932 100%);">
    <div class="container-fluid">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="team-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 16px;">Our Team</h2>
            <p class="team-subtitle" style="color: #94a3b8; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">Dedicated professionals committed to saving lives</p>
        </div>
        
        <!-- Team Members Grid -->
        <div class="row g-4">
            <!-- Team Member 1 -->
            <div class="col-md-6 col-lg-3">
                <div class="team-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; text-align: center; position: relative; overflow: hidden; height: 100%; min-height: 450px; display: flex; flex-direction: column; justify-content: space-between;">
                    <!-- Image -->
                    <div class="team-image" style="margin-bottom: 20px; position: relative; z-index: 1;">
                        <img src="assets/images/dr-sara-ahmad.jfif" alt="Dr. Sarah Ahmed" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid rgba(59,130,246,0.3);">
                    </div>
                    
                    <!-- Content -->
                    <div style="position: relative; z-index: 1;">
                        <h3 class="team-name" style="font-size: 1.25rem; font-weight: 600; color: white; margin-bottom: 8px;">Dr. Sarah Ahmed</h3>
                        <p class="team-role" style="color: #3b82f6; font-weight: 500; margin-bottom: 12px;">Medical Director</p>
                        <p class="team-description" style="color: #94a3b8; line-height: 1.6; font-size: 0.9rem;">
                            Emergency medicine specialist with 15+ years of experience in critical care.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Team Member 2 -->
            <div class="col-md-6 col-lg-3">
                <div class="team-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; text-align: center; position: relative; overflow: hidden; height: 100%; min-height: 450px; display: flex; flex-direction: column; justify-content: space-between;">
                    <!-- Image -->
                    <div class="team-image" style="margin-bottom: 20px; position: relative; z-index: 1;">
                        <img src="assets/images/dr-m-khan.jfif" alt="Dr. Muhammad Khan" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid rgba(16,185,129,0.3);">
                    </div>
                    
                    <!-- Content -->
                    <div style="position: relative; z-index: 1;">
                        <h3 class="team-name" style="font-size: 1.25rem; font-weight: 600; color: white; margin-bottom: 8px;">Dr. Muhammad Khan</h3>
                        <p class="team-role" style="color: #10b981; font-weight: 500; margin-bottom: 12px;">Lead Trainer</p>
                        <p class="team-description" style="color: #94a3b8; line-height: 1.6; font-size: 0.9rem;">
                            Certified first aid instructor training thousands of responders across Pakistan.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Team Member 3 -->
            <div class="col-md-6 col-lg-3">
                <div class="team-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; text-align: center; position: relative; overflow: hidden; height: 100%; min-height: 450px; display: flex; flex-direction: column; justify-content: space-between;">
                    <!-- Image -->
                    <div class="team-image" style="margin-bottom: 20px; position: relative; z-index: 1;">
                        <img src="assets/images/dr-ayesha-mailk.jfif" alt="Ayesha Malik" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid rgba(239,68,68,0.3);">
                    </div>
                    
                    <!-- Content -->
                    <div style="position: relative; z-index: 1;">
                        <h3 class="team-name" style="font-size: 1.25rem; font-weight: 600; color: white; margin-bottom: 8px;">Ayesha Malik</h3>
                        <p class="team-role" style="color: #ef4444; font-weight: 500; margin-bottom: 12px;">Head Rescuer</p>
                        <p class="team-description" style="color: #94a3b8; line-height: 1.6; font-size: 0.9rem;">
                            Emergency response specialist with expertise in disaster management.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Team Member 4 -->
            <div class="col-md-6 col-lg-3">
                <div class="team-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; text-align: center; position: relative; overflow: hidden; height: 100%; min-height: 450px; display: flex; flex-direction: column; justify-content: space-between;">
                    <!-- Image -->
                    <div class="team-image" style="margin-bottom: 20px; position: relative; z-index: 1;">
                        <img src="assets/images/dr-ali-hussan.jfif" alt="Dr. Ali Hassan" style="width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid rgba(139,92,246,0.3);">
                    </div>
                    
                    <!-- Content -->
                    <div style="position: relative; z-index: 1;">
                        <h3 class="team-name" style="font-size: 1.25rem; font-weight: 600; color: white; margin-bottom: 8px;">Dr. Ali Hassan</h3>
                        <p class="team-role" style="color: #8b5cf6; font-weight: 500; margin-bottom: 12px;">Content Director</p>
                        <p class="team-description" style="color: #94a3b8; line-height: 1.6; font-size: 0.9rem;">
                            Medical content specialist ensuring accuracy and clarity in all guides.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS SECTION -->
<section class="steps-section" style="padding: 100px 0; background: linear-gradient(135deg, #151932 0%, #0a0e27 100%);">
    <div class="container-fluid">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="steps-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 16px;">How It Works</h2>
            <p class="steps-subtitle" style="color: #94a3b8; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">Simple steps to save lives in emergency situations</p>
        </div>
        
        <!-- Steps Timeline -->
        <div class="steps-timeline" style="display: flex; justify-content: space-between; align-items: center; position: relative; max-width: 1000px; margin: 0 auto;">
            <!-- Timeline Line -->
            <div class="timeline-line" style="position: absolute; top: 50%; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, rgba(59,130,246,0.3) 0%, rgba(59,130,246,0.6) 50%, rgba(59,130,246,0.3) 100%); transform: translateY(-50%);"></div>
            
            <!-- Step 1 -->
            <div class="step-item" style="text-align: center; position: relative; z-index: 1;">
                <div class="step-circle" style="width: 80px; height: 80px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; position: relative;">
                    <i class="bi bi-book" style="font-size: 28px; color: white;"></i>
                    <div class="step-glow" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100px; height: 100px; background: radial-gradient(circle at center, rgba(59,130,246,0.4) 0%, transparent 70%); border-radius: 50%; opacity: 0; transition: all 0.3s ease;"></div>
                </div>
                <h3 class="step-title" style="font-size: 1.1rem; font-weight: 600; color: white; margin-bottom: 8px;">Learn First Aid</h3>
                <p class="step-description" style="color: #94a3b8; font-size: 0.9rem; margin: 0;">Study our guides</p>
            </div>
            
            <!-- Step 2 -->
            <div class="step-item" style="text-align: center; position: relative; z-index: 1;">
                <div class="step-circle" style="width: 80px; height: 80px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; position: relative;">
                    <i class="bi bi-search" style="font-size: 28px; color: white;"></i>
                    <div class="step-glow" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100px; height: 100px; background: radial-gradient(circle at center, rgba(16,185,129,0.4) 0%, transparent 70%); border-radius: 50%; opacity: 0; transition: all 0.3s ease;"></div>
                </div>
                <h3 class="step-title" style="font-size: 1.1rem; font-weight: 600; color: white; margin-bottom: 8px;">Identify Emergency</h3>
                <p class="step-description" style="color: #94a3b8; font-size: 0.9rem; margin: 0;">Recognize the situation</p>
            </div>
            
            <!-- Step 3 -->
            <div class="step-item" style="text-align: center; position: relative; z-index: 1;">
                <div class="step-circle" style="width: 80px; height: 80px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; position: relative;">
                    <i class="bi bi-heart-pulse-fill" style="font-size: 28px; color: white;"></i>
                    <div class="step-glow" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100px; height: 100px; background: radial-gradient(circle at center, rgba(239,68,68,0.4) 0%, transparent 70%); border-radius: 50%; opacity: 0; transition: all 0.3s ease;"></div>
                </div>
                <h3 class="step-title" style="font-size: 1.1rem; font-weight: 600; color: white; margin-bottom: 8px;">Apply Help</h3>
                <p class="step-description" style="color: #94a3b8; font-size: 0.9rem; margin: 0;">Provide first aid</p>
            </div>
            
            <!-- Step 4 -->
            <div class="step-item" style="text-align: center; position: relative; z-index: 1;">
                <div class="step-circle" style="width: 80px; height: 80px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; position: relative;">
                    <i class="bi bi-telephone-fill" style="font-size: 28px; color: white;"></i>
                    <div class="step-glow" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100px; height: 100px; background: radial-gradient(circle at center, rgba(139,92,246,0.4) 0%, transparent 70%); border-radius: 50%; opacity: 0; transition: all 0.3s ease;"></div>
                </div>
                <h3 class="step-title" style="font-size: 1.1rem; font-weight: 600; color: white; margin-bottom: 8px;">Call 1122</h3>
                <p class="step-description" style="color: #94a3b8; font-size: 0.9rem; margin: 0;">Get professional help</p>
            </div>
            
            <!-- Step 5 -->
            <div class="step-item" style="text-align: center; position: relative; z-index: 1;">
                <div class="step-circle" style="width: 80px; height: 80px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; position: relative;">
                    <i class="bi bi-shield-check" style="font-size: 28px; color: white;"></i>
                    <div class="step-glow" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 100px; height: 100px; background: radial-gradient(circle at center, rgba(245,158,11,0.4) 0%, transparent 70%); border-radius: 50%; opacity: 0; transition: all 0.3s ease;"></div>
                </div>
                <h3 class="step-title" style="font-size: 1.1rem; font-weight: 600; color: white; margin-bottom: 8px;">Save Lives</h3>
                <p class="step-description" style="color: #94a3b8; font-size: 0.9rem; margin: 0;">Make a difference</p>
            </div>
        </div>
    </div>
</section>

<!-- CALL TO ACTION SECTION -->
<section class="cta-section" style="padding: 100px 0; background: linear-gradient(135deg, #0a0e27 0%, #151932 100%); position: relative;">
    <!-- Background Glow -->
    <div class="cta-glow" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 1000px; height: 400px; background: radial-gradient(ellipse at center, rgba(59,130,246,0.1) 0%, transparent 70%);"></div>
    
    <div class="container-fluid" style="position: relative; z-index: 10;">
        <div class="row align-items-center">
            <!-- Left Content -->
            <div class="col-lg-6">
                <div class="cta-content">
                    <!-- Badge -->
                    <div class="cta-badge mb-4" style="display: inline-block; background: rgba(59,130,246,0.2); border: 1px solid rgba(59,130,246,0.3); backdrop-filter: blur(10px); padding: 8px 20px; border-radius: 50px; color: #60a5fa; font-weight: 600; font-size: 14px; letter-spacing: 1px;">
                        <i class="bi bi-shield-check me-2"></i>BE PREPARED
                    </div>
                    
                    <!-- Heading -->
                    <h2 class="cta-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 20px; line-height: 1.2;">
                        Be Ready to Save Lives
                    </h2>
                    
                    <!-- Description -->
                    <p class="cta-description" style="color: #94a3b8; font-size: 1.1rem; line-height: 1.6; margin-bottom: 40px;">
                        Join thousands of Pakistanis who have learned essential first aid skills. Your knowledge can make the difference between life and death in an emergency.
                    </p>
                    
                    <!-- CTA Button -->
                    <a href="guides.php" class="cta-btn" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; padding: 16px 32px; border-radius: 12px; font-weight: 600; font-size: 16px; cursor: pointer; transition: all 0.3s ease; text-decoration: none; display: inline-flex; align-items: center;">
                        <i class="bi bi-book me-2"></i>Explore Guides
                    </a>
                </div>
            </div>
            
            <!-- Right Image -->
            <div class="col-lg-6">
                <div class="cta-image" style="position: relative;">
                    <img src="assets/images/aboutlast.jpg" alt="Emergency Ambulance" style="width: 100%; height: auto; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.3);">
                    
                    <!-- Floating Light Effect -->
                    <div class="floating-light" style="position: absolute; top: 20px; right: 20px; width: 60px; height: 60px; background: radial-gradient(circle at center, rgba(59,130,246,0.6) 0%, transparent 70%); border-radius: 50%; animation: float 3s ease-in-out infinite;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TRUST SECTION -->
<section class="trust-section" style="padding: 60px 0; background: linear-gradient(135deg, #151932 0%, #0a0e27 100%);">
    <div class="container-fluid">
        <div class="text-center">
            <!-- Trust Badge -->
            <div class="trust-badge" style="display: inline-flex; align-items: center; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 50px; padding: 16px 32px;">
                <i class="bi bi-shield-check-fill" style="font-size: 24px; color: #10b981; margin-right: 12px;"></i>
                <span style="color: white; font-weight: 600; font-size: 1.1rem;">Verified by Medical Professionals</span>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>



<!-- JavaScript for Animations -->
<script>
// Initialize Gallery Slider
document.addEventListener('DOMContentLoaded', () => {
    // Initialize Swiper for Gallery
    const gallerySwiper = new Swiper('.gallery-swiper', {
        // Slider settings
        slidesPerView: 'auto',
        centeredSlides: true,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true
        },
        speed: 800,
        
        // Navigation arrows
        navigation: {
            nextEl: '.gallery-next',
            prevEl: '.gallery-prev'
        },
        
        // Keyboard control
        keyboard: {
            enabled: true
        },
        
        // Breakpoints for responsive design
        breakpoints: {
            320: {
                slidesPerView: 1.2,
                spaceBetween: 15
            },
            480: {
                slidesPerView: 1.4,
                spaceBetween: 20
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 25
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 30
            },
            1440: {
                slidesPerView: 3.5,
                spaceBetween: 30
            }
        },
        
        // Effects
        effect: 'coverflow',
        coverflowEffect: {
            rotate: 0,
            stretch: 50,
            depth: 100,
            modifier: 1,
            slideShadows: false
        }
    });
    
    // Add smooth scroll behavior
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});
</script>

<?php
$conn->close();
?>
