<?php
header('Content-Type: application/json');
require 'koneksi.php';

$id            = intval(trim($_POST['id']            ?? 0));
$nama_kategori = trim($_POST['nama_kategori'] ?? '');
$keterangan    = trim($_POST['keterangan']    ?? '');

if (!$id || !$nama_kategori) {
    echo json_encode(['status' => 'error', 'pesan' => 'Field wajib tidak boleh kosong.']);
    exit;
}

// Cek nama unik (kecuali milik sendiri)
$cek = $koneksi->prepare("SELECT id FROM kategori_artikel WHERE nama_kategori = ? AND id != ?");
$cek->bind_param('si', $nama_kategori, $id);
$cek->execute();
$cek->store_result();
if ($cek->num_rows > 0) {
    echo json_encode(['status' => 'error', 'pesan' => 'Nama kategori sudah ada.']);
    exit;
}
$cek->close();

$stmt = $koneksi->prepare("UPDATE kategori_artikel SET nama_kategori=?, keterangan=? WHERE id=?");
$stmt->bind_param('ssi', $nama_kategori, $keterangan, $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'sukses', 'pesan' => 'Kategori berhasil diperbarui.']);
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Gagal memperbarui: ' . $stmt->error]);
}

$stmt->close();
$koneksi->close();
