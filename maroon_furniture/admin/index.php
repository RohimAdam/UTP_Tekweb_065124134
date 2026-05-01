<?php
require_once '../config/database.php';
redirectIfNotAdmin();

// Statistik
$stmt = $pdo->query("SELECT COUNT(*) as total FROM products");
$total_products = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM users WHERE role = 'user'");
$total_users = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM orders");
$total_orders = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT COUNT(*) as total FROM orders WHERE status = 'pending'");
$pending_orders = $stmt->fetch()['total'];

$stmt = $pdo->query("SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'");
$total_revenue = $stmt->fetch()['total'] ?? 0;

$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 5");
$recent_products = $stmt->fetchAll();

$stmt = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
$recent_orders = $stmt->fetchAll();

function getStatusBadge($status) {
    $badges = ['pending'=>'bg-yellow-100 text-yellow-800', 'paid'=>'bg-blue-100 text-blue-800', 'shipped'=>'bg-purple-100 text-purple-800', 'completed'=>'bg-green-100 text-green-800', 'cancelled'=>'bg-red-100 text-red-800'];
    return $badges[$status] ?? 'bg-gray-100';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Maroon Furniture</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>.bg-maroon { background-color: #4a0e17; }</style>
</head>
<body class="bg-gray-100">

<!-- Navbar -->
<nav class="bg-maroon shadow-lg p-4">
    <div class="container mx-auto flex justify-between items-center flex-wrap gap-3">
        <span class="text-white text-xl font-bold">Admin Panel - Maroon Furniture</span>
        <div class="flex gap-4">
            <a href="index.php" class="text-white hover:text-amber-300 font-semibold border-b-2 border-amber-400">Dashboard</a>
            <a href="orders.php" class="text-white hover:text-amber-300">Pesanan</a>
            <a href="../home.php" class="text-white hover:text-amber-300">User Site</a>
            <a href="../logout.php" class="text-white hover:text-amber-300">Logout</a>
        </div>
    </div>
</nav>

<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard Admin</h1>
        <a href="create.php" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700"><i class="bi bi-plus-circle"></i> Tambah Produk</a>
    </div>

    <!-- Statistik Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow p-6 text-center"><i class="bi bi-box text-3xl text-maroon"></i><h2 class="text-2xl font-bold"><?= $total_products ?></h2><p class="text-gray-500">Total Produk</p></div>
        <div class="bg-white rounded-xl shadow p-6 text-center"><i class="bi bi-people text-3xl text-maroon"></i><h2 class="text-2xl font-bold"><?= $total_users ?></h2><p class="text-gray-500">Total User</p></div>
        <div class="bg-white rounded-xl shadow p-6 text-center"><i class="bi bi-cart text-3xl text-maroon"></i><h2 class="text-2xl font-bold"><?= $total_orders ?></h2><p class="text-gray-500">Total Pesanan</p></div>
        <div class="bg-white rounded-xl shadow p-6 text-center"><i class="bi bi-clock-history text-3xl text-yellow-600"></i><h2 class="text-2xl font-bold"><?= $pending_orders ?></h2><p class="text-gray-500">Menunggu</p></div>
        <div class="bg-white rounded-xl shadow p-6 text-center"><i class="bi bi-currency-dollar text-3xl text-maroon"></i><h2 class="text-2xl font-bold">Rp <?= number_format($total_revenue, 0, ',', '.') ?></h2><p class="text-gray-500">Pendapatan</p></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Produk Terbaru -->
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-bold text-lg mb-4">📦 Produk Terbaru</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100">30<th class="p-2 text-left">Nama</th><th class="p-2 text-left">Harga</th><th class="p-2 text-left">Aksi</th></tr></thead>
                    <tbody>
                        <?php foreach ($recent_products as $p): ?>
                            <tr class="border-t"><td class="p-2"><?= htmlspecialchars($p['name']) ?></td><td class="p-2">Rp <?= number_format($p['price'], 0, ',', '.') ?></td><td class="p-2"><a href="edit.php?id=<?= $p['id'] ?>" class="text-yellow-600">Edit</a> | <a href="delete.php?id=<?= $p['id'] ?>" class="text-red-600" onclick="return confirm('Yakin hapus?')">Hapus</a></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pesanan Terbaru -->
        <div class="bg-white rounded-xl shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-bold text-lg">🛒 Pesanan Terbaru</h2>
                <a href="orders.php" class="text-maroon text-sm hover:underline">Lihat semua →</a>
            </div>
            <div class="space-y-3">
                <?php foreach ($recent_orders as $order): ?>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-semibold text-sm"><?= htmlspecialchars($order['order_number']) ?></p>
                            <p class="text-xs text-gray-500"><?= htmlspecialchars($order['username']) ?></p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-maroon text-sm">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></p>
                            <span class="px-2 py-0.5 rounded-full text-xs <?= getStatusBadge($order['status']) ?>"><?= $order['status'] ?></span>
                        </div>
                        <a href="order_detail.php?id=<?= $order['id'] ?>" class="text-maroon"><i class="bi bi-eye"></i></a>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($recent_orders)): ?>
                    <p class="text-gray-500 text-center py-4">Belum ada pesanan</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>