<?php
header('Content-Type: application/json');
require 'koneksi.php';

$judul       = trim($_POST['judul']       ?? '');
$isi         = trim($_POST['isi']         ?? '');
$id_penulis  = intval($_POST['id_penulis']  ?? 0);
$id_kategori = intval($_POST['id_kategori'] ?? 0);

if (!$judul || !$isi || !$id_penulis || !$id_kategori) {
    echo json_encode(['status' => 'error', 'pesan' => 'Semua field wajib diisi.']);
    exit;
}

// Wajib upload gambar
if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['status' => 'error', 'pesan' => 'Gambar artikel wajib diunggah.']);
    exit;
}

$tmp  = $_FILES['gambar']['tmp_name'];
$size = $_FILES['gambar']['size'];

if ($size > 2 * 1024 * 1024) {
    echo json_encode(['status' => 'error', 'pesan' => 'Ukuran gambar maksimal 2 MB.']);
    exit;
}

$finfo   = new finfo(FILEINFO_MIME_TYPE);
$mime    = $finfo->file($tmp);
$allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

if (!in_array($mime, $allowed)) {
    echo json_encode(['status' => 'error', 'pesan' => 'Tipe file tidak diizinkan.']);
    exit;
}

$ext        = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
$nama_gambar = uniqid('artikel_', true) . '.' . strtolower($ext);
$tujuan     = __DIR__ . '/uploads_artikel/' . $nama_gambar;

if (!move_uploaded_file($tmp, $tujuan)) {
    echo json_encode(['status' => 'error', 'pesan' => 'Gagal menyimpan gambar.']);
    exit;
}

// Buat hari_tanggal otomatis
date_default_timezone_set('Asia/Jakarta');
$hari   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$bulan  = [
    1=>'Januari', 2=>'Februari', 3=>'Maret',
    4=>'April',   5=>'Mei',      6=>'Juni',
    7=>'Juli',    8=>'Agustus',  9=>'September',
    10=>'Oktober',11=>'November',12=>'Desember'
];
$sekarang     = new DateTime();
$nama_hari    = $hari[$sekarang->format('w')];
$tanggal      = $sekarang->format('j');
$nama_bulan   = $bulan[(int)$sekarang->format('n')];
$tahun        = $sekarang->format('Y');
$jam          = $sekarang->format('H:i');
$hari_tanggal = "$nama_hari, $tanggal $nama_bulan $tahun | $jam";

$stmt = $koneksi->prepare(
    "INSERT INTO artikel (id_penulis, id_kategori, judul, isi, gambar, hari_tanggal) VALUES (?,?,?,?,?,?)"
);
$stmt->bind_param('iissss', $id_penulis, $id_kategori, $judul, $isi, $nama_gambar, $hari_tanggal);

if ($stmt->execute()) {
    echo json_encode(['status' => 'sukses', 'pesan' => 'Artikel berhasil disimpan.']);
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Gagal menyimpan: ' . $stmt->error]);
}

$stmt->close();
$koneksi->close();
