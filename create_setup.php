<?php
// Setup script to create necessary tables and users
echo "<h2>HRMIS Setup Script</h2>";

try {
    $conn = new PDO("mysql:host=localhost;dbname=mydatabase", "root", "akosimia13A#");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Database connection successful!<br><br>";
    
    // Create users table if not exists
    $sql = "CREATE TABLE IF NOT EXISTS `users` (
        `user_id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(50) UNIQUE NOT NULL,
        `password` VARCHAR(255) NOT NULL,
        `role` ENUM('employee', 'hrstaff', 'hrhead') NOT NULL DEFAULT 'employee',
        `employee_id` INT DEFAULT NULL,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    
    $conn->exec($sql);
    echo "Users table created/verified.<br>";
    
    // Check if hrstaff user exists
    $stmt = $conn->query("SELECT * FROM users WHERE username = 'hrstaff'");
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        // Create HR staff user
        $hashed_password = password_hash('password123', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'hrstaff')");
        $stmt->execute(['hrstaff', $hashed_password]);
        echo "HR staff user created successfully!<br>";
        echo "Username: hrstaff<br>";
        echo "Password: password123<br>";
    } else {
        echo "HR staff user already exists.<br>";
        
        // Verify password
        if (password_verify('password123', $user['password'])) {
            echo "Password is correctly set to: password123<br>";
        } else {
            echo "Password is NOT set to 'password123'. Updating...<br>";
            $hashed_password = password_hash('password123', PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = 'hrstaff'");
            $stmt->execute([$hashed_password]);
            echo "Password updated to: password123<br>";
        }
    }
    
    echo "<br><strong>Setup complete!</strong><br>";
    echo '<a href="index.php">Go to Login Page</a>';
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>