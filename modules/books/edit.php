<?php
include __DIR__ . '/../../config/db_config.php';

$maSach = intval($_POST['id']);
$tenSach = trim($_POST['name'] ?? '');
$maTheLoai = intval($_POST['category'] ?? 0);
$soLuong = intval($_POST['quantity']);
$tacGia = trim($_POST['author'] ?? '');
$nhaXuatBan = trim($_POST['publisher'] ?? '');
$namXuatBan = empty($_POST['year']) ? '0000' : $_POST['year'];

// Kiểm tra dữ liệu đầu vào cơ bản
if ($tenSach === '' || $maTheLoai <= 0 || $soLuong < 1) {
    echo "invalid_data";
    exit;
}

// 1. Chuẩn bị câu lệnh SQL 
// Dùng dấu "?" đại diện cho các giá trị để tránh lỗi khi có dấu nháy đơn và chống hacker (SQL Injection)
$cauLenhSQL = "UPDATE sach SET 
            TenSach = ?, 
            MaTheLoai = ?, 
            TongSo = ?,
            ConLai = ?,
            TacGia = ?,
            NhaXuatBan = ?,
            NamXB = ?
        WHERE ID = ?";

// Hàm prepare() báo cho database biết trước cấu trúc câu lệnh cần chạy
$lenhTruyVan = $conn->prepare($cauLenhSQL);

if ($lenhTruyVan) {
    // 2. Trói buộc giá trị (Bind parameters) vào các dấu "?"
    // Chuỗi "siiisssi" quy định kiểu dữ liệu của từng biến tương ứng (s: String/Chuỗi, i: Integer/Số nguyên):
    // - $tenSach     (s) : Tên sách (dấu ? thứ 1)
    // - $maTheLoai   (i) : Mã thể loại (dấu ? thứ 2)
    // - $soLuong     (i) : Tổng số lượng (dấu ? thứ 3)
    // - $soLuong     (i) : Số lượng còn lại (dấu ? thứ 4)
    // - $tacGia      (s) : Tác giả (dấu ? thứ 5)
    // - $nhaXuatBan  (s) : Nhà xuất bản (dấu ? thứ 6)
    // - $namXuatBan  (s) : Năm xuất bản (dấu ? thứ 7)
    // - $maSach      (i) : ID của sách (dấu ? thứ 8 - ở mục WHERE)
    $lenhTruyVan->bind_param("siiisssi", $tenSach, $maTheLoai, $soLuong, $soLuong, $tacGia, $nhaXuatBan, $namXuatBan, $maSach);

    // 3. Thực thi câu lệnh
    if ($lenhTruyVan->execute()) {
        echo "success";
    } else {
        echo "error: " . $lenhTruyVan->error;
    }

    // 4. Đóng kết nối truy vấn để tiết kiệm bộ nhớ cho máy chủ
    $lenhTruyVan->close();
} else {
    echo "error: Lỗi câu lệnh SQL (" . $conn->error . ")";
}
