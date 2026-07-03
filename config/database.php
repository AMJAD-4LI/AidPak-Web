<?php
/**
 * Database Configuration for AIDPAK Admin Panel
 */

class Database {
    private $host = 'localhost';
    private $username = 'root';
    private $password = '';
    private $database = 'first_aid_db';
    private $conn;

    public function __construct() {
        $this->connect();
    }

    private function connect() {
        try {
            $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);
            
            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }
            
            // Set charset to utf8mb4
            $this->conn->set_charset("utf8mb4");
            
        } catch (Exception $e) {
            die("Database connection error: " . $e->getMessage());
        }
    }

    public function getConnection() {
        return $this->conn;
    }

    public function query($sql) {
        return $this->conn->query($sql);
    }

    public function prepare($sql) {
        return $this->conn->prepare($sql);
    }

    public function escape($string) {
        return $this->conn->real_escape_string($string);
    }

    public function getLastId() {
        return $this->conn->insert_id;
    }

    public function close() {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    public function __destruct() {
        $this->close();
    }
}

// Update database structure for existing installations
function updateDatabaseStructure($conn) {
    // Check and add missing columns to categories table
    $result = $conn->query("SHOW COLUMNS FROM categories LIKE 'slug'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE categories ADD COLUMN slug VARCHAR(100) UNIQUE AFTER description");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM categories LIKE 'icon'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE categories ADD COLUMN icon VARCHAR(50) AFTER slug");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM categories LIKE 'status'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE categories ADD COLUMN status ENUM('active', 'inactive') DEFAULT 'active'");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM categories LIKE 'updated_at'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE categories ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
    }
    
    // Check and add missing columns to admin_users table
    $result = $conn->query("SHOW COLUMNS FROM admin_users LIKE 'profile_image'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE admin_users ADD COLUMN profile_image VARCHAR(255) AFTER role");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM admin_users LIKE 'updated_at'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE admin_users ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM admin_users LIKE 'last_login'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE admin_users ADD COLUMN last_login TIMESTAMP NULL AFTER updated_at");
    }
    
    // Check and add missing columns to guides table
    $result = $conn->query("SHOW COLUMNS FROM guides LIKE 'slug'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE guides ADD COLUMN slug VARCHAR(200) UNIQUE AFTER title");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM guides LIKE 'steps'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE guides ADD COLUMN steps JSON AFTER description");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM guides LIKE 'image'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE guides ADD COLUMN image VARCHAR(255) AFTER steps");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM guides LIKE 'status'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE guides ADD COLUMN status ENUM('published', 'draft') DEFAULT 'draft'");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM guides LIKE 'views'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE guides ADD COLUMN views INT DEFAULT 0");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM guides LIKE 'updated_at'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE guides ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
    }
    
    // Add bilingual content columns
    $result = $conn->query("SHOW COLUMNS FROM guides LIKE 'video_url_en'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE guides ADD COLUMN video_url_en VARCHAR(255) AFTER image");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM guides LIKE 'video_url_ur'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE guides ADD COLUMN video_url_ur VARCHAR(255) AFTER video_url_en");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM guides LIKE 'important_notes_en'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE guides ADD COLUMN important_notes_en TEXT AFTER video_url_ur");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM guides LIKE 'important_notes_ur'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE guides ADD COLUMN important_notes_ur TEXT AFTER important_notes_en");
    }
    
    // Check and add missing columns to users table
    $result = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE users ADD COLUMN role ENUM('user', 'moderator', 'admin') DEFAULT 'user'");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM users LIKE 'status'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE users ADD COLUMN status ENUM('active', 'inactive', 'banned') DEFAULT 'active'");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM users LIKE 'updated_at'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE users ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
    }
    
    // Check and add missing columns to emergency_numbers table
    $result = $conn->query("SHOW COLUMNS FROM emergency_numbers LIKE 'category'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE emergency_numbers ADD COLUMN category VARCHAR(50) AFTER description");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM emergency_numbers LIKE 'status'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE emergency_numbers ADD COLUMN status ENUM('active', 'inactive') DEFAULT 'active'");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM emergency_numbers LIKE 'updated_at'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE emergency_numbers ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
    }
    
    // Check and add missing columns to support_tickets table
    $result = $conn->query("SHOW COLUMNS FROM support_tickets LIKE 'ticket_id'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE support_tickets ADD COLUMN ticket_id VARCHAR(20) UNIQUE AFTER id");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM support_tickets LIKE 'status'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE support_tickets ADD COLUMN status ENUM('open', 'in_progress', 'closed') DEFAULT 'open'");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM support_tickets LIKE 'priority'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE support_tickets ADD COLUMN priority ENUM('low', 'medium', 'high') DEFAULT 'medium'");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM support_tickets LIKE 'admin_reply'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE support_tickets ADD COLUMN admin_reply TEXT AFTER priority");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM support_tickets LIKE 'updated_at'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE support_tickets ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
    }
    
    // Check and add missing columns to media table
    $result = $conn->query("SHOW COLUMNS FROM media LIKE 'file_type'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE media ADD COLUMN file_type VARCHAR(50) AFTER original_name");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM media LIKE 'file_size'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE media ADD COLUMN file_size INT AFTER file_type");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM media LIKE 'uploaded_by'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE media ADD COLUMN uploaded_by INT AFTER file_path");
    }
    
    // Check and add missing columns to pages table
    $result = $conn->query("SHOW COLUMNS FROM pages LIKE 'slug'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE pages ADD COLUMN slug VARCHAR(200) UNIQUE AFTER title");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM pages LIKE 'meta_title'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE pages ADD COLUMN meta_title VARCHAR(200) AFTER content");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM pages LIKE 'meta_description'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE pages ADD COLUMN meta_description TEXT AFTER meta_title");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM pages LIKE 'status'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE pages ADD COLUMN status ENUM('published', 'draft') DEFAULT 'draft'");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM pages LIKE 'updated_at'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE pages ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
    }
    
    // Check and add missing columns to settings table
    $result = $conn->query("SHOW COLUMNS FROM settings LIKE 'setting_type'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE settings ADD COLUMN setting_type ENUM('text', 'textarea', 'image', 'email', 'phone') DEFAULT 'text'");
    }
    
    $result = $conn->query("SHOW COLUMNS FROM settings LIKE 'updated_at'");
    if ($result->num_rows == 0) {
        $conn->query("ALTER TABLE settings ADD COLUMN updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP");
    }
}

