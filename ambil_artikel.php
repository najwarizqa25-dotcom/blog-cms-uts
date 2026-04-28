<?php
header('Content-Type: application/json');
require 'koneksi.php';

$sql = "SELECT a.id, a.judul, a.gambar, a.hari_tanggal, a.isi,
               k.nama_kategori,
               CONCAT(p.nama_depan, ' ', p.nama_belakang) AS nama_penulis
        FROM artikel a
        JOIN penulis p ON a.id_penulis = p.id
        JOIN kategori_artikel k ON a.id_kategori = k.id
        ORDER BY a.id DESC";

$hasil = $koneksi->query($sql);
$data  = [];
while ($baris = $hasil->fetch_assoc()) {
    $data[] = $baris;
}

echo json_encode(['status' => 'sukses', 'data' => $data]);
$koneksi->close();
