<?php
require_once 'config/database.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

function getStatusBadge($status) {
    $badges = ['pending'=>'bg-yellow-100 text-yellow-800', 'paid'=>'bg-blue-100 text-blue-800', 'shipped'=>'bg-purple-100 text-purple-800', 'completed'=>'bg-green-100 text-green-800', 'cancelled'=>'bg-red-100 text-red-800'];
    return $badges[$status] ?? 'bg-gray-100';
}

function getStatusText($status) {
    $texts = ['pending'=>'Menunggu Pembayaran', 'paid'=>'Dikonfirmasi', 'shipped'=>'Dikirim', 'completed'=>'Selesai', 'cancelled'=>'Dibatalkan'];
    return $texts[$status] ?? $status;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - Maroon Furniture</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>.bg-maroon { background-color: #4a0e17; }</style>
</head>
<body class="bg-gray-100">

<nav class="bg-maroon shadow-lg p-4"><div class="container mx-auto"><a href="home.php" class="text-white">← Kembali ke Beranda</a></div></nav>

<main class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Riwayat Pesanan</h1>
    <?php if (isset($_GET['success'])): ?><div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">Pesanan berhasil dibuat!</div><?php endif; ?>
    <?php if (empty($orders)): ?>
        <div class="bg-white rounded-xl shadow p-8 text-center"><i class="bi bi-inbox text-6xl text-gray-400"></i><p class="text-gray-500 mt-4">Belum ada pesanan</p><a href="home.php" class="inline-block mt-4 bg-maroon text-white px-6 py-2 rounded-lg">Mulai Belanja</a></div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <div class="bg-white rounded-xl shadow-md mb-4 overflow-hidden">
                <div class="p-4 border-b bg-gray-50 flex flex-col sm:flex-row justify-between"><div><span class="font-bold"><?= $order['order_number'] ?></span> <span class="text-gray-500 text-sm"><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></span></div><div><span class="px-3 py-1 rounded-full text-xs font-semibold <?= getStatusBadge($order['status']) ?>"><?= getStatusText($order['status']) ?></span></div></div>
                <div class="p-4 flex justify-between items-center"><div><span class="text-gray-600">Total:</span> <span class="font-bold text-maroon">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></span></div><div><span class="text-gray-600">Metode: <?= $order['payment_method'] == 'transfer' ? 'Bank Transfer' : ($order['payment_method'] == 'cod' ? 'COD' : 'QRIS') ?></span></div></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</main>

</body>
</html>