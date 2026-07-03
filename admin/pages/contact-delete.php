<?php
require_once '../includes/auth.php';
$auth = new Auth();
$auth->requireLogin();

$db = new Database();
$conn = $db->getConnection();

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $stmt = $conn->prepare("DELETE FROM contact_info WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Contact card deleted successfully.";
    } else {
        $_SESSION['error_message'] = "Error deleting contact card.";
    }
    $stmt->close();
}

header("Location: contacts.php");
exit();
?>
