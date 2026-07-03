<?php
$page_title = 'Contact Us - AidPak';
$page_description = 'Get in touch with AidPak for emergency support and first aid assistance. 24/7 contact available across Pakistan.';
$page_keywords = 'contact, emergency, support, AidPak, first aid, Pakistan, help';
require_once 'config.php';
include 'includes/header.php';
?>

<!-- Custom CSS for Contact Page -->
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

/* Contact Card Hover Effects */
.contact-card {
    transition: all 0.3s ease;
}

.contact-card:hover {
    transform: translateY(-8px);
    border-color: rgba(59,130,246,0.3);
    box-shadow: 0 20px 40px rgba(0,0,0,0.4);
}

.contact-card:hover .card-glow {
    opacity: 1;
}

.contact-icon {
    transition: all 0.3s ease;
}

.contact-card:hover .contact-icon {
    transform: scale(1.1);
    box-shadow: 0 10px 30px rgba(59,130,246,0.4);
}

/* Form Effects */
.form-control:focus {
    border-color: rgba(59,130,246,0.6);
    box-shadow: 0 0 20px rgba(59,130,246,0.2);
}

.contact-submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(59,130,246,0.5);
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
}

/* FAQ Hover Effects */
.faq-item {
    transition: all 0.3s ease;
}

.faq-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.faq-header:hover {
    background: rgba(59,130,246,0.05);
}

/* Quick Help Buttons */
.quick-help-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(239,68,68,0.4);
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
    
    .contact-card {
        margin-bottom: 20px;
    }
    
    .faq-item {
        margin-bottom: 15px;
    }
}

