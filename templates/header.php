<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restoran</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; }
        .navbar { background: #333; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; margin-left: 15px; }
        .navbar a:hover { text-decoration: underline; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table th, table td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        table th { background: #333; color: white; }
        form input, form select, form button { padding: 10px; margin: 5px 0; width: 100%; }
        form button { background: #333; color: white; border: none; cursor: pointer; }
        form button:hover { background: #555; }
        h2, h3 { margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="navbar">
    <span><strong>Resto App</strong></span>
    <div>
        <?php if (isset($_SESSION['role'])): ?>
            <?php if ($_SESSION['role'] === 'admin'): ?>
                <a href="/Resto/admin/index.php">Dashboard</a>
                <a href="/Resto/master/menu.php">Menu</a>
                <a href="/Resto/master/bahan_baku.php">Bahan Baku</a>
                <a href="/Resto/master/supplier.php">Supplier</a>
                <a href="/Resto/master/stok.php">Stok</a>
                <a href="/Resto/transaksi/pembelian.php">Pembelian</a>
            <?php elseif ($_SESSION['role'] === 'kasir'): ?>
                <a href="/Resto/kasir/index.php">Dashboard</a>
                <a href="/Resto/transaksi/penjualan.php">Kasir / POS</a>
            <?php elseif ($_SESSION['role'] === 'manajer'): ?>
                <a href="/Resto/manajer/index.php">Dashboard</a>
                <a href="/Resto/laporan/laporan_penjualan.php">Lap. Penjualan</a>
                <a href="/Resto/laporan/laporan_pembelian.php">Lap. Pembelian</a>
            <?php endif; ?>
            <a href="/Resto/auth/logout.php">Logout (<?= htmlspecialchars($_SESSION['username']); ?>)</a>
        <?php endif; ?>
    </div>
</div>
<div class="container">
