<?php
require "../middleware/auth.php";
auth(['kasir']);
require "../config/database.php";
include "../templates/header.php";

$total_penjualan_hari_ini = $conn->query("SELECT COUNT(*) as total FROM tbl_penjualan WHERE tanggal_penjualan = CURDATE()")->fetch_assoc()['total'] ?? 0;
?>

<h2>Dashboard Kasir</h2>

<div style="display: flex; gap: 20px; flex-wrap: wrap;">
    <div style="background: #2196F3; color: white; padding: 20px; border-radius: 8px; min-width: 200px;">
        <h3>Penjualan Hari Ini</h3>
        <p style="font-size: 24px;"><?= $total_penjualan_hari_ini; ?></p>
    </div>
</div>

<h3 style="margin-top: 30px;">Menu Cepat</h3>
<ul>
    <li><a href="../transaksi/penjualan.php">Input Penjualan</a></li>
</ul>

<?php include "../templates/footer.php"; ?>
