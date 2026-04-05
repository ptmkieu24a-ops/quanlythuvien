
<!-- Xử lý xóa sách -->
<?php
include("config/db_config.php");

$id = $_POST['id'];

$sql = "DELETE FROM sach WHERE ID='$id'";

if($conn->query($sql)){
    echo "success";
}else{
    echo "error";
}
?>