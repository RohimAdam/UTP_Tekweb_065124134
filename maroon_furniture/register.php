<?php
require_once 'config/database.php';

if (isLoggedIn()) {
    header('Location: home.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    
    if (empty($username) || empty($email) || empty($password)) {
        $error = 'Semua field wajib diisi!';
    } elseif ($password != $confirm_password) {
        $error = 'Konfirmasi password tidak cocok!';
    } elseif (strlen($password) < 4) {
        $error = 'Password minimal 4 karakter!';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = 'Username atau email sudah terdaftar!';
        } else {
            $hashed_password = md5($password);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, full_name, phone, role) VALUES (?, ?, ?, ?, ?, 'user')");
            if ($stmt->execute([$username, $email, $hashed_password, $full_name, $phone])) {
                $success = 'Pendaftaran berhasil! Silakan login.';
                $_POST = [];
            } else {
                $error = 'Gagal mendaftar. Silakan coba lagi.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Maroon Furniture</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>.bg-maroon { background-color: #4a0e17; }</style>
</head>
<body class="bg-gray-100">

<div class="min-h-screen flex items-center justify-center px-4 py-8">
    <div class="max-w-md w-full bg-white rounded-xl shadow-lg p-8">
        <div class="text-center mb-8"><i class="bi bi-person-plus text-5xl text-maroon"></i><h1 class="text-2xl font-bold mt-2">Daftar Akun Baru</h1></div>
        <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4"><?= $success ?> <a href="login.php" class="font-bold underline">Login</a></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3"><label class="block font-semibold mb-1">Username *</label><input type="text" name="username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>" class="w-full px-4 py-2 border rounded-lg"></div>
            <div class="mb-3"><label class="block font-semibold mb-1">Email *</label><input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" class="w-full px-4 py-2 border rounded-lg"></div>
            <div class="mb-3"><label class="block font-semibold mb-1">Password *</label><input type="password" name="password" required class="w-full px-4 py-2 border rounded-lg"></div>
            <div class="mb-3"><label class="block font-semibold mb-1">Konfirmasi Password *</label><input type="password" name="confirm_password" required class="w-full px-4 py-2 border rounded-lg"></div>
            <div class="mb-3"><label class="block font-semibold mb-1">Nama Lengkap</label><input type="text" name="full_name" value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" class="w-full px-4 py-2 border rounded-lg"></div>
            <div class="mb-4"><label class="block font-semibold mb-1">No. Telepon</label><input type="tel" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" class="w-full px-4 py-2 border rounded-lg"></div>
            <button type="submit" class="w-full bg-maroon text-white py-2 rounded-lg font-semibold hover:opacity-90"><i class="bi bi-person-plus"></i> Daftar</button>
        </form>
        <div class="text-center mt-4"><p class="text-gray-500">Sudah punya akun? <a href="login.php" class="text-maroon hover:underline">Login</a></p></div>
    </div>
</div>

</body>
</html>