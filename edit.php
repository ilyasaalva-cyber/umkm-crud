<?php
include 'functions.php';

$id = $_GET['id'] ?? 0;
$produk = $conn->query("SELECT * FROM produk WHERE id=$id")->fetch_assoc();

if (!$produk) {
    die("Produk tidak ditemukan");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];

    $foto = $produk['foto'];
    if ($_FILES['foto']['name']) {
        $foto = time() . "_" . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/".$foto);
    }

    $sql = "UPDATE produk SET nama='$nama', harga='$harga', kategori='$kategori', stok='$stok', foto='$foto' WHERE id=$id";
    if ($conn->query($sql)) {
        header("Location: index.php");
    } else {
        echo "Gagal update produk!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Produk</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold mb-4">Edit Produk</h1>

  <form method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow w-1/2">
    <label class="block mb-2 font-semibold">Nama Produk</label>
    <input type="text" name="nama" value="<?= $produk['nama'] ?>" class="border p-2 rounded w-full mb-4" required>

    <label class="block mb-2 font-semibold">Harga</label>
    <input type="number" name="harga" value="<?= $produk['harga'] ?>" class="border p-2 rounded w-full mb-4" required>

    <label class="block mb-2 font-semibold">Kategori</label>
    <select name="kategori" class="border p-2 rounded w-full mb-4" required>
      <option value="Makanan" <?= $produk['kategori']=='Makanan'?'selected':'' ?>>Makanan</option>
      <option value="Minuman" <?= $produk['kategori']=='Minuman'?'selected':'' ?>>Minuman</option>
      <option value="Kerajinan" <?= $produk['kategori']=='Kerajinan'?'selected':'' ?>>Kerajinan</option>
    </select>

    <label class="block mb-2 font-semibold">Stok</label>
    <input type="number" name="stok" value="<?= $produk['stok'] ?>" class="border p-2 rounded w-full mb-4" required>

    <label class="block mb-2 font-semibold">Foto Produk (kosongkan jika tidak diubah)</label>
    <input type="file" name="foto" class="border p-2 rounded w-full mb-4">
    <img src="uploads/<?= $produk['foto'] ?>" class="w-32 h-32 object-cover mb-4">

    <div class="flex gap-4">
      <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
      <a href="index.php" class="bg-gray-500 text-white px-4 py-2 rounded">Batal</a>
    </div>
  </form>
</div>
</body>
</html>
