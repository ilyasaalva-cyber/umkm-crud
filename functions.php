<?php
include 'db.php';

function getProducts($keyword = '', $kategori = '') {
    global $conn;
    $sql = "SELECT * FROM produk WHERE 1=1";
    if ($keyword) $sql .= " AND nama LIKE '%$keyword%'";
    if ($kategori) $sql .= " AND kategori = '$kategori'";
    return $conn->query($sql);
}

function addProduct($data, $file) {
    global $conn;
    $nama = $conn->real_escape_string($data['nama']);
    $harga = (int)$data['harga'];
    $kategori = $conn->real_escape_string($data['kategori']);
    $stok = (int)$data['stok'];

    $foto = '';
    if ($file['foto']['name']) {
        $foto = time() . "_" . basename($file['foto']['name']);
        move_uploaded_file($file['foto']['tmp_name'], "uploads/".$foto);
    }

    $sql = "INSERT INTO produk (nama, harga, kategori, stok, foto) 
            VALUES ('$nama', '$harga', '$kategori', '$stok', '$foto')";
    return $conn->query($sql);
}

function deleteProduct($id) {
    global $conn;
    return $conn->query("DELETE FROM produk WHERE id=$id");
}
?>
