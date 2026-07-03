<?php
/**
 * AidPak - Common Functions
 * Security, language handling, and utility functions
 */

// Prevent direct access
if (!defined('DB_HOST')) {
    die('Direct access not permitted');
}

/**
 * Handle language switching
 */
function handleLanguageSwitch() {
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'ur'])) {
        $_SESSION['lang'] = $_GET['lang'];
        // Redirect to remove lang from URL
        $url = strtok($_SERVER['REQUEST_URI'], '?');
        header("Location: $url");
        exit();
    }
}

/**
 * Get localized text
 */
if (!function_exists('getText')) {
    function getText($enText, $urText) {
        $lang = $_SESSION['lang'] ?? 'en';
        return $lang === 'ur' ? $urText : $enText;
    }
}

/**
 * Get localized field from database result
 */
function getField($row, $field) {
    $lang = $_SESSION['lang'] ?? 'en';
    $urField = $field . '_ur';
    return ($lang === 'ur' && !empty($row[$urField])) ? $row[$urField] : $row[$field];
}

/**
 * Format text with line breaks
 */
function formatText($text) {
    return nl2br(htmlspecialchars($text, ENT_QUOTES, 'UTF-8'));
}

/**
 * Truncate text
 */
function truncateText($text, $length = 100) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

/**
 * Generate safe URL slug
 */
function generateSlug($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'n-a' : $text;
}

/**
 * Validate email
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate file upload
 */
function validateFileUpload($file, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'], $maxSize = 5242880) {
    $errors = [];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload error';
        return $errors;
    }
    
    // Check file size
    if ($file['size'] > $maxSize) {
        $errors[] = 'File size exceeds maximum limit';
    }
    
    // Check file type
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExt, $allowedTypes)) {
        $errors[] = 'Invalid file type';
    }
    
    // Check if it's a real image
    if (in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif'])) {
        $imageInfo = getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            $errors[] = 'File is not a valid image';
        }
    }
    
    return $errors;
}

/**
 * Upload file
 */
function uploadFile($file, $targetDir = '../uploads/') {
    $errors = validateFileUpload($file);
    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors];
    }
    
    // Create directory if it doesn't exist
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0755, true);
    }
    
    // Generate unique filename
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $fileName = uniqid() . '_' . time() . '.' . $fileExt;
    $targetPath = $targetDir . $fileName;
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'filename' => $fileName];
    } else {
        return ['success' => false, 'errors' => ['Failed to upload file']];
    }
}

/**
 * Delete file
 */
function deleteFile($filename, $targetDir = '../uploads/') {
    $filePath = $targetDir . $filename;
    if (file_exists($filePath)) {
        return unlink($filePath);
    }
    return true;
}

/**
 * Get YouTube video ID from URL
 */
function getYouTubeId($url) {
    $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';
    preg_match($pattern, $url, $matches);
    return isset($matches[1]) ? $matches[1] : null;
}

/**
 * Get YouTube embed URL
 */
function getYouTubeEmbedUrl($url) {
    $videoId = getYouTubeId($url);
    return $videoId ? "https://www.youtube.com/embed/$videoId" : null;
}

/**
 * Generate pagination HTML
 */
function generatePagination($currentPage, $totalPages, $baseUrl) {
    if ($totalPages <= 1) {
        return '';
    }
    
    $html = '<nav aria-label="Page navigation"><ul class="pagination justify-content-center">';
    
    // Previous button
    if ($currentPage > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . ($currentPage - 1) . '">&laquo;</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">&laquo;</span></li>';
    }
    
    // Page numbers
    for ($i = 1; $i <= $totalPages; $i++) {
        if ($i == $currentPage) {
            $html .= '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
        } else {
            $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . $i . '">' . $i . '</a></li>';
        }
    }
    
    // Next button
    if ($currentPage < $totalPages) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . ($currentPage + 1) . '">&raquo;</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">&raquo;</span></li>';
    }
    
    $html .= '</ul></nav>';
    return $html;
}

/**
 * Log search query
 */
function logSearch($query, $resultsCount) {
    global $conn;
    
    $stmt = $conn->prepare("INSERT INTO search_logs (query, results_count, ip_address, user_agent) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siss", $query, $resultsCount, $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT']);
    $stmt->execute();
    $stmt->close();
}

/**
 * Increment view count
 */
function incrementViews($emergencyId) {
    global $conn;
    
    $stmt = $conn->prepare("UPDATE emergencies SET views = views + 1 WHERE id = ?");
    $stmt->bind_param("i", $emergencyId);
    $stmt->execute();
    $stmt->close();
}

/**
 * Get related emergencies
 */
function getRelatedEmergencies($emergencyId, $categoryId, $limit = 4) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT id, title, title_ur, description, description_ur, image FROM emergencies WHERE category_id = ? AND id != ? ORDER BY views DESC LIMIT ?");
    $stmt->bind_param("iii", $categoryId, $emergencyId, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $emergencies = [];
    
    while ($row = $result->fetch_assoc()) {
        $emergencies[] = $row;
    }
    
    $stmt->close();
    return $emergencies;
}

/**
 * Highlight search keywords
 */
function highlightKeywords($text, $keywords) {
    $highlighted = $text;
    foreach ($keywords as $keyword) {
        $highlighted = preg_replace('/(' . preg_quote($keyword, '/') . ')/i', '<mark>$1</mark>', $highlighted);
    }
    return $highlighted;
}

/**
 * Get featured emergencies
 */
function getFeaturedEmergencies($limit = 6) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT e.*, c.name as category_name, c.name_ur as category_name_ur FROM emergencies e LEFT JOIN categories c ON e.category_id = c.id WHERE e.is_featured = 1 ORDER BY e.views DESC LIMIT ?");
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $emergencies = [];
    
    while ($row = $result->fetch_assoc()) {
        $emergencies[] = $row;
    }
    
    $stmt->close();
    return $emergencies;
}

/**
 * Redirect with message
 */
function redirectWithMessage($url, $message, $type = 'success') {
    $_SESSION['message'] = $message;
    $_SESSION['message_type'] = $type;
    header("Location: $url");
    exit();
}

/**
 * Get and clear session message
 */
function getSessionMessage() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        $type = $_SESSION['message_type'] ?? 'success';
        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
        return ['message' => $message, 'type' => $type];
    }
    return null;
}

?>
