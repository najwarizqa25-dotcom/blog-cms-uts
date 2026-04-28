<?php
header('Content-Type: application/json');
require 'koneksi.php';

$sql  = "SELECT id, nama_depan, nama_belakang, user_name, password, foto FROM penulis ORDER BY id DESC";
$hasil = $koneksi->query($sql);

$data = [];
while ($baris = $hasil->fetch_assoc()) {
    $data[] = $baris;
}

echo json_encode(['status' => 'sukses', 'data' => $data]);
$koneksi->close();
