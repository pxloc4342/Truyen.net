<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/core/Database.php';

$db = Database::getInstance();

echo "<h2>Cập nhật cấu trúc bảng users cho profile:</h2>";

try {
    // Thêm các cột mới vào bảng users
    $columns_to_add = [
        'first_name' => 'VARCHAR(100)',
        'last_name' => 'VARCHAR(100)', 
        'gender' => 'ENUM("male", "female")',
        'points' => 'INT DEFAULT 0',
        'avatar' => 'VARCHAR(255)'
    ];
    
    foreach ($columns_to_add as $column => $type) {
        try {
            $db->query("ALTER TABLE users ADD COLUMN $column $type");
            echo "✅ Đã thêm cột: $column<br>";
        } catch (Exception $e) {
            if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
                echo "⚠️ Cột $column đã tồn tại<br>";
            } else {
                echo "❌ Lỗi khi thêm cột $column: " . $e->getMessage() . "<br>";
            }
        }
    }
    
    echo "<br><strong>Hoàn thành cập nhật database!</strong><br>";
    echo "Bây giờ bạn có thể truy cập profile tại: <a href='/WebTruyenTranh/profile'>/WebTruyenTranh/profile</a>";
    
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage();
}
?>
