<?php
require "../middleware/auth.php";
auth(['admin']);

require "../config/database.php";
include "../templates/header.php";

$pesan = "";

// Hapus
if (isset($_GET['hapus'])) {
    $stmt = $conn->prepare("DELETE FROM tbl_bahan_baku WHERE id_bahan = ?");
    $stmt->bind_param("i", $_GET['hapus']);
    if ($stmt->execute()) {
        $pesan = "<p style='color: green;'>Bahan baku berhasil dihapus!</p>";
    }
}

// Simpan / Update
if (isset($_POST['simpan'])) {
    if (!empty($_POST['id_bahan'])) {
        $stmt = $conn->prepare("UPDATE tbl_bahan_baku SET nama_bahan=?, stok_awal=?, stok_sisa=?, harga_satuan=?, id_supplier=? WHERE id_bahan=?");
        $stmt->bind_param("siidii", $_POST['nama_bahan'], $_POST['stok_awal'], $_POST['stok_sisa'], $_POST['harga_satuan'], $_POST['id_supplier'], $_POST['id_bahan']);
        $pesan = "<p style='color: green;'>Bahan baku berhasil diupdate!</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO tbl_bahan_baku (nama_bahan, stok_awal, stok_sisa, harga_satuan, id_supplier) VALUES (?, ?, ?, ?, ?)");
        $stok = $_POST['stok_awal'];
        $stmt->bind_param("siidi", $_POST['nama_bahan'], $stok, $stok, $_POST['harga_satuan'], $_POST['id_supplier']);
        $pesan = "<p style='color: green;'>Bahan baku berhasil ditambahkan!</p>";
    }
    $stmt->execute();
}

// Edit
$edit = ['id_bahan' => '', 'nama_bahan' => '', 'stok_awal' => '', 'stok_sisa' => '', 'harga_satuan' => '', 'id_supplier' => ''];
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM tbl_bahan_baku WHERE id_bahan = ?");
    $stmt->bind_param("i", $_GET['edit']);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

$suppliers = $conn->query("SELECT * FROM tbl_supplier ORDER BY nama_supplier");
$data = $conn->query("SELECT b.*, s.nama_supplier FROM tbl_bahan_baku b LEFT JOIN tbl_supplier s ON b.id_supplier = s.id_supplier ORDER BY b.id_bahan DESC");
?>

<h2>Master Bahan Baku</h2>
<?= $pesan; ?>

<form method="post" style="max-width: 500px; margin-bottom: 30px;">
    <input type="hidden" name="id_bahan" value="<?= $edit['id_bahan']; ?>">
    
    <label>Nama Bahan</label>
    <input type="text" name="nama_bahan" value="<?= htmlspecialchars($edit['nama_bahan']); ?>" required>
    
    <label>Stok Awal</label>
    <input type="number" name="stok_awal" value="<?= $edit['stok_awal']; ?>" required>
    
    <?php if ($edit['id_bahan']): ?>
    <label>Stok Sisa</label>
    <input type="number" name="stok_sisa" value="<?= $edit['stok_sisa']; ?>">
    <?php endif; ?>
    
    <label>Harga Satuan (Rp)</label>
    <input type="number" step="0.01" name="harga_satuan" value="<?= $edit['harga_satuan']; ?>" required>
    
    <label>Supplier</label>
    <select name="id_supplier">
        <option value="">-- Pilih Supplier --</option>
        <?php while ($sup = $suppliers->fetch_assoc()): ?>
        <option value="<?= $sup['id_supplier']; ?>" <?= $edit['id_supplier'] == $sup['id_supplier'] ? 'selected' : ''; ?>>
            <?= htmlspecialchars($sup['nama_supplier']); ?>
        </option>
        <?php endwhile; ?>
    </select>
    
    <button type="submit" name="simpan"><?= $edit['id_bahan'] ? 'Update' : 'Simpan'; ?></button>
    <?php if ($edit['id_bahan']): ?>
        <a href="bahan_baku.php" style="display:inline-block; padding:10px 20px; background:#666; color:white; text-decoration:none; margin-top:10px;">Batal</a>
    <?php endif; ?>
</form>

<h3>Daftar Bahan Baku</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Nama Bahan</th>
        <th>Stok Awal</th>
        <th>Stok Sisa</th>
        <th>Harga Satuan</th>
        <th>Supplier</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = $data->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id_bahan']; ?></td>
        <td><?= htmlspecialchars($row['nama_bahan']); ?></td>
        <td><?= $row['stok_awal']; ?></td>
        <td><?= $row['stok_sisa']; ?></td>
        <td>Rp <?= number_format($row['harga_satuan'], 0, ',', '.'); ?></td>
        <td><?= htmlspecialchars($row['nama_supplier'] ?? '-'); ?></td>
        <td>
            <a href="?edit=<?= $row['id_bahan']; ?>" style="color:blue;">Edit</a> |
            <a href="?hapus=<?= $row['id_bahan']; ?>" style="color:red;" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include "../templates/footer.php"; ?>
