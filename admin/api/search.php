<?php
require_once '../includes/auth.php';
$auth = new Auth();
$auth->requireLogin();

require_once __DIR__ . '/../../config/database.php';
$db = new Database();
$conn = $db->getConnection();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['q'])) {
    $searchTerm = trim($_GET['q']);
    
    if (strlen($searchTerm) < 2) {
        echo json_encode(['results' => []]);
        exit;
    }
    
    $results = [];
    
    // Search users
    $stmt = $conn->prepare("SELECT id, username, email, full_name FROM users WHERE username LIKE ? OR email LIKE ? OR full_name LIKE ? LIMIT 5");
    $searchPattern = "%$searchTerm%";
    $stmt->bind_param("sss", $searchPattern, $searchPattern, $searchPattern);
    $stmt->execute();
    $users = $stmt->get_result();
    
    while ($user = $users->fetch_assoc()) {
        $results[] = [
            'type' => 'user',
            'title' => htmlspecialchars($user['full_name'] ?: $user['username']),
            'description' => htmlspecialchars($user['email']),
            'url' => '../pages/users.php?view=' . $user['id'],
            'icon' => 'fas fa-user'
        ];
    }
    
    // Search support tickets
    $stmt = $conn->prepare("SELECT id, subject, status FROM support_tickets WHERE subject LIKE ? OR message LIKE ? LIMIT 5");
    $stmt->bind_param("ss", $searchPattern, $searchPattern);
    $stmt->execute();
    $tickets = $stmt->get_result();
    
    while ($ticket = $tickets->fetch_assoc()) {
        $results[] = [
            'type' => 'ticket',
            'title' => htmlspecialchars($ticket['subject']),
            'description' => 'Status: ' . htmlspecialchars($ticket['status']),
            'url' => '../pages/support-tickets.php?view=' . $ticket['id'],
            'icon' => 'fas fa-ticket-alt'
        ];
    }
    
    // Search guides
    $stmt = $conn->prepare("SELECT id, title, description FROM guides WHERE title LIKE ? OR description LIKE ? OR content LIKE ? LIMIT 5");
    $stmt->bind_param("sss", $searchPattern, $searchPattern, $searchPattern);
    $stmt->execute();
    $guides = $stmt->get_result();
    
    while ($guide = $guides->fetch_assoc()) {
        $results[] = [
            'type' => 'guide',
            'title' => htmlspecialchars($guide['title']),
            'description' => htmlspecialchars(substr($guide['description'], 0, 100) . '...'),
            'url' => '../pages/guides.php?view=' . $guide['id'],
            'icon' => 'fas fa-book'
        ];
    }
    
    // Search media files
    $stmt = $conn->prepare("SELECT id, filename, file_type FROM media WHERE filename LIKE ? OR alt_text LIKE ? LIMIT 5");
    $stmt->bind_param("ss", $searchPattern, $searchPattern);
    $stmt->execute();
    $media = $stmt->get_result();
    
    while ($file = $media->fetch_assoc()) {
        $results[] = [
            'type' => 'media',
            'title' => htmlspecialchars($file['filename']),
            'description' => 'Type: ' . htmlspecialchars($file['file_type']),
            'url' => '../pages/media.php?view=' . $file['id'],
            'icon' => 'fas fa-photo-video'
        ];
    }
    
    echo json_encode(['results' => $results]);
} else {
    echo json_encode(['error' => 'Invalid request']);
}
?>
