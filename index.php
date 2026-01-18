<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Database connection
try {
    $conn = new PDO("mysql:host=localhost;dbname=mydatabase", "root", "akosimia13A#");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login_type = $_POST['login_type'] ?? '';
    
    if ($login_type == 'employee') {
        // Employee login
        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        
        if (empty($first_name) || empty($last_name)) {
            $error = "Please enter both first and last name.";
        } else {
            try {
                $stmt = $conn->prepare("SELECT * FROM employees WHERE first_name LIKE ? AND last_name LIKE ? LIMIT 1");
                $stmt->execute([$first_name . '%', $last_name . '%']);
                $employee = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($employee) {
                    $_SESSION['user_id'] = $employee['idemployees'];
                    $_SESSION['role'] = 'employee';
                    $_SESSION['full_name'] = $employee['first_name'] . ' ' . $employee['last_name'];
                    $_SESSION['employee_id'] = $employee['idemployees'];
                    header('Location: employee_dashboard.php');
                    exit();
                } else {
                    $error = "Employee not found. Try: 'John Paul' for first name and 'Solis' for last name.";
                }
            } catch(PDOException $e) {
                $error = "Database error: " . $e->getMessage();
            }
        }
        
    } elseif ($login_type == 'hr') {
        // HR login
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        
        if (empty($username) || empty($password)) {
            $error = "Please enter both username and password.";
        } else {
            try {
                $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
                $stmt->execute([$username]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($user) {
                    // Verify password
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user_id'] = $user['user_id'];
                        $_SESSION['role'] = $user['role'];
                        $_SESSION['username'] = $user['username'];
                        header('Location: hr_dashboard.php');
                        exit();
                    } else {
                        $error = "Invalid password. Try: 'password123'";
                    }
                } else {
                    $error = "User not found. Username should be 'hrstaff'";
                }
            } catch(PDOException $e) {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}

// Check which form to show
$show_form = $_GET['form'] ?? 'employee';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HRMIS Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .login-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
            padding: 40px;
        }
        
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
        }
        
        .tabs {
            display: flex;
            margin-bottom: 30px;
            border-bottom: 2px solid #eee;
        }
        
        .tab-btn {
            flex: 1;
            padding: 15px;
            background: none;
            border: none;
            font-size: 16px;
            font-weight: 600;
            color: #666;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .tab-btn.active {
            color: #667eea;
            border-bottom: 3px solid #667eea;
        }
        
        .tab-btn:hover {
            color: #764ba2;
        }
        
        .form-container {
            display: none;
        }
        
        .form-container.active {
            display: block;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        
        input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
        }
        
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #c62828;
        }
        
        .success {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #2e7d32;
        }
        
        .demo-credentials {
            background: #e3f2fd;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #2196f3;
        }
        
        .demo-credentials h4 {
            color: #1976d2;
            margin-bottom: 10px;
        }
        
        .demo-credentials ul {
            list-style: none;
            padding-left: 10px;
        }
        
        .demo-credentials li {
            margin-bottom: 5px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>HRMIS Login</h1>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <div class="tabs">
            <button class="tab-btn <?php echo $show_form == 'employee' ? 'active' : ''; ?>" 
                    onclick="showForm('employee')">Employee</button>
            <button class="tab-btn <?php echo $show_form == 'hr' ? 'active' : ''; ?>" 
                    onclick="showForm('hr')">HR Staff</button>
        </div>
        
        <!-- Employee Login Form -->
        <form method="POST" class="form-container <?php echo $show_form == 'employee' ? 'active' : ''; ?>" id="employeeForm">
            <input type="hidden" name="login_type" value="employee">
            
            <div class="demo-credentials">
                <h4>Sample Employee Credentials:</h4>
                <ul>
                    <li>First Name: <strong>John Paul</strong></li>
                    <li>Last Name: <strong>Solis</strong></li>
                </ul>
            </div>
            
            <div class="form-group">
                <label for="emp_first_name">First Name</label>
                <input type="text" id="emp_first_name" name="first_name" 
                       value="John Paul" required>
            </div>
            
            <div class="form-group">
                <label for="emp_last_name">Last Name</label>
                <input type="text" id="emp_last_name" name="last_name" 
                       value="Solis" required>
            </div>
            
            <button type="submit" class="submit-btn">Login as Employee</button>
        </form>
        
        <!-- HR Staff Login Form -->
        <form method="POST" class="form-container <?php echo $show_form == 'hr' ? 'active' : ''; ?>" id="hrForm">
            <input type="hidden" name="login_type" value="hr">
            
            <div class="demo-credentials">
                <h4>HR Staff Credentials:</h4>
                <ul>
                    <li>Username: <strong>hrstaff</strong></li>
                    <li>Password: <strong>password123</strong></li>
                </ul>
            </div>
            
            <div class="form-group">
                <label for="hr_username">Username</label>
                <input type="text" id="hr_username" name="username" 
                       value="hrstaff" required>
            </div>
            
            <div class="form-group">
                <label for="hr_password">Password</label>
                <input type="password" id="hr_password" name="password" 
                       value="password123" required>
            </div>
            
            <button type="submit" class="submit-btn">Login as HR Staff</button>
        </form>
    </div>
    
    <script>
        function showForm(formType) {
            // Hide all forms
            document.querySelectorAll('.form-container').forEach(form => {
                form.classList.remove('active');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected form
            document.getElementById(formType + 'Form').classList.add('active');
            
            // Add active class to clicked tab
            event.target.classList.add('active');
            
            // Update URL without reloading
            history.replaceState(null, null, '?form=' + formType);
        }
        
        // Initialize form based on URL parameter
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const formParam = urlParams.get('form');
            if (formParam === 'hr') {
                showForm('hr');
            } else {
                showForm('employee');
            }
        });
    </script>
</body>
</html>