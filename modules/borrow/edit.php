<?php
include __DIR__ . '/../../config/db_config.php';

$id = intval($_POST['id'] ?? 0);

$readerId = intval($_POST['readerId'] ?? 0);
$bookId = intval($_POST['bookId'] ?? 0);

$borrowDate = $_POST['borrowDate'] ?? '';
$returnDate = $_POST['returnDate'] ?? '';

$status = trim($_POST['status'] ?? '');

if($id <= 0 || $readerId <= 0 || $bookId <= 0){
    echo "invalid";
    exit;
}

$sql = "UPDATE muon_tra SET

    MaDocGia = ?,
    MaSach = ?,
    NgayMuon = ?,
    HanTra = ?,
    TrangThai = ?

    WHERE ID = ?
";

$stmt = $conn->prepare($sql);

if(!$stmt){
    echo $conn->error;
    exit;
}

$stmt->bind_param(
    "iisssi",
    $readerId,
    $bookId,
    $borrowDate,
    $returnDate,
    $status,
    $id
);

if($stmt->execute()){
    echo "success";
}else{
    echo $stmt->error;
}

$stmt->close();
$conn->close();
?>