<?php
include("config/db_config.php");

$name = $_POST['name'];
$category = $_POST['category'];
$quantity = intval($_POST['quantity']);

$sql = "INSERT INTO sach (TenSach, TheLoai, SoLuong) 
        VALUES ('$name', '$category', '$quantity')";

if ($conn->query($sql)) {
    echo "success";
} else {
    echo "error";
}
?>