@media (max-width: 576px) {
    .hero-section {
        padding: 100px 0;
    }
    
    .contact-section,
    .map-section,
    .quick-help-section,
    .faq-section,
    .cta-section {
        padding: 60px 0 !important;
    }
    
    .contact-card {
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
                <div class="hero-content" data-aos="fade-right">
                    <!-- Badge -->
                    <div class="hero-badge mb-4" style="display: inline-block; background: rgba(59,130,246,0.2); border: 1px solid rgba(59,130,246,0.3); backdrop-filter: blur(10px); padding: 8px 20px; border-radius: 50px; color: #60a5fa; font-weight: 600; font-size: 14px; letter-spacing: 1px;">
                        <i class="bi bi-telephone-fill me-2"></i>24/7 SUPPORT
                    </div>
                    
                    <!-- Main Heading -->
                    <h1 class="hero-title" style="font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 800; line-height: 1.1; margin-bottom: 24px; background: linear-gradient(135deg, #ffffff 0%, #60a5fa 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                        Contact Us
                    </h1>
                    
                    <!-- Supporting Paragraph -->
                    <p class="hero-description" style="font-size: 1.25rem; line-height: 1.6; color: #94a3b8; margin-bottom: 40px; max-width: 600px;">
                        We're here to help you in any emergency. Reach out anytime for immediate assistance and first aid guidance across Pakistan.
                    </p>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image" data-aos="fade-left">
                    <img src="assets/images/contactleft.png" alt="Contact Support" style="width: 100%; height: auto;">
                </div>
            </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT CARDS SECTION -->
<section class="contact-section" style="background: linear-gradient(135deg, #0a0e27 0%, #151932 100%);">
    <div class="container-fluid">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="contact-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 16px;">Get in Touch</h2>
            <p class="contact-subtitle" style="color: #94a3b8; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">Multiple ways to reach us for emergency support</p>
        </div>
        
        <!-- Contact Cards Grid -->
        <div class="row g-4">
            <?php
            $sql = "SELECT * FROM contact_info WHERE is_active = 1 ORDER BY sort_order ASC";
            $result = $conn->query($sql);
            if ($result->num_rows > 0):
                while($row = $result->fetch_assoc()):
                    // Determine theme color based on icon or title for subtle glow effects
                    $theme_color = 'rgba(59,130,246,0.1)'; // Default blue
                    $icon_bg = 'linear-gradient(135deg, #3b82f6 0%, #2563eb 100%)';
                    $text_link_color = '#3b82f6';

                    if (strpos($row['icon_class'], 'telephone') !== false) {
                        $theme_color = 'rgba(239,68,68,0.1)';
                        $icon_bg = 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)';
                        $text_link_color = '#ef4444';
                    } elseif (strpos($row['icon_class'], 'geo') !== false) {
                        $theme_color = 'rgba(16,185,129,0.1)';
                        $icon_bg = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
                        $text_link_color = '#10b981';
                    } elseif (strpos($row['icon_class'], 'clock') !== false) {
                        $theme_color = 'rgba(139,92,246,0.1)';
                        $icon_bg = 'linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%)';
                        $text_link_color = '#8b5cf6';
                    }
            ?>
            <!-- Dynamic Contact Card -->
            <div class="col-md-6 col-lg-3">
                <div class="contact-card" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; text-align: center; position: relative; overflow: hidden; height: 100%;">
                    <!-- Glow Effect -->
                    <div class="card-glow" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: radial-gradient(circle at center, <?php echo $theme_color; ?> 0%, transparent 70%); opacity: 0; transition: opacity 0.3s ease;"></div>
                    
                    <!-- Icon -->
                    <div class="contact-icon" style="width: 60px; height: 60px; background: <?php echo $icon_bg; ?>; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; position: relative; z-index: 1;">
                        <i class="bi <?php echo htmlspecialchars($row['icon_class']); ?>" style="font-size: 24px; color: white;"></i>
                    </div>
                    
                    <!-- Content -->
                    <div style="position: relative; z-index: 1;">
                        <h3 class="contact-title-card" style="font-size: 1.25rem; font-weight: 600; color: white; margin-bottom: 12px;"><?php echo htmlspecialchars($row['title']); ?></h3>
                        <p class="contact-description" style="color: #94a3b8; line-height: 1.6; margin-bottom: 16px;"><?php echo htmlspecialchars($row['description']); ?></p>
                        <?php if ($row['button_link'] && $row['button_link'] !== '#'): ?>
                            <a href="<?php echo htmlspecialchars($row['button_link']); ?>" style="color: <?php echo $text_link_color; ?>; font-weight: 600; text-decoration: none;">
                                <?php echo htmlspecialchars($row['button_text']); ?> →
                            </a>
                        <?php else: ?>
                            <span style="color: <?php echo $text_link_color; ?>; font-weight: 600;">
                                <?php echo htmlspecialchars($row['button_text']); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="col-12 text-center">
                <p style="color: #94a3b8;">No contact information available.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CONTACT FORM SECTION -->
<section class="contact-form-section" style="padding: 100px 0; background: linear-gradient(135deg, #151932 0%, #0a0e27 100%);">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Section Header -->
                <div class="text-center mb-5">
                    <h2 class="form-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 16px;">Send Us a Message</h2>
                    <p class="form-subtitle" style="color: #94a3b8; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">We'll get back to you as soon as possible</p>
                </div>
                
                <!-- Contact Form -->
                <div class="contact-form-wrapper" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 24px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.3);">
                    <form>
                        <div class="row g-4">
                            <!-- Full Name -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="color: #94a3b8; font-weight: 600; margin-bottom: 8px; display: block;">Full Name *</label>
                                    <input type="text" class="form-control" style="background: rgba(255,255,255,0.08); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 16px 20px; color: white; font-size: 16px; outline: none; transition: all 0.3s ease;" placeholder="Enter your full name" required>
                                </div>
                            </div>
                            
                            <!-- Email Address -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label style="color: #94a3b8; font-weight: 600; margin-bottom: 8px; display: block;">Email Address *</label>
                                    <input type="email" class="form-control" style="background: rgba(255,255,255,0.08); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 16px 20px; color: white; font-size: 16px; outline: none; transition: all 0.3s ease;" placeholder="your.email@example.com" required>
                                </div>
                            </div>
                            
                            <!-- Subject -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label style="color: #94a3b8; font-weight: 600; margin-bottom: 8px; display: block;">Subject *</label>
                                    <input type="text" class="form-control" style="background: rgba(255,255,255,0.08); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 16px 20px; color: white; font-size: 16px; outline: none; transition: all 0.3s ease;" placeholder="How can we help you?" required>
                                </div>
                            </div>
                            
                            <!-- Message -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label style="color: #94a3b8; font-weight: 600; margin-bottom: 8px; display: block;">Message *</label>
                                    <textarea class="form-control" style="background: rgba(255,255,255,0.08); border: 2px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 16px 20px; color: white; font-size: 16px; outline: none; transition: all 0.3s ease; resize: vertical; min-height: 150px;" placeholder="Tell us more about your inquiry..." required></textarea>
                                </div>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="col-12">
                                <button type="submit" class="contact-submit-btn" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; padding: 16px 32px; border-radius: 12px; font-weight: 600; font-size: 16px; cursor: pointer; transition: all 0.3s ease; width: 100%;">
                                    <i class="bi bi-send-fill me-2"></i>Send Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CSS for placeholder visibility -->
