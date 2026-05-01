<?php
require_once '../config/database.php';
redirectIfNotAdmin();

$order_id = $_GET['id'] ?? 0;

// Ambil data pesanan
$stmt = $pdo->prepare("
    SELECT o.*, u.username, u.full_name, u.email, u.phone 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.id = ?
");
$stmt->execute([$order_id]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: orders.php');
    exit;
}

// Ambil item pesanan
$stmt = $pdo->prepare("
    SELECT oi.*, p.name, p.image_url 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = ?
");
$stmt->execute([$order_id]);
$order_items = $stmt->fetchAll();

// Proses update status
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    $allowed_status = ['pending', 'paid', 'shipped', 'completed', 'cancelled'];
    
    if (in_array($new_status, $allowed_status)) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        if ($stmt->execute([$new_status, $order_id])) {
            $message = "Status pesanan berhasil diubah menjadi " . ucfirst($new_status);
            // Refresh data
            $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
            $stmt->execute([$order_id]);
            $order = $stmt->fetch();
        } else {
            $error = "Gagal mengupdate status.";
        }
    } else {
        $error = "Status tidak valid.";
    }
}

function getStatusBadge($status) {
    $badges = [
        'pending' => 'bg-yellow-100 text-yellow-800',
        'paid' => 'bg-blue-100 text-blue-800',
        'shipped' => 'bg-purple-100 text-purple-800',
        'completed' => 'bg-green-100 text-green-800',
        'cancelled' => 'bg-red-100 text-red-800'
    ];
    return $badges[$status] ?? 'bg-gray-100';
}

function getStatusText($status) {
    $texts = [
        'pending' => 'Menunggu Pembayaran',
        'paid' => 'Dibayar',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan'
    ];
    return $texts[$status] ?? $status;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?= $order['order_number'] ?> - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .bg-maroon { background-color: #4a0e17; }
        .btn-maroon { background-color: #4a0e17; color: white; }
        .btn-maroon:hover { background-color: #6b1a28; }
    </style>
</head>
<body class="bg-gray-100">

<nav class="bg-maroon shadow-lg p-4">
    <div class="container mx-auto flex justify-between items-center">
        <span class="text-white text-xl font-bold">Admin Panel - Detail Pesanan</span>
        <div class="flex gap-4">
            <a href="orders.php" class="text-white hover:text-amber-300">← Kembali ke Daftar</a>
            <a href="../logout.php" class="text-white hover:text-amber-300">Logout</a>
        </div>
    </div>
</nav>

<main class="container mx-auto px-4 py-8">
    <!-- Notifikasi -->
    <?php if ($message): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
            <i class="bi bi-check-circle-fill"></i> <?= $message ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill"></i> <?= $error ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informasi Pesanan -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="bi bi-receipt"></i> Informasi Pesanan
                </h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-500 text-sm">No. Pesanan</p>
                        <p class="font-mono font-semibold"><?= htmlspecialchars($order['order_number']) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Tanggal Pesanan</p>
                        <p><?= date('d F Y H:i', strtotime($order['created_at'])) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Status Saat Ini</p>
                        <span class="inline-block px-3 py-1 rounded-full text-sm font-semibold <?= getStatusBadge($order['status']) ?>">
                            <?= getStatusText($order['status']) ?>
                        </span>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Metode Pembayaran</p>
                        <p><?= $order['payment_method'] == 'transfer' ? 'Bank Transfer' : ($order['payment_method'] == 'cod' ? 'COD' : 'QRIS') ?></p>
                    </div>
                </div>
            </div>

            <!-- Daftar Produk -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="bi bi-box"></i> Daftar Produk
                </h2>
                <div class="space-y-3">
                    <?php foreach ($order_items as $item): ?>
                        <div class="flex items-center gap-4 p-3 bg-gray-50 rounded-lg">
                            <img src="<?= htmlspecialchars($item['image_url'] ?? 'https://via.placeholder.com/60') ?>" class="w-16 h-16 object-cover rounded-lg">
                            <div class="flex-1">
                                <h3 class="font-semibold"><?= htmlspecialchars($item['name']) ?></h3>
                                <p class="text-gray-500 text-sm">Jumlah: <?= $item['quantity'] ?> x Rp <?= number_format($item['price'], 0, ',', '.') ?></p>
                            </div>
                            <div class="font-bold text-maroon">
                                Rp <?= number_format($item['quantity'] * $item['price'], 0, ',', '.') ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-4 pt-4 border-t text-right">
                    <p class="text-gray-500">Total Pesanan</p>
                    <p class="text-2xl font-bold text-maroon">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></p>
                </div>
            </div>
        </div>

        <!-- Sidebar - Update Status & Info Pelanggan -->
        <div class="lg:col-span-1">
            <!-- Update Status -->
            <div class="bg-white rounded-xl shadow-md p-6 mb-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="bi bi-gear"></i> Update Status
                </h2>
                <form method="POST">
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Ubah Status Pesanan</label>
                        <select name="status" class="w-full px-3 py-2 border rounded-lg">
                            <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>⏳ Menunggu Pembayaran</option>
                            <option value="paid" <?= $order['status'] == 'paid' ? 'selected' : '' ?>>✅ Dibayar / Dikonfirmasi</option>
                            <option value="shipped" <?= $order['status'] == 'shipped' ? 'selected' : '' ?>>🚚 Dikirim</option>
                            <option value="completed" <?= $order['status'] == 'completed' ? 'selected' : '' ?>>🏁 Selesai</option>
                            <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>❌ Dibatalkan</option>
                        </select>
                    </div>
                    <button type="submit" name="update_status" class="w-full btn-maroon py-2 rounded-lg font-semibold hover:opacity-90">
                        <i class="bi bi-save"></i> Update Status
                    </button>
                </form>
            </div>

            <!-- Informasi Pelanggan -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="bi bi-person"></i> Informasi Pelanggan
                </h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-gray-500 text-sm">Nama</p>
                        <p class="font-semibold"><?= htmlspecialchars($order['full_name'] ?? $order['username']) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Username</p>
                        <p><?= htmlspecialchars($order['username']) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Email</p>
                        <p><?= htmlspecialchars($order['email']) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">No. Telepon</p>
                        <p><?= htmlspecialchars($order['phone'] ?? '-') ?></p>
                    </div>
                    <div class="border-t pt-3">
                        <p class="text-gray-500 text-sm">Alamat Pengiriman</p>
                        <p class="text-sm"><?= nl2br(htmlspecialchars($order['shipping_address'])) ?></p>
                    </div>
                    <?php if ($order['notes']): ?>
                        <div class="border-t pt-3">
                            <p class="text-gray-500 text-sm">Catatan Pelanggan</p>
                            <p class="text-sm italic">"<?= htmlspecialchars($order['notes']) ?>"</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

</body>
</html>