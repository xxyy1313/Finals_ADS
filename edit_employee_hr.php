<?php
session_start();
require_once 'conn.php';

// Check if user is logged in as HR staff
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['hrstaff', 'hrhead'])) {
    header('Location: index.php');
    exit();
}

$employee_id = $_GET['id'] ?? 0;

// Get employee data
$stmt = $conn->prepare("SELECT * FROM employees WHERE idemployees = ?");
$stmt->execute([$employee_id]);
$employee = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$employee) {
    die("Employee not found!");
}

// Get current HR user info
$hr_user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Set current user for triggers
        $conn->exec("SET @current_user_id = " . $hr_user_id);
        
        $conn->beginTransaction();
        
        // Update employee
        $stmt = $conn->prepare("
            UPDATE employees SET
                first_name = ?, middle_name = ?, last_name = ?, name_extension = ?,
                birthdate = ?, birth_city = ?, birth_province = ?, birth_country = ?,
                sex = ?, civil_status = ?, height_in_meter = ?, weight_in_kg = ?,
                contactno = ?, blood_type = ?, gsis_no = ?, sss_no = ?, philhealthno = ?, tin = ?,
                employee_no = ?, citizenship = ?, res_barangay_address = ?, res_city = ?,
                res_municipality = ?, res_province = ?, res_zipcode = ?, perm_barangay_address = ?,
                perm_city = ?, perm_municipality = ?, perm_province = ?, perm_zipcode = ?,
                mobile_no = ?, email = ?
            WHERE idemployees = ?
        ");
        
        $stmt->execute([
            $_POST['first_name'] ?? 'Not Applicable',
            $_POST['middle_name'] ?? '',
            $_POST['last_name'] ?? 'Not Applicable',
            $_POST['name_extension'] ?? 'N/A',
            $_POST['birthdate'] ?? '0000-00-00',
            $_POST['birth_city'] ?? 'Not Applicable',
            $_POST['birth_province'] ?? 'Not Applicable',
            $_POST['birth_country'] ?? 'Not Applicable',
            $_POST['sex'] ?? 'Not Applicable',
            $_POST['civil_status'] ?? 'Not Applicable',
            $_POST['height_in_meter'] ?? 0,
            $_POST['weight_in_kg'] ?? 0,
            $_POST['contactno'] ?? 'Not Applicable',
            $_POST['blood_type'] ?? 'Not Applicable',
            $_POST['gsis_no'] ?? 'Not Applicable',
            $_POST['sss_no'] ?? 'Not Applicable',
            $_POST['philhealthno'] ?? 'Not Applicable',
            $_POST['tin'] ?? 'Not Applicable',
            $_POST['employee_no'] ?? 0,
            $_POST['citizenship'] ?? 'Not Applicable',
            $_POST['res_barangay_address'] ?? 'Not Applicable',
            $_POST['res_city'] ?? 'Not Applicable',
            $_POST['res_municipality'] ?? 'Not Applicable',
            $_POST['res_province'] ?? 'Not Applicable',
            $_POST['res_zipcode'] ?? 'Not Applicable',
            $_POST['perm_barangay_address'] ?? 'Not Applicable',
            $_POST['perm_city'] ?? 'Not Applicable',
            $_POST['perm_municipality'] ?? 'Not Applicable',
            $_POST['perm_province'] ?? 'Not Applicable',
            $_POST['perm_zipcode'] ?? 'Not Applicable',
            $_POST['mobile_no'] ?? 'Not Applicable',
            $_POST['email'] ?? 'Not Applicable',
            $employee_id
        ]);
        
        $conn->commit();
        $success = "Employee record updated successfully!";
        
        // Refresh employee data
        $stmt = $conn->prepare("SELECT * FROM employees WHERE idemployees = ?");
        $stmt->execute([$employee_id]);
        $employee = $stmt->fetch(PDO::FETCH_ASSOC);
        
    } catch(PDOException $e) {
        $conn->rollBack();
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Employee (HR Staff)</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f5f5f5; }
        .header { background: #2c3e50; color: white; padding: 15px 20px; }
        .header a { color: white; margin-right: 20px; text-decoration: none; font-weight: bold; }
        .header a:hover { color: #3498db; }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        .form-card { background: white; border-radius: 8px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; margin-bottom: 30px; padding-bottom: 10px; border-bottom: 2px solid #ecf0f1; }
        .employee-info { background: #e8f4fd; padding: 15px; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid #3498db; }
        .employee-info strong { color: #2c3e50; }
        .form-section { margin-bottom: 30px; border: 1px solid #ecf0f1; border-radius: 6px; padding: 20px; }
        .form-section h3 { margin-top: 0; color: #3498db; background: #ecf0f1; padding: 10px 15px; border-radius: 4px; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #555; font-weight: 600; }
        .required::after { content: " *"; color: #e74c3c; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        input:focus, select:focus { outline: none; border-color: #3498db; box-shadow: 0 0 5px rgba(52, 152, 219, 0.3); }
        .btn-group { margin-top: 30px; text-align: right; }
        .btn { padding: 12px 30px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: 600; }
        .btn-primary { background: #3498db; color: white; }
        .btn-primary:hover { background: #2980b9; }
        .btn-secondary { background: #95a5a6; color: white; margin-right: 10px; }
        .btn-secondary:hover { background: #7f8c8d; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 4px; margin-bottom: 20px; border-left: 4px solid #28a745; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 4px; margin-bottom: 20px; border-left: 4px solid #dc3545; }
        .hr-note { background: #fff3cd; color: #856404; padding: 10px; border-radius: 4px; margin: 10px 0; border-left: 4px solid #ffc107; font-size: 14px; }
    </style>
</head>
<body>
    <div class="header">
        <a href="hr_dashboard.php">← Back to Dashboard</a>
        <span style="float: right;">HR Staff: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
    </div>
    
    <div class="container">
        <div class="form-card">
            <h2>Edit Employee Record (HR Staff)</h2>
            
            <div class="employee-info">
                <strong>Employee:</strong> <?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']); ?>
                <strong> | Employee ID:</strong> <?php echo htmlspecialchars($employee['idemployees']); ?>
                <strong> | Edited by:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?>
            </div>
            
            <?php if (isset($success)): ?>
                <div class="success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <div class="hr-note">
                <strong>HR Staff Note:</strong> You are editing this employee's record. All changes will be logged.
            </div>
            
            <form method="POST" id="employeeForm">
                
                <!-- Personal Information Section -->
                <div class="form-section">
                    <h3>Personal Information</h3>
                    
                    <div class="form-group">
                        <label class="required">First Name</label>
                        <input type="text" name="first_name" value="<?php echo htmlspecialchars($employee['first_name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Middle Name</label>
                        <input type="text" name="middle_name" value="<?php echo htmlspecialchars($employee['middle_name']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Last Name</label>
                        <input type="text" name="last_name" value="<?php echo htmlspecialchars($employee['last_name']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Name Extension (Jr., Sr., III)</label>
                        <input type="text" name="name_extension" value="<?php echo htmlspecialchars($employee['name_extension']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Birthdate</label>
                        <input type="date" name="birthdate" value="<?php echo htmlspecialchars($employee['birthdate']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Place of Birth (City)</label>
                        <input type="text" name="birth_city" value="<?php echo htmlspecialchars($employee['birth_city']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Place of Birth (Province)</label>
                        <input type="text" name="birth_province" value="<?php echo htmlspecialchars($employee['birth_province']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Place of Birth (Country)</label>
                        <input type="text" name="birth_country" value="<?php echo htmlspecialchars($employee['birth_country']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Sex</label>
                        <select name="sex" required>
                            <option value="Male" <?php echo $employee['sex'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo $employee['sex'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Civil Status</label>
                        <select name="civil_status" required>
                            <option value="Single" <?php echo $employee['civil_status'] == 'Single' ? 'selected' : ''; ?>>Single</option>
                            <option value="Married" <?php echo $employee['civil_status'] == 'Married' ? 'selected' : ''; ?>>Married</option>
                            <option value="Divorced" <?php echo $employee['civil_status'] == 'Divorced' ? 'selected' : ''; ?>>Divorced</option>
                            <option value="Widowed" <?php echo $employee['civil_status'] == 'Widowed' ? 'selected' : ''; ?>>Widowed</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Citizenship</label>
                        <input type="text" name="citizenship" value="<?php echo htmlspecialchars($employee['citizenship']); ?>" required>
                    </div>
                </div>
                
                <!-- Contact Information Section -->
                <div class="form-section">
                    <h3>Contact Information</h3>
                    
                    <div class="form-group">
                        <label class="required">Contact Number</label>
                        <input type="text" name="contactno" value="<?php echo htmlspecialchars($employee['contactno']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($employee['email']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Mobile Number</label>
                        <input type="text" name="mobile_no" value="<?php echo htmlspecialchars($employee['mobile_no']); ?>" required>
                    </div>
                </div>
                
                <!-- Residential Address -->
                <div class="form-section">
                    <h3>Residential Address</h3>
                    
                    <div class="form-group">
                        <label class="required">Barangay</label>
                        <input type="text" name="res_barangay_address" value="<?php echo htmlspecialchars($employee['res_barangay_address']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="required">City</label>
                        <input type="text" name="res_city" value="<?php echo htmlspecialchars($employee['res_city']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Municipality</label>
                        <input type="text" name="res_municipality" value="<?php echo htmlspecialchars($employee['res_municipality']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Province</label>
                        <input type="text" name="res_province" value="<?php echo htmlspecialchars($employee['res_province']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Zip Code</label>
                        <input type="text" name="res_zipcode" value="<?php echo htmlspecialchars($employee['res_zipcode']); ?>" required>
                    </div>
                </div>
                
                <!-- Government IDs -->
                <div class="form-section">
                    <h3>Government Identification Numbers</h3>
                    
                    <div class="form-group">
                        <label>GSIS ID No.</label>
                        <input type="text" name="gsis_no" value="<?php echo htmlspecialchars($employee['gsis_no']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>SSS No.</label>
                        <input type="text" name="sss_no" value="<?php echo htmlspecialchars($employee['sss_no']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>PhilHealth No.</label>
                        <input type="text" name="philhealthno" value="<?php echo htmlspecialchars($employee['philhealthno']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>TIN</label>
                        <input type="text" name="tin" value="<?php echo htmlspecialchars($employee['tin']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Employee No.</label>
                        <input type="number" name="employee_no" value="<?php echo htmlspecialchars($employee['employee_no']); ?>">
                    </div>
                </div>
                
                <div class="btn-group">
                    <a href="hr_dashboard.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Form validation
        document.getElementById('employeeForm').addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = document.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#e74c3c';
                    
                    // Add error message if not exists
                    if (!field.nextElementSibling || !field.nextElementSibling.classList.contains('error-msg')) {
                        const errorMsg = document.createElement('div');
                        errorMsg.className = 'error-msg';
                        errorMsg.style.color = '#e74c3c';
                        errorMsg.style.fontSize = '12px';
                        errorMsg.style.marginTop = '5px';
                        errorMsg.textContent = 'This field is required';
                        field.parentNode.appendChild(errorMsg);
                    }
                } else {
                    field.style.borderColor = '#ddd';
                    
                    // Remove error message if exists
                    const errorMsg = field.parentNode.querySelector('.error-msg');
                    if (errorMsg) {
                        errorMsg.remove();
                    }
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields marked with *.');
            }
        });
    </script>
</body>
</html>