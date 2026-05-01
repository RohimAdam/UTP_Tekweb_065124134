<?php
session_start();
if (isset($_GET['skip']) || isset($_SESSION['intro_visited'])) {
    header('Location: home.php');
    exit;
}
$_SESSION['intro_visited'] = true;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Maroon Furniture - Premium Furniture & Office Equipment</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-10px); } 100% { transform: translateY(0px); } }
        .animate-fadeInUp { animation: fadeInUp 1s ease forwards; }
        .animate-fadeIn { animation: fadeIn 1.5s ease forwards; }
        .animate-float { animation: float 3s ease-in-out infinite; }
        .delay-1 { animation-delay: 0.2s; }
        .delay-2 { animation-delay: 0.4s; }
        .delay-3 { animation-delay: 0.6s; }
        .hero-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgba(0,0,0,0.65) 0%, rgba(74,14,23,0.85) 100%); }
    </style>
</head>
<body class="relative min-h-screen overflow-hidden">

<?php
$bg_paths = ['assets/images/images.jpg', '../assets/images/images.jpg', 'images.jpg', '../images.jpg'];
$found_bg = '';
foreach ($bg_paths as $path) { if (file_exists($path)) { $found_bg = $path; break; } }
$bg_style = $found_bg ? "background-image: url('$found_bg'); background-size: cover; background-position: center;" : "background: linear-gradient(135deg, #4a0e17 0%, #2d060c 100%);";
?>

<div class="absolute inset-0 w-full h-full" style="<?= $bg_style ?>"></div>
<div class="hero-overlay"></div>

<div class="absolute top-20 left-10 text-white/10 text-8xl animate-float"><i class="bi bi-briefcase-fill"></i></div>
<div class="absolute bottom-20 right-10 text-white/10 text-7xl animate-float" style="animation-delay: 1s;"><i class="bi bi-cup-hot-fill"></i></div>

<div class="relative z-10 min-h-screen flex flex-col items-center justify-center px-4">
    <div class="animate-float mb-6">
        <div class="bg-white/20 backdrop-blur-md rounded-full p-6 shadow-2xl">
            <i class="bi bi-briefcase-fill text-white text-6xl md:text-7xl"></i>
        </div>
    </div>
    <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-white text-center mb-3 animate-fadeInUp">
        Maroon<span class="font-light text-amber-400">Furniture</span>
    </h1>
    <p class="text-white/80 text-sm md:text-base lg:text-lg text-center max-w-md animate-fadeInUp delay-1">
        Solusi Lengkap Furniture & Alat Kantor untuk Ruang Kerja Impian Anda
    </p>
    <div class="flex items-center gap-3 my-6 animate-fadeInUp delay-2">
        <div class="w-12 h-0.5 bg-amber-400/50 rounded-full"></div>
        <i class="bi bi-gem text-amber-400 text-xl"></i>
        <div class="w-12 h-0.5 bg-amber-400/50 rounded-full"></div>
    </div>
    <div class="flex flex-wrap justify-center gap-6 mb-10 animate-fadeInUp delay-2">
        <div class="flex items-center gap-2 text-white/80 text-sm"><i class="bi bi-check-circle-fill text-amber-400"></i><span>Premium Quality</span></div>
        <div class="flex items-center gap-2 text-white/80 text-sm"><i class="bi bi-truck text-amber-400"></i><span>Free Shipping</span></div>
        <div class="flex items-center gap-2 text-white/80 text-sm"><i class="bi bi-shield-check text-amber-400"></i><span>Garansi Resmi</span></div>
        <div class="flex items-center gap-2 text-white/80 text-sm"><i class="bi bi-headset text-amber-400"></i><span>Support 24/7</span></div>
    </div>
    <a href="home.php" class="group relative bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white font-semibold px-8 py-4 rounded-full text-lg md:text-xl transition-all duration-300 shadow-2xl animate-fadeInUp delay-3 flex items-center gap-3">
        <span>Mulai Belanja</span>
        <i class="bi bi-arrow-right-short text-2xl group-hover:translate-x-1 transition-transform"></i>
    </a>
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <div class="w-6 h-10 border-2 border-white/30 rounded-full flex justify-center">
            <div class="w-1 h-2 bg-white/50 rounded-full mt-2 animate-pulse"></div>
        </div>
    </div>
    <p class="absolute bottom-4 left-0 right-0 text-white/30 text-xs text-center">Maroon Furniture &copy; 2026 | Premium Office Solutions</p>
</div>
</body>
</html>