// Create database and tables if they don't exist
function initializeDatabase() {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Create database if not exists
    $conn->query("CREATE DATABASE IF NOT EXISTS first_aid_db");
    $conn->select_db("first_aid_db");
    
    // Check and update existing tables if needed
    updateDatabaseStructure($conn);
    
    // Create tables
    $tables = [
        // Admin users table
        "CREATE TABLE IF NOT EXISTS admin_users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            full_name VARCHAR(100) NOT NULL,
            role ENUM('admin', 'super_admin') DEFAULT 'admin',
            profile_image VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )",
        
        // Categories table
        "CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            slug VARCHAR(100) UNIQUE NOT NULL,
            icon VARCHAR(50),
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )",
        
        // Guides table
        "CREATE TABLE IF NOT EXISTS guides (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(200) NOT NULL,
            slug VARCHAR(200) UNIQUE NOT NULL,
            category_id INT,
            description TEXT,
            steps JSON,
            image VARCHAR(255),
            video_url_en VARCHAR(255),
            video_url_ur VARCHAR(255),
            important_notes_en TEXT,
            important_notes_ur TEXT,
            status ENUM('published', 'draft') DEFAULT 'draft',
            views INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
        )",
        
        // Users table
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            email VARCHAR(150) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )",
        
        // Emergency numbers table
        "CREATE TABLE IF NOT EXISTS emergency_numbers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            service_name VARCHAR(100) NOT NULL,
            phone_number VARCHAR(20) NOT NULL,
            description TEXT,
            category VARCHAR(50),
            status ENUM('active', 'inactive') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )",
        
        // Support tickets table
        "CREATE TABLE IF NOT EXISTS support_tickets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            ticket_id VARCHAR(20) UNIQUE NOT NULL,
            user_id INT,
            subject VARCHAR(200) NOT NULL,
            message TEXT NOT NULL,
            status ENUM('open', 'in_progress', 'closed') DEFAULT 'open',
            priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
            admin_reply TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
        )",
        
        // Media table
        "CREATE TABLE IF NOT EXISTS media (
            id INT AUTO_INCREMENT PRIMARY KEY,
            filename VARCHAR(255) NOT NULL,
            original_name VARCHAR(255) NOT NULL,
            file_type VARCHAR(50) NOT NULL,
            file_size INT NOT NULL,
            file_path VARCHAR(255) NOT NULL,
            uploaded_by INT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (uploaded_by) REFERENCES admin_users(id) ON DELETE SET NULL
        )",
        
        // Pages table
        "CREATE TABLE IF NOT EXISTS pages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(200) NOT NULL,
            slug VARCHAR(200) UNIQUE NOT NULL,
            content LONGTEXT,
            meta_title VARCHAR(200),
            meta_description TEXT,
            status ENUM('published', 'draft') DEFAULT 'draft',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )",
        
        // Settings table
        "CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            setting_key VARCHAR(100) UNIQUE NOT NULL,
            setting_value TEXT,
            setting_type ENUM('text', 'textarea', 'image', 'email', 'phone') DEFAULT 'text',
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )"
    ];
    
    // Execute table creation
    foreach ($tables as $sql) {
        $conn->query($sql);
    }
    
    // Insert default admin user if not exists
    $default_admin = "INSERT IGNORE INTO admin_users (username, email, password, full_name, role) VALUES 
                     ('admin', 'admin@aidpak.com', '" . password_hash('admin123', PASSWORD_DEFAULT) . "', 'Administrator', 'super_admin')";
    $conn->query($default_admin);
    
    // Insert default settings
    $default_settings = [
        ['site_name', 'AIDPAK - First Aid Guide Platform', 'text'],
        ['site_email', 'info@aidpak.com', 'email'],
        ['site_phone', '+92 300 1234567', 'phone'],
        ['site_logo', '', 'image'],
        ['site_description', 'Your trusted first aid guide platform', 'textarea']
    ];
    
    foreach ($default_settings as $setting) {
        $stmt = $conn->prepare("INSERT IGNORE INTO settings (setting_key, setting_value, setting_type) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $setting[0], $setting[1], $setting[2]);
        $stmt->execute();
    }
    
    // Insert default categories
    $default_categories = [
        ['CPR & Basic Life Support', 'Essential life-saving techniques', 'cpr-basic-life-support', 'heart-pulse'],
        ['Burns & Scalds', 'Treatment for burns and scald injuries', 'burns-scalds', 'fire'],
        ['Fractures & Sprains', 'Managing broken bones and sprains', 'fractures-sprains', 'bone'],
        ['Bleeding & Wounds', 'First aid for cuts and bleeding', 'bleeding-wounds', 'bandage'],
        ['Poisoning & Overdose', 'Emergency response to poisoning', 'poisoning-overdose', 'skull-crossbones'],
        ['Choking & Suffocation', 'Help for choking emergencies', 'choking-suffocation', 'wind']
    ];
    
    foreach ($default_categories as $category) {
        $stmt = $conn->prepare("INSERT IGNORE INTO categories (name, description, slug, icon) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $category[0], $category[1], $category[2], $category[3]);
        $stmt->execute();
    }
    
    // Insert default pages
    $default_pages = [
        ['About Us', 'about-us', '<h1>About AIDPAK</h1><p>Your trusted first aid guide platform...</p>', 'About AIDPAK - First Aid Guide Platform', 'Learn about our mission to provide life-saving first aid information'],
        ['Contact Us', 'contact-us', '<h1>Contact AIDPAK</h1><p>Get in touch with our team...</p>', 'Contact AIDPAK', 'Contact information and support'],
        ['Privacy Policy', 'privacy-policy', '<h1>Privacy Policy</h1><p>Your privacy is important to us...</p>', 'Privacy Policy - AIDPAK', 'How we protect your personal information']
    ];
    
    foreach ($default_pages as $page) {
        $stmt = $conn->prepare("INSERT IGNORE INTO pages (title, slug, content, meta_title, meta_description, status) VALUES (?, ?, ?, ?, ?, 'published')");
        $stmt->bind_param("sssss", $page[0], $page[1], $page[2], $page[3], $page[4]);
        $stmt->execute();
    }
}

// Initialize database on first run
if (!file_exists(__DIR__ . '/db_initialized.txt')) {
    initializeDatabase();
    file_put_contents(__DIR__ . '/db_initialized.txt', date('Y-m-d H:i:s'));
}
?>
