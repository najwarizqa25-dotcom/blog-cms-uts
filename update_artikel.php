<?php
header('Content-Type: application/json');
require 'koneksi.php';

$id          = intval($_POST['id']          ?? 0);
$judul       = trim($_POST['judul']         ?? '');
$isi         = trim($_POST['isi']           ?? '');
$id_penulis  = intval($_POST['id_penulis']  ?? 0);
$id_kategori = intval($_POST['id_kategori'] ?? 0);

if (!$id || !$judul || !$isi || !$id_penulis || !$id_kategori) {
    echo json_encode(['status' => 'error', 'pesan' => 'Field wajib tidak boleh kosong.']);
    exit;
}

// Ambil gambar lama
$ambil = $koneksi->prepare("SELECT gambar FROM artikel WHERE id = ?");
$ambil->bind_param('i', $id);
$ambil->execute();
$baris_lama = $ambil->get_result()->fetch_assoc();
$ambil->close();

if (!$baris_lama) {
    echo json_encode(['status' => 'error', 'pesan' => 'Data tidak ditemukan.']);
    exit;
}

$nama_gambar = $baris_lama['gambar'];

// Proses gambar baru jika ada
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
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

    $ext         = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
    $nama_gambar = uniqid('artikel_', true) . '.' . strtolower($ext);
    $tujuan      = __DIR__ . '/uploads_artikel/' . $nama_gambar;

    if (!move_uploaded_file($tmp, $tujuan)) {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal menyimpan gambar.']);
        exit;
    }

    // Hapus gambar lama
    $path_lama = __DIR__ . '/uploads_artikel/' . $baris_lama['gambar'];
    if (file_exists($path_lama)) unlink($path_lama);
}

$stmt = $koneksi->prepare(
    "UPDATE artikel SET id_penulis=?, id_kategori=?, judul=?, isi=?, gambar=? WHERE id=?"
);
$stmt->bind_param('iisssi', $id_penulis, $id_kategori, $judul, $isi, $nama_gambar, $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'sukses', 'pesan' => 'Artikel berhasil diperbarui.']);
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Gagal memperbarui: ' . $stmt->error]);
}

$stmt->close();
$koneksi->close();
