<?php
session_start();
require_once 'conn.php';

// Check if user is logged in as HR staff
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['hrstaff', 'hrhead'])) {
    header('Location: index.php');
    exit();
}

$employee_id = $_GET['id'] ?? 0;

if ($employee_id) {
    try {
        $conn->beginTransaction();
        
        // Delete from related tables first
        $conn->exec("DELETE FROM employees_relatives WHERE employees_idemployees = $employee_id");
        $conn->exec("DELETE FROM employees_education WHERE employees_idemployees = $employee_id");
        $conn->exec("DELETE FROM employees_has_trainings WHERE employees_idemployees = $employee_id");
        $conn->exec("DELETE FROM employees_prof_eligibility WHERE employees_idemployees = $employee_id");
        $conn->exec("DELETE FROM employees_unitassignments WHERE employees_idemployees = $employee_id");
        
        // Delete from main employees table
        $stmt = $conn->prepare("DELETE FROM employees WHERE idemployees = ?");
        $stmt->execute([$employee_id]);
        
        $conn->commit();
        $_SESSION['delete_success'] = "Employee deleted successfully!";
    } catch(PDOException $e) {
        $conn->rollBack();
        $_SESSION['delete_error'] = "Error deleting employee: " . $e->getMessage();
    }
}

header('Location: hr_dashboard.php');
exit();
?>