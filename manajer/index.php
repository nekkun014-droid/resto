<?php
require "../middleware/auth.php";
auth(['manajer']);
require "../config/database.php";
include "../templates/header.php";

$total_penjualan = $conn->query("SELECT COALESCE(SUM(total_penjualan), 0) as total FROM tbl_penjualan")->fetch_assoc()['total'] ?? 0;
$total_pembelian = $conn->query("SELECT COALESCE(SUM(total_harga), 0) as total FROM tbl_pembelian")->fetch_assoc()['total'] ?? 0;
$penjualan_hari_ini = $conn->query("SELECT COALESCE(SUM(total_penjualan), 0) as total FROM tbl_penjualan WHERE tanggal_penjualan = CURDATE()")->fetch_assoc()['total'] ?? 0;
$transaksi_hari_ini = $conn->query("SELECT COUNT(*) as total FROM tbl_penjualan WHERE tanggal_penjualan = CURDATE()")->fetch_assoc()['total'] ?? 0;
?>

<h2>Dashboard Manajer</h2>

<div style="display: flex; gap: 20px; flex-wrap: wrap;">
    <div style="background: #4CAF50; color: white; padding: 20px; border-radius: 8px; min-width: 200px;">
        <h3>Penjualan Hari Ini</h3>
        <p style="font-size: 24px;">Rp <?= number_format($penjualan_hari_ini, 0, ',', '.'); ?></p>
        <small><?= $transaksi_hari_ini; ?> transaksi</small>
    </div>
    <div style="background: #2196F3; color: white; padding: 20px; border-radius: 8px; min-width: 200px;">
        <h3>Total Penjualan</h3>
        <p style="font-size: 24px;">Rp <?= number_format($total_penjualan, 0, ',', '.'); ?></p>
    </div>
    <div style="background: #f44336; color: white; padding: 20px; border-radius: 8px; min-width: 200px;">
        <h3>Total Pembelian</h3>
        <p style="font-size: 24px;">Rp <?= number_format($total_pembelian, 0, ',', '.'); ?></p>
    </div>
    <div style="background: #9C27B0; color: white; padding: 20px; border-radius: 8px; min-width: 200px;">
        <h3>Laba Kotor</h3>
        <p style="font-size: 24px;">Rp <?= number_format($total_penjualan - $total_pembelian, 0, ',', '.'); ?></p>
    </div>
</div>

<h3 style="margin-top: 30px;">Menu Cepat</h3>
<div style="display: flex; gap: 10px; flex-wrap: wrap;">
    <a href="../laporan/laporan_penjualan.php" style="padding: 10px 20px; background: #333; color: white; text-decoration: none; border-radius: 5px;">Laporan Penjualan</a>
    <a href="../laporan/laporan_pembelian.php" style="padding: 10px 20px; background: #333; color: white; text-decoration: none; border-radius: 5px;">Laporan Pembelian</a>
</div>

<?php include "../templates/footer.php"; ?>
