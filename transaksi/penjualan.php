<?php
require "../middleware/auth.php";
auth(['kasir']);

require "../config/database.php";
include "../templates/header.php";

$pesan = "";

// Get user_id from tbl_user
$user_id = null;
$stmt = $conn->prepare("SELECT id_user FROM tbl_user WHERE username = ?");
$stmt->bind_param("s", $_SESSION['username']);
$stmt->execute();
$user_result = $stmt->get_result()->fetch_assoc();
if ($user_result) {
    $user_id = $user_result['id_user'];
}

// Proses penjualan
if (isset($_POST['simpan']) && isset($_POST['items'])) {
    $conn->begin_transaction();
    
    try {
        $items = json_decode($_POST['items'], true);
        $total = 0;
        
        foreach ($items as $item) {
            $total += $item['subtotal'];
        }
        
        // Insert penjualan
        $stmt = $conn->prepare("INSERT INTO tbl_penjualan (tanggal_penjualan, total_penjualan, metode_pembayaran, id_user) VALUES (CURDATE(), ?, ?, ?)");
        $stmt->bind_param("dsi", $total, $_POST['metode'], $user_id);
        $stmt->execute();
        $id_penjualan = $conn->insert_id;
        
        // Insert detail penjualan
        foreach ($items as $item) {
            $stmt = $conn->prepare("INSERT INTO tbl_detail_penjualan (id_penjualan, id_menu, jumlah, subtotal) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiid", $id_penjualan, $item['id_menu'], $item['jumlah'], $item['subtotal']);
            $stmt->execute();
        }
        
        $conn->commit();
        $pesan = "<p style='color: green;'>Penjualan #$id_penjualan berhasil disimpan! Total: Rp " . number_format($total, 0, ',', '.') . "</p>";
    } catch (Exception $e) {
        $conn->rollback();
        $pesan = "<p style='color: red;'>Gagal: " . $e->getMessage() . "</p>";
    }
}

$menus = $conn->query("SELECT * FROM tbl_menu ORDER BY kategori, nama_menu");
?>

<h2>Kasir - Point of Sale</h2>
<?= $pesan; ?>

<div style="display: flex; gap: 20px; flex-wrap: wrap;">
    <!-- Menu List -->
    <div style="flex: 1; min-width: 300px;">
        <h3>Pilih Menu</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px;">
            <?php while ($row = $menus->fetch_assoc()): ?>
            <div onclick="addItem(<?= $row['id_menu']; ?>, '<?= htmlspecialchars($row['nama_menu'], ENT_QUOTES); ?>', <?= $row['harga_jual']; ?>)" 
                 style="background: #f5f5f5; padding: 15px; border-radius: 8px; cursor: pointer; text-align: center; border: 2px solid #ddd;">
                <strong><?= htmlspecialchars($row['nama_menu']); ?></strong><br>
                <small style="color: #666;"><?= $row['kategori']; ?></small><br>
                <span style="color: #4CAF50; font-weight: bold;">Rp <?= number_format($row['harga_jual'], 0, ',', '.'); ?></span>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    
    <!-- Cart -->
    <div style="flex: 1; min-width: 300px;">
        <h3>Keranjang</h3>
        <form method="post" id="formPenjualan">
            <table id="cartTable">
                <tr>
                    <th>Menu</th>
                    <th>Harga</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </table>
            
            <div style="margin-top: 20px; padding: 15px; background: #e3f2fd; border-radius: 8px;">
                <h3>Total: <span id="grandTotal">Rp 0</span></h3>
            </div>
            
            <input type="hidden" name="items" id="itemsInput">
            
            <label style="margin-top: 15px; display: block;">Metode Pembayaran</label>
            <select name="metode" required>
                <option value="">-- Pilih --</option>
                <option value="Tunai">Tunai</option>
                <option value="Debit">Debit</option>
                <option value="QRIS">QRIS</option>
            </select>
            
            <button type="submit" name="simpan" onclick="return prepareSubmit()">Proses Pembayaran</button>
            <button type="button" onclick="clearCart()" style="background: #f44336;">Hapus Semua</button>
        </form>
    </div>
</div>

<script>
let cart = [];

function addItem(id, nama, harga) {
    const existing = cart.find(item => item.id_menu === id);
    if (existing) {
        existing.jumlah++;
        existing.subtotal = existing.jumlah * existing.harga;
    } else {
        cart.push({ id_menu: id, nama: nama, harga: harga, jumlah: 1, subtotal: harga });
    }
    renderCart();
}

function removeItem(id) {
    cart = cart.filter(item => item.id_menu !== id);
    renderCart();
}

function updateQty(id, qty) {
    const item = cart.find(item => item.id_menu === id);
    if (item) {
        item.jumlah = parseInt(qty) || 1;
        item.subtotal = item.jumlah * item.harga;
    }
    renderCart();
}

function renderCart() {
    const table = document.getElementById('cartTable');
    let html = '<tr><th>Menu</th><th>Harga</th><th>Qty</th><th>Subtotal</th><th></th></tr>';
    let total = 0;
    
    cart.forEach(item => {
        total += item.subtotal;
        html += `<tr>
            <td>${item.nama}</td>
            <td>Rp ${item.harga.toLocaleString('id')}</td>
            <td><input type="number" value="${item.jumlah}" min="1" style="width:60px" onchange="updateQty(${item.id_menu}, this.value)"></td>
            <td>Rp ${item.subtotal.toLocaleString('id')}</td>
            <td><a href="#" onclick="removeItem(${item.id_menu}); return false;" style="color:red;">X</a></td>
        </tr>`;
    });
    
    table.innerHTML = html;
    document.getElementById('grandTotal').textContent = 'Rp ' + total.toLocaleString('id');
}

function prepareSubmit() {
    if (cart.length === 0) {
        alert('Keranjang masih kosong!');
        return false;
    }
    document.getElementById('itemsInput').value = JSON.stringify(cart);
    return true;
}

function clearCart() {
    cart = [];
    renderCart();
}
</script>

<?php include "../templates/footer.php"; ?>
