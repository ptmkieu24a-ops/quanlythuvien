<!-- xử lý trả sách -->
<?php
include("config/db_config.php");

// Lấy ID từ nút
$id = $_POST['id'] ?? 0; // đảm bảo có giá trị

$id = intval($id); // convert sang số an toàn

// Cập nhật trạng thái và ngày trả
$sql = "UPDATE muon_tra 
        SET TrangThai='Đã trả', NgayTra=NOW() 
        WHERE ID=$id";

if($conn->query($sql)){
    echo "success";
}else{
    echo "error";
}
?>