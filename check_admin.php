<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/Database.php';

$db = Database::getInstance();

echo "<h2>Kiểm tra tài khoản admin trong database:</h2>";

// Kiểm tra tất cả admin
$admins = $db->fetchAll("SELECT * FROM admins");
echo "<h3>Tất cả admin:</h3>";
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Password Hash</th></tr>";
foreach ($admins as $admin) {
    echo "<tr>";
    echo "<td>" . $admin['id'] . "</td>";
    echo "<td>" . ($admin['username'] ?? 'NULL') . "</td>";
    echo "<td>" . ($admin['email'] ?? 'NULL') . "</td>";
    echo "<td>" . substr($admin['password'], 0, 20) . "...</td>";
    echo "</tr>";
}
echo "</table>";

// Tạo admin mới với cả username và email
echo "<h3>Tạo admin mới:</h3>";
$username = 'admin';
$email = 'admin@gmail.com';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

// Xóa admin cũ
$db->query("DELETE FROM admins WHERE username = ? OR email = ?", [$username, $email]);

// Thêm admin mới
$result = $db->insert('admins', [
    'username' => $username,
    'email' => $email,
    'password' => $hash
]);

if ($result) {
    echo "✅ Tạo admin thành công!<br>";
    echo "Username: <strong>$username</strong><br>";
    echo "Email: <strong>$email</strong><br>";
    echo "Password: <strong>$password</strong><br>";
    echo "<br><strong>Bây giờ bạn có thể đăng nhập bằng:</strong><br>";
    echo "- Username: $username<br>";
    echo "- Email: $email<br>";
    echo "- Password: $password<br>";
} else {
    echo "❌ Lỗi khi tạo admin!";
}
?>
