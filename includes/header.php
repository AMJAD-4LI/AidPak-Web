<?php
/**
 * AidPak Header Component
 * Includes all necessary meta tags, CSS, and navigation
 */

// Include authentication helper
require_once 'auth_helper.php';

// Start session for user authentication if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get current user if logged in
$currentUser = getCurrentUser();

// Language support
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en';
}
$lang = $_SESSION['lang'];

// Get current page for active highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'AidPak'; ?> - First Aid Emergency Information System</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="/aidpak/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="/aidpak/assets/vendor/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="/aidpak/assets/vendor/fontawesome/css/all.min.css" rel="stylesheet">
    <!-- AOS Animation Library -->
    <link href="/aidpak/assets/vendor/aos/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="/aidpak/assets/css/style.css?v=3" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="Favicon.png?v=<?php echo time(); ?>">
    <link rel="apple-touch-icon" href="Favicon.png?v=<?php echo time(); ?>">
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo isset($pageDescription) ? htmlspecialchars($pageDescription) : 'AidPak - First Aid Emergency Information System. Get instant access to life-saving information for medical emergencies.'; ?>">
    <meta name="keywords" content="first aid, emergency, medical, CPR, health, Pakistan, aidpak">
    <meta name="author" content="AidPak">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'AidPak'; ?>">
    <meta property="og:description" content="<?php echo isset($pageDescription) ? htmlspecialchars($pageDescription) : 'First Aid Emergency Information System'; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/aidpak' . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:image" content="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/aidpak/assets/images/aidpak-og.jpg'; ?>">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'AidPak'; ?>">
    <meta name="twitter:description" content="<?php echo isset($pageDescription) ? htmlspecialchars($pageDescription) : 'First Aid Emergency Information System'; ?>">
    <meta name="twitter:image" content="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . '/aidpak/assets/images/aidpak-twitter.jpg'; ?>">
