<?php
include __DIR__ . '/../../config/db_config.php';

// kiểm tra kết nối
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Lấy dữ liệu từ JS
$name = trim($_POST['name'] ?? '');
$author = trim($_POST['author'] ?? ''); // tác giả
$category_id = isset($_POST['category']) ? intval($_POST['category']) : 0; // intval để ép kiểu về số nguyên
$publisher = trim($_POST['publisher'] ?? ''); // nhà xuất bản
$year = trim($_POST['year'] ?? '');
$quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;

// Validate chặt hơn
if ($name === '' || $category_id <= 0 || $quantity < 1) {
    echo "invalid_data";
    exit;
}
// Kiểm tra thể loại tồn tại
$check = $conn->query("SELECT ID FROM the_loai WHERE ID = $category_id");
if ($check->num_rows === 0) {
    echo "category_not_found";
    exit;
}
$tongSo = $quantity;
$conLai = $quantity;

// Insert
$sql = "INSERT INTO sach (TenSach, TacGia, MaTheLoai, NhaXuatBan, NamXB, TongSo, ConLai) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo "error";
    exit;
}
$stmt->bind_param("ssisiii", $name, $author, $category_id, $publisher, $year, $tongSo, $conLai);
if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}

$stmt->close();
$conn->close();
