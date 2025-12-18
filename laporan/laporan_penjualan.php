<?php
require "../middleware/auth.php";
auth(['manajer']);

require "../config/database.php";
include "../templates/header.php";

// Filter tanggal
$tgl_awal = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');

$stmt = $conn->prepare("
    SELECT p.*, u.nama_lengkap 
    FROM tbl_penjualan p 
    LEFT JOIN tbl_user u ON p.id_user = u.id_user
    WHERE p.tanggal_penjualan BETWEEN ? AND ?
    ORDER BY p.tanggal_penjualan DESC, p.id_penjualan DESC
");
$stmt->bind_param("ss", $tgl_awal, $tgl_akhir);
$stmt->execute();
$data = $stmt->get_result();

$stmt = $conn->prepare("SELECT COALESCE(SUM(total_penjualan), 0) as total FROM tbl_penjualan WHERE tanggal_penjualan BETWEEN ? AND ?");
$stmt->bind_param("ss", $tgl_awal, $tgl_akhir);
$stmt->execute();
$total_semua = $stmt->get_result()->fetch_assoc()['total'];
?>

<h2>Laporan Penjualan</h2>

<form method="get" style="display: flex; gap: 10px; align-items: center; margin-bottom: 20px; flex-wrap: wrap;">
    <label>Dari:</label>
    <input type="date" name="tgl_awal" value="<?= $tgl_awal; ?>" style="width: auto;">
    <label>Sampai:</label>
    <input type="date" name="tgl_akhir" value="<?= $tgl_akhir; ?>" style="width: auto;">
    <button type="submit">Filter</button>
</form>

<div style="background: #e3f2fd; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
    <strong>Total Penjualan (<?= $tgl_awal; ?> s/d <?= $tgl_akhir; ?>):</strong> Rp <?= number_format($total_semua, 0, ',', '.'); ?>
</div>

<table>
    <tr>
        <th>No</th>
        <th>ID</th>
        <th>Tanggal</th>
        <th>Total</th>
        <th>Metode</th>
        <th>Kasir</th>
        <th>Detail</th>
    </tr>
    <?php $no = 1; while ($row = $data->fetch_assoc()): ?>
    <tr>
        <td><?= $no++; ?></td>
        <td>#<?= $row['id_penjualan']; ?></td>
        <td><?= $row['tanggal_penjualan']; ?></td>
        <td>Rp <?= number_format($row['total_penjualan'], 0, ',', '.'); ?></td>
        <td><?= htmlspecialchars($row['metode_pembayaran']); ?></td>
        <td><?= htmlspecialchars($row['nama_lengkap'] ?? '-'); ?></td>
        <td><a href="detail_penjualan.php?id=<?= $row['id_penjualan']; ?>" style="color:blue;">Lihat</a></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include "../templates/footer.php"; ?>
