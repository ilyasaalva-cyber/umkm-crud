<?php
include 'functions.php';

$id = $_GET['id'] ?? 0;
if (deleteProduct($id)) {
    header("Location: index.php");
} else {
    echo "Gagal hapus produk!";
}
?>
