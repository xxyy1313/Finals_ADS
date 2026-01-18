<?php
session_start();
require_once 'conn.php';

// Check if user is logged in as employee
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'employee') {
    header('Location: index.php');
    exit();
}

$employee_id = $_SESSION['employee_id'];

// Get employee information
$stmt = $conn->prepare("SELECT * FROM employees WHERE idemployees = ?");
$stmt->execute([$employee_id]);
$employee = $stmt->fetch(PDO::FETCH_ASSOC);

// Get relatives
$relatives_stmt = $conn->prepare("
    SELECT r.*, er.relationship 
    FROM employees_relatives er 
    JOIN relatives r ON er.Relatives_idrelatives = r.idrelatives 
    WHERE er.employees_idemployees = ?
");
$relatives_stmt->execute([$employee_id]);
$relatives = $relatives_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get education
$education_stmt = $conn->prepare("
    SELECT ed.*, i.institution_name 
    FROM employees_education ed 
    JOIN institutions i ON ed.institutions_idinstitutions = i.idinstitutions 
    WHERE ed.employees_idemployees = ?
    ORDER BY ed.year_graduated DESC
");
$education_stmt->execute([$employee_id]);
$education = $education_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get skills
$skills_stmt = $conn->prepare("
    SELECT s.*, she.skill_level 
    FROM skills_has_employees she 
    JOIN skills s ON she.skills_idskills = s.idskills 
    WHERE she.employees_idemployees = ?
");
$skills_stmt->execute([$employee_id]);
$skills = $skills_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>
    <style>
        body { font-family: Arial; margin: 0; }
        .header { background: #333; color: white; padding: 15px; }
        .header a { color: white; margin-right: 15px; text-decoration: none; }
        .container { padding: 20px; }
        .section { margin-bottom: 30px; border: 1px solid #ddd; padding: 15px; }
        .section h3 { margin-top: 0; background: #f5f5f5; padding: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="header">
        <a href="employee_dashboard.php">Dashboard</a>
        <a href="edit_employee.php?id=<?php echo $employee_id; ?>">Edit</a>
        <a href="search_employee.php">Search & View</a>
        <a href="logout.php" style="float: right;">Logout</a>
    </div>
    
    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']); ?></h2>
        
        <!-- Personal Information -->
        <div class="section">
            <h3>Personal Information</h3>
            <table>
                <tr><th>Field</th><th>Value</th></tr>
                <tr><td>Name</td><td><?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']); ?></td></tr>
                <tr><td>Birthdate</td><td><?php echo htmlspecialchars($employee['birthdate']); ?></td></tr>
                <tr><td>Place of Birth</td><td><?php echo htmlspecialchars($employee['birth_city'] . ', ' . $employee['birth_province'] . ', ' . $employee['birth_country']); ?></td></tr>
                <tr><td>Sex</td><td><?php echo htmlspecialchars($employee['sex']); ?></td></tr>
                <tr><td>Civil Status</td><td><?php echo htmlspecialchars($employee['civil_status']); ?></td></tr>
                <tr><td>Citizenship</td><td><?php echo htmlspecialchars($employee['citizenship']); ?></td></tr>
            </table>
        </div>
        
        <!-- Contact Information -->
        <div class="section">
            <h3>Contact Information</h3>
            <table>
                <tr><td>Contact Number</td><td><?php echo htmlspecialchars($employee['contactno']); ?></td></tr>
                <tr><td>Email</td><td><?php echo htmlspecialchars($employee['email']); ?></td></tr>
                <tr><td>Address</td><td><?php echo htmlspecialchars($employee['res_barangay_address'] . ', ' . $employee['res_city'] . ', ' . $employee['res_province']); ?></td></tr>
            </table>
        </div>
        
        <!-- Family/Relatives -->
        <div class="section">
            <h3>Family/Relatives</h3>
            <?php if ($relatives): ?>
                <table>
                    <tr><th>Name</th><th>Relationship</th><th>Birthdate</th><th>Occupation</th></tr>
                    <?php foreach ($relatives as $relative): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($relative['first_name'] . ' ' . $relative['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($relative['relationship']); ?></td>
                            <td><?php echo htmlspecialchars($relative['birthdate']); ?></td>
                            <td><?php echo htmlspecialchars($relative['occupation']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>No relatives found.</p>
            <?php endif; ?>
        </div>
        
        <!-- Educational Background -->
        <div class="section">
            <h3>Educational Background</h3>
            <?php if ($education): ?>
                <table>
                    <tr><th>Degree</th><th>School</th><th>Year Graduated</th><th>Honors</th></tr>
                    <?php foreach ($education as $edu): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($edu['Education_degree']); ?></td>
                            <td><?php echo htmlspecialchars($edu['institution_name']); ?></td>
                            <td><?php echo htmlspecialchars($edu['year_graduated']); ?></td>
                            <td><?php echo htmlspecialchars($edu['acad_honors']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>No educational records found.</p>
            <?php endif; ?>
        </div>
        
        <!-- Skills -->
        <div class="section">
            <h3>Skills</h3>
            <?php if ($skills): ?>
                <table>
                    <tr><th>Skill Type</th><th>Description</th><th>Level</th></tr>
                    <?php foreach ($skills as $skill): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($skill['skill_type']); ?></td>
                            <td><?php echo htmlspecialchars($skill['skill_description']); ?></td>
                            <td><?php echo htmlspecialchars($skill['skill_level']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php else: ?>
                <p>No skills found.</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>