<style>
.form-control::placeholder {
    color: #94a3b8 !important;
    opacity: 1 !important;
    font-size: 16px !important;
}

.form-control:focus::placeholder {
    color: transparent !important;
}

textarea.form-control::placeholder {
    color: #94a3b8 !important;
    opacity: 1 !important;
    font-size: 16px !important;
}

textarea.form-control:focus::placeholder {
    color: transparent !important;
}
</style>

<!-- MAP SECTION -->
<section class="map-section" style="padding: 100px 0; background: linear-gradient(135deg, #0a0e27 0%, #151932 100%);">
    <div class="container-fluid">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="map-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 16px;">Find Our Location</h2>
            <p class="map-subtitle" style="color: #94a3b8; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">Visit our main center in Karachi for in-person assistance</p>
        </div>
        
        <!-- Map Container -->
        <div class="map-container" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 24px; padding: 40px; box-shadow: 0 20px 40px rgba(0,0,0,0.3);">
            <div class="map-wrapper" style="border-radius: 20px; overflow: hidden; position: relative;">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d33.6844!2d73.0479!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0!2z!5m2!1sen!2s!4v1669644329!5m2!1sen!2s" 
                    width="100%" 
                    height="450" 
                    style="border:0; border-radius: 20px;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
            <div class="map-actions" style="text-align: center; margin-top: 20px;">
                <a href="https://maps.google.com/?q=Karachi+Pakistan+AidPak" target="_blank" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; padding: 16px 32px; border-radius: 12px; font-weight: 600; font-size: 16px; cursor: pointer; transition: all 0.3s ease; text-decoration: none; display: inline-flex; align-items: center;">
                    <i class="bi bi-directions-fill me-2"></i>Get Directions
                </a>
            </div>
        </div>
    </div>
</section>

