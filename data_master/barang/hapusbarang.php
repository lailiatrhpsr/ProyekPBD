<?php
// delete_barang.php
session_start();
include '../../db.php';
include '../../helpers/auth.php';
cek_login(); // pastikan user masih login

// Hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error'] = 'Metode tidak diizinkan.';
    header('Location: indexbarang.php');
    exit;
}

$id = intval($_POST['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['error'] = 'ID barang tidak valid.';
    header('Location: indexbarang.php');
    exit;
}

// Cek apakah barang ada (opsional, untuk pesan yang lebih informatif)
$stmt = $conn->prepare("SELECT idbarang, nama FROM barang WHERE idbarang = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res->fetch_assoc();
$stmt->close();

if (!$row) {
    $_SESSION['error'] = 'Barang tidak ditemukan.';
    header('Location: indexbarang.php');
    exit;
}

// Lakukan delete dengan prepared statement dan tangani error (mis. FK)
$stmtDel = $conn->prepare("DELETE FROM barang WHERE idbarang = ?");
$stmtDel->bind_param('i', $id);
$ok = $stmtDel->execute();

if ($ok) {
    if ($stmtDel->affected_rows > 0) {
        $_SESSION['success'] = "Barang \"{$row['nama']}\" berhasil dihapus.";
    } else {
        $_SESSION['error'] = 'Tidak ada baris yang dihapus.';
    }
    $stmtDel->close();
    header('Location: indexbarang.php');
    exit;
} else {
    $mysqlErr = $conn->error;
    $stmtDel->close();

    if (stripos($mysqlErr, 'foreign key') !== false || stripos($mysqlErr, 'constraint') !== false) {
        $_SESSION['error'] = 'Gagal menghapus: data ini masih direferensi oleh data lain (mis. transaksi atau stok). Hapus atau pindahkan referensi terlebih dahulu.';
    } else {
        $_SESSION['error'] = 'Gagal menghapus: ' . $mysqlErr;
    }
    header('Location: indexbarang.php');
    exit;
}
