<?php
require "../middleware/auth.php";
auth(['admin']);

require "../config/database.php";
include "../templates/header.php";

$pesan = "";

// Simpan stok masuk/keluar
if (isset($_POST['simpan'])) {
    $id_bahan = $_POST['id_bahan'];
    $jumlah = $_POST['jumlah'];
    $tipe = $_POST['tipe'];
    
    // Get current stok
    $stmt = $conn->prepare("SELECT stok_sisa FROM tbl_bahan_baku WHERE id_bahan = ?");
    $stmt->bind_param("i", $id_bahan);
    $stmt->execute();
    $current = $stmt->get_result()->fetch_assoc();
    
    if ($tipe == 'masuk') {
        $stok_baru = $current['stok_sisa'] + $jumlah;
        $jumlah_masuk = $jumlah;
        $jumlah_keluar = 0;
    } else {
        if ($jumlah > $current['stok_sisa']) {
            $pesan = "<p style='color: red;'>Stok tidak mencukupi!</p>";
        } else {
            $stok_baru = $current['stok_sisa'] - $jumlah;
            $jumlah_masuk = 0;
            $jumlah_keluar = $jumlah;
        }
    }
    
    if (empty($pesan)) {
        // Update stok_sisa
        $stmt = $conn->prepare("UPDATE tbl_bahan_baku SET stok_sisa = ? WHERE id_bahan = ?");
        $stmt->bind_param("ii", $stok_baru, $id_bahan);
        $stmt->execute();
        
        // Insert log stok
        $stmt = $conn->prepare("INSERT INTO tbl_stok (id_bahan, tanggal, jumlah_masuk, jumlah_keluar, stok_akhir) VALUES (?, CURDATE(), ?, ?, ?)");
        $stmt->bind_param("iiii", $id_bahan, $jumlah_masuk, $jumlah_keluar, $stok_baru);
        $stmt->execute();
        
        $pesan = "<p style='color: green;'>Stok berhasil diupdate!</p>";
    }
}

$bahan = $conn->query("SELECT * FROM tbl_bahan_baku ORDER BY nama_bahan");
$data = $conn->query("SELECT s.*, b.nama_bahan FROM tbl_stok s JOIN tbl_bahan_baku b ON s.id_bahan = b.id_bahan ORDER BY s.tanggal DESC, s.id_stok DESC LIMIT 50");
?>

<h2>Manajemen Stok</h2>
<?= $pesan; ?>

<form method="post" style="max-width: 500px; margin-bottom: 30px;">
    <label>Pilih Bahan</label>
    <select name="id_bahan" required>
        <option value="">-- Pilih Bahan --</option>
        <?php while ($row = $bahan->fetch_assoc()): ?>
        <option value="<?= $row['id_bahan']; ?>">
            <?= htmlspecialchars($row['nama_bahan']); ?> (Stok: <?= $row['stok_sisa']; ?>)
        </option>
        <?php endwhile; ?>
    </select>
    
    <label>Tipe</label>
    <select name="tipe" required>
        <option value="masuk">Stok Masuk</option>
        <option value="keluar">Stok Keluar</option>
    </select>
    
    <label>Jumlah</label>
    <input type="number" name="jumlah" min="1" required>
    
    <button type="submit" name="simpan">Simpan</button>
</form>

<h3>Riwayat Stok</h3>
<table>
    <tr>
        <th>Tanggal</th>
        <th>Bahan</th>
        <th>Masuk</th>
        <th>Keluar</th>
        <th>Stok Akhir</th>
    </tr>
    <?php while ($row = $data->fetch_assoc()): ?>
    <tr>
        <td><?= $row['tanggal']; ?></td>
        <td><?= htmlspecialchars($row['nama_bahan']); ?></td>
        <td style="color: green;"><?= $row['jumlah_masuk'] ?: '-'; ?></td>
        <td style="color: red;"><?= $row['jumlah_keluar'] ?: '-'; ?></td>
        <td><?= $row['stok_akhir']; ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include "../templates/footer.php"; ?>
