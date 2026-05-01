<?php
require_once '../config/database.php';
redirectIfNotAdmin();

// Ambil semua pesanan dengan join ke users
$stmt = $pdo->query("
    SELECT o.*, u.username, u.full_name 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
");
$orders = $stmt->fetchAll();

// Status badge function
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
    <title>Daftar Pesanan - Admin Maroon Furniture</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .bg-maroon { background-color: #4a0e17; }
        .btn-maroon { background-color: #4a0e17; color: white; }
        .btn-maroon:hover { background-color: #6b1a28; }
    </style>
</head>
<body class="bg-gray-100">

<!-- Navbar Admin -->
<nav class="bg-maroon shadow-lg p-4">
    <div class="container mx-auto flex justify-between items-center flex-wrap gap-3">
        <span class="text-white text-xl font-bold">Admin Panel - Maroon Furniture</span>
        <div class="flex gap-4">
            <a href="index.php" class="text-white hover:text-amber-300">Dashboard</a>
            <a href="orders.php" class="text-white hover:text-amber-300 font-semibold border-b-2 border-amber-400">Pesanan</a>
            <a href="../home.php" class="text-white hover:text-amber-300">User Site</a>
            <a href="../logout.php" class="text-white hover:text-amber-300">Logout</a>
        </div>
    </div>
</nav>

<main class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="bi bi-box-seam"></i> Daftar Pesanan Pelanggan
        </h1>
        <span class="text-gray-500">Total: <?= count($orders) ?> pesanan</span>
    </div>

    <?php if (empty($orders)): ?>
        <div class="bg-white rounded-xl shadow p-8 text-center">
            <i class="bi bi-inbox text-6xl text-gray-400"></i>
            <p class="text-gray-500 mt-4">Belum ada pesanan dari pelanggan.</p>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 text-left">ID</th>
                            <th class="p-3 text-left">No. Pesanan</th>
                            <th class="p-3 text-left">Pelanggan</th>
                            <th class="p-3 text-left">Tanggal</th>
                            <th class="p-3 text-left">Total</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-left">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="p-3"><?= $order['id'] ?></td>
                                <td class="p-3 font-mono text-sm"><?= htmlspecialchars($order['order_number']) ?></td>
                                <td class="p-3">
                                    <?= htmlspecialchars($order['full_name'] ?? $order['username']) ?>
                                    <div class="text-xs text-gray-500">@<?= htmlspecialchars($order['username']) ?></div>
                                </td>
                                <td class="p-3 text-sm"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                                <td class="p-3 font-bold text-maroon">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></td>
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded-full text-xs font-semibold <?= getStatusBadge($order['status']) ?>">
                                        <?= getStatusText($order['status']) ?>
                                    </span>
                                </td>
                                <td class="p-3">
                                    <a href="order_detail.php?id=<?= $order['id'] ?>" class="bg-maroon text-white px-3 py-1 rounded-lg text-sm hover:opacity-90 inline-flex items-center gap-1">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</main>

</body>
</html>