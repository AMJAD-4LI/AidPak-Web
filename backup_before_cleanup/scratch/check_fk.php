<?php
require_once 'config/database.php';
$db = new Database();
$conn = $db->getConnection();
$res = $conn->query("SELECT TABLE_NAME, CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE REFERENCED_TABLE_NAME = 'users'");
while($row = $res->fetch_assoc()) {
    print_r($row);
}
?>
