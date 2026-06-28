<?php
// ============================================
// index.php - Beranda (Home)
// ============================================
require 'koneksi.php';

$totalSemua   = hitungMahasiswa($koneksi);
$totalAktif   = hitungMahasiswa($koneksi, 'Aktif');
$totalCuti    = hitungMahasiswa($koneksi, 'Cuti');
$totalLulus   = hitungMahasiswa($koneksi, 'Lulus');
$totalDO      = hitungMahasiswa($koneksi, 'DO');

// 5 data terbaru
$recentResult = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY created_at DESC LIMIT 5");
$pageTitle = 'Beranda';
include 'assets/header.php';
?>

<div class="page-wrapper">
  <div class="page-header">
    <h1>📊 Dashboard</h1>
    <p>Selamat datang di Sistem Pendataan Mahasiswa</p>
  </div>

  <!-- Stat Cards -->
  <div class="stat-grid">
    <div class="stat-card">
      <div class="stat-num"><?= $totalSemua ?></div>
      <div class="stat-label">Total Mahasiswa</div>
    </div>
    <div class="stat-card green">
      <div class="stat-num"><?= $totalAktif ?></div>
      <div class="stat-label">Aktif</div>
    </div>
    <div class="stat-card yellow">
      <div class="stat-num"><?= $totalCuti ?></div>
      <div class="stat-label">Cuti</div>
    </div>
    <div class="stat-card">
      <div class="stat-num"><?= $totalLulus ?></div>
      <div class="stat-label">Lulus</div>
    </div>
    <div class="stat-card red">
      <div class="stat-num"><?= $totalDO ?></div>
      <div class="stat-label">DO</div>
    </div>
  </div>

  <!-- Recent Data -->
  <div class="card">
    <div class="card-header">
      <span class="card-title">🕐 Data Terbaru</span>
      <a href="daftar.php" class="btn btn-outline btn-sm">Lihat Semua →</a>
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
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          if (mysqli_num_rows($recentResult) > 0):
            while ($row = mysqli_fetch_assoc($recentResult)):
              $inisial = strtoupper(substr($row['nama'], 0, 1));
          ?>
          <tr>
            <td><?= $no++ ?></td>
            <td>
              <div class="name-cell">
                <div class="avatar"><?= $inisial ?></div>
                <strong><?= htmlspecialchars($row['nama']) ?></strong>
              </div>
            </td>
            <td><?= htmlspecialchars($row['nim']) ?></td>
            <td><?= htmlspecialchars($row['jurusan']) ?></td>
            <td>Semester <?= $row['semester'] ?></td>
            <td><?= badgeStatus($row['status']) ?></td>
          </tr>
          <?php endwhile; else: ?>
          <tr>
            <td colspan="6">
              <div class="empty-state">
                <div class="empty-icon">📭</div>
                <p>Belum ada data mahasiswa.</p>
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
