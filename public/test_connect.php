<?php
// Include file database.php để lấy thông tin cấu hình
require_once '../configs/database.php'; // Đường dẫn đến file database.php (điều chỉnh nếu cần)

// Lấy thông tin cấu hình từ mảng $config
$host = $config['database']['host'];
$user = $config['database']['user'];
$password = $config['database']['password'];
$db = $config['database']['db'];

// Kết nối đến cơ sở dữ liệu
$connection = new mysqli($host, $user, $password, $db);

// Kiểm tra kết nối
if ($connection->connect_error) {
    die("Kết nối thất bại: " . $connection->connect_error);
}
echo "Kết nối thành công tới cơ sở dữ liệu: $db!";
?>
