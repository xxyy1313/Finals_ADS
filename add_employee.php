<?php
session_start();
require_once 'conn.php';

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['hrstaff', 'hrhead'])) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $conn->beginTransaction();

        // Set user for triggers (keep if you use triggers)
        $conn->exec("SET @current_user_id = " . (int)$_SESSION['user_id']);

        // ✅ AUTO_INCREMENT HANDLED BY MYSQL
        $stmt = $conn->prepare("
            INSERT INTO employees (
                first_name, last_name, middle_name, name_extension,
                birthdate, birth_city, birth_province, birth_country,
                sex, civil_status, height_in_meter, weight_in_kg,
                contactno, blood_type, gsis_no, sss_no, philhealthno,
                tin, employee_no, citizenship,
                res_barangay_address, res_city, res_municipality,
                res_province, res_zipcode,
                perm_barangay_address, perm_city, perm_municipality,
                perm_province, perm_zipcode,
                mobile_no, email, telephone,
                Q34A, Q34B, Q34_details,
                Q35a, Q35b, Q35_details,
                Q36, Q36_details,
                Q37, Q37_details,
                Q38a, Q38b, Q38_details,
                Q39a, Q39b, Q39_details,
                Q40a, Q40a_details,
                Q40b, Q40b_details,
                Q40c, Q40c_details
            ) VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
            )
        ");

        $values = [
            $_POST['first_name'],
            $_POST['last_name'],
            $_POST['middle_name'] ?? '',
            $_POST['name_extension'] ?? 'N/A',
            $_POST['birthdate'],
            $_POST['birth_city'],
            $_POST['birth_province'],
            $_POST['birth_country'],
            $_POST['sex'],
            $_POST['civil_status'],
            $_POST['height_in_meter'] ?? 0,
            $_POST['weight_in_kg'] ?? 0,
            $_POST['contactno'],
            $_POST['blood_type'] ?? 'Not Applicable',
            $_POST['gsis_no'] ?? 'Not Applicable',
            $_POST['sss_no'] ?? 'Not Applicable',
            $_POST['philhealthno'] ?? 'Not Applicable',
            $_POST['tin'],
            $_POST['employee_no'] ?? 0,
            $_POST['citizenship'],
            $_POST['res_barangay_address'],
            $_POST['res_city'],
            $_POST['res_municipality'] ?? 'Not Applicable',
            $_POST['res_province'],
            $_POST['res_zipcode'],
            $_POST['perm_barangay_address'],
            $_POST['perm_city'],
            $_POST['perm_municipality'],
            $_POST['perm_province'],
            $_POST['perm_zipcode'],
            $_POST['mobile_no'],
            $_POST['email'] ?? 'Not Applicable',
            $_POST['telephone'] ?? 'Not Applicable',

            // Q34–Q40 defaults
            0, 0, 'NOT APPLICABLE',
            0, 0, 'NOT APPLICABLE',
            0, 'NOT APPLICABLE',
            0, 'NOT APPLICABLE',
            0, 0, 'NOT APPLICABLE',
            0, 0, 'NOT APPLICABLE',
            0, 'NOT APPLICABLE',
            0, 'NOT APPLICABLE',
            0, 'NOT APPLICABLE'
        ];

        $stmt->execute($values);

        // ✅ SAFE GENERATED ID
        $new_id = $conn->lastInsertId();

        $conn->commit();

        $success = "Employee added successfully! Employee ID: " . $new_id;
        $_POST = [];

    } catch (Exception $e) {
        $conn->rollBack();
        $error = "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Employee</title>
    <style>
        /* Your CSS styles remain the same */
        body { font-family: Arial; margin: 0; background: #f5f5f5; }
        .header { background: #2c3e50; color: white; padding: 15px 20px; }
        .header a { color: white; margin-right: 20px; text-decoration: none; font-weight: bold; }
        .header a:hover { color: #3498db; }
        .container { max-width: 1000px; margin: 30px auto; padding: 0 20px; }
        .form-card { background: white; border-radius: 8px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; margin-bottom: 30px; padding-bottom: 10px; border-bottom: 2px solid #ecf0f1; }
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
        .note { background: #fff3cd; color: #856404; padding: 10px; border-radius: 4px; margin: 10px 0; border-left: 4px solid #ffc107; font-size: 14px; }
        .form-row { display: flex; gap: 20px; }
        .form-row .form-group { flex: 1; }
        .optional-section { background: #f8f9fa; border: 2px dashed #dee2e6; }
        .optional-section h3 { background: #e9ecef; }
        .toggle-btn { background: #6c757d; color: white; border: none; padding: 5px 15px; border-radius: 4px; cursor: pointer; margin-bottom: 15px; }
        .toggle-btn:hover { background: #5a6268; }
    </style>
</head>
<body>
    <div class="header">
        <a href="hr_dashboard.php">← Back to Dashboard</a>
        <span style="float: right;">HR Staff: <?php echo htmlspecialchars($_SESSION['username']); ?></span>
    </div>
    
    <div class="container">
        <div class="form-card">
            <h2>Add New Employee</h2>
            
            <?php if ($success): ?>
                <div class="success"><?php echo htmlspecialchars($success); ?></div>
                <div class="note">
                    Employee has been added successfully. 
                    <a href="add_employee.php">Add Another Employee</a> or 
                    <a href="hr_dashboard.php">Go to Dashboard</a>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (!$success): ?>
            <div class="note">
                <strong>Note:</strong> All fields marked with * are required. Permanent address will copy from residential if left blank.
                <br><strong>Sample Entry:</strong> First Name: MARIA, Last Name: DELA CRUZ, Birth City: MANILA, TIN: 123-456-789-000
            </div>
            
            <form method="POST" id="employeeForm">
                
                <!-- Personal Information Section -->
                <div class="form-section">
                    <h3>Personal Information</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="required">First Name</label>
                            <input type="text" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>" required 
                                   placeholder="e.g., MARIA">
                        </div>
                        
                        <div class="form-group">
                            <label>Middle Name</label>
                            <input type="text" name="middle_name" value="<?php echo htmlspecialchars($_POST['middle_name'] ?? ''); ?>"
                                   placeholder="e.g., SANTOS">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="required">Last Name</label>
                            <input type="text" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" required
                                   placeholder="e.g., DELA CRUZ">
                        </div>
                        
                        <div class="form-group">
                            <label>Name Extension (Jr., Sr., III)</label>
                            <input type="text" name="name_extension" value="<?php echo htmlspecialchars($_POST['name_extension'] ?? 'N/A'); ?>" 
                                   placeholder="N/A if none">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Birthdate</label>
                        <input type="date" name="birthdate" value="<?php echo htmlspecialchars($_POST['birthdate'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="required">Birth City</label>
                            <input type="text" name="birth_city" value="<?php echo htmlspecialchars($_POST['birth_city'] ?? ''); ?>" required
                                   placeholder="e.g., MANILA">
                        </div>
                        
                        <div class="form-group">
                            <label class="required">Birth Province</label>
                            <input type="text" name="birth_province" value="<?php echo htmlspecialchars($_POST['birth_province'] ?? ''); ?>" required
                                   placeholder="e.g., METRO MANILA">
                        </div>
                        
                        <div class="form-group">
                            <label class="required">Birth Country</label>
                            <input type="text" name="birth_country" value="<?php echo htmlspecialchars($_POST['birth_country'] ?? 'PHILIPPINES'); ?>" required
                                   placeholder="PHILIPPINES">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="required">Sex</label>
                            <select name="sex" required>
                                <option value="">Select</option>
                                <option value="Male" <?php echo ($_POST['sex'] ?? '') == 'Male' ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo ($_POST['sex'] ?? '') == 'Female' ? 'selected' : ''; ?>>Female</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="required">Civil Status</label>
                            <select name="civil_status" required>
                                <option value="">Select</option>
                                <option value="Single" <?php echo ($_POST['civil_status'] ?? '') == 'Single' ? 'selected' : ''; ?>>Single</option>
                                <option value="Married" <?php echo ($_POST['civil_status'] ?? '') == 'Married' ? 'selected' : ''; ?>>Married</option>
                                <option value="Divorced" <?php echo ($_POST['civil_status'] ?? '') == 'Divorced' ? 'selected' : ''; ?>>Divorced</option>
                                <option value="Widowed" <?php echo ($_POST['civil_status'] ?? '') == 'Widowed' ? 'selected' : ''; ?>>Widowed</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Height (in meters)</label>
                            <input type="number" step="0.01" name="height_in_meter" value="<?php echo htmlspecialchars($_POST['height_in_meter'] ?? '1.65'); ?>"
                                   placeholder="1.65">
                        </div>
                        
                        <div class="form-group">
                            <label>Weight (in kg)</label>
                            <input type="number" step="0.1" name="weight_in_kg" value="<?php echo htmlspecialchars($_POST['weight_in_kg'] ?? '60'); ?>"
                                   placeholder="60">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="required">Citizenship</label>
                            <input type="text" name="citizenship" value="<?php echo htmlspecialchars($_POST['citizenship'] ?? 'FILIPINO'); ?>" required
                                   placeholder="FILIPINO">
                        </div>
                        
                        <div class="form-group">
                            <label>Blood Type</label>
                            <select name="blood_type">
                                <option value="Not Applicable">Not Applicable</option>
                                <option value="A+" <?php echo ($_POST['blood_type'] ?? '') == 'A+' ? 'selected' : ''; ?>>A+</option>
                                <option value="A-" <?php echo ($_POST['blood_type'] ?? '') == 'A-' ? 'selected' : ''; ?>>A-</option>
                                <option value="B+" <?php echo ($_POST['blood_type'] ?? '') == 'B+' ? 'selected' : ''; ?>>B+</option>
                                <option value="B-" <?php echo ($_POST['blood_type'] ?? '') == 'B-' ? 'selected' : ''; ?>>B-</option>
                                <option value="AB+" <?php echo ($_POST['blood_type'] ?? '') == 'AB+' ? 'selected' : ''; ?>>AB+</option>
                                <option value="AB-" <?php echo ($_POST['blood_type'] ?? '') == 'AB-' ? 'selected' : ''; ?>>AB-</option>
                                <option value="O+" <?php echo ($_POST['blood_type'] ?? '') == 'O+' ? 'selected' : ''; ?>>O+</option>
                                <option value="O-" <?php echo ($_POST['blood_type'] ?? '') == 'O-' ? 'selected' : ''; ?>>O-</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Information Section -->
                <div class="form-section">
                    <h3>Contact Information</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="required">Contact Number</label>
                            <input type="text" name="contactno" value="<?php echo htmlspecialchars($_POST['contactno'] ?? ''); ?>" required
                                   placeholder="09171234567">
                        </div>
                        
                        <div class="form-group">
                            <label class="required">Mobile Number</label>
                            <input type="text" name="mobile_no" value="<?php echo htmlspecialchars($_POST['mobile_no'] ?? ''); ?>" required
                                   placeholder="09171234567">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                               placeholder="example@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label>Telephone</label>
                        <input type="text" name="telephone" value="<?php echo htmlspecialchars($_POST['telephone'] ?? ''); ?>"
                               placeholder="02-1234-5678">
                    </div>
                </div>
                
                <!-- Residential Address -->
                <div class="form-section">
                    <h3>Residential Address (Current Address)</h3>
                    
                    <div class="form-group">
                        <label class="required">Barangay</label>
                        <input type="text" name="res_barangay_address" value="<?php echo htmlspecialchars($_POST['res_barangay_address'] ?? ''); ?>" required
                               placeholder="BARANGAY 123">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="required">City</label>
                            <input type="text" name="res_city" value="<?php echo htmlspecialchars($_POST['res_city'] ?? ''); ?>" required
                                   placeholder="QUEZON CITY">
                        </div>
                        
                        <div class="form-group">
                            <label>Municipality</label>
                            <input type="text" name="res_municipality" value="<?php echo htmlspecialchars($_POST['res_municipality'] ?? ''); ?>"
                                   placeholder="NOT APPLICABLE">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="required">Province</label>
                            <input type="text" name="res_province" value="<?php echo htmlspecialchars($_POST['res_province'] ?? ''); ?>" required
                                   placeholder="METRO MANILA">
                        </div>
                        
                        <div class="form-group">
                            <label class="required">Zip Code</label>
                            <input type="text" name="res_zipcode" value="<?php echo htmlspecialchars($_POST['res_zipcode'] ?? ''); ?>" required
                                   placeholder="1100">
                        </div>
                    </div>
                </div>
                
                <!-- Permanent Address Section -->
                <div class="form-section">
                    <h3>Permanent Address (Family Home)</h3>
                    <div class="note">
                        <strong>Note:</strong> These fields are required. Use the button below to copy from residential if same.
                    </div>
                    
                    <div class="form-group">
                        <label class="required">Permanent Barangay</label>
                        <input type="text" name="perm_barangay_address" id="perm_barangay_address" 
                               value="<?php echo htmlspecialchars($_POST['perm_barangay_address'] ?? ''); ?>"
                               onchange="checkPermanentAddress()" required
                               placeholder="BARANGAY 456">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="required">Permanent City</label>
                            <input type="text" name="perm_city" id="perm_city" 
                                   value="<?php echo htmlspecialchars($_POST['perm_city'] ?? ''); ?>"
                                   onchange="checkPermanentAddress()" required
                                   placeholder="SAN FERNANDO">
                        </div>
                        
                        <div class="form-group">
                            <label class="required">Permanent Municipality</label>
                            <input type="text" name="perm_municipality" id="perm_municipality" 
                                   value="<?php echo htmlspecialchars($_POST['perm_municipality'] ?? ''); ?>"
                                   onchange="checkPermanentAddress()" required
                                   placeholder="NOT APPLICABLE">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="required">Permanent Province</label>
                            <input type="text" name="perm_province" id="perm_province" 
                                   value="<?php echo htmlspecialchars($_POST['perm_province'] ?? ''); ?>"
                                   onchange="checkPermanentAddress()" required
                                   placeholder="PAMPANGA">
                        </div>
                        
                        <div class="form-group">
                            <label class="required">Permanent Zip Code</label>
                            <input type="text" name="perm_zipcode" id="perm_zipcode" 
                                   value="<?php echo htmlspecialchars($_POST['perm_zipcode'] ?? ''); ?>"
                                   onchange="checkPermanentAddress()" required
                                   placeholder="2000">
                        </div>
                    </div>
                    
                    <button type="button" class="toggle-btn" onclick="syncAddress()">
                        Copy Residential Address to Permanent Address
                    </button>
                </div>
                
                <!-- Government IDs -->
                <div class="form-section">
                    <h3>Government Identification Numbers</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>GSIS ID No.</label>
                            <input type="text" name="gsis_no" value="<?php echo htmlspecialchars($_POST['gsis_no'] ?? ''); ?>"
                                   placeholder="0123456789">
                        </div>
                        
                        <div class="form-group">
                            <label>SSS No.</label>
                            <input type="text" name="sss_no" value="<?php echo htmlspecialchars($_POST['sss_no'] ?? ''); ?>"
                                   placeholder="34-1234567-8">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>PhilHealth No.</label>
                            <input type="text" name="philhealthno" value="<?php echo htmlspecialchars($_POST['philhealthno'] ?? ''); ?>"
                                   placeholder="01-234567890-1">
                        </div>
                        
                        <div class="form-group">
                            <label class="required">TIN</label>
                            <input type="text" name="tin" value="<?php echo htmlspecialchars($_POST['tin'] ?? ''); ?>" required
                                   placeholder="123-456-789-000">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Employee No.</label>
                        <input type="number" name="employee_no" value="<?php echo htmlspecialchars($_POST['employee_no'] ?? '0'); ?>"
                               placeholder="2023001">
                    </div>
                </div>
                
                <!-- Hidden Q34-Q40 fields -->
                <div style="display: none;">
                    <input type="hidden" name="Q34A" value="0">
                    <input type="hidden" name="Q34B" value="0">
                    <input type="hidden" name="Q34_details" value="NOT APPLICABLE">
                    <input type="hidden" name="Q35a" value="0">
                    <input type="hidden" name="Q35b" value="0">
                    <input type="hidden" name="Q35_details" value="NOT APPLICABLE">
                    <input type="hidden" name="Q36" value="0">
                    <input type="hidden" name="Q36_details" value="NOT APPLICABLE">
                    <input type="hidden" name="Q37" value="0">
                    <input type="hidden" name="Q37_details" value="NOT APPLICABLE">
                    <input type="hidden" name="Q38a" value="0">
                    <input type="hidden" name="Q38b" value="0">
                    <input type="hidden" name="Q38_details" value="NOT APPLICABLE">
                    <input type="hidden" name="Q39a" value="0">
                    <input type="hidden" name="Q39b" value="0">
                    <input type="hidden" name="Q39_details" value="NOT APPLICABLE">
                    <input type="hidden" name="Q40a" value="0">
                    <input type="hidden" name="Q40a_details" value="NOT APPLICABLE">
                    <input type="hidden" name="Q40b" value="0">
                    <input type="hidden" name="Q40b_details" value="NOT APPLICABLE">
                    <input type="hidden" name="Q40c" value="0">
                    <input type="hidden" name="Q40c_details" value="NOT APPLICABLE">
                </div>
                
                <div class="btn-group">
                    <a href="hr_dashboard.php" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Add Employee</button>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        // Your existing JavaScript remains the same
        document.getElementById('employeeForm').addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = document.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#e74c3c';
                } else {
                    field.style.borderColor = '#ddd';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields marked with *.');
            }
        });
        
        function syncAddress() {
            if (confirm('Copy residential address to permanent address?')) {
                document.getElementById('perm_barangay_address').value = 
                    document.querySelector('input[name="res_barangay_address"]').value;
                document.getElementById('perm_city').value = 
                    document.querySelector('input[name="res_city"]').value;
                document.getElementById('perm_municipality').value = 
                    document.querySelector('input[name="res_municipality"]').value || 'Not Applicable';
                document.getElementById('perm_province').value = 
                    document.querySelector('input[name="res_province"]').value;
                document.getElementById('perm_zipcode').value = 
                    document.querySelector('input[name="res_zipcode"]').value;
            }
        }
        
        function checkPermanentAddress() {
            const permFields = [
                'perm_barangay_address',
                'perm_city',
                'perm_municipality',
                'perm_province',
                'perm_zipcode'
            ];
            
            let allEmpty = true;
            permFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (field && field.value.trim()) {
                    allEmpty = false;
                }
            });
            
            if (allEmpty) {
                const resBarangay = document.querySelector('input[name="res_barangay_address"]').value;
                if (resBarangay.trim()) {
                    setTimeout(() => {
                        if (confirm('Permanent address fields are empty. Fill from residential address?')) {
                            syncAddress();
                        }
                    }, 500);
                }
            }
        }
        
        window.onload = function() {
            checkPermanentAddress();
        };
    </script>
</body>
</html>