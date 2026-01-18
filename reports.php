<?php
session_start();
require_once 'conn.php';

// Check if user is logged in as HR staff
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['hrstaff', 'hrhead'])) {
    header('Location: index.php');
    exit();
}

$report_type = $_GET['report'] ?? 'employees_by_dept';

switch ($report_type) {
    case 'employees_by_dept':
        $title = "Employees by Department";
        $stmt = $conn->prepare("
            SELECT d.dept_name, COUNT(eu.employees_idemployees) as employee_count
            FROM departments d
            LEFT JOIN employees_unitassignments eu ON d.iddepartments = eu.departments_iddepartments
            GROUP BY d.iddepartments
            ORDER BY employee_count DESC
        ");
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        break;
        
    case 'employees_by_status':
        $title = "Employees by Civil Status";
        $stmt = $conn->prepare("
            SELECT civil_status, COUNT(*) as count
            FROM employees
            GROUP BY civil_status
            ORDER BY count DESC
        ");
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        break;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <style>
        body { font-family: Arial; margin: 0; }
        .header { background: #333; color: white; padding: 15px; }
        .header a { color: white; margin-right: 15px; text-decoration: none; }
        .container { padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .report-links a { margin-right: 15px; text-decoration: none; }
    </style>
</head>
<body>
    <div class="header">
        <a href="hr_dashboard.php">Dashboard</a>
        <a href="reports.php">Reports</a>
        <a href="logout.php" style="float: right;">Logout</a>
    </div>
    
    <div class="container">
        <h2>Reports</h2>
        
        <div class="report-links">
            <a href="reports.php?report=employees_by_dept">Employees by Department</a>
            <a href="reports.php?report=employees_by_status">Employees by Civil Status</a>
        </div>
        
        <h3><?php echo $title; ?></h3>
        
        <?php if (isset($data)): ?>
            <table>
                <tr>
                    <?php foreach(array_keys($data[0] ?? []) as $column): ?>
                        <th><?php echo htmlspecialchars($column); ?></th>
                    <?php endforeach; ?>
                </tr>
                <?php foreach ($data as $row): ?>
                    <tr>
                        <?php foreach ($row as $value): ?>
                            <td><?php echo htmlspecialchars($value); ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>