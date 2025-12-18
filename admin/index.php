<?php
require "../middleware/auth.php";
auth(['admin']);
require "../config/database.php";
include "../templates/header.php";

$total_menu = $conn->query("SELECT COUNT(*) as total FROM tbl_menu")->fetch_assoc()['total'] ?? 0;
$total_bahan = $conn->query("SELECT COUNT(*) as total FROM tbl_bahan_baku")->fetch_assoc()['total'] ?? 0;
$total_supplier = $conn->query("SELECT COUNT(*) as total FROM tbl_supplier")->fetch_assoc()['total'] ?? 0;
$stok_rendah = $conn->query("SELECT COUNT(*) as total FROM tbl_bahan_baku WHERE stok_sisa < 10")->fetch_assoc()['total'] ?? 0;
?>

<h2>Dashboard Admin</h2>

<div style="display: flex; gap: 20px; flex-wrap: wrap;">
    <div style="background: #4CAF50; color: white; padding: 20px; border-radius: 8px; min-width: 180px;">
        <h3>Total Menu</h3>
        <p style="font-size: 28px;"><?= $total_menu; ?></p>
    </div>
    <div style="background: #2196F3; color: white; padding: 20px; border-radius: 8px; min-width: 180px;">
        <h3>Bahan Baku</h3>
        <p style="font-size: 28px;"><?= $total_bahan; ?></p>
    </div>
    <div style="background: #FF9800; color: white; padding: 20px; border-radius: 8px; min-width: 180px;">
        <h3>Supplier</h3>
        <p style="font-size: 28px;"><?= $total_supplier; ?></p>
    </div>
    <div style="background: <?= $stok_rendah > 0 ? '#f44336' : '#9E9E9E'; ?>; color: white; padding: 20px; border-radius: 8px; min-width: 180px;">
        <h3>Stok Rendah</h3>
        <p style="font-size: 28px;"><?= $stok_rendah; ?></p>
    </div>
</div>

<h3 style="margin-top: 30px;">Menu Cepat</h3>
<div style="display: flex; gap: 10px; flex-wrap: wrap;">
    <a href="../master/menu.php" style="padding: 10px 20px; background: #333; color: white; text-decoration: none; border-radius: 5px;">Kelola Menu</a>
    <a href="../master/bahan_baku.php" style="padding: 10px 20px; background: #333; color: white; text-decoration: none; border-radius: 5px;">Kelola Bahan</a>
    <a href="../master/supplier.php" style="padding: 10px 20px; background: #333; color: white; text-decoration: none; border-radius: 5px;">Kelola Supplier</a>
    <a href="../master/stok.php" style="padding: 10px 20px; background: #333; color: white; text-decoration: none; border-radius: 5px;">Kelola Stok</a>
    <a href="../transaksi/pembelian.php" style="padding: 10px 20px; background: #333; color: white; text-decoration: none; border-radius: 5px;">Input Pembelian</a>
</div>

<?php include "../templates/footer.php"; ?>
