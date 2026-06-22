<?php
include __DIR__ . '/../../config/db_config.php';

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');
$status = trim($_POST['status'] ?? 'Hoạt động');

// Kiểm tra rỗng: tên và số điện thoại là bắt buộc
if ($name === '' || $phone === '') {
    echo "Vui lòng nhập thông tin cho các trường bắt buộc: (Họ và tên, Số điện thoại)";
    exit;
}

// Kiểm tra định dạng số điện thoại (10 chữ số)
if (!preg_match('/^[0-9]{10}$/', $phone)) {
    echo "invalid_phone";
    exit;
}

// Kiểm tra độc giả đã tồn tại chưa (trùng cả Tên và Số điện thoại)
$kiemTraTrung = $conn->prepare("SELECT ID FROM doc_gia WHERE HoTen = ? AND DienThoai = ?");
$kiemTraTrung->bind_param("ss", $name, $phone);
$kiemTraTrung->execute();
$ketQua = $kiemTraTrung->get_result();

if ($ketQua->num_rows > 0) {
    echo "exists"; // Báo về JS nếu trùng
    $kiemTraTrung->close();
    $conn->close();
    exit;
}
$kiemTraTrung->close();

$sql = "INSERT INTO doc_gia 
        (HoTen, DienThoai, Email, DiaChi, TrangThai, NgayDangKy)
        VALUES (?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo "error";
    exit;
}

$stmt->bind_param(
    "sssss",
    $name,
    $phone,
    $email,
    $address,
    $status
);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}

$stmt->close();
$conn->close();
