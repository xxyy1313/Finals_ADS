<?php
session_start();
require_once 'conn.php';

if (!isset($_SESSION['role'])) {
    header('Location: index.php');
    exit();
}

$search = $_GET['search'] ?? '';
$results = [];

if ($search) {
    $stmt = $conn->prepare("
        SELECT * FROM employees 
        WHERE first_name LIKE ? OR last_name LIKE ? OR idemployees LIKE ?
        ORDER BY last_name
    ");
    $search_term = "%$search%";
    $stmt->execute([$search_term, $search_term, $search_term]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Employee</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f5f5f5; }
        .header { background: #2c3e50; color: white; padding: 15px 20px; }
        .header a { color: white; margin-right: 20px; text-decoration: none; font-weight: bold; }
        .header a:hover { color: #3498db; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .search-form { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .search-form input { padding: 10px; width: 300px; border: 1px solid #ddd; border-radius: 4px; font-size: 16px; }
        .search-form button { padding: 10px 20px; background: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .search-form button:hover { background: #2980b9; }
        .results-container { background: white; border-radius: 8px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .results-container h3 { margin-top: 0; color: #2c3e50; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #3498db; color: white; }
        tr:nth-child(even) { background-color: #f8f9fa; }
        tr:hover { background-color: #e9ecef; }
        .view-link { background: #27ae60; color: white; padding: 5px 10px; border-radius: 3px; text-decoration: none; }
        .view-link:hover { background: #219653; }
        .edit-link { background: #f39c12; color: white; padding: 5px 10px; border-radius: 3px; text-decoration: none; margin-right: 5px; }
        .edit-link:hover { background: #e67e22; }
        .no-results { text-align: center; padding: 40px; color: #7f8c8d; background: #f8f9fa; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <?php if ($_SESSION['role'] == 'employee'): ?>
            <a href="employee_dashboard.php">Dashboard</a>
        <?php else: ?>
            <a href="hr_dashboard.php">Dashboard</a>
        <?php endif; ?>
        <a href="logout.php" style="float: right;">Logout</a>
    </div>
    
    <div class="container">
        <div class="search-form">
            <form method="GET">
                <input type="text" name="search" placeholder="Search by name or employee ID" 
                       value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit">Search</button>
                <?php if ($search): ?>
                    <a href="search_employee.php" style="margin-left: 10px;">Clear Search</a>
                <?php endif; ?>
            </form>
        </div>
        
        <?php if ($search): ?>
            <div class="results-container">
                <h3>Search Results for "<?php echo htmlspecialchars($search); ?>"</h3>
                
                <?php if ($results): ?>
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
                            <?php foreach ($results as $emp): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($emp['idemployees']); ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($emp['first_name'] . ' ' . $emp['last_name']); ?></strong>
                                    </td>
                                    <td><?php echo htmlspecialchars($emp['birthdate']); ?></td>
                                    <td><?php echo htmlspecialchars($emp['contactno']); ?></td>
                                    <td>
                                        <a href="view_employee.php?id=<?php echo $emp['idemployees']; ?>" class="view-link">View</a>
                                        <?php if ($_SESSION['role'] == 'employee' && $emp['idemployees'] == $_SESSION['employee_id']): ?>
                                            <a href="edit_employee.php" class="edit-link">Edit</a>
                                        <?php elseif (in_array($_SESSION['role'], ['hrstaff', 'hrhead'])): ?>
                                            <a href="edit_employee_hr.php?id=<?php echo $emp['idemployees']; ?>" class="edit-link">Edit</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="no-results">
                        <p>No employees found matching your search.</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>