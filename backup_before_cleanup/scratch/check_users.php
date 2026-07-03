<?php
require_once 'config/database.php';
$db = new Database();
$conn = $db->getConnection();
$result = $conn->query("DESCRIBE users");
while($row = $result->fetch_assoc()) {
    echo $row['Field'] . "\n";
}
?>
