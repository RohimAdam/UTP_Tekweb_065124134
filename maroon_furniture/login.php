<?php
require_once 'config/database.php';

if (isLoggedIn()) {
    header('Location: home.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $password = md5($_POST['password'] ?? '');
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE (username = ? OR email = ?) AND password = ?");
    $stmt->execute([$username, $username, $password]);
    $user = $stmt->fetch();
    
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['full_name'];
        
        if ($user['role'] == 'admin') {
            header('Location: admin/index.php');
        } else {
            header('Location: home.php');
        }
        exit;
    } else {
        $error = 'Username/Email atau password salah!';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Maroon Furniture</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>.bg-maroon { background-color: #4a0e17; }</style>
</head>
<body class="bg-gray-100">

<div class="min-h-screen flex items-center justify-center px-4">
    <div class="max-w-md w-full bg-white rounded-xl shadow-lg p-8">
        <div class="text-center mb-8">
            <div class="bg-maroon inline-block p-3 rounded-full"><i class="bi bi-briefcase-fill text-white text-3xl"></i></div>
            <h1 class="text-2xl font-bold mt-4">Maroon Furniture</h1>
            <p class="text-gray-500">Login ke akun Anda</p>
        </div>
        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-4"><label class="block font-semibold mb-2">Username atau Email</label><input type="text" name="username" required class="w-full px-4 py-2 border rounded-lg"></div>
            <div class="mb-4"><label class="block font-semibold mb-2">Password</label><input type="password" name="password" required class="w-full px-4 py-2 border rounded-lg"></div>
            <button type="submit" class="w-full bg-maroon text-white py-2 rounded-lg font-semibold hover:opacity-90"><i class="bi bi-box-arrow-in-right"></i> Login</button>
        </form>
        <div class="text-center mt-4"><p class="text-gray-500">Belum punya akun? <a href="register.php" class="text-maroon hover:underline">Daftar</a></p></div>
        <div class="mt-4 pt-4 border-t text-center text-sm text-gray-400"><p>Demo: admin/admin123 | user/user123</p></div>
    </div>
</div>

</body>
</html>