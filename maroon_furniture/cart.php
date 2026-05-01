<?php
require_once 'config/database.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['add_to_cart'];
    $quantity = $_POST['quantity'] ?? 1;
    $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE quantity = quantity + ?");
    $stmt->execute([$user_id, $product_id, $quantity, $quantity]);
    header('Location: cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $cart_id => $qty) {
        if ($qty <= 0) {
            $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
            $stmt->execute([$cart_id, $user_id]);
        } else {
            $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$qty, $cart_id, $user_id]);
        }
    }
    header('Location: cart.php');
    exit;
}

if (isset($_GET['remove'])) {
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['remove'], $user_id]);
    header('Location: cart.php');
    exit;
}

$stmt = $pdo->prepare("SELECT c.id as cart_id, c.quantity, p.* FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

$total = 0;
foreach ($cart_items as $item) { $total += $item['price'] * $item['quantity']; }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Maroon Furniture</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>.bg-maroon { background-color: #4a0e17; }</style>
</head>
<body class="bg-gray-100">

<nav class="bg-maroon shadow-lg p-4">
    <div class="container mx-auto flex justify-between items-center">
        <a href="home.php" class="text-white text-xl font-bold">← Kembali</a>
        <h1 class="text-white font-bold">Keranjang Belanja</h1>
        <div></div>
    </div>
</nav>

<main class="container mx-auto px-4 py-8">
    <?php if (empty($cart_items)): ?>
        <div class="bg-white rounded-xl shadow p-8 text-center">
            <i class="bi bi-cart-x text-6xl text-gray-400"></i>
            <p class="text-gray-500 mt-4">Keranjang Anda kosong</p>
            <a href="home.php" class="inline-block mt-4 bg-maroon text-white px-6 py-2 rounded-lg">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <form method="POST">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2">
                    <?php foreach ($cart_items as $item): ?>
                        <div class="bg-white rounded-xl shadow-md p-4 mb-4 flex gap-4">
                            <img src="<?= htmlspecialchars($item['image_url'] ?? 'https://via.placeholder.com/100') ?>" class="w-24 h-24 object-cover rounded-lg">
                            <div class="flex-1">
                                <h3 class="font-bold"><?= htmlspecialchars($item['name']) ?></h3>
                                <p class="text-maroon font-bold">Rp <?= number_format($item['price'], 0, ',', '.') ?></p>
                                <div class="flex items-center gap-3 mt-2">
                                    <input type="number" name="quantity[<?= $item['cart_id'] ?>]" value="<?= $item['quantity'] ?>" min="0" class="w-20 px-2 py-1 border rounded">
                                    <a href="?remove=<?= $item['cart_id'] ?>" class="text-red-500" onclick="return confirm('Hapus item?')">Hapus</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div>
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <h3 class="font-bold text-lg mb-4">Ringkasan</h3>
                        <div class="flex justify-between font-bold text-lg">
                            <span>Total:</span>
                            <span class="text-maroon">Rp <?= number_format($total, 0, ',', '.') ?></span>
                        </div>
                        <div class="flex gap-3 mt-4">
                            <button type="submit" name="update_cart" class="flex-1 bg-gray-500 text-white py-2 rounded-lg">Update</button>
                            <a href="checkout.php" class="flex-1 bg-maroon text-white py-2 rounded-lg text-center">Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</main>

</body>
</html>