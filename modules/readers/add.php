<?php
include __DIR__ . '/../../config/db_config.php';

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');
$status = trim($_POST['status'] ?? 'Hoạt động');

if ($name === '') {
    echo "invalid";
    exit;
}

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
?>