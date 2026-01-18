<?php
session_start();
require_once 'conn.php';

// Check if user is logged in as HR staff
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['hrstaff', 'hrhead'])) {
    header('Location: index.php');
    exit();
}

// Get all employees
$search = $_GET['search'] ?? '';
if ($search) {
    $stmt = $conn->prepare("
        SELECT * FROM employees 
        WHERE first_name LIKE ? OR last_name LIKE ? OR idemployees LIKE ?
        ORDER BY last_name
    ");
    $search_term = "%$search%";
    $stmt->execute([$search_term, $search_term, $search_term]);
} else {
    $stmt = $conn->prepare("SELECT * FROM employees ORDER BY last_name LIMIT 50");
    $stmt->execute();
}
$employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>HR Staff Dashboard</title>
    <style>
        body { font-family: Arial; margin: 0; }
        .header { background: #2c3e50; color: white; padding: 15px 20px; }
        .header a { color: white; margin-right: 20px; text-decoration: none; font-weight: bold; }
        .header a:hover { color: #3498db; }
        .container { padding: 20px; max-width: 1200px; margin: 0 auto; }
        .search-form { margin-bottom: 20px; padding: 20px; background: #f8f9fa; border-radius: 5px; }
        .search-form input { padding: 10px; width: 300px; border: 1px solid #ddd; border-radius: 4px; }
        .search-form button { padding: 10px 20px; background: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .search-form button:hover { background: #2980b9; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #3498db; color: white; }
        tr:nth-child(even) { background-color: #f8f9fa; }
        tr:hover { background-color: #e9ecef; }
        .actions a { margin-right: 10px; text-decoration: none; padding: 5px 10px; border-radius: 3px; }
        .view-btn { background: #27ae60; color: white; }
        .view-btn:hover { background: #219653; }
        .edit-btn { background: #f39c12; color: white; }
        .edit-btn:hover { background: #e67e22; }
        .delete-btn { background: #e74c3c; color: white; }
        .delete-btn:hover { background: #c0392b; }
        .add-btn { background: #2ecc71; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 20px; }
        .add-btn:hover { background: #27ae60; }
        .welcome { background: #d4edda; padding: 15px; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid #28a745; }
        .welcome h3 { margin: 0; color: #155724; }
        .employee-count { background: #d1ecf1; padding: 10px; border-radius: 4px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <a href="hr_dashboard.php">Dashboard</a>
        <a href="add_employee.php">Add Employee</a>
        <a href="search_employee.php">Search & View</a>
        <a href="reports.php">Reports</a>
        <a href="logout.php" style="float: right;">Logout</a>
    </div>
    
    <div class="container">
        <div class="welcome">
            <h3>Welcome, HR Staff: <?php echo htmlspecialchars($_SESSION['username']); ?></h3>
            <p>You have permission to view, edit, and delete employee records.</p>
        </div>
        
        <a href="add_employee.php" class="add-btn">+ Add New Employee</a>
        
        <div class="search-form">
            <form method="GET">
                <input type="text" name="search" placeholder="Search by name or employee ID" 
                       value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
                <?php if ($search): ?>
                    <a href="hr_dashboard.php" style="margin-left: 10px;">Clear Search</a>
                <?php endif; ?>
            </form>
        </div>
        
        <div class="employee-count">
            <strong>Total Employees:</strong> <?php echo count($employees); ?>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Name</th>
                    <th>Birthdate</th>
                    <th>Contact</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($employees as $emp): ?>
                    <?php $emp_name = htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']); ?>
                    <tr>
                        <td><?php echo htmlspecialchars($emp['idemployees']); ?></td>
                        <td>
                            <strong><?php echo $emp_name; ?></strong>
                        </td>
                        <td><?php echo htmlspecialchars($emp['birthdate']); ?></td>
                        <td><?php echo htmlspecialchars($emp['contactno']); ?></td>
                        <td>
                            <a href="view_employee.php?id=<?php echo $emp['idemployees']; ?>" class="view-btn">View</a>
                            <a href="edit_employee_hr.php?id=<?php echo $emp['idemployees']; ?>" class="edit-btn">Edit</a>
                            <a href="delete_employee.php?id=<?php echo $emp['idemployees']; ?>" 
                               class="delete-btn" 
                               onclick="return confirm('Are you sure you want to delete <?php echo $emp_name; ?>?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <?php if (empty($employees)): ?>
            <div style="text-align: center; padding: 40px; background: #f8f9fa; border-radius: 5px; margin-top: 20px;">
                <p style="font-size: 18px; color: #6c757d;">No employees found.</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>