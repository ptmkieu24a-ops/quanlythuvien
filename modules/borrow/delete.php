<!-- Xử lý xóa giao dịch -->
<?php
include("config/db_config.php");

$id = $_POST['id'];

$sql = "DELETE FROM muon_tra WHERE MaGD='$id'";

if($conn->query($sql)){
    echo "success";
}else{
    echo "error";
}
?>
