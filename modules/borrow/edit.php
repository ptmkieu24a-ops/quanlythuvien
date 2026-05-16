<?php
include __DIR__ . '/../../config/db_config.php';

$id = $_POST['id'];

$readerId = $_POST['readerId'];
$bookId = $_POST['bookId'];

$borrowDate = $_POST['borrowDate'];
$returnDate = $_POST['returnDate'];

$status = $_POST['status'];

$sql = "UPDATE muon_tra SET

    MaDocGia='$readerId',
    MaSach='$bookId',
    NgayMuon='$borrowDate',
    HanTra='$returnDate',
    TrangThai='$status'

    WHERE ID='$id'
";

if($conn->query($sql)) {
    echo "success";
}
else {
    echo "error";
}