<?php
include __DIR__ . '/../../config/db_config.php';

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo "invalid";
    exit;
}

// Thay đổi câu lệnh DELETE thành UPDATE để thực hiện xóa mềm
$sql = "UPDATE doc_gia SET TrangThai = 'Tạm ngưng' WHERE ID = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    error_log("Prepare failed: " . $conn->error);
    echo "error_prepare";
    exit;
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "success"; // Cập nhật thành công
    } else {
        echo "not_found"; // Không tìm thấy độc giả hoặc trạng thái đã là 'Tạm ngưng'
    }
} else {
    error_log("Execute failed: " . $stmt->error);
    echo "error_execute"; // Lỗi thực thi
}

$stmt->close();
$conn->close();
