<?php
// ============================================
// daftar.php - Daftar Data Mahasiswa
// ============================================
require 'koneksi.php';

// Filter dari GET
$search  = $_GET['search']  ?? '';
$jurusan = $_GET['jurusan'] ?? '';
$status  = $_GET['status']  ?? '';

// Pesan notifikasi
$pesan = $_GET['pesan'] ?? '';

$result = getMahasiswaAll($koneksi, $search, $jurusan, $status);
$total  = mysqli_num_rows($result);

$jurusanList = ['Teknik Informatika','Sistem Informasi','Teknik Komputer','Manajemen Informatika'];
$pageTitle = 'Daftar Mahasiswa';
include 'assets/header.php';
?>

<div class="page-wrapper">
  <div class="breadcrumb">
    <a href="index.php">Beranda</a> › <span>Daftar Mahasiswa</span>
  </div>
  <div class="page-header">
    <h1>📋 Daftar Mahasiswa</h1>
    <p>Menampilkan <?= $total ?> data mahasiswa.</p>
  </div>

  <?php if ($pesan === 'tambah'): ?>
    <div class="alert alert-success">✅ Mahasiswa berhasil ditambahkan.</div>
  <?php elseif ($pesan === 'edit'): ?>
    <div class="alert alert-success">✅ Data mahasiswa berhasil diperbarui.</div>
  <?php elseif ($pesan === 'hapus'): ?>
    <div class="alert alert-warning">🗑️ Data mahasiswa berhasil dihapus.</div>
  <?php endif; ?>

  <div class="card">
    <div class="card-header">
      <!-- Filter Bar -->
      <form method="GET" action="daftar.php" class="filter-bar">
        <input type="text" name="search"
          placeholder="🔍 Cari nama / NIM…"
          value="<?= htmlspecialchars($search) ?>">
        <select name="jurusan">
          <option value="">Semua Jurusan</option>
          <?php foreach ($jurusanList as $j): ?>
            <option value="<?= $j ?>" <?= $jurusan === $j ? 'selected' : '' ?>><?= $j ?></option>
          <?php endforeach; ?>
        </select>
        <select name="status">
          <option value="">Semua Status</option>
          <?php foreach (['Aktif','Cuti','Lulus','DO'] as $s): ?>
            <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Filter</button>
        <?php if ($search || $jurusan || $status): ?>
          <a href="daftar.php" class="btn btn-outline btn-sm">Reset</a>
        <?php endif; ?>
      </form>
      <a href="tambah.php" class="btn btn-success btn-sm">➕ Tambah</a>
    </div>

    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Semester</th>
            <th>Email</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          if ($total > 0):
            while ($row = mysqli_fetch_assoc($result)):
              $inisial = strtoupper(substr($row['nama'], 0, 1));
          ?>
          <tr>
            <td><?= $no++ ?></td>
            <td>
              <div class="name-cell">
                <div class="avatar"><?= $inisial ?></div>
                <?= htmlspecialchars($row['nama']) ?>
              </div>
            </td>
            <td><code><?= htmlspecialchars($row['nim']) ?></code></td>
            <td><?= htmlspecialchars($row['jurusan']) ?></td>
            <td style="text-align:center"><?= $row['semester'] ?></td>
            <td><?= htmlspecialchars($row['email'] ?: '-') ?></td>
            <td><?= badgeStatus($row['status']) ?></td>
            <td>
              <div class="action-group">
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                <a href="hapus.php?id=<?= $row['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Hapus mahasiswa <?= htmlspecialchars(addslashes($row['nama'])) ?>?')">
                   🗑️ Hapus
                </a>
              </div>
            </td>
          </tr>
          <?php endwhile; else: ?>
          <tr>
            <td colspan="8">
              <div class="empty-state">
                <div class="empty-icon">🔍</div>
                <p>Tidak ada data yang ditemukan.</p>
              </div>
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'assets/footer.php'; ?>
