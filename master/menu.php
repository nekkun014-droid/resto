<?php
require "../middleware/auth.php";
auth(['admin']);

require "../config/database.php";
include "../templates/header.php";

$pesan = "";

// Hapus
if (isset($_GET['hapus'])) {
    $stmt = $conn->prepare("DELETE FROM tbl_menu WHERE id_menu = ?");
    $stmt->bind_param("i", $_GET['hapus']);
    if ($stmt->execute()) {
        $pesan = "<p style='color: green;'>Menu berhasil dihapus!</p>";
    }
}

// Simpan / Update
if (isset($_POST['simpan'])) {
    $id_bahan = !empty($_POST['id_bahan']) ? $_POST['id_bahan'] : null;
    
    if (!empty($_POST['id_menu'])) {
        $stmt = $conn->prepare("UPDATE tbl_menu SET nama_menu=?, kategori=?, harga_jual=?, id_bahan=? WHERE id_menu=?");
        $stmt->bind_param("ssdii", $_POST['nama_menu'], $_POST['kategori'], $_POST['harga_jual'], $id_bahan, $_POST['id_menu']);
        $pesan = "<p style='color: green;'>Menu berhasil diupdate!</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO tbl_menu (nama_menu, kategori, harga_jual, id_bahan) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssdi", $_POST['nama_menu'], $_POST['kategori'], $_POST['harga_jual'], $id_bahan);
        $pesan = "<p style='color: green;'>Menu berhasil ditambahkan!</p>";
    }
    $stmt->execute();
}

// Edit
$edit = ['id_menu' => '', 'nama_menu' => '', 'kategori' => '', 'harga_jual' => '', 'id_bahan' => ''];
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM tbl_menu WHERE id_menu = ?");
    $stmt->bind_param("i", $_GET['edit']);
    $stmt->execute();
    $edit = $stmt->get_result()->fetch_assoc();
}

$bahan = $conn->query("SELECT * FROM tbl_bahan_baku ORDER BY nama_bahan");
$menus = $conn->query("SELECT m.*, b.nama_bahan FROM tbl_menu m LEFT JOIN tbl_bahan_baku b ON m.id_bahan = b.id_bahan ORDER BY m.id_menu DESC");
?>

<h2>Master Menu</h2>
<?= $pesan; ?>

<form method="post" style="max-width: 500px; margin-bottom: 30px;">
    <input type="hidden" name="id_menu" value="<?= $edit['id_menu']; ?>">
    
    <label>Nama Menu</label>
    <input type="text" name="nama_menu" value="<?= htmlspecialchars($edit['nama_menu']); ?>" required>
    
    <label>Kategori</label>
    <select name="kategori" required>
        <option value="">-- Pilih Kategori --</option>
        <option value="Makanan" <?= $edit['kategori'] == 'Makanan' ? 'selected' : ''; ?>>Makanan</option>
        <option value="Minuman" <?= $edit['kategori'] == 'Minuman' ? 'selected' : ''; ?>>Minuman</option>
        <option value="Snack" <?= $edit['kategori'] == 'Snack' ? 'selected' : ''; ?>>Snack</option>
    </select>
    
    <label>Harga Jual (Rp)</label>
    <input type="number" step="0.01" name="harga_jual" value="<?= $edit['harga_jual']; ?>" required>
    
    <label>Bahan Baku Utama</label>
    <select name="id_bahan">
        <option value="">-- Pilih Bahan (Opsional) --</option>
        <?php while ($row = $bahan->fetch_assoc()): ?>
        <option value="<?= $row['id_bahan']; ?>" <?= $edit['id_bahan'] == $row['id_bahan'] ? 'selected' : ''; ?>>
            <?= htmlspecialchars($row['nama_bahan']); ?>
        </option>
        <?php endwhile; ?>
    </select>
    
    <button type="submit" name="simpan"><?= $edit['id_menu'] ? 'Update' : 'Simpan'; ?> Menu</button>
    <?php if ($edit['id_menu']): ?>
        <a href="menu.php" style="display:inline-block; padding:10px 20px; background:#666; color:white; text-decoration:none; margin-top:10px;">Batal</a>
    <?php endif; ?>
</form>

<h3>Daftar Menu</h3>
<table>
    <tr>
        <th>ID</th>
        <th>Nama Menu</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Bahan Utama</th>
        <th>Aksi</th>
    </tr>
    <?php while ($row = $menus->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id_menu']; ?></td>
        <td><?= htmlspecialchars($row['nama_menu']); ?></td>
        <td><?= htmlspecialchars($row['kategori']); ?></td>
        <td>Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?></td>
        <td><?= htmlspecialchars($row['nama_bahan'] ?? '-'); ?></td>
        <td>
            <a href="?edit=<?= $row['id_menu']; ?>" style="color:blue;">Edit</a> |
            <a href="?hapus=<?= $row['id_menu']; ?>" style="color:red;" onclick="return confirm('Yakin hapus?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include "../templates/footer.php"; ?>
