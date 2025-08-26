<?php
include 'functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (addProduct($_POST, $_FILES)) {
        header("Location: index.php");
    } else {
        echo "Gagal menambah produk!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Tambah Produk</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Tambah Produk</h1>

  <form method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow w-1/2">
    <label class="block mb-2 font-semibold">Nama Produk</label>
    <input type="text" name="nama" class="border p-2 rounded w-full mb-4" required>

    <label class="block mb-2 font-semibold">Harga</label>
    <input type="number" name="harga" class="border p-2 rounded w-full mb-4" required>

    <label class="block mb-2 font-semibold">Kategori</label>
    <select name="kategori" class="border p-2 rounded w-full mb-4" required>
      <option value="">Pilih Kategori</option>
      <option value="Makanan">Makanan</option>
      <option value="Minuman">Minuman</option>
      <option value="Kerajinan">Kerajinan</option>
    </select>

    <label class="block mb-2 font-semibold">Stok</label>
    <input type="number" name="stok" class="border p-2 rounded w-full mb-4" required>

    <label class="block mb-2 font-semibold">Foto</label>
    <input type="file" name="foto" class="border p-2 rounded w-full mb-4">

    <div class="flex gap-4">
      <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
      <a href="index.php" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
    </div>
  </form>
</div>
</body>
</html>
