<?php
require_once 'config/database.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT c.id as cart_id, c.quantity, p.* FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

if (empty($cart_items)) { header('Location: cart.php'); exit; }

$total = 0;
foreach ($cart_items as $item) { $total += $item['price'] * $item['quantity']; }

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $shipping_address = trim($_POST['shipping_address'] ?? '');
    $payment_method = $_POST['payment_method'] ?? 'transfer';
    $notes = trim($_POST['notes'] ?? '');
    
    if (empty($shipping_address)) {
        $error = 'Alamat pengiriman wajib diisi!';
    } else {
        try {
            $pdo->beginTransaction();
            $order_number = 'INV-' . date('Ymd') . '-' . rand(1000, 9999);
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, order_number, total_amount, shipping_address, payment_method, notes, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$user_id, $order_number, $total, $shipping_address, $payment_method, $notes]);
            $order_id = $pdo->lastInsertId();
            foreach ($cart_items as $item) {
                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price']]);
            }
            $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $pdo->commit();
            header("Location: orders.php?success=1");
            exit;
        } catch(Exception $e) {
            $pdo->rollBack();
            $error = 'Gagal memproses pesanan.';
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Maroon Furniture</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>.bg-maroon { background-color: #4a0e17; }</style>
</head>
<body class="bg-gray-100">

<nav class="bg-maroon shadow-lg p-4"><div class="container mx-auto"><a href="cart.php" class="text-white">← Kembali ke Keranjang</a></div></nav>

<main class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Checkout</h1>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="font-bold text-lg mb-4">Informasi Pengiriman</h2>
                <?php if ($error): ?><div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4"><?= $error ?></div><?php endif; ?>
                <form method="POST">
                    <div class="mb-4"><label class="block font-semibold mb-1">Nama Penerima</label><input type="text" value="<?= htmlspecialchars($user['full_name'] ?? $user['username']) ?>" class="w-full px-4 py-2 border rounded-lg bg-gray-50" readonly></div>
                    <div class="mb-4"><label class="block font-semibold mb-1">Alamat Pengiriman *</label><textarea name="shipping_address" rows="3" required class="w-full px-4 py-2 border rounded-lg"></textarea></div>
                    <div class="mb-4"><label class="block font-semibold mb-1">Metode Pembayaran</label><select name="payment_method" class="w-full px-4 py-2 border rounded-lg"><option value="transfer">Bank Transfer</option><option value="cod">COD</option><option value="qris">QRIS</option></select></div>
                    <div class="mb-4"><label class="block font-semibold mb-1">Catatan</label><textarea name="notes" rows="2" class="w-full px-4 py-2 border rounded-lg"></textarea></div>
                    <button type="submit" class="w-full bg-maroon text-white py-3 rounded-lg font-bold">Konfirmasi Pesanan</button>
                </form>
            </div>
        </div>
        <div><div class="bg-white rounded-xl shadow-md p-6"><h3 class="font-bold text-lg mb-4">Ringkasan Pesanan</h3><?php foreach ($cart_items as $item): ?><div class="flex justify-between py-2 text-sm"><span><?= htmlspecialchars($item['name']) ?> x<?= $item['quantity'] ?></span><span>Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></span></div><?php endforeach; ?><div class="border-t pt-3 mt-3"><div class="flex justify-between font-bold"><span>Total:</span><span class="text-xl text-maroon">Rp <?= number_format($total, 0, ',', '.') ?></span></div></div></div></div>
    </div>
</main>

</body>
</html>