</head>
<body>
    <!-- Premium Emergency Header -->
    <header class="premium-emergency-header">
        
        <!-- Glass Morphism Navigation -->
        <nav class="glass-nav">
            <div class="container-fluid" style="padding-top: 2.5rem;">
                <div class="nav-wrapper">
                    <!-- Logo -->
                    <a href="index.php" class="brand-logo">
                        <div class="logo-icon">
                            <img src="assets/images/logo.png" alt="AidPak Logo" style="width: 100%; height: auto;">
                        </div>
                        <div class="logo-text">
                            <h1 class="logo-title">AidPak</h1>
                            <p class="logo-subtitle">FIRST AID EMERGENCY SYSTEM</p>
                        </div>
                    </a>
                    
                    <!-- Center Navigation Pill -->
                    <div class="nav-pill">
                        <ul class="nav-list">
                            <li class="nav-item">
                                <a href="index.php" class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>" title="Home">
                                    <i class="bi bi-house-door-fill nav-icon"></i>
                                    <span>Home</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="guides.php" class="nav-link <?php echo $current_page == 'guides.php' ? 'active' : ''; ?>" title="Guides">
                                    <i class="bi bi-book-fill nav-icon"></i>
                                    <span>Guides</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="emergency.php" class="nav-link <?php echo $current_page == 'emergency.php' ? 'active' : ''; ?>" title="Emergency">
                                    <i class="bi bi-exclamation-triangle-fill nav-icon"></i>
                                    <span>Emergency</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="about.php" class="nav-link <?php echo $current_page == 'about.php' ? 'active' : ''; ?>" title="About">
                                    <i class="bi bi-info-circle-fill nav-icon"></i>
                                    <span>About</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="contact.php" class="nav-link <?php echo $current_page == 'contact.php' ? 'active' : ''; ?>" title="Contact">
                                    <i class="bi bi-envelope-fill nav-icon"></i>
                                    <span>Contact</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Right Side Actions -->
                    <div class="nav-actions">
                        <?php if (isLoggedIn()): ?>
                            <!-- Logged In User -->
                            <div class="dropdown">
                                <a href="#" class="btn-user dropdown-toggle" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle"></i>
                                    <span><?php echo htmlspecialchars($currentUser['full_name']); ?></span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                                    <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person me-2"></i> Profile</a></li>
                                    <li><a class="dropdown-item" href="saved.php"><i class="bi bi-bookmark me-2"></i> Saved</a></li>
                                    <li><a class="dropdown-item" href="settings.php"><i class="bi bi-gear me-2"></i> Settings</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <!-- Guest User - Login & Sign Up Buttons -->
                            <div class="header-auth-actions">
                                <a href="login.php" class="btn-login">
                                    <i class="bi bi-box-arrow-in-right"></i>
                                    <span>LOG IN</span>
                                </a>
                                <a href="signup.php" class="btn-signup">
                                    <i class="bi bi-person-plus"></i>
                                    <span>SIGN UP</span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Mobile Toggle -->
                    <button class="mobile-toggle" id="mobileToggle">
                        <i class="bi bi-list"></i>
                    </button>
                </div>
            </div>
        </nav>
        
        <!-- Hero Content Removed for Page Consistency -->
    </header>
    
        
    <!-- Premium Emergency Header Styles -->
    <style>
        /* Premium Emergency Header Styles */
        .premium-emergency-header {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }
        
        /* Hero Background */
        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.5)), 
                        url('assets/images/header-bg.jpg') center/cover no-repeat;
            z-index: -2;
        }
        
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, 
                rgba(0, 30, 60, 0.8) 0%, 
                rgba(0, 50, 100, 0.6) 50%, 
                rgba(0, 20, 40, 0.9) 100%);
            z-index: -1;
        }
        
        .emergency-lights {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        
        .emergency-lights::before {
            content: '';
            position: absolute;
            top: 20%;
            left: 10%;
            width: 200px;
            height: 200px;
            background: radial-gradient(circle, rgba(0, 100, 255, 0.3) 0%, transparent 70%);
            animation: bluePulse 3s ease-in-out infinite;
        }
        
        .emergency-lights::after {
            content: '';
            position: absolute;
            top: 30%;
            right: 15%;
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, rgba(255, 0, 0, 0.3) 0%, transparent 70%);
            animation: redPulse 3s ease-in-out infinite 1.5s;
        }
        
        @keyframes bluePulse {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.2); }
        }
        
        @keyframes redPulse {
            0%, 100% { opacity: 0.3; transform: scale(1); }
            50% { opacity: 0.6; transform: scale(1.2); }
        }
        
        /* Top Bar */
        .top-bar {
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 0.75rem 0;
            position: relative;
            z-index: 100;
        }
        
        .top-bar-info {
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .info-item i {
            color: #3b82f6;
            font-size: 1rem;
        }
        
        .top-bar-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 1.5rem;
        }
        
        
        .social-links {
            display: flex;
            gap: 0.75rem;
        }
        
        .social-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.875rem;
            transition: all 0.3s ease;
        }
        
        .social-icon:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        /* Glass Morphism Navigation */
        .glass-nav {
            position: relative;
            z-index: 100;
            padding: 0.5rem 0;
            margin-top: -10px;
        }
        
        .glass-nav::before {
            content: '';
            position: absolute;
            top: 9px;
            left: 0;
            right: 0;
            height: 180px;
            background: linear-gradient(
                to bottom,
                rgba(0,0,0,0.80) 0%,
                rgba(0,0,0,0.55) 40%,
                rgba(0,0,0,0.15) 75%,
                rgba(0,0,0,0) 100%
            );
            z-index: -1;
            pointer-events: none;
        }
        
        .nav-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            max-width: 100%;
            margin: 0;
            padding: 0 2rem;
        }
        
        /* Logo */
        .brand-logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: white;
            gap: 1rem;
        }
        
        .logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: 0 4px 20px rgba(59, 130, 246, 0.4);
            transition: all 0.3s ease;
        }
        
        .brand-logo:hover .logo-icon {
            transform: rotate(5deg) scale(1.05);
            box-shadow: 0 6px 30px rgba(59, 130, 246, 0.6);
        }
        
        .logo-text {
            display: flex;
            flex-direction: column;
        }
        
        .logo-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: white;
            margin: 0;
            line-height: 1.1;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        
        .logo-subtitle {
            font-size: 0.65rem;
            color: rgba(255, 255, 255, 0.7);
            margin: 0.2rem 0 0 0;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
            line-height: 1;
        }
        
        /* Navigation Pill */
        .nav-pill {
            background: rgba(59, 130, 246, 0.08);
            border: 1px solid rgba(59, 130, 246, 0.2);
            border-radius: 50px;
            padding: 0.5rem 1rem;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .nav-list {
            display: flex;
            align-items: center;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 0.25rem;
        }
        
        .nav-item {
            position: relative;
        }
        
        .nav-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 1rem;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            position: relative;
            gap: 0.35rem;
            min-width: 85px;
            height: 100%;
            opacity: 1 !important;
        }
        
        .nav-icon {
            font-size: 1.2rem;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 1.2rem;
            height: 1.2rem;
            color: #ffffff !important;
            transition: all 0.3s ease;
            opacity: 1 !important;
        }
        
        .nav-link:hover {
            background: rgba(59, 130, 246, 0.2);
            color: #ffffff !important;
            transform: translateY(-3px);
            opacity: 1 !important;
        }
        
        .nav-link:hover .nav-icon {
            transform: scale(1.15);
            color: #ffffff !important;
            opacity: 1 !important;
        }
        
        .nav-link.active {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.3), rgba(59, 130, 246, 0.15));
            color: #ffffff !important;
            border: 1px solid rgba(59, 130, 246, 0.3);
            box-shadow: inset 0 0 10px rgba(59, 130, 246, 0.2);
            opacity: 1 !important;
        }
        
        .nav-link.active .nav-icon {
            color: #ffffff !important;
            opacity: 1 !important;
        }
        
                
        /* Right Actions */
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .btn-login,
        .btn-signup {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-weight: 700;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 2px solid;
            cursor: pointer;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            white-space: nowrap;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border-color: transparent;
            color: #ffffff !important;
            box-shadow: 0 4px 20px rgba(59, 130, 246, 0.4);
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(59, 130, 246, 0.6);
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
        }

        .btn-login i {
            color: #ffffff !important;
        }

        .btn-login i,
        .btn-signup i {
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .btn-signup {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border-color: transparent;
            color: white;
            box-shadow: 0 4px 20px rgba(59, 130, 246, 0.4);
        }
        
        .btn-signup:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(59, 130, 246, 0.6);
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
        }
        
        .btn-login:hover i,
        .btn-signup:hover i {
            transform: scale(1.15);
        }
        
        .btn-user {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 0.75rem 1.25rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            cursor: pointer;
        }
        
        .btn-user:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(255, 255, 255, 0.2);
        }
        
        .btn-user i {
            font-size: 1.2rem;
        }
        
        /* Mobile Toggle */
        .mobile-toggle {
            display: none;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.75rem;
            border-radius: 8px;
            font-size: 1.25rem;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 1001;
        }
        
        .mobile-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        /* Mobile Menu Panel */
        .mobile-menu-panel {
            position: fixed;
            top: 0;
            right: -100%;
            width: 320px;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            z-index: 10000;
            transition: right 0.3s ease;
            overflow-y: auto;
        }
        
        .mobile-menu-panel.show {
            right: 0;
        }
        
        .mobile-menu-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .mobile-menu-close {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.5rem;
            border-radius: 8px;
            font-size: 1.25rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .mobile-menu-close:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .mobile-menu-body {
            padding: 1.5rem;
        }
        
        .mobile-nav-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .mobile-nav-list li {
            margin-bottom: 0.5rem;
        }
        
        .mobile-nav-link {
            display: flex;
            align-items: center;
            padding: 1rem;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .mobile-nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(4px);
        }
        
        .mobile-auth-actions {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .mobile-auth-actions .btn {
            margin-bottom: 0.75rem;
        }
        
        /* Hero Content */
        .hero-content {
            position: relative;
            z-index: 10;
            padding: 4rem 0 6rem 0;
        }
        
        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: white;
            margin-bottom: 1.5rem;
            line-height: 1.1;
            text-shadow: 0 2px 20px rgba(0,0,0,0.5);
            animation: fadeInUp 1s ease-out;
        }
        
        .hero-subtitle {
            font-size: 1.3rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 2.5rem;
            line-height: 1.6;
            font-weight: 400;
            text-shadow: 0 1px 10px rgba(0,0,0,0.3);
            animation: fadeInUp 1s ease-out 0.2s;
            animation-fill-mode: both;
        }
        
        .hero-cta {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            animation: fadeInUp 1s ease-out 0.4s;
            animation-fill-mode: both;
        }
        
        .btn-hero-primary {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(59,130,246,0.3);
            display: inline-flex;
            align-items: center;
        }
        
        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(59,130,246,0.5);
        }
        
        .btn-hero-secondary {
            background: rgba(255,255,255,0.1);
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            border: 2px solid rgba(255,255,255,0.3);
            backdrop-filter: blur(10px);
            display: inline-flex;
            align-items: center;
        }
        
        .btn-hero-secondary:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-3px);
            border-color: rgba(255,255,255,0.5);
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Search Section */
        .search-section {
            padding: 2rem 0;
            position: relative;
            z-index: 10;
        }
        
        .search-wrapper {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }
        
        .search-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: white;
            margin: 3rem 0 1rem 0;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .search-subtitle {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.9);
            margin-bottom: 2.5rem;
            font-weight: 400;
        }
        
        .search-input-group {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            display: flex;
            align-items: center;
            padding: 0.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }
        
        .search-icon {
            color: rgba(255, 255, 255, 0.7);
            margin-left: 1.5rem;
            font-size: 1.25rem;
            margin-right: 0.5rem;
        }
        
        .search-input {
            flex: 1;
            border: none;
            outline: none;
            border-radius: 0;
            padding: 1rem 1rem;
            font-size: 1rem;
            background: transparent;
            color: white;
            text-align: center;
        }
        
        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }
        
        .search-button {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border: none;
            color: white;
            padding: 1rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }
        
        .search-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 25px rgba(59, 130, 246, 0.5);
        }
        
        .quick-suggestions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .suggestions-label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .suggestion-tags {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .suggestion-tag {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: rgba(255, 255, 255, 0.9);
            padding: 0.5rem 1rem;
            border-radius: 25px;
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .suggestion-tag:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        /* Dropdown Menu Styling */
        .dropdown-menu {
            background: rgba(15, 23, 42, 0.95) !important;
            backdrop-filter: blur(20px) !important;
            -webkit-backdrop-filter: blur(20px) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 12px !important;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5) !important;
            min-width: 220px !important;
        }
        
        .dropdown-menu .dropdown-item {
            color: rgba(255, 255, 255, 0.9) !important;
            padding: 0.75rem 1.25rem !important;
            transition: all 0.3s ease !important;
            display: flex !important;
            align-items: center !important;
            border-radius: 8px !important;
            margin: 0.25rem 0.5rem !important;
        }
        
        .dropdown-menu .dropdown-item:hover {
            background: rgba(59, 130, 246, 0.2) !important;
            color: #60a5fa !important;
            transform: translateX(4px) !important;
        }
        
        .dropdown-menu .dropdown-item.text-danger {
            color: #ef4444 !important;
        }
        
        .dropdown-menu .dropdown-item.text-danger:hover {
            background: rgba(239, 68, 68, 0.2) !important;
            color: #ff6b6b !important;
        }
        
        .dropdown-divider {
            border-color: rgba(255, 255, 255, 0.1) !important;
            margin: 0.5rem 0 !important;
        }
        
        /* Responsive Design */
        @media (max-width: 1200px) {
            .nav-link span {
                font-size: 0.8rem;
            }

            .nav-link {
                padding: 0.65rem 0.85rem;
                min-width: 75px;
            }

            .btn-login,
            .btn-signup {
                padding: 0.65rem 1.25rem;
                font-size: 0.8rem;
            }

            .container-fluid {
                padding-top: 2rem !important;
            }
        }

        @media (max-width: 992px) {
            .premium-emergency-header {
                position: relative;
                background: #0a0e27;
            }

            .nav-pill {
                display: none;
            }
            
            .mobile-toggle {
                display: block;
            }
            
            .nav-wrapper {
                padding: 0 1rem;
            }
            
            .logo-title {
                font-size: 1.5rem;
            }
            
            .logo-subtitle {
                font-size: 0.6rem;
            }
            
            .nav-actions {
                gap: 0.5rem;
            }
            
            .btn-login,
            .btn-signup {
                padding: 0.6rem 1rem;
                font-size: 0.75rem;
            }
            
            .btn-login span,
            .btn-signup span {
                display: none;
            }
            
            .btn-login,
            .btn-signup {
                width: 44px;
                height: 44px;
                border-radius: 12px;
                justify-content: center;
                padding: 0;
            }

            .container-fluid {
                padding-top: 1rem !important;
            }

            .hero-content {
                padding-top: 1.5rem !important;
            }
        }

        @media (max-width: 768px) {
            /* Mobile-only fix: prevent duplicate auth buttons.
               Keep login/signup ONLY inside the mobile toggle menu. */
            .nav-actions .header-auth-actions {
                display: none !important;
            }

            .top-bar-info {
                gap: 1rem;
            }
            
            .info-item {
                font-size: 0.8rem;
            }
            
            .social-links {
                gap: 0.5rem;
            }
            
            .social-icon {
                width: 28px;
                height: 28px;
                font-size: 0.75rem;
            }
            
            .btn-language {
                padding: 0.4rem 0.8rem;
                font-size: 0.8rem;
            }
            
            .search-title {
                font-size: 2rem;
            }
            
            .search-subtitle {
                font-size: 1rem;
            }

            .hero-content {
                padding-top: 2.5rem !important;
            }
        }

        @media (max-width: 576px) {
            .nav-wrapper {
                padding: 0 0.75rem;
            }
            
            .logo-icon {
                width: 40px;
                height: 40px;
                font-size: 1.25rem;
            }
            
            .logo-title {
                font-size: 1.25rem;
            }
            
            .logo-subtitle {
                font-size: 0.55rem;
            }
            
            .btn-signup {
                padding: 0.6rem 1rem;
                font-size: 0.8rem;
            }
            
            .search-title {
                font-size: 1.75rem;
            }
            
            .search-input-group {
                flex-direction: column;
                gap: 0.5rem;
                border-radius: 15px;
                padding: 1rem;
            }
            
            .search-icon {
                margin: 0;
                align-self: flex-start;
            }
            
            .search-input {
                text-align: left;
            }
            
            .search-button {
                width: 100%;
                justify-content: center;
            }

            .container-fluid {
                padding-top: 1.25rem !important;
            }

            .hero-content {
                padding-top: 2rem !important;
            }
        }
    </style>
        
   
    
    <!-- JavaScript for Mobile Menu and Search Loading -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileToggle = document.getElementById('mobileToggle');
            const navPill = document.querySelector('.nav-pill');
            const searchForm = document.getElementById('searchForm');
            const searchButton = document.getElementById('searchButton');
            
            // Toggle mobile menu
            if (mobileToggle && navPill) {
                mobileToggle.addEventListener('click', function() {
                    // Create mobile menu if it doesn't exist
                    if (!document.getElementById('mobileMenuPanel')) {
                        createMobileMenuPanel();
                    }
                    
                    const mobileMenuPanel = document.getElementById('mobileMenuPanel');
                    if (mobileMenuPanel) {
                        mobileMenuPanel.classList.toggle('show');
                        document.body.style.overflow = mobileMenuPanel.classList.contains('show') ? 'hidden' : '';
                    }
                });
            }
            
            // Create mobile menu panel
            function createMobileMenuPanel() {
                const mobileMenuHTML = `
                    <div id="mobileMenuPanel" class="mobile-menu-panel">
                        <div class="mobile-menu-header">
                            <div class="brand-logo">
                                <div class="logo-icon">
                                    <img src="assets/images/logo.png" alt="AidPak Logo" style="width: 100%; height: auto;">
                                </div>
                                <div class="logo-text">
                                    <h1 class="logo-title">AidPak</h1>
                                    <p class="logo-subtitle">FIRST AID EMERGENCY SYSTEM</p>
                                </div>
                            </div>
                            <button class="mobile-menu-close" id="mobileMenuClose">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                        <div class="mobile-menu-body">
                            <ul class="mobile-nav-list">
                                <li><a href="index.php" class="mobile-nav-link"><i class="bi bi-house-door me-3"></i>Home</a></li>
                                <li><a href="guides.php" class="mobile-nav-link"><i class="bi bi-book me-3"></i>Guides</a></li>
                                <li><a href="categories.php" class="mobile-nav-link"><i class="bi bi-grid me-3"></i>Categories</a></li>
                                <li><a href="emergency.php" class="mobile-nav-link"><i class="bi bi-exclamation-triangle me-3"></i>Emergency</a></li>
                                <li><a href="about.php" class="mobile-nav-link"><i class="bi bi-info-circle me-3"></i>About</a></li>
                                <li><a href="contact.php" class="mobile-nav-link"><i class="bi bi-envelope me-3"></i>Contact</a></li>
                            </ul>
                            <div class="mobile-auth-actions">
                                <?php if (isLoggedIn()): ?>
                                    <div class="mobile-user-info mb-3">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-person-circle fs-3 me-2"></i>
                                            <div>
                                                <div class="text-white fw-bold"><?php echo htmlspecialchars($currentUser['full_name']); ?></div>
                                                <small class="text-white-50"><?php echo htmlspecialchars($currentUser['email']); ?></small>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="logout.php" class="btn btn-danger w-100">
                                        <i class="bi bi-box-arrow-right me-2"></i>
                                        LOGOUT
                                    </a>
                                <?php else: ?>
                                    <a href="login.php" class="btn btn-outline-light w-100 mb-2">
                                        <i class="bi bi-box-arrow-in-right me-2"></i>
                                        LOG IN
                                    </a>
                                    <a href="signup.php" class="btn btn-primary w-100">
                                        <i class="bi bi-person-plus me-2"></i>
                                        SIGN UP
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                `;
                document.body.insertAdjacentHTML('beforeend', mobileMenuHTML);
                
                // Add close functionality
                const mobileMenuClose = document.getElementById('mobileMenuClose');
                const mobileMenuPanel = document.getElementById('mobileMenuPanel');
                
                if (mobileMenuClose) {
                    mobileMenuClose.addEventListener('click', function() {
                        mobileMenuPanel.classList.remove('show');
                        document.body.style.overflow = '';
                    });
                }
                
                if (mobileMenuPanel) {
                    mobileMenuPanel.addEventListener('click', function(e) {
                        if (e.target === mobileMenuPanel) {
                            mobileMenuPanel.classList.remove('show');
                            document.body.style.overflow = '';
                        }
                    });
                }
                
                // Close on escape key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && mobileMenuPanel.classList.contains('show')) {
                        mobileMenuPanel.classList.remove('show');
                        document.body.style.overflow = '';
                    }
                });
            }
            
            // Close on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeMobileMenu();
                }
            });
            
            // Search form loading functionality
            if (searchForm && searchButton) {
                searchForm.addEventListener('submit', function(e) {
                    // Show loading state
                    searchButton.classList.add('loading');
                    const originalContent = searchButton.innerHTML;
                    searchButton.innerHTML = '<i class="bi bi-hourglass-split"></i><span>Searching...</span>';
                    
                    // Simulate search delay (remove in production)
                    setTimeout(function() {
                        searchButton.classList.remove('loading');
                        searchButton.innerHTML = originalContent;
                    }, 2000);
                });
            }
        });
    </script>
    
    <!-- Optimized Typewriter Effect JavaScript -->
    <script src="assets/js/typewriter-optimized.js"></script>

    <!-- Main Content Wrapper for Flexbox Layout -->
    <main class="main-content">
