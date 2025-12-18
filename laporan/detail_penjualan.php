<?php
require "../middleware/auth.php";
auth(['manajer']);

require "../config/database.php";
include "../templates/header.php";

if (!isset($_GET['id'])) {
    header("Location: laporan_penjualan.php");
    exit;
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT p.*, u.nama_lengkap FROM tbl_penjualan p LEFT JOIN tbl_user u ON p.id_user = u.id_user WHERE p.id_penjualan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$penjualan = $stmt->get_result()->fetch_assoc();

$stmt = $conn->prepare("SELECT d.*, m.nama_menu FROM tbl_detail_penjualan d JOIN tbl_menu m ON d.id_menu = m.id_menu WHERE d.id_penjualan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$details = $stmt->get_result();
?>

<h2>Detail Penjualan #<?= $id; ?></h2>

<a href="laporan_penjualan.php" style="display:inline-block; margin-bottom:20px; color:blue;">&larr; Kembali ke Laporan</a>

<div style="background: #f5f5f5; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
    <p><strong>Tanggal:</strong> <?= $penjualan['tanggal_penjualan']; ?></p>
    <p><strong>Kasir:</strong> <?= htmlspecialchars($penjualan['nama_lengkap'] ?? '-'); ?></p>
    <p><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($penjualan['metode_pembayaran']); ?></p>
</div>

<h3>Item yang Dibeli</h3>
<table>
    <tr>
        <th>No</th>
        <th>Menu</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
    </tr>
    <?php $no = 1; while ($row = $details->fetch_assoc()): ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($row['nama_menu']); ?></td>
        <td><?= $row['jumlah']; ?></td>
        <td>Rp <?= number_format($row['subtotal'], 0, ',', '.'); ?></td>
    </tr>
    <?php endwhile; ?>
    <tr style="font-weight: bold; background: #e3f2fd;">
        <td colspan="3">TOTAL</td>
        <td>Rp <?= number_format($penjualan['total_penjualan'], 0, ',', '.'); ?></td>
    </tr>
</table>

<?php include "../templates/footer.php"; ?>
