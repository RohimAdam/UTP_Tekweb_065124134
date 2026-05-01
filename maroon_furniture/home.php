<?php
require_once 'config/database.php';

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
if ($search) {
    $sql .= " AND name LIKE ?";
    $params[] = "%$search%";
}
if ($category && $category != 'all') {
    $sql .= " AND category = ?";
    $params[] = $category;
}
$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$cartCount = 0;
if (isLoggedIn()) {
    $stmt = $pdo->prepare("SELECT SUM(quantity) as total FROM cart WHERE user_id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $result = $stmt->fetch();
    $cartCount = $result['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Maroon Furniture - Toko Furniture & Alat Kantor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        .bg-maroon { background-color: #4a0e17; }
        .text-maroon { color: #4a0e17; }
        .btn-maroon { background-color: #4a0e17; color: white; transition: all 0.3s ease; }
        .btn-maroon:hover { background-color: #6b1a28; transform: translateY(-2px); }
        .card-hover:hover { transform: translateY(-5px); transition: all 0.3s ease; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); }
        body { background: linear-gradient(135deg, #f5f0e8 0%, #e8e0d5 100%); min-height: 100vh; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="bg-maroon shadow-lg sticky top-0 z-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
            <a href="home.php" class="flex items-center gap-2">
                <i class="bi bi-briefcase-fill text-white text-2xl"></i>
                <span class="text-white font-bold text-xl">Maroon<span class="font-light">Furniture</span></span>
            </a>
            
            <div class="hidden md:flex items-center gap-6">
                <a href="home.php" class="text-white hover:text-amber-300"><i class="bi bi-house"></i> Beranda</a>
                <a href="cart.php" class="text-white hover:text-amber-300 relative">
                    <i class="bi bi-cart"></i> Keranjang
                    <?php if ($cartCount > 0): ?>
                        <span class="absolute -top-2 -right-4 bg-amber-500 text-white text-xs font-bold rounded-full px-1.5"><?= $cartCount ?></span>
                    <?php endif; ?>
                </a>
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <a href="admin/index.php" class="text-white hover:text-amber-300"><i class="bi bi-shield-lock"></i> Admin</a>
                    <?php endif; ?>
                    <a href="orders.php" class="text-white hover:text-amber-300"><i class="bi bi-clock-history"></i> Pesanan</a>
                    <span class="text-white/80"><?= htmlspecialchars($_SESSION['username']) ?></span>
                    <a href="logout.php" class="text-white hover:text-amber-300"><i class="bi bi-box-arrow-right"></i> Logout</a>
                <?php else: ?>
                    <a href="login.php" class="text-white hover:text-amber-300"><i class="bi bi-box-arrow-in-right"></i> Login</a>
                    <a href="register.php" class="bg-amber-500 text-white px-4 py-2 rounded-lg hover:bg-amber-600">Daftar</a>
                <?php endif; ?>
            </div>
            
            <div class="md:hidden">
                <button id="mobile-menu-btn" class="text-white"><i class="bi bi-list text-2xl"></i></button>
            </div>
        </div>
        
        <div id="mobile-menu" class="hidden md:hidden pb-4">
            <a href="home.php" class="block text-white py-2">Beranda</a>
            <a href="cart.php" class="block text-white py-2">Keranjang</a>
            <?php if (isLoggedIn()): ?>
                <a href="orders.php" class="block text-white py-2">Pesanan</a>
                <a href="logout.php" class="block text-white py-2">Logout</a>
            <?php else: ?>
                <a href="login.php" class="block text-white py-2">Login</a>
                <a href="register.php" class="block text-white py-2">Daftar</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<script>
    document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>

<!-- Hero -->
<section class="bg-maroon text-white py-12 mb-10" style="background: linear-gradient(135deg, #4a0e17 0%, #2d060c 100%);">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-3xl md:text-4xl font-bold mb-4">🪑 Koleksi Furniture & Alat Kantor</h1>
        <p class="text-white/80 text-lg max-w-2xl mx-auto">Solusi lengkap untuk ruang kerja impian Anda</p>
    </div>
</section>

<main class="container mx-auto px-4 pb-12">
    <!-- Search & Filter -->
    <div class="mb-8">
        <form method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 flex gap-2">
                <input type="text" name="search" placeholder="Cari produk..." value="<?= htmlspecialchars($search) ?>" class="flex-1 px-4 py-3 border rounded-xl focus:ring-2 focus:ring-amber-500">
                <button type="submit" class="btn-maroon px-6 py-3 rounded-xl font-semibold"><i class="bi bi-search"></i> Cari</button>
            </div>
            <div class="flex gap-2">
                <select name="category" onchange="this.form.submit()" class="px-4 py-3 border rounded-xl bg-white">
                    <option value="all">Semua Kategori</option>
                    <option value="furniture" <?= $category == 'furniture' ? 'selected' : '' ?>>🪑 Furniture</option>
                    <option value="office_tool" <?= $category == 'office_tool' ? 'selected' : '' ?>>📎 Alat Kantor</option>
                </select>
                <?php if ($search || $category): ?>
                    <a href="home.php" class="px-4 py-3 bg-gray-300 rounded-xl hover:bg-gray-400 text-center">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Product Grid -->
    <?php if (count($products) > 0): ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($products as $product): ?>
                <div class="bg-white rounded-xl shadow-md overflow-hidden card-hover">
                    <img src="<?= htmlspecialchars($product['image_url'] ?? 'https://via.placeholder.com/400x250?text=Product') ?>" class="w-full h-48 object-cover">
                    <div class="p-5">
                        <span class="text-xs font-semibold px-2 py-1 rounded-full <?= $product['category'] == 'furniture' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' ?>">
                            <?= $product['category'] == 'furniture' ? '🪑 Furniture' : '📎 Alat Kantor' ?>
                        </span>
                        <h2 class="text-xl font-bold mt-2"><?= htmlspecialchars($product['name']) ?></h2>
                        <p class="text-gray-500 text-sm mt-1"><?= htmlspecialchars(substr($product['description'] ?? '', 0, 80)) ?>...</p>
                        <div class="mt-3 flex justify-between items-center">
                            <span class="text-2xl font-bold text-maroon">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                            <span class="text-sm text-gray-500"><i class="bi bi-box"></i> Stok: <?= $product['stock'] ?></span>
                        </div>
                        <?php if (isLoggedIn() && $product['stock'] > 0): ?>
                            <form action="cart.php" method="POST" class="mt-4">
                                <input type="hidden" name="add_to_cart" value="<?= $product['id'] ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="w-full btn-maroon py-2 rounded-lg font-semibold"><i class="bi bi-cart-plus"></i> Tambah ke Keranjang</button>
                            </form>
                        <?php elseif (!isLoggedIn()): ?>
                            <a href="login.php" class="block w-full text-center bg-gray-500 text-white py-2 rounded-lg mt-4">Login untuk Beli</a>
                        <?php else: ?>
                            <button disabled class="w-full bg-gray-300 text-gray-500 py-2 rounded-lg mt-4">Stok Habis</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-16 bg-white rounded-xl shadow">
            <i class="bi bi-box-seam text-6xl text-gray-400"></i>
            <p class="text-gray-500 mt-4">Tidak ada produk ditemukan.</p>
        </div>
    <?php endif; ?>
</main>

<!-- Footer -->
<footer class="bg-maroon text-white pt-12 pb-6 mt-12">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            <div>
                <div class="flex items-center gap-2 mb-4"><i class="bi bi-briefcase-fill text-amber-400 text-2xl"></i><span class="font-bold text-xl">Maroon<span class="font-light">Furniture</span></span></div>
                <p class="text-white/70 text-sm">Solusi lengkap furniture dan alat kantor untuk ruang kerja impian Anda.</p>
            </div>
            <div>
                <h3 class="font-bold text-lg mb-4">Tautan Cepat</h3>
                <ul class="space-y-2 text-white/70">
                    <li><a href="home.php" class="hover:text-amber-300">🏠 Beranda</a></li>
                    <li><a href="cart.php" class="hover:text-amber-300">🛒 Keranjang Belanja</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-bold text-lg mb-4">Kategori</h3>
                <ul class="space-y-2 text-white/70">
                    <li><a href="home.php?category=furniture" class="hover:text-amber-300">🪑 Furniture</a></li>
                    <li><a href="home.php?category=office_tool" class="hover:text-amber-300">📎 Alat Kantor</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-bold text-lg mb-4">Kontak Kami</h3>
                <ul class="space-y-2 text-white/70 text-sm">
                    <li><i class="bi bi-whatsapp mr-2"></i> +62 812-3456-7890</li>
                    <li><i class="bi bi-envelope mr-2"></i> cs@maroonfurniture.com</li>
                    <li><i class="bi bi-geo-alt mr-2"></i> Jakarta, Indonesia</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/20 pt-6 text-center text-white/50 text-sm">
            <p>&copy; 2026 Maroon Furniture & Office Equipment. All Rights Reserved.</p>
            <p class="mt-1">Dibangun untuk UTP Teknologi Website | NPM: 065124134</p>
        </div>
    </div>
</footer>

</body>
</html>