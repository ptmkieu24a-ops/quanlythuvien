<?php
include __DIR__ . '/../../config/db_config.php';

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo "invalid";
    exit;
}

$sql = "DELETE FROM doc_gia WHERE ID = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo "error";
    exit;
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "success";
} else {
    echo "error";
}

$stmt->close();
$conn->close();
?>