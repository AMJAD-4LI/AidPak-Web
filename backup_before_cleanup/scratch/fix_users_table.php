<?php
require_once 'config/database.php';
$db = new Database();
$conn = $db->getConnection();

try {
    // Drop foreign key if exists
    $conn->query("ALTER TABLE support_tickets DROP FOREIGN KEY IF EXISTS support_tickets_ibfk_1");
    
    // Drop existing table
    $conn->query("DROP TABLE IF EXISTS users");
    
    // Create new table
    $sql = "CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        first_name VARCHAR(100) NOT NULL,
        last_name VARCHAR(100) NOT NULL,
        email VARCHAR(150) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
    
    if($conn->query($sql)) {
        echo "Users table created successfully.\n";
    } else {
        echo "Error creating table: " . $conn->error . "\n";
    }
    
    // Re-add foreign key
    $fk_sql = "ALTER TABLE support_tickets 
               ADD CONSTRAINT support_tickets_ibfk_1 
               FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL";
               
    if($conn->query($fk_sql)) {
        echo "Foreign key added successfully.\n";
    } else {
        echo "Error adding foreign key: " . $conn->error . "\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
