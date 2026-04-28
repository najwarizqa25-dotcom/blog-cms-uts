<?php
header('Content-Type: application/json');
require 'koneksi.php';

$id = intval($_POST['id'] ?? 0);
if (!$id) {
    echo json_encode(['status' => 'error', 'pesan' => 'ID tidak valid.']);
    exit;
}

// Ambil nama gambar
$ambil = $koneksi->prepare("SELECT gambar FROM artikel WHERE id = ?");
$ambil->bind_param('i', $id);
$ambil->execute();
$baris = $ambil->get_result()->fetch_assoc();
$ambil->close();

if (!$baris) {
    echo json_encode(['status' => 'error', 'pesan' => 'Data tidak ditemukan.']);
    exit;
}

$stmt = $koneksi->prepare("DELETE FROM artikel WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    $path = __DIR__ . '/uploads_artikel/' . $baris['gambar'];
    if (file_exists($path)) unlink($path);
    echo json_encode(['status' => 'sukses', 'pesan' => 'Artikel berhasil dihapus.']);
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Gagal menghapus.']);
}

$stmt->close();
$koneksi->close();
