<?php
session_start();
include 'functions.php';

$keyword = $_GET['keyword'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$produk = getProducts($keyword, $kategori);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Katalog UMKM Lokal</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<!-- ✅ Navbar -->
<nav class="bg-white shadow mb-6">
  <div class="container mx-auto flex justify-between items-center p-4">
    <h1 class="text-2xl font-bold text-blue-600">Katalog UMKM</h1>
    <div class="flex gap-4">
      <a href="index.php" class="hover:text-blue-600">Produk</a>
      <a href="cart.php" class="hover:text-blue-600">Keranjang</a>
      <a href="favorites.php" class="hover:text-blue-600">Favorit</a>
    </div>
  </div>
</nav>

<!-- ✅ Container -->
<div class="container mx-auto p-6">

  <!-- Tombol Tambah -->
  <div class="flex justify-between items-center mb-4">
    <h2 class="text-xl font-semibold">Daftar Produk</h2>
    <a href="add.php" class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700">+ Tambah Produk</a>
  </div>

  <!-- Filter & Search -->
  <form method="GET" class="flex gap-2 mb-6">
    <input type="text" name="keyword" placeholder="Cari produk..."
      value="<?= htmlspecialchars($keyword) ?>"
      class="p-2 border rounded w-1/3">

    <select name="kategori" class="p-2 border rounded">
      <option value="">Semua Kategori</option>
      <option value="Makanan" <?= $kategori=='Makanan'?'selected':'' ?>>Makanan</option>
      <option value="Minuman" <?= $kategori=='Minuman'?'selected':'' ?>>Minuman</option>
      <option value="Kerajinan" <?= $kategori=='Kerajinan'?'selected':'' ?>>Kerajinan</option>
    </select>

    <button class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Filter</button>
  </form>

  <!-- ✅ Produk List -->
  <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    <?php while($row = $produk->fetch_assoc()): ?>
      <div class="bg-white p-4 rounded-xl shadow hover:shadow-lg transition">
        <img src="uploads/<?= $row['foto'] ?>" class="w-full h-40 object-cover rounded-lg mb-2">
        <h2 class="text-lg font-semibold"><?= $row['nama'] ?></h2>
        <p class="text-gray-600">Rp <?= number_format($row['harga']) ?></p>
        <p class="text-sm text-gray-500 mb-2">Stok: <?= $row['stok'] ?></p>

        <!-- Aksi -->
        <div class="flex flex-wrap gap-2 mt-2">
          <a href="cart.php?add=<?= $row['id'] ?>" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">+ Keranjang</a>
          <a href="favorites.php?add=<?= $row['id'] ?>" class="bg-pink-500 text-white px-3 py-1 rounded hover:bg-pink-600">♥ Favorit</a>
        </div>

        <div class="flex flex-wrap gap-2 mt-2">
          <a href="edit.php?id=<?= $row['id'] ?>" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">✎ Edit</a>
          <a href="delete.php?id=<?= $row['id'] ?>" 
             onclick="return confirm('Yakin ingin hapus produk ini?')" 
             class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">🗑 Hapus</a>
        </div>
      </div>
    <?php endwhile; ?>
  </div>

  <?php if ($produk->num_rows == 0): ?>
    <p class="mt-6 text-gray-500">Tidak ada produk ditemukan.</p>
  <?php endif; ?>
</div>

</body>
</html>
