<?php
require_once __DIR__ . '/../../db.php';
$id = intval($_GET['id'] ?? 0);
if ($id) {
    $stmt = $conn->prepare("DELETE FROM satuan WHERE idsatuan=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: indexsatuan.php');
exit;
?>