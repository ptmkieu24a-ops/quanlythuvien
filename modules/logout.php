<?php
// CHỨC NĂNG FILE: Xử lý đăng xuất 

// Khởi động phiên làm việc để có thể truy cập và hủy session
session_start();

// Xóa toàn bộ biến trong session
session_unset();

// Hủy hoàn toàn phiên làm việc trên server
session_destroy();

// Xóa cookie phiên trên trình duyệt người dùng
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Chuyển hướng về trang đăng nhập
// Dùng đường dẫn tương đối (file này nằm trong modules/)
header('Location: ../login.php');
exit;