<!-- QUICK HELP SECTION -->
<section class="quick-help-section" style="padding: 100px 0; background: linear-gradient(135deg, #151932 0%, #0a0e27 100%);">
    <div class="container-fluid">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="quick-help-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 16px;">Need Immediate Help?</h2>
            <p class="quick-help-subtitle" style="color: #94a3b8; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">Get instant assistance for emergency situations</p>
        </div>
        
        <!-- Quick Help Buttons -->
        <div class="row justify-content-center">
            <?php
            $sql = "SELECT * FROM emergency_help_cards WHERE is_active = 1 ORDER BY sort_order ASC";
            $result = $conn->query($sql);
            if ($result->num_rows > 0):
                while($row = $result->fetch_assoc()):
                    // Hex to RGBA for border
                    $rgba_border = $row['border_color'] ?: 'rgba(255,255,255,0.1)';
                    $bg_rgba = "rgba(" . hexdec(substr($row['bg_color'], 1, 2)) . ", " . hexdec(substr($row['bg_color'], 3, 2)) . ", " . hexdec(substr($row['bg_color'], 5, 2)) . ", " . ($row['bg_opacity'] ?: '0.2') . ")";
            ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <a href="<?php echo htmlspecialchars($row['button_link']); ?>" 
                   <?php echo $row['onclick_event'] ? 'onclick="' . htmlspecialchars($row['onclick_event']) . '"' : ''; ?> 
                   class="quick-help-btn" 
                   style="background: <?php echo $bg_rgba; ?>; border: 2px solid <?php echo $rgba_border; ?>; backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; text-align: center; display: block; text-decoration: none; transition: all 0.3s ease;">
                    
                    <div class="quick-help-icon" style="width: 60px; height: 60px; background: linear-gradient(135deg, <?php echo $row['bg_color']; ?> 0%, #000 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="bi <?php echo htmlspecialchars($row['icon_class']); ?>" style="font-size: 24px; color: white;"></i>
                    </div>
                    
                    <h3 style="color: white; font-size: 1.25rem; font-weight: 600; margin-bottom: 12px;"><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p style="color: #94a3b8; margin-bottom: 16px;"><?php echo htmlspecialchars($row['subtitle']); ?></p>
                    <span style="color: <?php echo $row['bg_color']; ?>; font-weight: 600;"><?php echo htmlspecialchars($row['button_text']); ?> →</span>
                </a>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="col-12 text-center">
                <p style="color: #94a3b8;">No emergency support cards available.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- HOSPITAL FINDER MODAL -->
