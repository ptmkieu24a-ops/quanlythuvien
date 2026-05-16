<?php
include __DIR__ . '/../../config/db_config.php';

$id = intval($_POST['id'] ?? 0);

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$status = trim($_POST['status'] ?? '');

if ($id <= 0 || $name === '') {
    echo "invalid";
    exit;
}

$sql = "UPDATE doc_gia
        SET HoTen = ?,
            DienThoai = ?,
            Email = ?,
            TrangThai = ?
        WHERE ID = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo "error";
    exit;
}

$stmt->bind_param(
    "ssssi",
    $name,
    $phone,
    $email,
    $status,
    $id
);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}

$stmt->close();
$conn->close();
?>