<?php
// ============================================
// koneksi.php - Koneksi Database
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sistem_mahasiswa');

$koneksi = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$koneksi) {
    die('<div class="alert alert-danger">Koneksi database gagal: ' . mysqli_connect_error() . '</div>');
}

mysqli_set_charset($koneksi, 'utf8mb4');

// ============================================
// Fungsi 1: Ambil semua data mahasiswa
// ============================================
function getMahasiswaAll($koneksi, $search = '', $jurusan = '', $status = '') {
    $sql = "SELECT * FROM mahasiswa WHERE 1=1";
    
    if (!empty($search)) {
        $search = mysqli_real_escape_string($koneksi, $search);
        $sql .= " AND (nama LIKE '%$search%' OR nim LIKE '%$search%')";
    }
    if (!empty($jurusan)) {
        $jurusan = mysqli_real_escape_string($koneksi, $jurusan);
        $sql .= " AND jurusan = '$jurusan'";
    }
    if (!empty($status)) {
        $status = mysqli_real_escape_string($koneksi, $status);
        $sql .= " AND status = '$status'";
    }
    
    $sql .= " ORDER BY created_at DESC";
    $result = mysqli_query($koneksi, $sql);
    return $result;
}

// ============================================
// Fungsi 2: Ambil data mahasiswa berdasarkan ID
// ============================================
function getMahasiswaById($koneksi, $id) {
    $id = (int)$id;
    $sql = "SELECT * FROM mahasiswa WHERE id = $id";
    $result = mysqli_query($koneksi, $sql);
    return mysqli_fetch_assoc($result);
}

// ============================================
// Fungsi 3: Hitung total mahasiswa per status
// ============================================
function hitungMahasiswa($koneksi, $status = null) {
    if ($status) {
        $status = mysqli_real_escape_string($koneksi, $status);
        $sql = "SELECT COUNT(*) as total FROM mahasiswa WHERE status = '$status'";
    } else {
        $sql = "SELECT COUNT(*) as total FROM mahasiswa";
    }
    $result = mysqli_query($koneksi, $sql);
    $row = mysqli_fetch_assoc($result);
    return $row['total'];
}

// ============================================
// Fungsi 4: Format badge status
// ============================================
function badgeStatus($status) {
    $map = [
        'Aktif'  => 'badge-aktif',
        'Cuti'   => 'badge-cuti',
        'Lulus'  => 'badge-lulus',
        'DO'     => 'badge-do',
    ];
    $class = $map[$status] ?? 'badge-aktif';
    return "<span class=\"badge $class\">$status</span>";
}
