<?php
include __DIR__ . '/../../config/db_config.php';

$readerId = $_POST['readerId'];
$bookId = $_POST['bookId'];
$borrowDate = $_POST['borrowDate'];
$returnDate = $_POST['returnDate'];
$status = $_POST['status'];

$sql = "INSERT INTO muon_tra
(MaDocGia, MaSach, NgayMuon, HanTra, TrangThai)

VALUES
('$readerId', '$bookId', '$borrowDate', '$returnDate', '$status')";

if($conn->query($sql)) {
    echo "success";
}
else {
    echo "error";
}