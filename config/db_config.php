<?php
    $host = 'localhost';
    $user = 'root';
    $password = '';
    $dbname = 'thuvien';

    // Kết nối MySQLi
    $conn = mysqli_connect($host, $user, $password, $dbname);

    // Kiểm tra kết nối
    if (!$conn) {
        die("Kết nối thất bại: " . mysqli_connect_error());
    }
    ?>
    <!-- CHỨC NĂNG FILE: Cấu hình kết nối đến cơ sở dữ liệu MySQL -->
