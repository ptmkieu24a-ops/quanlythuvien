<?php
include __DIR__ . '/../../config/db_config.php';

// Bước 1: Lấy dữ liệu từ form giao diện gửi lên
// Dùng intval() cho mã độc giả và sách để đảm bảo luôn là số nguyên (chống lỗi)
$maDocGia = intval($_POST['readerId']);
$maSach   = intval($_POST['bookId']);
$ngayMuon = $_POST['borrowDate'];
$hanTra   = $_POST['returnDate'];
$trangThai = $_POST['status'];

// Bước 2: Kiểm tra xem độc giả có bị "Tạm ngưng" không
$sqlKiemTraDocGia = "SELECT TrangThai FROM doc_gia WHERE ID = '$maDocGia'";
$ketQua = $conn->query($sqlKiemTraDocGia);

if ($ketQua->num_rows > 0) {
    $docGia = $ketQua->fetch_assoc();
    if ($docGia['TrangThai'] == 'Tạm ngưng') {
        echo "suspended"; // Báo lỗi nếu đang bị khóa
        exit;
    }
}

// Bước 3: Thêm giao dịch mượn sách vào cơ sở dữ liệu
$sqlThemGiaoDich = "INSERT INTO muon_tra (MaDocGia, MaSach, NgayMuon, HanTra, TrangThai) 
                    VALUES ('$maDocGia', '$maSach', '$ngayMuon', '$hanTra', '$trangThai')";

if ($conn->query($sqlThemGiaoDich)) {
    // Bước 4: Nếu mượn thành công, tự động giảm cột ConLai đi 1
    $sqlGiamSach = "UPDATE sach SET ConLai = ConLai - 1 WHERE ID = '$maSach'";
    $conn->query($sqlGiamSach);

    echo "success"; // Báo về giao diện là thành công
} else {
    echo "error"; // Báo lỗi
}

$conn->close();