<div id="hospitalFinderModal" class="hospital-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.8); backdrop-filter: blur(10px); z-index: 9999; padding: 20px;">
    <div class="modal-content" style="background: linear-gradient(135deg, #0a0e27 0%, #151932 100%); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 24px; max-width: 900px; margin: 50px auto; box-shadow: 0 25px 50px rgba(0,0,0,0.5); max-height: 90vh; overflow-y: auto;">
        <!-- Modal Header -->
        <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center; padding: 30px 30px 20px; border-bottom: 1px solid rgba(255,255,255,0.1);">
            <div>
                <h2 style="color: white; font-size: 1.8rem; font-weight: 700; margin: 0;">
                    <i class="bi bi-hospital me-2" style="color: #3b82f6;"></i>
                    Find Nearest Hospital
                </h2>
                <p style="color: #94a3b8; margin: 8px 0 0;">Locate closest medical facility</p>
            </div>
            <button onclick="closeHospitalFinder()" style="background: none; border: none; color: #94a3b8; font-size: 1.5rem; cursor: pointer; padding: 10px; border-radius: 8px; transition: all 0.3s ease;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        
        <!-- Modal Body -->
        <div class="modal-body" style="padding: 30px;">
            <!-- Location Input -->
            <div class="location-input-section mb-4">
                <label for="hospitalLocation" style="color: white; font-weight: 600; margin-bottom: 12px; display: block;">
                    <i class="bi bi-geo-alt me-2" style="color: #3b82f6;"></i>
                    Your Location
                </label>
                <div class="input-group" style="position: relative;">
                    <input type="text" 
                           id="hospitalLocation" 
                           placeholder="Enter your location or allow GPS"
                           style="width: 100%; background: rgba(255,255,255,0.08); border: 2px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 16px 50px 16px 20px; color: white; font-size: 16px; outline: none; transition: all 0.3s ease;">
                    <button onclick="getCurrentLocation()" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: rgba(59,130,246,0.2); border: 1px solid rgba(59,130,246,0.3); color: #3b82f6; border-radius: 12px; padding: 8px 12px; cursor: pointer; transition: all 0.3s ease;">
                        <i class="bi bi-crosshair"></i>
                    </button>
                </div>
            </div>
            
            <!-- Find Hospital Button -->
            <button onclick="findHospitals()" style="width: 100%; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; padding: 18px 40px; border-radius: 16px; font-weight: 700; font-size: 1.1rem; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 8px 30px rgba(59,130,246,0.3); display: flex; align-items: center; justify-content: center; gap: 12px; margin-bottom: 30px;">
                <i class="bi bi-hospital" style="font-size: 1.3rem;"></i>
                Find Hospital →
            </button>
            
            <!-- Map Container -->
            <div id="hospitalMapContainer" style="display: none; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.3); height: 500px; position: relative;">
                <!-- Loading Spinner -->
                <div id="mapLoading" class="map-loading" style="display: flex; align-items: center; justify-content: center; height: 100%;">
                    <div style="text-align: center;">
                        <div class="spinner" style="width: 50px; height: 50px; border: 3px solid rgba(255,255,255,0.1); border-top: 3px solid #3b82f6; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto 20px;"></div>
                        <p style="color: #94a3b8; font-size: 1rem;">Finding nearby hospitals...</p>
                    </div>
                </div>
                
                <!-- Map iframe -->
                <div id="hospitalMap" style="width: 100%; height: 100%; border-radius: 16px; overflow: hidden; display: none;">
                    <!-- Google Maps iframe with hospital search -->
                </div>
                
                <!-- Hospital List -->
                <div id="hospitalList" class="hospital-list" style="display: none; max-height: 400px; overflow-y: auto; padding: 20px;">
                    <!-- Hospital results will be populated here -->
                </div>
            </div>
            
            <!-- Emergency Numbers -->
            <div class="emergency-numbers" style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.2); border-radius: 16px; padding: 20px;">
                <h4 style="color: #ef4444; font-weight: 600; margin-bottom: 15px; text-align: center;">
                    <i class="bi bi-telephone-fill me-2"></i>Emergency Numbers
                </h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="emergency-item" style="display: flex; align-items: center; gap: 10px;">
                            <div class="emergency-icon" style="width: 40px; height: 40px; background: rgba(239,68,68,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-telephone" style="color: #ef4444; font-size: 1.2rem;"></i>
                            </div>
                            <div>
                                <p style="color: white; font-weight: 600; margin: 0;">1122</p>
                                <p style="color: #94a3b8; font-size: 0.85rem; margin: 0;">Emergency Service</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="emergency-item" style="display: flex; align-items: center; gap: 10px;">
                            <div class="emergency-icon" style="width: 40px; height: 40px; background: rgba(59,130,246,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-hospital" style="color: #3b82f6; font-size: 1.2rem;"></i>
                            </div>
                            <div>
                                <p style="color: white; font-weight: 600; margin: 0;">115</p>
                                <p style="color: #94a3b8; font-size: 0.85rem; margin: 0;">Health Helpline</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hospital Finder JavaScript -->
<script>
// Open Google Maps directly
function openGoogleMaps(event) {
    event.preventDefault();
    // Open Google Maps with hospital search near user's location
    window.open('https://www.google.com/maps/search?q=hospital+near+me', '_blank');
}

// Show hospital finder modal
function showHospitalFinder(event) {
    event.preventDefault();
    document.getElementById('hospitalFinderModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

// Close hospital finder modal
function closeHospitalFinder() {
    document.getElementById('hospitalFinderModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Get current location
function getCurrentLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                document.getElementById('hospitalLocation').value = `${lat}, ${lng}`;
                showNotification('Location detected successfully!', 'success');
            },
            function(error) {
                showNotification('Unable to get your location. Please enter manually.', 'error');
            }
        );
    } else {
        showNotification('Geolocation is not supported by your browser.', 'error');
    }
}

