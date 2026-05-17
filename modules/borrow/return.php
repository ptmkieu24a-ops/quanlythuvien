<?php

include __DIR__ . '/../../config/db_config.php';

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo "invalid";
    exit;
}

/* ===== LẤY THÔNG TIN ===== */

$get = $conn->query("
    SELECT HanTra, MaSach
    FROM muon_tra
    WHERE ID = $id
");

if (!$get || $get->num_rows <= 0) {
    echo "not_found";
    exit;
}

$row = $get->fetch_assoc();

$hanTra = $row['HanTra'];

$bookId = $row['MaSach'];

/* ===== TÍNH NGÀY TRỄ ===== */

date_default_timezone_set('Asia/Ho_Chi_Minh'); // Đặt múi giờ để tính toán ngày chính xác

$today = new DateTime();

$due = new DateTime($hanTra);

$daysLate = 0;

if ($today > $due) {

    $diff = $today->diff($due);

    $daysLate = $diff->days;
}

/* ===== TÍNH TIỀN PHẠT ===== */

$fine = $daysLate * 5000;

/* ===== GHI CHÚ ===== */

if ($daysLate <= 0) {

    $note = "Trả đúng hạn";
} else {

    $note = "Trả trễ $daysLate ngày";
}

/* ===== UPDATE PHIẾU ===== */

$ngayTra = $today->format('Y-m-d H:i:s');

$sql = "UPDATE muon_tra
SET
    TrangThai = 'Đã trả',
    NgayTra = ?,
    TienPhat = ?,
    GhiChu = ?
WHERE ID = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo $conn->error;
    exit;
}

$stmt->bind_param(
    "sisi", //  (tham số kiểu sisi tương ứng string, int, string, int).
    $ngayTra,
    $fine,
    $note,
    $id
);

if ($stmt->execute()) {

    /* ===== CỘNG LẠI SÁCH ===== */

    $conn->query("
        UPDATE sach
        SET ConLai = ConLai + 1
        WHERE ID = $bookId
    ");

    echo "success";
} else {

    echo $stmt->error;
}

$stmt->close();

$conn->close();
