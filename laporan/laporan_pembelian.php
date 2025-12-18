<?php
require "../middleware/auth.php";
auth(['manajer']);

require "../config/database.php";
include "../templates/header.php";

// Filter tanggal
$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');

$stmt = $conn->prepare("
    SELECT p.*, s.nama_supplier 
    FROM tbl_pembelian p 
    LEFT JOIN tbl_supplier s ON p.id_supplier = s.id_supplier
    WHERE p.tanggal_pembelian BETWEEN ? AND ?
    ORDER BY p.tanggal_pembelian DESC, p.id_pembelian DESC
");
$stmt->bind_param("ss", $tgl_awal, $tgl_akhir);
$stmt->execute();
$data = $stmt->get_result();

$stmt = $conn->prepare("SELECT COALESCE(SUM(total_harga), 0) as total FROM tbl_pembelian WHERE tanggal_pembelian BETWEEN ? AND ?");
$stmt->bind_param("ss", $tgl_awal, $tgl_akhir);
$stmt->execute();
$total_semua = $stmt->get_result()->fetch_assoc()['total'];
?>

<h2>Laporan Pembelian</h2>

<form method="get" style="display: flex; gap: 10px; align-items: center; margin-bottom: 20px; flex-wrap: wrap;">
    <label>Dari:</label>
    <input type="date" name="tgl_awal" value="<?= $tgl_awal; ?>" style="width: auto;">
    <label>Sampai:</label>
    <input type="date" name="tgl_akhir" value="<?= $tgl_akhir; ?>" style="width: auto;">
    <button type="submit">Filter</button>
</form>

<div style="background: #ffebee; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
    <strong>Total Pembelian (<?= $tgl_awal; ?> s/d <?= $tgl_akhir; ?>):</strong> Rp <?= number_format($total_semua, 0, ',', '.'); ?>
</div>

<table>
    <tr>
        <th>No</th>
        <th>ID</th>
        <th>Tanggal</th>
        <th>Supplier</th>
        <th>Total</th>
        <th>Keterangan</th>
    </tr>
    <?php $no = 1; while ($row = $data->fetch_assoc()): ?>
    <tr>
        <td><?= $no++; ?></td>
        <td>#<?= $row['id_pembelian']; ?></td>
        <td><?= $row['tanggal_pembelian']; ?></td>
        <td><?= htmlspecialchars($row['nama_supplier'] ?? '-'); ?></td>
        <td>Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
        <td><?= htmlspecialchars($row['keterangan'] ?? '-'); ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include "../templates/footer.php"; ?>
