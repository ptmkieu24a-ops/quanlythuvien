<?php
// CHỨC NĂNG FILE: Kiểm tra phiên đăng nhập
// Nhúng file này vào ĐẦU mỗi trang quản trị

// Khởi động session nếu chưa được khởi động 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra xem người dùng đã đăng nhập chưa
// Nếu chưa (session trống hoặc không hợp lệ) → chuyển hướng về trang đăng nhập
$daXacThuc = isset($_SESSION['da_dang_nhap']) && $_SESSION['da_dang_nhap'] === true;

if (!$daXacThuc) {
    // Lưu thông báo để hiển thị trên trang đăng nhập
    $_SESSION['loi_dang_nhap'] = 'Bạn cần đăng nhập để truy cập trang này.';
    header('Location: login.php');
    exit;
}
