<?php
session_start();
require_once 'conn.php';

// Check if user is logged in (either as employee or HR staff)
if (!isset($_SESSION['role'])) {
    header('Location: index.php');
    exit();
}

$employee_id = $_GET['id'] ?? ($_SESSION['employee_id'] ?? 0);

// Get employee information
$stmt = $conn->prepare("SELECT * FROM employees WHERE idemployees = ?");
$stmt->execute([$employee_id]);
$employee = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$employee) {
    die("Employee not found!");
}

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
    <title>View Employee</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f5f5f5; }
        .header { background: #2c3e50; color: white; padding: 15px 20px; }
        .header a { color: white; margin-right: 20px; text-decoration: none; font-weight: bold; }
        .header a:hover { color: #3498db; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .profile-card { background: white; border-radius: 8px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px; }
        .profile-header { display: flex; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #ecf0f1; }
        .profile-name { flex-grow: 1; }
        .profile-name h2 { margin: 0; color: #2c3e50; }
        .profile-name p { margin: 5px 0 0 0; color: #7f8c8d; }
        .action-buttons { display: flex; gap: 10px; }
        .btn { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: 600; text-decoration: none; display: inline-block; }
        .btn-back { background: #95a5a6; color: white; }
        .btn-back:hover { background: #7f8c8d; }
        .btn-edit { background: #f39c12; color: white; }
        .btn-edit:hover { background: #e67e22; }
        .btn-delete { background: #e74c3c; color: white; }
        .btn-delete:hover { background: #c0392b; }
        .section { margin-bottom: 30px; border: 1px solid #ecf0f1; border-radius: 6px; padding: 20px; }
        .section h3 { margin-top: 0; color: #3498db; background: #ecf0f1; padding: 10px 15px; border-radius: 4px; margin: -20px -20px 20px -20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: 600; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        tr:hover { background-color: #f5f5f5; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .info-item { margin-bottom: 15px; }
        .info-label { font-weight: 600; color: #555; margin-bottom: 5px; }
        .info-value { color: #333; }
        .empty-message { text-align: center; padding: 40px; color: #7f8c8d; background: #f8f9fa; border-radius: 4px; }
        .viewer-badge { background: #3498db; color: white; padding: 5px 10px; border-radius: 3px; font-size: 12px; margin-left: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <?php if ($_SESSION['role'] == 'employee'): ?>
            <a href="employee_dashboard.php">Dashboard</a>
            <?php if ($employee_id == $_SESSION['employee_id']): ?>
                <a href="edit_employee.php">Edit My Info</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="hr_dashboard.php">Dashboard</a>
            <?php if (in_array($_SESSION['role'], ['hrstaff', 'hrhead'])): ?>
                <a href="edit_employee_hr.php?id=<?php echo $employee_id; ?>">Edit</a>
            <?php endif; ?>
        <?php endif; ?>
        <a href="search_employee.php">Back to Search</a>
        <a href="logout.php" style="float: right;">Logout</a>
    </div>
    
    <div class="container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-name">
                    <h2><?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']); ?></h2>
                    <p>Employee ID: <?php echo htmlspecialchars($employee['idemployees']); ?></p>
                </div>
                <div class="action-buttons">
                    <?php if ($_SESSION['role'] == 'employee' && $employee_id == $_SESSION['employee_id']): ?>
                        <a href="edit_employee.php" class="btn btn-edit">Edit My Information</a>
                    <?php elseif (in_array($_SESSION['role'], ['hrstaff', 'hrhead'])): ?>
                        <a href="edit_employee_hr.php?id=<?php echo $employee_id; ?>" class="btn btn-edit">Edit Employee</a>
                        <a href="delete_employee.php?id=<?php echo $employee_id; ?>" 
                           class="btn btn-delete" 
                           onclick="return confirm('Are you sure you want to delete <?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']); ?>?')">Delete</a>
                    <?php endif; ?>
                    <?php if ($_SESSION['role'] == 'employee'): ?>
                        <a href="employee_dashboard.php" class="btn btn-back">Back to My Dashboard</a>
                    <?php else: ?>
                        <a href="hr_dashboard.php" class="btn btn-back">Back to HR Dashboard</a>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Personal Information -->
            <div class="section">
                <h3>Personal Information</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Full Name</div>
                        <div class="info-value">
                            <?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']); ?>
                            <?php if ($employee['name_extension'] && $employee['name_extension'] != 'N/A'): ?>
                                <?php echo htmlspecialchars($employee['name_extension']); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Birthdate</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['birthdate']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Place of Birth</div>
                        <div class="info-value">
                            <?php echo htmlspecialchars($employee['birth_city'] . ', ' . $employee['birth_province'] . ', ' . $employee['birth_country']); ?>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Sex</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['sex']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Civil Status</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['civil_status']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Citizenship</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['citizenship']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Height</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['height_in_meter']); ?> m</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Weight</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['weight_in_kg']); ?> kg</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Blood Type</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['blood_type']); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="section">
                <h3>Contact Information</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Contact Number</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['contactno']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Email</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['email']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Mobile Number</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['mobile_no']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Residential Address</div>
                        <div class="info-value">
                            <?php echo htmlspecialchars($employee['res_barangay_address'] . ', ' . $employee['res_city'] . ', ' . $employee['res_province'] . ' ' . $employee['res_zipcode']); ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Government IDs -->
            <div class="section">
                <h3>Government Identification Numbers</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">GSIS ID No.</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['gsis_no']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">SSS No.</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['sss_no']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">PhilHealth No.</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['philhealthno']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">TIN</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['tin']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Employee No.</div>
                        <div class="info-value"><?php echo htmlspecialchars($employee['employee_no']); ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Family/Relatives -->
            <div class="section">
                <h3>Family/Relatives</h3>
                <?php if ($relatives): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Relationship</th>
                                <th>Birthdate</th>
                                <th>Occupation</th>
                                <th>Business Address</th>
                                <th>Telephone</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($relatives as $relative): ?>
                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($relative['first_name'] . ' ' . $relative['last_name']); ?>
                                        <?php if ($relative['name_extension'] && $relative['name_extension'] != 'N/A'): ?>
                                            <?php echo htmlspecialchars($relative['name_extension']); ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($relative['relationship']); ?></td>
                                    <td><?php echo htmlspecialchars($relative['birthdate']); ?></td>
                                    <td><?php echo htmlspecialchars($relative['occupation']); ?></td>
                                    <td><?php echo htmlspecialchars($relative['business_address']); ?></td>
                                    <td><?php echo htmlspecialchars($relative['telephone']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-message">
                        No relatives information available.
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Educational Background -->
            <div class="section">
                <h3>Educational Background</h3>
                <?php if ($education): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Degree</th>
                                <th>School</th>
                                <th>Start Period</th>
                                <th>End Period</th>
                                <th>Units Earned</th>
                                <th>Year Graduated</th>
                                <th>Scholarships</th>
                                <th>Academic Honors</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($education as $edu): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($edu['Education_degree']); ?></td>
                                    <td><?php echo htmlspecialchars($edu['institution_name']); ?></td>
                                    <td><?php echo htmlspecialchars($edu['start_period']); ?></td>
                                    <td><?php echo htmlspecialchars($edu['end_period']); ?></td>
                                    <td><?php echo htmlspecialchars($edu['units_earned']); ?></td>
                                    <td><?php echo htmlspecialchars($edu['year_graduated']); ?></td>
                                    <td><?php echo htmlspecialchars($edu['scholarships']); ?></td>
                                    <td><?php echo htmlspecialchars($edu['acad_honors']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-message">
                        No educational information available.
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Skills -->
            <div class="section">
                <h3>Skills</h3>
                <?php if ($skills): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Skill Type</th>
                                <th>Description</th>
                                <th>Skill Level</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($skills as $skill): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($skill['skill_type']); ?></td>
                                    <td><?php echo htmlspecialchars($skill['skill_description']); ?></td>
                                    <td><?php echo htmlspecialchars($skill['skill_level']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div class="empty-message">
                        No skills information available.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>