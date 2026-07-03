<?php
require_once 'config/database.php';

try {
    $db = new Database();
    $conn = $db->getConnection();
    
    // Create test admin user
    $email = 'admin@aidpak.com';
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $username = 'admin';
    $full_name = 'Admin User';
    $role = 'admin';
    
    // Check if user already exists
    $stmt = $conn->prepare("SELECT id FROM admin_users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo "Test admin user already exists.<br>";
    } else {
        // Insert new admin user
        $stmt = $conn->prepare("INSERT INTO admin_users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $username, $email, $password, $full_name, $role);
        
        if ($stmt->execute()) {
            echo "Test admin user created successfully!<br>";
            echo "Email: admin@aidpak.com<br>";
            echo "Password: admin123<br>";
        } else {
            echo "Error creating admin user: " . $stmt->error . "<br>";
        }
    }
    
    // Create test regular user
    $userEmail = 'user@aidpak.com';
    $userPassword = password_hash('user123', PASSWORD_DEFAULT);
    $userName = 'testuser';
    $userFullName = 'Test User';
    $userRole = 'user';
    
    // Check if user already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $userEmail);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        echo "Test regular user already exists.<br>";
    } else {
        // Insert new regular user
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $userFullName, $userEmail, $userPassword, $userRole);
        
        if ($stmt->execute()) {
            echo "Test regular user created successfully!<br>";
            echo "Email: user@aidpak.com<br>";
            echo "Password: user123<br>";
        } else {
            echo "Error creating regular user: " . $stmt->error . "<br>";
        }
    }
    
    echo "<br><a href='login.php'>Go to Login Page</a>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
