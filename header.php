<?php
// assets/header.php - Template Header (include di setiap halaman)
$navItems = [
  ['href' => 'index.php',   'label' => '🏠 Beranda'],
  ['href' => 'tambah.php',  'label' => '➕ Tambah'],
  ['href' => 'daftar.php',  'label' => '📋 Daftar'],
];
$currentFile = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?? 'Sistem Mahasiswa' ?> – SIPMAWA</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
  <a href="index.php" class="navbar-brand">
    <div class="icon-brand">🎓</div>
    SIPMAWA
  </a>
  <ul class="nav-links">
    <?php foreach ($navItems as $item): ?>
      <li>
        <a href="<?= $item['href'] ?>"
           class="<?= $currentFile === $item['href'] ? 'active' : '' ?>">
          <?= $item['label'] ?>
        </a>
      </li>
    <?php endforeach; ?>
  </ul>
</nav>
