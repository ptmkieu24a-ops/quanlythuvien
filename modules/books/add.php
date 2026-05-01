<?php
include("config/db_config.php");

// Lấy dữ liệu từ JS
$name = $_POST['name'] ?? '';
$category = $_POST['category'] ?? '';
$quantity = $_POST['quantity'] ?? 0;

// Validate
if ($name == '' || $category == '' || !is_numeric($quantity)) {
    echo "error";
    exit;
}

// Ép kiểu
$quantity = (int)$quantity;
$category = (int)$category;

$tongSo = $quantity;
$conLai = $quantity;

// Insert
$sql = "INSERT INTO sach (TenSach, MaTheLoai, TongSo, ConLai) 
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo "error";
    exit;
}

$stmt->bind_param("siii", $name, $category, $tongSo, $conLai);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}

$stmt->close();
$conn->close();
?>