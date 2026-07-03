<?php
header('Content-Type: application/json');
require_once 'config.php';
require_once '../includes/functions.php';

$query = isset($_GET['q']) ? sanitizeInput(trim($_GET['q'])) : '';
$results = [];

if (!empty($query) && strlen($query) >= 2) {
    // Search in emergencies table (both English and Urdu)
    $sql = "SELECT e.id, e.title, e.title_ur, c.name as category, c.name_ur as category_ur 
            FROM emergencies e 
            LEFT JOIN categories c ON e.category_id = c.id 
            WHERE e.title LIKE ? OR e.title_ur LIKE ? 
            OR e.description LIKE ? OR e.description_ur LIKE ? 
            ORDER BY e.views DESC 
            LIMIT 10";
    
    $search_term = "%$query%";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $search_term, $search_term, $search_term, $search_term);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($row = $result->fetch_assoc()) {
        $results[] = [
            'id' => $row['id'],
            'title' => $row['title'],
            'title_ur' => $row['title_ur'] ?? '',
            'category' => $row['category'] ?? '',
            'category_ur' => $row['category_ur'] ?? ''
        ];
    }
    
    $stmt->close();
}

echo json_encode($results);
$conn->close();
?>
