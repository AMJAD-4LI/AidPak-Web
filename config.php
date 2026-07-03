<?php
/**
 * AidPak Database Configuration
 * Database connection settings for First Aid Emergency Information System
 * Based on database.sql structure
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'first_aid_db');
define('DB_CHARSET', 'utf8mb4');

// Application Configuration
define('APP_NAME', 'AidPak');
define('APP_URL', 'http://localhost/aidpak');
define('APP_VERSION', '1.0.0');

// Security Configuration
define('HASH_ALGO', 'PASSWORD_DEFAULT');
define('SESSION_LIFETIME', 86400); // 24 hours
define('SESSION_NAME', 'aidpak_session');
define('CSRF_TOKEN_NAME', 'csrf_token');

// File Upload Configuration
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_FILE_TYPES', ['jpg', 'jpeg', 'png', 'webp']);
define('UPLOAD_PATH', 'uploads/');
// Standardized upload directory for guide images (store RELATIVE path in DB)
define('GUIDE_UPLOAD_DIR', 'uploads/guides/');
// Backward-compatible alias
define('GUIDE_UPLOAD_PATH', GUIDE_UPLOAD_DIR);

// Standard fallback image (relative to project root)
define('NO_IMAGE_PATH', 'assets/images/no-image.png');

/**
 * Build an absolute URL from APP_URL and a relative path.
 */
if (!function_exists('buildAppUrl')) {
    function buildAppUrl($path = '') {
        $base = rtrim(APP_URL, '/');
        $path = ltrim((string)$path, '/');
        return $path === '' ? $base : ($base . '/' . $path);
    }
}

// Error Reporting (for production)
error_reporting(0);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/logs/error.log');

// Timezone
date_default_timezone_set('Asia/Karachi');

// Session Configuration - Only set if session not already started
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_samesite', 'Strict');
}

/**
 * Database Connection Class
 * Supports both PDO and mysqli for compatibility
 */
class PdoDatabase {
    private static $instance = null;
    private $connection;
    
    /**
     * Get singleton instance of database connection
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Private constructor to prevent direct instantiation
     */
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
            ];
            
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
            
        } catch (PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            die("Database connection error. Please check your configuration.");
        }
    }
    
    /**
     * Get database connection
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Prevent cloning of singleton instance
     */
    public function __clone() {}
    
    /**
     * Prevent unserialization of singleton instance
     */
    public function __wakeup() {}
}

/**
 * Legacy mysqli connection for backward compatibility
 */
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        error_log("Database connection failed: " . $conn->connect_error);
        die("Database connection error. Please check your configuration.");
    }
    
    // Set charset to utf8mb4 for full Unicode support
    if (!$conn->set_charset("utf8mb4")) {
        error_log("Error setting character set: " . $conn->error);
    }
    
    // Enable strict mode for better security
    $conn->query("SET sql_mode = 'STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'");
    
} catch (Exception $e) {
    error_log("Database exception: " . $e->getMessage());
    die("Database error. Please contact support.");
}

/**
 * Helper Functions
 */

/**
 * Sanitize input data
 */
if (!function_exists('sanitizeInput')) {
    function sanitizeInput($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        return $data;
    }
}

/**
 * Generate CSRF Token
 */
if (!function_exists('generateCSRFToken')) {
    function generateCSRFToken() {
        if (empty($_SESSION[CSRF_TOKEN_NAME])) {
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_TOKEN_NAME];
    }
}

/**
 * Verify CSRF Token
 */
if (!function_exists('verifyCSRFToken')) {
    function verifyCSRFToken($token) {
        if (!isset($_SESSION[CSRF_TOKEN_NAME]) || !hash_equals($_SESSION[CSRF_TOKEN_NAME], $token)) {
            return false;
        }
        return true;
    }
}



// Initialize database connection
try {
    $db = PdoDatabase::getInstance();
} catch (Exception $e) {
    die("Application initialization failed: " . $e->getMessage());
}

/**
 * Database Table Information (based on database.sql)
 */
define('TABLE_USERS', 'users');
define('TABLE_CATEGORIES', 'categories');
define('TABLE_EMERGENCIES', 'emergencies');
define('TABLE_EMERGENCY_STEPS', 'emergency_steps');
define('TABLE_SEARCH_LOGS', 'search_logs');


?>
