<?php
require "../middleware/auth.php";
auth(['admin']);

require "../config/database.php";
include "../templates/header.php";

$pesan = "";

// Simpan pembelian
if (isset($_POST['simpan'])) {
    $conn->begin_transaction();
    
    try {
        // Insert pembelian
        $stmt = $conn->prepare("INSERT INTO tbl_pembelian (id_supplier, tanggal_pembelian, total_harga, keterangan) VALUES (?, CURDATE(), ?, ?)");
        $stmt->bind_param("ids", $_POST['id_supplier'], $_POST['total_harga'], $_POST['keterangan']);
        $stmt->execute();
        
        // Update stok bahan baku
        $id_bahan = $_POST['id_bahan'];
        $jumlah = $_POST['jumlah'];
        
        // Get current stok
        $stmt = $conn->prepare("SELECT stok_sisa FROM tbl_bahan_baku WHERE id_bahan = ?");
        $stmt->bind_param("i", $id_bahan);
        $stmt->execute();
        $current = $stmt->get_result()->fetch_assoc();
        $stok_baru = $current['stok_sisa'] + $jumlah;
        
        // Update stok_sisa
        $stmt = $conn->prepare("UPDATE tbl_bahan_baku SET stok_sisa = ? WHERE id_bahan = ?");
        $stmt->bind_param("ii", $stok_baru, $id_bahan);
        $stmt->execute();
        
        // Insert log stok
        $stmt = $conn->prepare("INSERT INTO tbl_stok (id_bahan, tanggal, jumlah_masuk, jumlah_keluar, stok_akhir) VALUES (?, CURDATE(), ?, 0, ?)");
        $stmt->bind_param("iii", $id_bahan, $jumlah, $stok_baru);
        $stmt->execute();
        
        $conn->commit();
        $pesan = "<p style='color: green;'>Pembelian berhasil disimpan!</p>";
    } catch (Exception $e) {
        $conn->rollback();
        $pesan = "<p style='color: red;'>Gagal menyimpan: " . $e->getMessage() . "</p>";
    }
}

$suppliers = $conn->query("SELECT * FROM tbl_supplier ORDER BY nama_supplier");
$bahan = $conn->query("SELECT * FROM tbl_bahan_baku ORDER BY nama_bahan");
$data = $conn->query("SELECT p.*, s.nama_supplier FROM tbl_pembelian p LEFT JOIN tbl_supplier s ON p.id_supplier = s.id_supplier ORDER BY p.tanggal_pembelian DESC, p.id_pembelian DESC LIMIT 50");
?>

<h2>Input Pembelian Bahan</h2>
<?= $pesan; ?>

<form method="post" style="max-width: 500px; margin-bottom: 30px;">
    <label>Supplier</label>
    <select name="id_supplier" required>
        <option value="">-- Pilih Supplier --</option>
        <?php while ($row = $suppliers->fetch_assoc()): ?>
        <option value="<?= $row['id_supplier']; ?>"><?= htmlspecialchars($row['nama_supplier']); ?></option>
        <?php endwhile; ?>
    </select>
    
    <label>Bahan yang Dibeli</label>
    <select name="id_bahan" id="id_bahan" required onchange="updateHarga()">
        <option value="">-- Pilih Bahan --</option>
        <?php while ($row = $bahan->fetch_assoc()): ?>
        <option value="<?= $row['id_bahan']; ?>" data-harga="<?= $row['harga_satuan']; ?>">
            <?= htmlspecialchars($row['nama_bahan']); ?> - Rp <?= number_format($row['harga_satuan'], 0, ',', '.'); ?>/unit
        </option>
        <?php endwhile; ?>
    </select>
    
    <label>Jumlah</label>
    <input type="number" name="jumlah" id="jumlah" min="1" required onchange="updateTotal()">
    
    <label>Total Harga (Rp)</label>
    <input type="number" step="0.01" name="total_harga" id="total_harga" required>
    
    <label>Keterangan</label>
    <textarea name="keterangan" rows="2" style="width:100%; padding:10px;"></textarea>
    
    <button type="submit" name="simpan">Simpan Pembelian</button>
</form>

<script>
function updateHarga() {
    var select = document.getElementById('id_bahan');
    var harga = select.options[select.selectedIndex].dataset.harga || 0;
    updateTotal();
}

function updateTotal() {
    var select = document.getElementById('id_bahan');
    var harga = parseFloat(select.options[select.selectedIndex].dataset.harga) || 0;
    var jumlah = parseInt(document.getElementById('jumlah').value) || 0;
    document.getElementById('total_harga').value = harga * jumlah;
}
</script>

<h3>Riwayat Pembelian</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Tanggal</th>
        <th>Supplier</th>
        <th>Total Harga</th>
        <th>Keterangan</th>
    </tr>
    <?php while ($row = $data->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id_pembelian']; ?></td>
        <td><?= $row['tanggal_pembelian']; ?></td>
        <td><?= htmlspecialchars($row['nama_supplier'] ?? '-'); ?></td>
        <td>Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
        <td><?= htmlspecialchars($row['keterangan'] ?? '-'); ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include "../templates/footer.php"; ?>
