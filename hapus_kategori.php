<?php
header('Content-Type: application/json');
require 'koneksi.php';

$id = intval($_POST['id'] ?? 0);
if (!$id) {
    echo json_encode(['status' => 'error', 'pesan' => 'ID tidak valid.']);
    exit;
}

// Cek apakah kategori masih punya artikel
$cek = $koneksi->prepare("SELECT id FROM artikel WHERE id_kategori = ? LIMIT 1");
$cek->bind_param('i', $id);
$cek->execute();
$cek->store_result();
if ($cek->num_rows > 0) {
    echo json_encode(['status' => 'error', 'pesan' => 'Kategori tidak dapat dihapus karena masih memiliki artikel.']);
    exit;
}
$cek->close();

$stmt = $koneksi->prepare("DELETE FROM kategori_artikel WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'sukses', 'pesan' => 'Kategori berhasil dihapus.']);
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Gagal menghapus.']);
}

$stmt->close();
$koneksi->close();
