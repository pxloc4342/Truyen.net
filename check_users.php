<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/Database.php';

$db = Database::getInstance();

echo "<h2>Kiểm tra cấu trúc bảng users:</h2>";

// Kiểm tra cấu trúc bảng
$columns = $db->fetchAll("DESCRIBE users");
echo "<h3>Cấu trúc bảng users:</h3>";
echo "<table border='1'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
foreach ($columns as $col) {
    echo "<tr>";
    echo "<td>" . $col['Field'] . "</td>";
    echo "<td>" . $col['Type'] . "</td>";
    echo "<td>" . $col['Null'] . "</td>";
    echo "<td>" . $col['Key'] . "</td>";
    echo "<td>" . $col['Default'] . "</td>";
    echo "</tr>";
}
echo "</table>";

// Kiểm tra dữ liệu hiện có
echo "<h3>Dữ liệu users hiện có:</h3>";
$users = $db->fetchAll("SELECT * FROM users");
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Created</th></tr>";
foreach ($users as $user) {
    echo "<tr>";
    echo "<td>" . $user['id'] . "</td>";
    echo "<td>" . ($user['username'] ?? 'NULL') . "</td>";
    echo "<td>" . ($user['email'] ?? 'NULL') . "</td>";
    echo "<td>" . ($user['created_at'] ?? 'NULL') . "</td>";
    echo "</tr>";
}
echo "</table>";
?>
