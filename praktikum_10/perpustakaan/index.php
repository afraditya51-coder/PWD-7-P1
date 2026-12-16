<?php
require_once __DIR__ . "/controller/book.php";
requireLogin('login.php');
$books = (new Book())->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Data Buku - Perpustakaan</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
  <div class="topbar">
    <span>Halo, <strong><?= e($_SESSION['user_name']) ?></strong></span>
    <form action="logout.php" method="post"><button type="submit" class="tombol">Logout</button></form>
  </div>
  <h1>Data Buku Perpustakaan</h1>
  <p>Kelola koleksi buku perpustakaan: tambah, ubah stok, dan hapus buku.</p>
  <p><a href="crud/form.php" class="tombol utama">+ Tambah Buku</a></p>
  <div class="table-container">
    <table>
      <tr><th>No</th><th>Sampul</th><th>Judul</th><th>Penulis</th><th>Genre</th><th>Deskripsi</th><th>Stok</th><th>Aksi</th></tr>
      <?php if (!$books): ?>
        <tr><td colspan="8">Belum ada buku. Klik "Tambah Buku" untuk memulai.</td></tr>
      <?php endif; ?>
      <?php foreach ($books as $i => $b): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><?php if ($b['cover']): ?><img src="images/<?= e($b['cover']) ?>" alt="Sampul buku"><?php else: ?>-<?php endif; ?></td>
          <td><?= e($b['title']) ?></td>
          <td><?= e($b['author']) ?></td>
          <td><?= e($b['genre']) ?></td>
          <td class="deskripsi"><?= e($b['description']) ?></td>
          <td><?= e($b['stock']) ?></td>
          <td class="aksi">
            <a href="crud/form.php?id=<?= (int) $b['id'] ?>" class="tombol">Edit</a>
            <form action="crud/delete.php" method="post" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
              <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
              <button type="submit" class="tombol hapus">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
</body>
</html>
