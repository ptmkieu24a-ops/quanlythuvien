<?php
include __DIR__ . '/../../config/db_config.php';

$id = intval($_POST['id']);
$name = $_POST['name'];
$category = $_POST['category'];
$quantity = intval($_POST['quantity']);

$sql = "UPDATE sach 
        SET TenSach='$name', TheLoai='$category', SoLuong='$quantity' 
        WHERE ID=$id";

if ($conn->query($sql)) {
    echo "success";
} else {
    echo "error";
}
