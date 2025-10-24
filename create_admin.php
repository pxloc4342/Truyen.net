<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/Database.php';

$db = Database::getInstance();

// Tạo admin mới với password đơn giản
$username = 'admin';
$email = 'admin@example.com';
$password = 'admin123'; // Mật khẩu đơn giản
$hash = password_hash($password, PASSWORD_DEFAULT);

// Xóa admin cũ nếu có
$db->query("DELETE FROM admins WHERE username = ?", [$username]);

// Thêm admin mới
$result = $db->insert('admins', [
    'username' => $username,
    'email' => $email,
    'password' => $hash
]);

if ($result) {
    echo "✅ Tạo admin thành công!\n";
    echo "Username: $username\n";
    echo "Email: $email\n";
    echo "Password: $password\n";
    echo "\nBây giờ bạn có thể đăng nhập với thông tin trên.";
} else {
    echo "❌ Lỗi khi tạo admin!";
}
?>
