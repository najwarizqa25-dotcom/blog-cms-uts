<?php
header('Content-Type: application/json');
require 'koneksi.php';

$hasil = $koneksi->query("SELECT id, nama_kategori, keterangan FROM kategori_artikel ORDER BY id DESC");
$data  = [];
while ($baris = $hasil->fetch_assoc()) {
    $data[] = $baris;
}

echo json_encode(['status' => 'sukses', 'data' => $data]);
$koneksi->close();