// Find hospitals
function findHospitals() {
    const location = document.getElementById('hospitalLocation').value;
    if (!location) {
        showNotification('Please enter your location first.', 'error');
        return;
    }
    
    // Show loading
    document.getElementById('mapLoading').style.display = 'flex';
    document.getElementById('hospitalMap').style.display = 'none';
    document.getElementById('hospitalList').style.display = 'none';
    
    // Simulate loading delay
    setTimeout(() => {
        // Create Google Maps iframe with hospital search
        const mapContainer = document.getElementById('hospitalMap');
        mapContainer.innerHTML = `
            <iframe 
                src="https://www.google.com/maps/embed/v1/search?q=hospital+near+${encodeURIComponent(location)}&key=YOUR_API_KEY"
                width="100%" 
                height="100%" 
                style="border:0; border-radius: 16px;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        `;
        
        // Show sample hospital data
        const hospitalList = document.getElementById('hospitalList');
        hospitalList.innerHTML = `
            <h4 style="color: white; font-weight: 600; margin-bottom: 20px;">
                <i class="bi bi-hospital me-2" style="color: #3b82f6;"></i>
                Nearby Hospitals
            </h4>
            <div class="hospital-items">
                <div class="hospital-item" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 20px; margin-bottom: 15px;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 style="color: white; font-weight: 600; margin-bottom: 8px;">Civil Hospital Karachi</h5>
                            <p style="color: #94a3b8; margin-bottom: 8px;">
                                <i class="bi bi-geo-alt me-2" style="color: #3b82f6;"></i>
                                2.5 km away • Emergency services available
                            </p>
                            <p style="color: #94a3b8; margin: 0;">
                                <i class="bi bi-telephone me-2" style="color: #3b82f6;"></i>
                                021-9924444
                            </p>
                        </div>
                        <a href="tel:021-9924444" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                            Call
                        </a>
                    </div>
                </div>
                <div class="hospital-item" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 20px; margin-bottom: 15px;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h5 style="color: white; font-weight: 600; margin-bottom: 8px;">Aga Khan University Hospital</h5>
                            <p style="color: #94a3b8; margin-bottom: 8px;">
                                <i class="bi bi-geo-alt me-2" style="color: #3b82f6;"></i>
                                3.2 km away • 24/7 emergency
                            </p>
                            <p style="color: #94a3b8; margin: 0;">
                                <i class="bi bi-telephone me-2" style="color: #3b82f6;"></i>
                                021-111-922-1133
                            </p>
                        </div>
                        <a href="tel:021-111-922-1133" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                            Call
                        </a>
                    </div>
                </div>
            </div>
        `;
        
        // Hide loading and show map/list
        document.getElementById('mapLoading').style.display = 'none';
        document.getElementById('hospitalMap').style.display = 'block';
        document.getElementById('hospitalList').style.display = 'block';
        
        showNotification('Hospitals found near your location!', 'success');
    }, 2000);
}

// Show notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 2rem;
        right: 2rem;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        color: white;
        font-weight: 600;
        z-index: 10000;
        animation: slideInRight 0.3s ease-out;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
    `;
    
    if (type === 'success') {
        notification.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
    } else if (type === 'error') {
        notification.style.background = 'linear-gradient(135deg, #ef4444 0%, #dc2626 100%)';
    } else {
        notification.style.background = 'linear-gradient(135deg, #3b82f6 0%, #2563eb 100%)';
    }
    
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// Add animation keyframes
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(100px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
`;
document.head.appendChild(style);

// Close modal on escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeHospitalFinder();
    }
});

// Close modal on outside click
document.addEventListener('click', function(event) {
    if (event.target === document.getElementById('hospitalFinderModal')) {
        closeHospitalFinder();
    }
});
</script>

