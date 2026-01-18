<?php
require_once 'conn.php';

// Check table structure
$stmt = $conn->query("DESCRIBE employees");
$columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Employees Table Structure</h2>";
echo "<table border='1'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";

foreach ($columns as $col) {
    echo "<tr>";
    echo "<td>" . $col['Field'] . "</td>";
    echo "<td>" . $col['Type'] . "</td>";
    echo "<td>" . $col['Null'] . "</td>";
    echo "<td>" . $col['Key'] . "</td>";
    echo "<td>" . $col['Default'] . "</td>";
    echo "<td>" . $col['Extra'] . "</td>";
    echo "</tr>";
}
echo "</table>";

echo "<h3>Required INSERT statement should have:</h3>";
$field_list = [];
foreach ($columns as $col) {
    $field_list[] = $col['Field'];
}

echo "Fields (" . count($field_list) . "):<br>";
echo implode(", ", $field_list);

echo "<br><br>Values placeholder: ";
echo str_repeat("?, ", count($field_list) - 1) . "?";
?>