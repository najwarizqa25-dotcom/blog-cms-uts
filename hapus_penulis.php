<?php
header('Content-Type: application/json');
require 'koneksi.php';

$id = intval($_POST['id'] ?? 0);
if (!$id) {
    echo json_encode(['status' => 'error', 'pesan' => 'ID tidak valid.']);
    exit;
}

// Cek apakah penulis masih punya artikel
$cek = $koneksi->prepare("SELECT id FROM artikel WHERE id_penulis = ? LIMIT 1");
$cek->bind_param('i', $id);
$cek->execute();
$cek->store_result();
if ($cek->num_rows > 0) {
    echo json_encode(['status' => 'error', 'pesan' => 'Penulis tidak dapat dihapus karena masih memiliki artikel.']);
    exit;
}
$cek->close();

// Ambil nama foto
$ambil = $koneksi->prepare("SELECT foto FROM penulis WHERE id = ?");
$ambil->bind_param('i', $id);
$ambil->execute();
$baris = $ambil->get_result()->fetch_assoc();
$ambil->close();

if (!$baris) {
    echo json_encode(['status' => 'error', 'pesan' => 'Data tidak ditemukan.']);
    exit;
}

// Hapus data
$stmt = $koneksi->prepare("DELETE FROM penulis WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    // Hapus foto jika bukan default
    if ($baris['foto'] !== 'default.png') {
        $path = __DIR__ . '/uploads_penulis/' . $baris['foto'];
        if (file_exists($path)) unlink($path);
    }
    echo json_encode(['status' => 'sukses', 'pesan' => 'Data penulis berhasil dihapus.']);
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Gagal menghapus data.']);
}

$stmt->close();
$koneksi->close();
