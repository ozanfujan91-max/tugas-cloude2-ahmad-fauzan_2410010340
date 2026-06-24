<?php
$host = 'db';
$user = 'root';
$pass = 'root';
$db = 'my_first_db';

error_reporting(0); 

$conn = mysqli_connect($host, $user, $pass, $db);
$status_konek = false;
$error_msg = "";

if (mysqli_connect_errno()) {
    $status_konek = false;
    $error_msg = mysqli_connect_error();
} else {
    $status_konek = true;
    mysqli_close($conn);
}

// Data dummy produk untuk mempercantik tampilan e-commerce
$produk = [
    ["nama" => "Wireless Mechanical Keyboard", "harga" => "Rp 850.000", "img" => "https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=500&auto=format&fit=crop&q=60", "tag" => "Elektronik"],
    ["nama" => "Ergonomic Wireless Mouse", "harga" => "Rp 350.000", "img" => "https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=500&auto=format&fit=crop&q=60", "tag" => "Aksesoris"],
    ["nama" => "UltraWide Monitor 29''", "harga" => "Rp 2.750.000", "img" => "https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=500&auto=format&fit=crop&q=60", "tag" => "Monitor"],
    ["nama" => "Noise Cancelling Headphone", "harga" => "Rp 1.200.000", "img" => "https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=500&auto=format&fit=crop&q=60", "tag" => "Audio"]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore - PHP Docker E-Commerce</title>
    <!-- Tailwind CSS & FontAwesome Icons -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-bag-shopping text-blue-600 text-2xl"></i>
                    <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">TechStore.io</span>
                </div>
                
                <!-- Status Indikator Database -->
                <div class="flex items-center gap-3">
                    <?php if ($status_konek): ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> DB Terhubung
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium bg-rose-100 text-rose-800">
                            <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span> DB Terputus
                        </span>
                    <?php endif; ?>
                    
                    <div class="relative cursor-pointer p-2 text-slate-600 hover:text-blue-600 transition-colors">
                        <i class="fa-solid fa-cart-shopping text-lg"></i>
                        <span class="absolute top-0 right-0 bg-red-500 text-white text-[10px] w-4 h-4 rounded-full flex items-center justify-center font-bold">4</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- UTAMA -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- JIKA DATABASE ERROR / GAGAL KONEKSI -->
        <?php if (!$status_konek): ?>
            <div class="bg-white border border-rose-200 rounded-2xl p-6 shadow-sm max-w-2xl mx-auto my-12 text-center">
                <div class="w-16 h-16 bg-rose-100 text-rose-600 rounded-full flex items-center justify-center text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h2 class="text-xl font-bold text-slate-900 mb-2">Sistem Maintenance Database</h2>
                <p class="text-slate-600 text-sm mb-4">Maaf, toko kami sedang tidak bisa memuat produk karena kendala koneksi ke server MySQL.</p>
                <div class="bg-slate-900 text-left p-4 rounded-xl font-mono text-xs text-rose-400 overflow-x-auto border border-slate-800">
                    <strong>Pesan Error:</strong> <?= $error_msg ?>
                </div>
            </div>
        <?php else: ?>

            <!-- BANNER HERO -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-3xl p-8 md:p-12 text-white mb-10 shadow-lg relative overflow-hidden">
                <div class="absolute inset-0 bg-cover bg-center opacity-10" style="background-image: url('https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=1000');"></div>
                <div class="relative z-10 max-w-md">
                    <span class="bg-blue-500/30 text-blue-200 text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full border border-blue-400/20">Spesial Docker Proyek</span>
                    <h1 class="text-3xl md:text-4xl font-extrabold mt-4 mb-2 tracking-tight">Gawai Canggih, Setup Minimalis.</h1>
                    <p class="text-blue-100 text-sm md:text-base mb-6">Dapatkan perlengkapan *workspace* impianmu dengan harga terbaik dan performa maksimal.</p>
                    <button class="bg-white text-blue-700 px-5 py-2.5 rounded-xl font-bold text-sm shadow-md hover:bg-blue-50 transition-all flex items-center gap-2">
                        Jelajahi Sekarang <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </div>
            </div>

            <!-- KATALOG PRODUK -->
            <div class="mb-6 flex justify-between items-center">
                <h2 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-fire text-orange-500"></i> Produk Terpopuler
                </h2>
                <span class="text-sm text-blue-600 font-semibold cursor-pointer hover:underline">Lihat Semua</span>
            </div>

            <!-- Grid Card Produk -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($produk as $p): ?>
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden group hover:shadow-md transition-all duration-300 flex flex-col">
                        <!-- Foto Produk -->
                        <div class="relative overflow-hidden aspect-video bg-slate-100">
                            <img src="<?= $p['img'] ?>" alt="<?= $p['nama'] ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <span class="absolute top-3 left-3 bg-slate-900/80 backdrop-blur-md text-white text-[10px] font-bold px-2 py-1 rounded-md">
                                <?= $p['tag'] ?>
                            </span>
                        </div>
                        <!-- Detail Produk -->
                        <div class="p-5 flex-grow flex flex-col justify-between">
                            <div>
                                <h3 class="font-bold text-slate-800 group-hover:text-blue-600 transition-colors line-clamp-1 mb-1">
                                    <?= $p['nama'] ?>
                                </h3>
                                <p class="text-lg font-extrabold text-slate-950"><?= $p['harga'] ?></p>
                            </div>
                            <!-- Tombol Beli -->
                            <button class="mt-4 w-full bg-slate-900 text-white py-2.5 rounded-xl text-xs font-bold hover:bg-blue-600 transition-colors flex items-center justify-center gap-2">
                                <i class="fa-solid fa-cart-plus"></i> Tambah Ke Keranjang
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-slate-200 py-6 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center text-xs text-slate-400">
            <p>&copy; 2026 TechStore. Tugas PHP-Docker Containerization.</p>
            <p class="mt-1 font-mono text-[10px] text-slate-300">Host: <?= $host ?> | DB: <?= $db ?></p>
        </div>
    </footer>

</body>
</html>