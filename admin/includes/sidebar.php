<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <a href="<?php echo APP_URL; ?>/admin/index.php" class="text-decoration-none">
            <h3 class="text-white fw-800 mb-0">Aid<span class="text-primary">Pak</span></h3>
            <p class="text-muted small mb-0">ADMIN PANEL</p>
        </a>
    </div>
    
    <ul class="sidebar-menu">
        <li class="menu-item">
            <a href="<?php echo APP_URL; ?>/admin/index.php" class="menu-link <?php echo $current_page == 'index.php' && $current_dir == 'admin' ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="<?php echo APP_URL; ?>/admin/guides/index.php" class="menu-link <?php echo $current_dir == 'guides' ? 'active' : ''; ?>">
                <i class="bi bi-book"></i>
                <span>Manage Guides</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="<?php echo APP_URL; ?>/admin/categories/index.php" class="menu-link <?php echo $current_dir == 'categories' ? 'active' : ''; ?>">
                <i class="bi bi-grid"></i>
                <span>Categories</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="<?php echo APP_URL; ?>/admin/sections/index.php" class="menu-link <?php echo $current_dir == 'sections' ? 'active' : ''; ?>">
                <i class="bi bi-layout-text-window-reverse"></i>
                <span>Homepage Sections</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="<?php echo APP_URL; ?>/admin/media/index.php" class="menu-link <?php echo $current_dir == 'media' ? 'active' : ''; ?>">
                <i class="bi bi-images"></i>
                <span>Media Library</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="<?php echo APP_URL; ?>/admin/users.php" class="menu-link <?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
                <i class="bi bi-people"></i>
                <span>Registered Users</span>
            </a>
        </li>
        
        <li class="menu-item mt-4">
            <div class="px-4 py-2 text-muted small text-uppercase fw-bold">System</div>
        </li>
        
        <li class="menu-item">
            <a href="<?php echo APP_URL; ?>/admin/admins.php" class="menu-link <?php echo $current_page == 'admins.php' ? 'active' : ''; ?>">
                <i class="bi bi-shield-lock"></i>
                <span>Administrators</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="<?php echo APP_URL; ?>/admin/settings.php" class="menu-link <?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
        </li>
        
        <li class="menu-item mt-auto">
            <a href="<?php echo APP_URL; ?>/index.php" class="menu-link text-info" target="_blank">
                <i class="bi bi-box-arrow-up-right"></i>
                <span>View Website</span>
            </a>
        </li>
        
        <li class="menu-item">
            <a href="<?php echo APP_URL; ?>/admin/logout.php" class="menu-link text-danger">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</aside>
