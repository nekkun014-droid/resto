<?php
require "../middleware/auth.php";
auth(['admin']); // 🔒 ADMIN ONLY

require "../config/database.php";

if (isset($_POST['simpan'])) {
    $stmt = $conn->prepare("
        INSERT INTO tbl_menu (nama_menu, kategori, harga_jual, id_bahan)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "ssii",
        $_POST['nama_menu'],
        $_POST['kategori'],
        $_POST['harga_jual'],
        $_POST['id_bahan']
    );
    $stmt->execute();
}
?>

<form method="post">
    <input type="text" name="nama_menu" placeholder="Nama Menu" required>
    <input type="text" name="kategori" placeholder="Kategori" required>
    <input type="number" name="harga_jual" required>
    <input type="number" name="id_bahan" required>
    <button type="submit" name="simpan">Simpan</button
