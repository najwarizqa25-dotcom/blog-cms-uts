<?php
header('Content-Type: application/json');
require 'koneksi.php';

$nama_kategori = trim($_POST['nama_kategori'] ?? '');
$keterangan    = trim($_POST['keterangan']    ?? '');

if (!$nama_kategori) {
    echo json_encode(['status' => 'error', 'pesan' => 'Nama kategori wajib diisi.']);
    exit;
}

// Cek nama unik
$cek = $koneksi->prepare("SELECT id FROM kategori_artikel WHERE nama_kategori = ?");
$cek->bind_param('s', $nama_kategori);
$cek->execute();
$cek->store_result();
if ($cek->num_rows > 0) {
    echo json_encode(['status' => 'error', 'pesan' => 'Nama kategori sudah ada.']);
    exit;
}
$cek->close();

$stmt = $koneksi->prepare("INSERT INTO kategori_artikel (nama_kategori, keterangan) VALUES (?, ?)");
$stmt->bind_param('ss', $nama_kategori, $keterangan);

if ($stmt->execute()) {
    echo json_encode(['status' => 'sukses', 'pesan' => 'Kategori berhasil disimpan.']);
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Gagal menyimpan: ' . $stmt->error]);
}

$stmt->close();
$koneksi->close();
