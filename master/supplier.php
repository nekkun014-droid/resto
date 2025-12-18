<?php
require "../middleware/auth.php";
auth(['admin']);

require "../config/database.php";
include "../templates/header.php";

$pesan = "";

// Hapus
if (isset($_GET['hapus'])) {
    $stmt = $conn->prepare("DELETE FROM tbl_supplier WHERE id_supplier = ?");
    $stmt->bind_param("i", $_GET['hapus']);
    if ($stmt->execute()) {
        $pesan = "<p style='color: green;'>Supplier berhasil dihapus!</p>";
    }
}

// Simpan / Update
if (isset($_POST['simpan'])) {
    if (!empty($_POST['id_supplier'])) {
        $stmt = $conn->prepare("UPDATE tbl_supplier SET nama_supplier=?, kontak=?, alamat=? WHERE id_supplier=?");
        $stmt->bind_param("sssi", $_POST['nama_supplier'], $_POST['kontak'], $_POST['alamat'], $_POST['id_supplier']);
        $pesan = "<p style='color: green;'>Supplier berhasil diupdate!</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO tbl_supplier (nama_supplier, kontak, alamat) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $_POST['nama_supplier'], $_POST['kontak'], $_POST['alamat']);
        $pesan = "<p style='color: green;'>Supplier berhasil ditambahkan!</p>";
    }
    $stmt->execute();
}

// Edit
$edit = ['id_supplier' => '', 'nama_supplier' => '', 'kontak' => '', 'alamat' => ''];
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM tbl_supplier WHERE id_supplier = ?");
    $stmt->bind_param("i", $_GET['edit']);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

$data = $conn->query("SELECT * FROM tbl_supplier ORDER BY id_supplier DESC");
?>

<h2>Master Supplier</h2>
<?= $pesan; ?>

<form method="post" style="max-width: 500px; margin-bottom: 30px;">
    <input type="hidden" name="id_supplier" value="<?= $edit['id_supplier']; ?>">
    
    <label>Nama Supplier</label>
    <input type="text" name="nama_supplier" value="<?= htmlspecialchars($edit['nama_supplier']); ?>" required>
    
    <label>Kontak</label>
    <input type="text" name="kontak" value="<?= htmlspecialchars($edit['kontak']); ?>" placeholder="No. Telepon">
    
    <label>Alamat</label>
    <textarea name="alamat" rows="3" style="width:100%; padding:10px;"><?= htmlspecialchars($edit['alamat']); ?></textarea>
    
    <button type="submit" name="simpan"><?= $edit['id_supplier'] ? 'Update' : 'Simpan'; ?> Supplier</button>
    <?php if ($edit['id_supplier']): ?>
        <a href="supplier.php" style="display:inline-block; padding:10px 20px; background:#666; color:white; text-decoration:none; margin-top:10px;">Batal</a>
    <?php endif; ?>
</form>

<h3>Daftar Supplier</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Nama Supplier</th>
        <th>Kontak</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = $data->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id_supplier']; ?></td>
        <td><?= htmlspecialchars($row['nama_supplier']); ?></td>
        <td><?= htmlspecialchars($row['kontak']); ?></td>
        <td><?= htmlspecialchars($row['alamat']); ?></td>
        <td>
            <a href="?edit=<?= $row['id_supplier']; ?>" style="color:blue;">Edit</a> |
            <a href="?hapus=<?= $row['id_supplier']; ?>" style="color:red;" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include "../templates/footer.php"; ?>
