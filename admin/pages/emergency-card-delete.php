<?php
require_once '../includes/auth.php';
$auth = new Auth();
$auth->requireLogin();

require_once __DIR__ . '/../../config/database.php';
$db = new Database();
$conn = $db->getConnection();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $stmt = $conn->prepare("DELETE FROM emergency_help_cards WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Emergency card deleted successfully.";
    } else {
        $_SESSION['error_message'] = "Error deleting emergency card.";
    }
    $stmt->close();
}

header("Location: emergency-cards.php");
exit();
?>
