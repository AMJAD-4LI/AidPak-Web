<?php
require_once 'auth.php';
$auth = new Auth();
$auth->requireLogin();
$currentUser = $auth->getCurrentUser();

$assetBase = '';
if (strpos($_SERVER['PHP_SELF'], '/admin/pages/') !== false) {
    $assetBase = '../';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Dashboard'; ?> - AIDPAK Admin Panel</title>
    <!-- Font Awesome -->
    <link href="/aidpak/assets/vendor/fontawesome/css/all.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="/aidpak/assets/vendor/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Admin CSS -->
    <link href="<?php echo $assetBase; ?>assets/css/admin.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="/aidpak/Favicon.png?v=2">
    <link rel="apple-touch-icon" href="/aidpak/Favicon.png?v=2">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <i class="fas fa-heart-pulse"></i>
                    <span class="logo-text">AidPak+</span>
                </div>
                <button type="button" class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            
            <nav class="sidebar-nav">
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="<?php echo $assetBase; ?>index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                            <i class="fas fa-dashboard"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo $assetBase; ?>pages/guides.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'guides.php' ? 'active' : ''; ?>">
                            <i class="fas fa-book-medical"></i>
                            <span>Guides</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo $assetBase; ?>pages/categories.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">
                            <i class="fas fa-tags"></i>
                            <span>Categories</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo $assetBase; ?>pages/users.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                            <i class="fas fa-users"></i>
                            <span>Users</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo $assetBase; ?>pages/contacts.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contacts.php' ? 'active' : ''; ?>">
                            <i class="fas fa-address-book"></i>
                            <span>Contacts</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo $assetBase; ?>pages/emergency-cards.php" class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'emergency-cards.php' || basename($_SERVER['PHP_SELF']) == 'emergency-card-add.php' || basename($_SERVER['PHP_SELF']) == 'emergency-card-edit.php') ? 'active' : ''; ?>">
                            <i class="fas fa-ambulance"></i>
                            <span>Emergency Cards</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo $assetBase; ?>pages/emergency-numbers.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'emergency-numbers.php' ? 'active' : ''; ?>">
                            <i class="fas fa-phone-alt"></i>
                            <span>Emergency Numbers</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo $assetBase; ?>pages/support-tickets.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'support-tickets.php' ? 'active' : ''; ?>">
                            <i class="fas fa-ticket-alt"></i>
                            <span>Support Tickets</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo $assetBase; ?>pages/media.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'media.php' ? 'active' : ''; ?>">
                            <i class="fas fa-photo-video"></i>
                            <span>Media</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="<?php echo $assetBase; ?>pages/settings.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?php echo $assetBase; ?>pages/profile.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                            <i class="fas fa-user-circle"></i>
                            <span>Admin Profile</span>
                        </a>
                    </li>
                    <li class="nav-item logout-item">
                        <a href="<?php echo $assetBase; ?>login.php?action=logout" class="nav-link">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content Area -->
        <div class="main-content">
            <!-- Header -->
            <header class="top-header">
                <div class="header-left">
                    <button type="button" class="mobile-menu-toggle" id="mobileMenuToggle" onclick="console.log('Button clicked directly!'); document.getElementById('sidebar').classList.toggle('mobile-open');">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="search-bar">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search..." id="globalSearch">
                    </div>
                </div>
                
                <div class="header-right">
                    <!-- Notifications -->
                    <div class="header-item dropdown">
                        <button class="header-btn" id="notificationBtn">
                            <i class="fas fa-bell"></i>
                            <span class="badge">3</span>
                        </button>
                        <div class="dropdown-menu" id="notificationDropdown">
                            <div class="dropdown-header">
                                <h6>Notifications</h6>
                                <button class="mark-all-read">Mark all read</button>
                            </div>
                            <div class="notification-list">
                                <div class="notification-item unread">
                                    <div class="notification-icon">
                                        <i class="fas fa-ticket-alt"></i>
                                    </div>
                                    <div class="notification-content">
                                        <p class="notification-title">New Support Ticket</p>
                                        <p class="notification-text">User reported an issue with CPR guide</p>
                                        <span class="notification-time">2 minutes ago</span>
                                    </div>
                                </div>
                                <div class="notification-item unread">
                                    <div class="notification-icon">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <div class="notification-content">
                                        <p class="notification-title">New User Registration</p>
                                        <p class="notification-text">5 new users registered today</p>
                                        <span class="notification-time">1 hour ago</span>
                                    </div>
                                </div>
                                <div class="notification-item">
                                    <div class="notification-icon">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                    <div class="notification-content">
                                        <p class="notification-title">System Update</p>
                                        <p class="notification-text">Database backup completed successfully</p>
                                        <span class="notification-time">3 hours ago</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Messages -->
                    <div class="header-item dropdown">
                        <button class="header-btn" id="messageBtn">
                            <i class="fas fa-envelope"></i>
                            <span class="badge">2</span>
                        </button>
                        <div class="dropdown-menu" id="messageDropdown">
                            <div class="dropdown-header">
                                <h6>Messages</h6>
                                <a href="#" class="view-all">View all</a>
                            </div>
                            <div class="message-list">
                                <div class="message-item unread">
                                    <div class="message-avatar">
                                        <img src="<?php echo $assetBase; ?>assets/images/default-avatar.png" alt="User">
                                    </div>
                                    <div class="message-content">
                                        <p class="message-title">John Doe</p>
                                        <p class="message-text">Can you help me with the emergency guide?</p>
                                        <span class="message-time">15 minutes ago</span>
                                    </div>
                                </div>
                                <div class="message-item">
                                    <div class="message-avatar">
                                        <img src="<?php echo $assetBase; ?>assets/images/default-avatar.png" alt="User">
                                    </div>
                                    <div class="message-content">
                                        <p class="message-title">Sarah Smith</p>
                                        <p class="message-text">Thank you for the quick response!</p>
                                        <span class="message-time">2 hours ago</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- User Profile Dropdown -->
                    <div class="header-item dropdown">
                        <button class="user-profile-btn" id="userProfileBtn">
                            <div class="user-avatar">
                                <?php if ($currentUser['profile_image']): ?>
                                    <?php
                                        $avatarSrc = $currentUser['profile_image'];
                                        // If DB/session stores only filename, resolve to admin uploads directory.
                                        if (strpos($avatarSrc, '/') === false && strpos($avatarSrc, '\\') === false) {
                                            $avatarSrc = $assetBase . 'uploads/' . ltrim($avatarSrc, '/\\');
                                        } else {
                                            // If it's a relative path (e.g. "uploads/avatar.jpg"), make it relative
                                            // to the admin base (so it works from /admin/pages/* too).
                                            if (!preg_match('#^(https?://|/)#i', $avatarSrc)) {
                                                $avatarSrc = $assetBase . ltrim($avatarSrc, '/\\');
                                            }
                                        }
                                    ?>
                                    <img src="<?php echo htmlspecialchars($avatarSrc); ?>" alt="Profile" onerror="this.src='<?php echo $assetBase; ?>assets/images/default-avatar.png'">
                                <?php else: ?>
                                    <i class="fas fa-user-circle"></i>
                                <?php endif; ?>
                            </div>
                            <div class="user-info">
                                <span class="user-name"><?php echo htmlspecialchars($currentUser['full_name']); ?></span>
                                <span class="user-role"><?php echo ucfirst(htmlspecialchars($currentUser['role'])); ?></span>
                            </div>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="dropdown-menu" id="userDropdown">
                            <a href="<?php echo $assetBase; ?>pages/profile.php" class="dropdown-item">
                                <i class="fas fa-user"></i>
                                <span>Profile</span>
                            </a>
                            <a href="<?php echo $assetBase; ?>pages/settings.php" class="dropdown-item">
                                <i class="fas fa-cog"></i>
                                <span>Settings</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <a href="<?php echo $assetBase; ?>login.php?action=logout" class="dropdown-item logout">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="page-content">
                <?php if (isset($_SESSION['success_message'])): ?>
                    <div class="toast toast-success" id="successToast">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo htmlspecialchars($_SESSION['success_message']); unset($_SESSION['success_message']); ?></span>
                        <button class="toast-close" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error_message'])): ?>
                    <div class="toast toast-error" id="errorToast">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo htmlspecialchars($_SESSION['error_message']); unset($_SESSION['error_message']); ?></span>
                        <button class="toast-close" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                <?php endif; ?>
