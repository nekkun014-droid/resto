<?php
require "../middleware/auth.php";
auth(['kasir']); // 🔒 KASIR ONLY

require "../config/database.php";

if (isset($_POST['simpan'])) {
    $stmt = $conn->prepare("
        INSERT INTO tbl_penjualan
        (tanggal_penjualan, total_penjualan, metode_pembayaran, id_user)
        VALUES (CURDATE(), ?, ?, ?)
    ");

    $stmt->bind_param(
        "isi",
        $_POST['total'],
        $_POST['metode'],
        $_SESSION['user_id']
    );

    $stmt->execute();
}
