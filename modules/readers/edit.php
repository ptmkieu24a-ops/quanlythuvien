<?php
include __DIR__ . '/../../config/db_config.php';

$id = intval($_POST['id'] ?? 0);

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');
$status = trim($_POST['status'] ?? '');

if ($id <= 0 || $name === '' || $phone === '') {
    echo "invalid";
    exit;
}

// Kiểm tra định dạng số điện thoại (10 chữ số)
if (!preg_match('/^[0-9]{10}$/', $phone)) {
    echo "invalid_phone";
    exit;
}

$sql = "UPDATE doc_gia
        SET HoTen = ?,
            DienThoai = ?,
            Email = ?,
            DiaChi = ?,
            TrangThai = ?
        WHERE ID = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo $conn->error;
    exit;
}

$stmt->bind_param(
    "sssssi",
    $name,
    $phone,
    $email,
    $address,
    $status,
    $id
);

if ($stmt->execute()) {
    echo "success";
} else {
    echo  $stmt->error;
}


$stmt->close();
$conn->close();
