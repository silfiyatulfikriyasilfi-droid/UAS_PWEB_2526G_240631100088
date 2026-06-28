<?php
// ============================================
// hapus.php - Hapus Data Mahasiswa
// ============================================
require 'koneksi.php';

$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    $sql = "DELETE FROM mahasiswa WHERE id = $id";
    mysqli_query($koneksi, $sql);
}

header('Location: daftar.php?pesan=hapus');
exit;
