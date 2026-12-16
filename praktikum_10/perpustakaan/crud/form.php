<?php
require_once __DIR__ . "/../controller/book.php";
requireLogin('../login.php');

$book = new Book();
$id = (int) ($_GET['id'] ?? 0);
$isEdit = $id > 0;
$data = $isEdit ? $book->getById($id) : [];
if ($isEdit && !$data) {
    header("Location: ../index.php");
    exit;
}
$error = '';

// proses simpan dilakukan sebelum HTML agar bisa redirect
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = [];
    foreach (['title', 'author', 'genre', 'stock', 'description'] as $f) {
        $input[$f] = trim($_POST[$f] ?? '');
    }
    $input['stock'] = max(0, (int) $input['stock']);
    $input['cover'] = $data['cover'] ?? '';

    if (!empty($_FILES['cover']['name'])) {
        $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
        $tmp = $_FILES['cover']['tmp_name'];
        $nama = uniqid('buku_') . '.' . $ext;
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp']) && $tmp && getimagesize($tmp)
            && move_uploaded_file($tmp, __DIR__ . "/../images/" . $nama)) {
            $input['cover'] = $nama;
        } else {
            $error = 'Sampul gagal diunggah. Gunakan gambar JPG, PNG, atau WEBP berukuran kecil.';
        }
    }

    if (!$error) {
        $isEdit ? $book->update($id, $input) : $book->add($input);
        header("Location: ../index.php");
        exit;
    }
    $data = $input;
}
$judul = $isEdit ? 'Edit Buku' : 'Tambah Buku';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $judul ?> - Labtif Library</title>
  <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<div class="container kartu">
  <h1><?= $judul ?></h1>
  <?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?>
  <form method="post" enctype="multipart/form-data">
    <?php foreach (['title' => 'Judul Buku', 'author' => 'Penulis', 'genre' => 'Genre'] as $f => $label): ?>
      <label for="<?= $f ?>"><?= $label ?></label>
      <input type="text" id="<?= $f ?>" name="<?= $f ?>" value="<?= e($data[$f] ?? '') ?>" required>
    <?php endforeach; ?>
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" required><?= e($data['description'] ?? '') ?></textarea>
    <label for="stock">Jumlah Stok</label>
    <input type="number" min="0" id="stock" name="stock" value="<?= e($data['stock'] ?? '') ?>" required>
    <label for="cover">Sampul Buku (opsional)</label>
    <?php if (!empty($data['cover'])): ?><img src="../images/<?= e($data['cover']) ?>" alt="Sampul saat ini"><?php endif; ?>
    <input type="file" id="cover" name="cover" accept=".jpg,.jpeg,.png,.webp">
    <p>
      <button type="submit" class="tombol utama"><?= $isEdit ? 'Update Buku' : 'Simpan Buku' ?></button>
      <a href="../index.php" class="tombol">Kembali</a>
    </p>
  </form>
</div>
</body>
</html>
