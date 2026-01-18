<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Debug Login Issues</h2>";

try {
    $conn = new PDO("mysql:host=localhost;dbname=mydatabase", "root", "akosimia13A#");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✓ Database connection successful<br><br>";
    
    // Check users table
    echo "<h3>1. Checking Users Table</h3>";
    $stmt = $conn->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "✓ Users table exists<br>";
        
        // Check hrstaff user
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = 'hrstaff'");
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            echo "✓ HR staff user exists<br>";
            echo "User ID: " . $user['user_id'] . "<br>";
            echo "Username: " . $user['username'] . "<br>";
            echo "Role: " . $user['role'] . "<br>";
            echo "Password hash: " . $user['password'] . "<br>";
            
            // Test password verification
            $test_password = 'password123';
            if (password_verify($test_password, $user['password'])) {
                echo "✓ Password 'password123' verifies correctly<br>";
            } else {
                echo "✗ Password verification FAILED!<br>";
                echo "Trying to fix...<br>";
                
                $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
                $update = $conn->prepare("UPDATE users SET password = ? WHERE username = 'hrstaff'");
                $update->execute([$new_hash]);
                echo "Password updated. New hash: " . $new_hash . "<br>";
            }
        } else {
            echo "✗ HR staff user NOT FOUND<br>";
            echo "Creating user...<br>";
            
            $hashed_password = password_hash('password123', PASSWORD_DEFAULT);
            $insert = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'hrstaff')");
            $insert->execute(['hrstaff', $hashed_password]);
            echo "✓ User created with password: password123<br>";
        }
    } else {
        echo "✗ Users table does NOT exist<br>";
        echo "Creating table...<br>";
        
        $sql = "CREATE TABLE `users` (
            `user_id` INT AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(50) UNIQUE NOT NULL,
            `password` VARCHAR(255) NOT NULL,
            `role` ENUM('employee', 'hrstaff', 'hrhead') NOT NULL DEFAULT 'employee',
            `employee_id` INT DEFAULT NULL,
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        
        $conn->exec($sql);
        echo "✓ Users table created<br>";
        
        // Create hrstaff user
        $hashed_password = password_hash('password123', PASSWORD_DEFAULT);
        $insert = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'hrstaff')");
        $insert->execute(['hrstaff', $hashed_password]);
        echo "✓ HR staff user created<br>";
    }
    
    echo "<br><h3>2. Checking Employees Table</h3>";
    $stmt = $conn->query("SELECT COUNT(*) as count FROM employees");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "Total employees: " . $result['count'] . "<br>";
    
    // Show sample employees
    $stmt = $conn->query("SELECT idemployees, first_name, last_name FROM employees LIMIT 5");
    echo "Sample employees:<br>";
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "- " . $row['first_name'] . " " . $row['last_name'] . " (ID: " . $row['idemployees'] . ")<br>";
    }
    
    echo "<br><h3>3. Session Test</h3>";
    echo "Session ID: " . session_id() . "<br>";
    echo "Session status: " . session_status() . "<br>";
    
    echo "<br><h3>4. Form Submission Test</h3>";
    echo '<form method="POST" action="debug_login.php">';
    echo '<input type="text" name="test_username" value="hrstaff">';
    echo '<input type="password" name="test_password" value="password123">';
    echo '<button type="submit">Test Login</button>';
    echo '</form>';
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        echo "<br>Form submitted!<br>";
        echo "Username: " . ($_POST['test_username'] ?? 'empty') . "<br>";
        echo "Password: " . ($_POST['test_password'] ?? 'empty') . "<br>";
    }
    
    echo '<br><br><a href="index.php">Go to Login Page</a>';
    
} catch(PDOException $e) {
    echo "✗ Database Error: " . $e->getMessage() . "<br>";
    echo "Check your database credentials in conn.php<br>";
}
?>