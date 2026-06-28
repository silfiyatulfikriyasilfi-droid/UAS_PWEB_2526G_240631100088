<?php
// ============================================
// edit.php - Edit Data Mahasiswa
// ============================================
require 'koneksi.php';

$id = (int)($_GET['id'] ?? 0);
if ($id === 0) {
    header('Location: daftar.php');
    exit;
}

$mahasiswa = getMahasiswaById($koneksi, $id);
if (!$mahasiswa) {
    header('Location: daftar.php?pesan=notfound');
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim      = trim($_POST['nim']      ?? '');
    $nama     = trim($_POST['nama']     ?? '');
    $jurusan  = trim($_POST['jurusan']  ?? '');
    $semester = (int)($_POST['semester'] ?? 0);
    $email    = trim($_POST['email']    ?? '');
    $no_hp    = trim($_POST['no_hp']    ?? '');
    $status   = $_POST['status']        ?? 'Aktif';

    $mahasiswa = compact('id','nim','nama','jurusan','semester','email','no_hp','status');

    // Validasi
    if (empty($nim))     $errors['nim']     = 'NIM wajib diisi.';
    if (empty($nama))    $errors['nama']    = 'Nama wajib diisi.';
    if (empty($jurusan)) $errors['jurusan'] = 'Jurusan wajib diisi.';
    if ($semester < 1 || $semester > 14) $errors['semester'] = 'Semester harus antara 1–14.';
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors['email'] = 'Format email tidak valid.';

    // Cek NIM duplikat (kecuali diri sendiri)
    if (empty($errors['nim'])) {
        $nimEsc = mysqli_real_escape_string($koneksi, $nim);
        $cek    = mysqli_query($koneksi, "SELECT id FROM mahasiswa WHERE nim = '$nimEsc' AND id != $id");
        if (mysqli_num_rows($cek) > 0) $errors['nim'] = 'NIM sudah digunakan mahasiswa lain.';
    }

    if (empty($errors)) {
        $nim_e     = mysqli_real_escape_string($koneksi, $nim);
        $nama_e    = mysqli_real_escape_string($koneksi, $nama);
        $jurusan_e = mysqli_real_escape_string($koneksi, $jurusan);
        $email_e   = mysqli_real_escape_string($koneksi, $email);
        $nohp_e    = mysqli_real_escape_string($koneksi, $no_hp);
        $status_e  = mysqli_real_escape_string($koneksi, $status);

        $sql = "UPDATE mahasiswa SET
                  nim='$nim_e', nama='$nama_e', jurusan='$jurusan_e',
                  semester=$semester, email='$email_e', no_hp='$nohp_e', status='$status_e'
                WHERE id=$id";

        if (mysqli_query($koneksi, $sql)) {
            header('Location: daftar.php?pesan=edit');
            exit;
        } else {
            $errors['db'] = 'Gagal memperbarui data: ' . mysqli_error($koneksi);
        }
    }
}

$jurusanList = ['Teknik Informatika','Sistem Informasi','Teknik Komputer','Manajemen Informatika'];
$pageTitle = 'Edit Mahasiswa';
include 'assets/header.php';
?>

<div class="page-wrapper">
  <div class="breadcrumb">
    <a href="index.php">Beranda</a> ›
    <a href="daftar.php">Daftar Mahasiswa</a> ›
    <span>Edit</span>
  </div>
  <div class="page-header">
    <h1>✏️ Edit Mahasiswa</h1>
    <p>Perbarui data mahasiswa: <strong><?= htmlspecialchars($mahasiswa['nama']) ?></strong></p>
  </div>

  <?php if (!empty($errors['db'])): ?>
    <div class="alert alert-danger">⚠️ <?= $errors['db'] ?></div>
  <?php endif; ?>

  <div class="card">
    <div class="card-body">
      <form method="POST" action="edit.php?id=<?= $id ?>">
        <div class="form-grid">

          <div class="form-group">
            <label for="nim">NIM <span style="color:var(--danger)">*</span></label>
            <input type="text" id="nim" name="nim"
              class="<?= isset($errors['nim']) ? 'error' : '' ?>"
              value="<?= htmlspecialchars($mahasiswa['nim']) ?>">
            <?php if (isset($errors['nim'])): ?>
              <span class="field-error">⚠ <?= $errors['nim'] ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="nama">Nama Lengkap <span style="color:var(--danger)">*</span></label>
            <input type="text" id="nama" name="nama"
              class="<?= isset($errors['nama']) ? 'error' : '' ?>"
              value="<?= htmlspecialchars($mahasiswa['nama']) ?>">
            <?php if (isset($errors['nama'])): ?>
              <span class="field-error">⚠ <?= $errors['nama'] ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="jurusan">Jurusan <span style="color:var(--danger)">*</span></label>
            <select id="jurusan" name="jurusan"
              class="<?= isset($errors['jurusan']) ? 'error' : '' ?>">
              <option value="">-- Pilih Jurusan --</option>
              <?php foreach ($jurusanList as $j): ?>
                <option value="<?= $j ?>"
                  <?= $mahasiswa['jurusan'] === $j ? 'selected' : '' ?>>
                  <?= $j ?>
                </option>
              <?php endforeach; ?>
            </select>
            <?php if (isset($errors['jurusan'])): ?>
              <span class="field-error">⚠ <?= $errors['jurusan'] ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="semester">Semester <span style="color:var(--danger)">*</span></label>
            <select id="semester" name="semester"
              class="<?= isset($errors['semester']) ? 'error' : '' ?>">
              <option value="">-- Pilih Semester --</option>
              <?php for ($i = 1; $i <= 14; $i++): ?>
                <option value="<?= $i ?>"
                  <?= $mahasiswa['semester'] == $i ? 'selected' : '' ?>>
                  Semester <?= $i ?>
                </option>
              <?php endfor; ?>
            </select>
            <?php if (isset($errors['semester'])): ?>
              <span class="field-error">⚠ <?= $errors['semester'] ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
              class="<?= isset($errors['email']) ? 'error' : '' ?>"
              value="<?= htmlspecialchars($mahasiswa['email']) ?>">
            <?php if (isset($errors['email'])): ?>
              <span class="field-error">⚠ <?= $errors['email'] ?></span>
            <?php endif; ?>
          </div>

          <div class="form-group">
            <label for="no_hp">No. HP</label>
            <input type="text" id="no_hp" name="no_hp"
              value="<?= htmlspecialchars($mahasiswa['no_hp']) ?>">
          </div>

          <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
              <?php foreach (['Aktif','Cuti','Lulus','DO'] as $s): ?>
                <option value="<?= $s ?>"
                  <?= $mahasiswa['status'] === $s ? 'selected' : '' ?>>
                  <?= $s ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

        </div>

        <hr class="divider">
        <div style="display:flex;gap:.75rem;justify-content:flex-end">
          <a href="daftar.php" class="btn btn-outline">Batal</a>
          <button type="submit" class="btn btn-warning">💾 Perbarui Data</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include 'assets/footer.php'; ?>
