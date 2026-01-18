<?php
require_once 'conn.php';

$sql = "
    INSERT INTO employees (
        idemployees, first_name, middle_name, last_name, name_extension,
        birthdate, birth_city, birth_province, birth_country,
        sex, civil_status, height_in_meter, weight_in_kg,
        contactno, blood_type, gsis_no, sss_no, philhealthno, tin,
        employee_no, citizenship, res_barangay_address, res_city,
        res_municipality, res_province, res_zipcode, perm_barangay_address,
        perm_city, perm_municipality, perm_province, perm_zipcode,
        mobile_no, email, telephone
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
";

echo "SQL: <pre>" . htmlspecialchars($sql) . "</pre><br>";
echo "Number of ? placeholders: " . substr_count($sql, '?') . "<br>";

// Count columns listed
$columns_part = substr($sql, strpos($sql, '(') + 1, strpos($sql, ')') - strpos($sql, '(') - 1);
$columns = explode(',', $columns_part);
echo "Number of columns listed: " . count($columns) . "<br>";

echo "They should match! If not, adjust the SQL.<br>";
?>