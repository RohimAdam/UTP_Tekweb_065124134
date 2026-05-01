<?php
require_once '../config/database.php';
redirectIfNotAdmin();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO products (name, category, price, stock, description, image_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['name'], $_POST['category'], $_POST['price'], $_POST['stock'], $_POST['description'], $_POST['image_url']]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><title>Tambah Produk - Admin</title><script src="https://cdn.tailwindcss.com"></script><style>.bg-maroon { background-color: #4a0e17; }</style></head>
<body class="bg-gray-100"><nav class="bg-maroon p-4"><div class="container mx-auto"><a href="index.php" class="text-white">← Kembali</a></div></nav>
<main class="container mx-auto px-4 py-8 max-w-2xl"><div class="bg-white rounded-xl shadow p-6"><h1 class="text-2xl font-bold mb-4">Tambah Produk Baru</h1>
<form method="POST"><div class="mb-3"><label class="block font-semibold">Nama Produk</label><input type="text" name="name" required class="w-full px-3 py-2 border rounded"></div>
<div class="mb-3"><label class="block font-semibold">Kategori</label><select name="category" class="w-full px-3 py-2 border rounded"><option value="furniture">Furniture</option><option value="office_tool">Alat Kantor</option></select></div>
<div class="grid grid-cols-2 gap-3 mb-3"><div><label class="block font-semibold">Harga</label><input type="number" name="price" required class="w-full px-3 py-2 border rounded"></div><div><label class="block font-semibold">Stok</label><input type="number" name="stock" class="w-full px-3 py-2 border rounded"></div></div>
<div class="mb-3"><label class="block font-semibold">URL Gambar</label><input type="url" name="image_url" class="w-full px-3 py-2 border rounded"></div>
<div class="mb-3"><label class="block font-semibold">Deskripsi</label><textarea name="description" rows="4" class="w-full px-3 py-2 border rounded"></textarea></div>
<button type="submit" class="bg-maroon text-white px-6 py-2 rounded">Simpan</button></form></div></main></body></html>