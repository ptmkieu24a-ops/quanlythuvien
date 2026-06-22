<?php
// CHỨC NĂNG FILE: Cấu hình kết nối đến cơ sở dữ liệu MySQL
$host     = 'localhost';
$user     = 'root';
$password = '';
$dbname   = 'thuvien';

// Kết nối MySQLi
$conn = mysqli_connect($host, $user, $password, $dbname);

// Kiểm tra kết nối
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

// Thiết lập charset UTF-8 để tránh lỗi ký tự đặc biệt
mysqli_set_charset($conn, 'utf8');

// Thiết lập múi giờ MySQL về giờ Việt Nam (UTC+7)
// Tránh lỗi CURDATE() trả về ngày sai khi MySQL dùng UTC
mysqli_query($conn, "SET time_zone = '+07:00'");