<!-- FAQ SECTION -->
<section class="faq-section" style="padding: 100px 0; background: linear-gradient(135deg, #0a0e27 0%, #151932 100%);">
    <div class="container-fluid">
        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="faq-title" style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 16px;">Frequently Asked Questions</h2>
            <p class="faq-subtitle" style="color: #94a3b8; font-size: 1.2rem; max-width: 600px; margin: 0 auto;">Get answers to common emergency questions</p>
        </div>
        
        <!-- FAQ Items -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- FAQ Item 1 -->
                <div class="faq-item" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; margin-bottom: 20px;">
                    <div class="faq-header" style="cursor: pointer; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="color: white; font-size: 1.25rem; font-weight: 600; margin: 0;">What should I do in an emergency?</h3>
                        <i class="bi bi-chevron-down" style="color: #94a3b8; font-size: 1.2rem;"></i>
                    </div>
                    <div class="faq-body" style="color: #94a3b8; line-height: 1.6; margin-top: 20px;">
                        In an emergency, stay calm and call 1122 immediately. If safe to do so, provide basic first aid while waiting for professional help. Always prioritize your safety first.
                    </div>
                </div>
                
                <!-- FAQ Item 2 -->
                <div class="faq-item" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; margin-bottom: 20px;">
                    <div class="faq-header" style="cursor: pointer; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="color: white; font-size: 1.25rem; font-weight: 600; margin: 0;">How to contact support?</h3>
                        <i class="bi bi-chevron-down" style="color: #94a3b8; font-size: 1.2rem;"></i>
                    </div>
                    <div class="faq-body" style="color: #94a3b8; line-height: 1.6; margin-top: 20px;">
                        You can contact us via phone at 1122 for emergencies, email at support@aidpak.com for general inquiries, or use the contact form on this page.
                    </div>
                </div>
                
                <!-- FAQ Item 3 -->
                <div class="faq-item" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px; margin-bottom: 20px;">
                    <div class="faq-header" style="cursor: pointer; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="color: white; font-size: 1.25rem; font-weight: 600; margin: 0;">Are guides verified?</h3>
                        <i class="bi bi-chevron-down" style="color: #94a3b8; font-size: 1.2rem;"></i>
                    </div>
                    <div class="faq-body" style="color: #94a3b8; line-height: 1.6; margin-top: 20px;">
                        Yes, all our first aid guides are reviewed and verified by certified medical professionals to ensure accuracy and safety.
                    </div>
                </div>
                
                <!-- FAQ Item 4 -->
                <div class="faq-item" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 30px;">
                    <div class="faq-header" style="cursor: pointer; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="color: white; font-size: 1.25rem; font-weight: 600; margin: 0;">Is AidPak free?</h3>
                        <i class="bi bi-chevron-down" style="color: #94a3b8; font-size: 1.2rem;"></i>
                    </div>
                    <div class="faq-body" style="color: #94a3b8; line-height: 1.6; margin-top: 20px;">
                        Yes, AidPak provides free access to first aid guides and emergency information. Some premium services may have fees, but basic emergency assistance is always free.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FINAL CTA SECTION -->
<section class="cta-section" style="padding: 100px 0; background: linear-gradient(135deg, #151932 0%, #0a0e27 100%); position: relative;">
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
                        Stay Prepared. Stay Safe.
                    </h2>
                    
                    <!-- Description -->
                    <p class="cta-description" style="color: #94a3b8; font-size: 1.1rem; line-height: 1.6; margin-bottom: 40px;">
                        Learn essential first aid skills and be ready for any emergency. Our comprehensive guides can help you save lives.
                    </p>
                    
                    <!-- CTA Button -->
                    <a href="index.php" class="cta-btn" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; border: none; padding: 16px 32px; border-radius: 12px; font-weight: 600; font-size: 16px; cursor: pointer; transition: all 0.3s ease; text-decoration: none; display: inline-flex; align-items: center;">
                        <i class="bi bi-book me-2"></i>Explore First Aid Guides
                    </a>
                </div>
            </div>
            
            <!-- Right Image -->
            <div class="col-lg-6">
                <div class="cta-image" style="position: relative;">
                    <img src="assets/images/ambulanepng.png" alt="Emergency Ambulance" style="width: 100%; height: auto;">
                    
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
