<?php
session_start();
include 'functions.php';

if (!isset($_SESSION['favorites'])) $_SESSION['favorites'] = [];

if (isset($_GET['add'])) {
    $_SESSION['favorites'][] = $_GET['add'];
    header("Location: favorites.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Favorit</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-gray-100">
  <h1 class="text-2xl font-bold mb-4">Favorit Saya</h1>
  <ul class="bg-white p-4 rounded shadow">
    <?php foreach ($_SESSION['favorites'] as $id): 
      $p = $conn->query("SELECT * FROM produk WHERE id=$id")->fetch_assoc(); ?>
      <li class="border-b py-2"><?= $p['nama'] ?> - Rp <?= number_format($p['harga']) ?></li>
    <?php endforeach; ?>
  </ul>
  <a href="index.php" class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded">Kembali</a>
</body>
</html>
