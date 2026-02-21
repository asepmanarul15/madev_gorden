<?php
$data = json_decode(file_get_contents('data.json'), true);
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data['hero']['title'] ?> - Solusi Interior Anda</title>
    <meta name="description" content="<?= $data['hero']['subtitle'] ?>">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#fbf8f3',
                            100: '#f5efe4',
                            200: '#eaddc4',
                            300: '#dec29a',
                            400: '#d2a673',
                            500: '#c68a53',
                            600: '#b87044',
                            700: '#99583b',
                            800: '#7d4936',
                            900: '#653d2f',
                        },
                        accent: {
                            gold: '#D4AF37',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .hero-pattern {
            background-color: #f5efe4;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23dec29a' fill-opacity='0.15'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 15px rgba(37, 211, 102, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(37, 211, 102, 0); }
        }
        .whatsapp-float {
            animation: pulse-ring 2s infinite;
        }
    </style>
</head>
<body class="text-gray-800 antialiased bg-gray-50">

    <!-- Navigation -->
    <nav class="fixed w-full z-50 bg-white/90 backdrop-blur-md shadow-sm transition-all duration-300" id="navbar">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="#" class="text-2xl font-serif font-bold text-gray-900 flex items-center gap-2">
                <?php if (!empty($data['general']['logo'])): ?>
                    <img src="<?= $data['general']['logo'] ?>" alt="LuxeGorden Logo" class="h-10 w-auto">
                <?php else: ?>
                    <i class="fa-solid fa-layer-group text-brand-600"></i>
                    <span class="tracking-wide">Luxe<span class="text-brand-600">Gorden</span></span>
                <?php endif; ?>
            </a>
            
            <div class="hidden md:flex items-center space-x-8">
                <a href="#home" class="text-gray-600 hover:text-brand-600 font-medium transition-colors">Beranda</a>
                <a href="#features" class="text-gray-600 hover:text-brand-600 font-medium transition-colors">Keunggulan</a>
                <a href="#gallery" class="text-gray-600 hover:text-brand-600 font-medium transition-colors">Galeri</a>
                <a href="#testimonials" class="text-gray-600 hover:text-brand-600 font-medium transition-colors">Testimoni</a>
                <a href="#contact" class="px-6 py-2.5 bg-brand-600 text-white rounded-full font-medium hover:bg-brand-700 transition-all shadow-lg hover:shadow-brand-500/30 transform hover:-translate-y-0.5">
                    Hubungi Kami
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button class="md:hidden text-gray-600 hover:text-brand-600 focus:outline-none">
                <i class="fa-solid fa-bars text-2xl"></i>
            </button>
            <div class="hidden md:hidden z-40" id="mobile-menu">
                <a href="#home" class="block py-2 text-gray-600 hover:text-brand-600 font-medium transition-colors">Beranda</a>
                <a href="#features" class="block py-2 text-gray-600 hover:text-brand-600 font-medium transition-colors">Keunggulan</a>
                <a href="#gallery" class="block py-2 text-gray-600 hover:text-brand-600 font-medium transition-colors">Galeri</a>
                <a href="#testimonials" class="block py-2 text-gray-600 hover:text-brand-600 font-medium transition-colors">Testimoni</a>
                 <a href="#contact" class="block py-2 text-brand-600 font-bold transition-colors">Hubungi Kami</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative pt-32 pb-20 md:pt-48 md:pb-32 overflow-hidden">
        <div class="absolute inset-0 z-0">
             <!-- Placeholder for Hero Image -->
            <div class="absolute inset-0 bg-gray-900/40 z-10"></div>
            <img src="<?= $data['hero']['image'] ?>" alt="Luxury Curtains" class="w-full h-full object-cover">
        </div>
        
        <div class="container mx-auto px-6 relative z-20 text-center md:text-left">
            <div class="md:w-2/3 lg:w-1/2">
                <span class="inline-block py-1 px-3 rounded-full bg-brand-100 text-brand-800 text-sm font-semibold mb-6 animate-fade-in-up">
                    ✨ Transformasi Ruangan Anda
                </span>
                <h1 class="text-4xl md:text-6xl font-serif font-bold text-white leading-tight mb-6 drop-shadow-lg">
                    <?= $data['hero']['title'] ?>
                </h1>
                <p class="text-lg md:text-xl text-gray-100 mb-10 leading-relaxed drop-shadow-md">
                    <?= $data['hero']['subtitle'] ?>
                </p>
                <div class="flex flex-col md:flex-row gap-4 justify-center md:justify-start">
                    <a href="#contact" class="px-8 py-4 bg-brand-600 text-white rounded-full font-bold text-lg hover:bg-brand-700 transition-all shadow-xl hover:shadow-brand-500/40 transform hover:-translate-y-1">
                        <?= $data['hero']['button_text'] ?>
                    </a>
                    <a href="#gallery" class="px-8 py-4 bg-white/10 backdrop-blur-sm text-white border border-white/30 rounded-full font-bold text-lg hover:bg-white/20 transition-all">
                        Lihat Galeri
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-brand-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-gray-900 mb-4">Mengapa Memilih Kami?</h2>
                <div class="w-20 h-1 bg-brand-500 mx-auto rounded-full"></div>
                <p class="mt-4 text-gray-600 max-w-2xl mx-auto">Kami berkomitmen memberikan kualitas terbaik untuk kepuasan dan kenyamanan hunian Anda.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <?php foreach ($data['features'] as $feature): ?>
                <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-xl transition-shadow border border-gray-100 group">
                    <div class="w-16 h-16 bg-brand-100 rounded-2xl flex items-center justify-center mb-6 text-brand-600 text-2xl group-hover:bg-brand-600 group-hover:text-white transition-colors duration-300">
                        <i class="fa-solid <?= $feature['icon'] ?>"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3"><?= $feature['title'] ?></h3>
                    <p class="text-gray-600 leading-relaxed">
                        <?= $feature['description'] ?>
                    </p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                <div class="mb-6 md:mb-0">
                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-gray-900 mb-4">Koleksi Terbaru</h2>
                    <div class="w-20 h-1 bg-brand-500 rounded-full"></div>
                </div>
                <a href="#" class="text-brand-600 font-semibold hover:text-brand-700 flex items-center gap-2 group">
                    Lihat Semua Koleksi <i class="fa-solid fa-arrow-right transform group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($data['gallery'] as $item): ?>
                <div class="group relative overflow-hidden rounded-2xl shadow-md cursor-pointer">
                    <img src="<?= $item['image'] ?>" alt="<?= $item['title'] ?>" class="w-full h-80 object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-6">
                        <span class="text-brand-300 text-sm font-medium mb-1"><?= $item['category'] ?></span>
                        <h3 class="text-white text-xl font-bold"><?= $item['title'] ?></h3>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section id="testimonials" class="py-20 bg-brand-900 text-white relative overflow-hidden">
        <!-- Decoration Circles -->
        <div class="absolute top-0 left-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-brand-600/20 rounded-full blur-3xl translate-x-1/3 translate-y-1/3"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-serif font-bold mb-4">Kata Pelanggan Kami</h2>
                <div class="w-20 h-1 bg-brand-500 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($data['testimonials'] as $testimonial): ?>
                <div class="bg-white/10 backdrop-blur-md p-8 rounded-2xl border border-white/10">
                    <div class="flex text-accent-gold mb-4">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <p class="text-gray-200 mb-6 italic">"<?= $testimonial['text'] ?>"</p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-brand-200 rounded-full flex items-center justify-center text-brand-800 font-bold text-xl">
                            <?= substr($testimonial['author'], 0, 2) ?>
                        </div>
                        <div>
                            <h4 class="font-bold text-white"><?= $testimonial['author'] ?></h4>
                            <p class="text-sm text-gray-400"><?= $testimonial['role'] ?></p>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-20 bg-brand-50 hero-pattern text-center">
        <div class="container mx-auto px-6">
            <h2 class="text-3xl md:text-5xl font-serif font-bold text-gray-900 mb-6">Siap Mempercantik Ruangan Anda?</h2>
            <p class="text-xl text-gray-600 mb-10 max-w-2xl mx-auto">Dapatkan penawaran spesial dan konsultasi desain gratis hari ini.</p>
            <a href="#contact" class="inline-block px-10 py-4 bg-brand-600 text-white rounded-full font-bold text-lg hover:bg-brand-700 transition-all shadow-xl hover:shadow-brand-500/40 transform hover:-translate-y-1">
                Hubungi Kami Sekarang <i class="fa-solid fa-whatsapp ml-2"></i>
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-gray-900 text-gray-400 py-16">
        <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            <!-- Brand Info -->
            <div>
                <a href="#" class="text-2xl font-serif font-bold text-white flex items-center gap-2 mb-6">
                    <?php if (!empty($data['general']['logo'])): ?>
                        <img src="<?= $data['general']['logo'] ?>" alt="LuxeGorden Logo" class="h-10 w-auto bg-white/10 rounded p-1">
                    <?php else: ?>
                        <i class="fa-solid fa-layer-group text-brand-500"></i>
                        <span class="tracking-wide">Luxe<span class="text-brand-500">Gorden</span></span>
                    <?php endif; ?>
                </a>
                <p class="mb-6 leading-relaxed">
                    Menyediakan solusi gorden terbaik dengan kualitas premium untuk keindahan dan kenyamanan setiap ruangan Anda.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-brand-600 hover:text-white transition-colors">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-brand-600 hover:text-white transition-colors">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-brand-600 hover:text-white transition-colors">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-white font-bold text-lg mb-6">Tautan Cepat</h3>
                <ul class="space-y-4">
                    <li><a href="#home" class="hover:text-brand-500 transition-colors">Beranda</a></li>
                    <li><a href="#features" class="hover:text-brand-500 transition-colors">Keunggulan</a></li>
                    <li><a href="#gallery" class="hover:text-brand-500 transition-colors">Galeri Produk</a></li>
                    <li><a href="#testimonials" class="hover:text-brand-500 transition-colors">Testimoni</a></li>
                </ul>
            </div>

             <!-- Services -->
             <div>
                <h3 class="text-white font-bold text-lg mb-6">Layanan</h3>
                <ul class="space-y-4">
                    <li><a href="#" class="hover:text-brand-500 transition-colors">Gorden Rumah</a></li>
                    <li><a href="#" class="hover:text-brand-500 transition-colors">Blinds Kantor</a></li>
                    <li><a href="#" class="hover:text-brand-500 transition-colors">Pemasangan</a></li>
                    <li><a href="#" class="hover:text-brand-500 transition-colors">Custom Design</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h3 class="text-white font-bold text-lg mb-6">Hubungi Kami</h3>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot mt-1 text-brand-500"></i>
                         <span><?= $data['contact']['address'] ?></span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-phone text-brand-500"></i>
                        <span><?= $data['contact']['phone'] ?></span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope text-brand-500"></i>
                        <span><?= $data['contact']['email'] ?></span>
                    </li>
                    <li class="flex items-center gap-3">
                         <i class="fa-solid fa-clock text-brand-500"></i>
                        <span><?= $data['contact']['hours'] ?></span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-16 pt-8 text-center text-sm">
            <p>&copy; 2024 LuxeGorden. All rights reserved. <a href="admin.php" class="text-gray-700 hover:text-gray-500 ml-2">Admin</a></p>
        </div>
    </footer>
    <script>
        // Mobile Menu Toggle
        const btn = document.querySelector("button.md\\:hidden");
        const menu = document.querySelector("#mobile-menu");

        btn.addEventListener("click", () => {
             menu.classList.toggle("hidden");
        });
    </script>
    <?php
    $phone_clean = preg_replace('/[^0-9]/', '', $data['contact']['phone']);
    if (substr($phone_clean, 0, 1) === '0') {
        $phone_clean = '62' . substr($phone_clean, 1);
    }
    ?>
    <a href="https://wa.me/<?= $phone_clean ?>" target="_blank" class="whatsapp-float fixed bottom-6 right-6 z-50 bg-[#25D366] text-white w-16 h-16 rounded-full flex items-center justify-center shadow-2xl hover:bg-[#128C7E] transition-all hover:scale-110">
        <i class="fa-brands fa-whatsapp text-4xl"></i>
    </a>
</body>
</html>
