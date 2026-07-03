<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['q'])) {
    $searchTerm = trim($_GET['q']);
    
    if (strlen($searchTerm) < 2) {
        echo json_encode(['results' => []]);
        exit;
    }
    
    // Return test results for debugging
    $results = [
        [
            'type' => 'user',
            'title' => 'Test User',
            'description' => 'test@example.com',
            'url' => '../pages/users.php?view=1',
            'icon' => 'fas fa-user'
        ],
        [
            'type' => 'guide',
            'title' => 'Test Guide',
            'description' => 'This is a test guide for ' . htmlspecialchars($searchTerm),
            'url' => '../pages/guides.php?view=1',
            'icon' => 'fas fa-book'
        ]
    ];
    
    echo json_encode(['results' => $results]);
} else {
    echo json_encode(['error' => 'Invalid request']);
}
?>
