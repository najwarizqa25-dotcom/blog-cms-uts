<?php
header('Content-Type: application/json');
require 'koneksi.php';

$id            = intval($_POST['id']            ?? 0);
$nama_depan    = trim($_POST['nama_depan']       ?? '');
$nama_belakang = trim($_POST['nama_belakang']    ?? '');
$user_name     = trim($_POST['user_name']        ?? '');
$password      = trim($_POST['password']         ?? '');

if (!$id || !$nama_depan || !$nama_belakang || !$user_name) {
    echo json_encode(['status' => 'error', 'pesan' => 'Field wajib tidak boleh kosong.']);
    exit;
}

// Ambil data lama
$lama = $koneksi->prepare("SELECT foto, password FROM penulis WHERE id = ?");
$lama->bind_param('i', $id);
$lama->execute();
$baris_lama = $lama->get_result()->fetch_assoc();
$lama->close();

if (!$baris_lama) {
    echo json_encode(['status' => 'error', 'pesan' => 'Data tidak ditemukan.']);
    exit;
}

// Cek username unik (kecuali milik sendiri)
$cek = $koneksi->prepare("SELECT id FROM penulis WHERE user_name = ? AND id != ?");
$cek->bind_param('si', $user_name, $id);
$cek->execute();
$cek->store_result();
if ($cek->num_rows > 0) {
    echo json_encode(['status' => 'error', 'pesan' => 'Username sudah digunakan.']);
    exit;
}
$cek->close();

// Proses foto baru
$nama_foto = $baris_lama['foto'];
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $tmp  = $_FILES['foto']['tmp_name'];
    $size = $_FILES['foto']['size'];

    if ($size > 2 * 1024 * 1024) {
        echo json_encode(['status' => 'error', 'pesan' => 'Ukuran file maksimal 2 MB.']);
        exit;
    }

    $finfo   = new finfo(FILEINFO_MIME_TYPE);
    $mime    = $finfo->file($tmp);
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

    if (!in_array($mime, $allowed)) {
        echo json_encode(['status' => 'error', 'pesan' => 'Tipe file tidak diizinkan.']);
        exit;
    }

    $ext       = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    $nama_foto = uniqid('penulis_', true) . '.' . strtolower($ext);
    $tujuan    = __DIR__ . '/uploads_penulis/' . $nama_foto;

    if (!move_uploaded_file($tmp, $tujuan)) {
        echo json_encode(['status' => 'error', 'pesan' => 'Gagal menyimpan foto.']);
        exit;
    }

    // Hapus foto lama jika bukan default
    $foto_lama_path = __DIR__ . '/uploads_penulis/' . $baris_lama['foto'];
    if ($baris_lama['foto'] !== 'default.png' && file_exists($foto_lama_path)) {
        unlink($foto_lama_path);
    }
}

// Password
if ($password) {
    $hash_baru = password_hash($password, PASSWORD_BCRYPT);
} else {
    $hash_baru = $baris_lama['password'];
}

$stmt = $koneksi->prepare(
    "UPDATE penulis SET nama_depan=?, nama_belakang=?, user_name=?, password=?, foto=? WHERE id=?"
);
$stmt->bind_param('sssssi', $nama_depan, $nama_belakang, $user_name, $hash_baru, $nama_foto, $id);

if ($stmt->execute()) {
    echo json_encode(['status' => 'sukses', 'pesan' => 'Data penulis berhasil diperbarui.']);
} else {
    echo json_encode(['status' => 'error', 'pesan' => 'Gagal memperbarui data: ' . $stmt->error]);
}

$stmt->close();
$koneksi->close();
