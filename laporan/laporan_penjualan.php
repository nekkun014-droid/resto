<?php
require "../middleware/auth.php";
auth(['manajer']); // 🔒 CEK AKSES DULU

require "../config/database.php";

$data = mysqli_query($conn, "
    SELECT * FROM tbl_penjualan
    ORDER BY tanggal_penjualan DESC
");
?>

<h3>Laporan Penjualan</h3>

<table border="1">
<tr>
    <th>Tanggal</th>
    <th>Total</th>
    <th>Metode</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= htmlspecialchars($row['tanggal_penjualan']); ?></td>
    <td><?= htmlspecialchars($row['total_penjualan']); ?></td>
    <td><?= htmlspecialchars($row['metode_pembayaran']); ?></td>
</tr>
<?php } ?>

</table>
