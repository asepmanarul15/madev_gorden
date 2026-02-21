<?php
session_start();

// Cek Login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("location: login.php");
    exit;
}

$file = 'data.json';
$message = '';

// Helper Function for Image Upload
function uploadImage($fileKey, $currentValue, $index = null) {
    if ($index !== null) {
        if (!isset($_FILES[$fileKey]['name'][$index])) return $currentValue;
        $file = [
            'name' => $_FILES[$fileKey]['name'][$index],
            'type' => $_FILES[$fileKey]['type'][$index],
            'tmp_name' => $_FILES[$fileKey]['tmp_name'][$index],
            'error' => $_FILES[$fileKey]['error'][$index],
            'size' => $_FILES[$fileKey]['size'][$index]
        ];
    } else {
        if (!isset($_FILES[$fileKey])) return $currentValue;
        $file = $_FILES[$fileKey];
    }

    if ($file['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($fileExt, $allowed)) {
            $fileName = uniqid() . '.' . $fileExt;
            $destination = $uploadDir . $fileName;
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                return $destination;
            }
        }
    }
    return $currentValue;
}

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data lama untuk struktur
    $current_data = json_decode(file_get_contents($file), true);
    
    // Update Hero
    $current_data['hero']['title'] = $_POST['hero_title'];
    $current_data['hero']['subtitle'] = $_POST['hero_subtitle'];
    $current_data['hero']['button_text'] = $_POST['hero_button_text'];
    $current_data['hero']['image'] = uploadImage('hero_image_file', $_POST['hero_image']);

    // Update General (Logo)
    $current_data['general']['logo'] = uploadImage('logo_image_file', $_POST['logo_image']);

    // Update Contact
    $current_data['contact']['address'] = $_POST['contact_address'];
    $current_data['contact']['phone'] = $_POST['contact_phone'];
    $current_data['contact']['email'] = $_POST['contact_email'];
    $current_data['contact']['hours'] = $_POST['contact_hours'];

    // Update Features (Looping)
    if (isset($_POST['feature_title'])) {
        foreach ($_POST['feature_title'] as $index => $title) {
            $current_data['features'][$index]['title'] = $title;
            $current_data['features'][$index]['description'] = $_POST['feature_description'][$index];
            $current_data['features'][$index]['icon'] = $_POST['feature_icon'][$index];
        }
    }

    // Update Gallery (Looping)
    if (isset($_POST['gallery_title'])) {
        foreach ($_POST['gallery_title'] as $index => $title) {
            $current_data['gallery'][$index]['title'] = $title;
            $current_data['gallery'][$index]['category'] = $_POST['gallery_category'][$index];
            $current_data['gallery'][$index]['image'] = uploadImage('gallery_image_file', $_POST['gallery_image'][$index], $index);
        }
    }

    // Update Testimonials (Looping)
    if (isset($_POST['testimonial_author'])) {
        foreach ($_POST['testimonial_author'] as $index => $author) {
            $current_data['testimonials'][$index]['author'] = $author;
            $current_data['testimonials'][$index]['role'] = $_POST['testimonial_role'][$index];
            $current_data['testimonials'][$index]['text'] = $_POST['testimonial_text'][$index];
        }
    }

    // Simpan ke file
    if(file_put_contents($file, json_encode($current_data, JSON_PRETTY_PRINT))) {
        $message = "Data berhasil disimpan!";
    } else {
        $message = "Gagal menyimpan data.";
    }
}

// Baca Data Terbaru
$data = json_decode(file_get_contents($file), true);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - LuxeGorden</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">

    <nav class="bg-gray-900 text-white p-4 sticky top-0 z-50 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold flex items-center gap-2">
                 <i class="fa-solid fa-layer-group text-yellow-500"></i> LuxeGorden CMS
            </h1>
            <div class="flex gap-4">
                <a href="index.php" target="_blank" class="text-gray-300 hover:text-white transition"><i class="fa-solid fa-eye"></i> Lihat Web</a>
                <a href="logout.php" class="text-red-400 hover:text-red-300 transition"><i class="fa-solid fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6 md:p-10">
        
        <?php if($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6 animate-pulse" role="alert">
                <span class="block sm:inline"><i class="fa-solid fa-check-circle mr-2"></i> <?= $message ?></span>
            </div>
        <?php endif; ?>

        <form action="" method="post" class="space-y-8" enctype="multipart/form-data">
            
            <!-- General Section (Logo) -->
            <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-2">Identitas Website</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                         <label class="block text-gray-700 font-medium mb-2">URL Logo / Upload</label>
                        <div class="space-y-2">
                            <input type="text" name="logo_image" value="<?= htmlspecialchars($data['general']['logo'] ?? '') ?>" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="URL Logo">
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-gray-500">Atau Upload:</span>
                                <input type="file" name="logo_image_file" class="text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                            </div>
                        </div>
                        <?php if(!empty($data['general']['logo'])): ?>
                            <img src="<?= htmlspecialchars($data['general']['logo']) ?>" class="h-16 w-auto mt-2 rounded object-contain border p-1 bg-gray-100">
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Hero Section -->
            <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-2">Hero Section</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Judul Utama</label>
                        <input type="text" name="hero_title" value="<?= htmlspecialchars($data['hero']['title']) ?>" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Sub Judul</label>
                        <textarea name="hero_subtitle" class="w-full border rounded p-2 h-24 focus:ring-2 focus:ring-blue-500 outline-none"><?= htmlspecialchars($data['hero']['subtitle']) ?></textarea>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Teks Tombol</label>
                        <input type="text" name="hero_button_text" value="<?= htmlspecialchars($data['hero']['button_text']) ?>" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">URL Gambar / Upload</label>
                        <div class="space-y-2">
                            <input type="text" name="hero_image" value="<?= htmlspecialchars($data['hero']['image']) ?>" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="URL Gambar">
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-gray-500">Atau Upload:</span>
                                <input type="file" name="hero_image_file" class="text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                            </div>
                        </div>
                        <img src="<?= htmlspecialchars($data['hero']['image']) ?>" class="h-20 w-auto mt-2 rounded object-cover border">
                    </div>
                </div>
            </div>

            <!-- Features Section -->
            <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-2">Keunggulan</h2>
                <div class="grid grid-cols-1 gap-6">
                    <?php foreach ($data['features'] as $index => $feature): ?>
                    <div class="border p-4 rounded-lg bg-gray-50">
                        <h4 class="font-bold text-gray-500 mb-2">Keunggulan #<?= $index + 1 ?></h4>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-gray-600 text-sm mb-1">Judul</label>
                                <input type="text" name="feature_title[]" value="<?= htmlspecialchars($feature['title']) ?>" class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label class="block text-gray-600 text-sm mb-1">Deskripsi</label>
                                <input type="text" name="feature_description[]" value="<?= htmlspecialchars($feature['description']) ?>" class="w-full border rounded p-2">
                            </div>
                            <div>
                                <label class="block text-gray-600 text-sm mb-1">Icon (FontAwesome Class)</label>
                                <input type="text" name="feature_icon[]" value="<?= htmlspecialchars($feature['icon']) ?>" class="w-full border rounded p-2">
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Gallery Section -->
            <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-2">Galeri</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($data['gallery'] as $index => $item): ?>
                    <div class="border p-4 rounded-lg bg-gray-50">
                        <div class="mb-2">
                             <img src="<?= htmlspecialchars($item['image']) ?>" class="w-full h-32 object-cover rounded mb-2">
                        </div>
                         <label class="block text-gray-600 text-sm mb-1">URL Gambar / Upload</label>
                        <input type="text" name="gallery_image[]" value="<?= htmlspecialchars($item['image']) ?>" class="w-full border rounded p-2 mb-2" placeholder="URL Gambar">
                        <input type="file" name="gallery_image_file[]" class="w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition mb-2">
                        
                        <label class="block text-gray-600 text-sm mb-1">Judul</label>
                        <input type="text" name="gallery_title[]" value="<?= htmlspecialchars($item['title']) ?>" class="w-full border rounded p-2 mb-2">
                        
                        <label class="block text-gray-600 text-sm mb-1">Kategori</label>
                        <input type="text" name="gallery_category[]" value="<?= htmlspecialchars($item['category']) ?>" class="w-full border rounded p-2">
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Testimonials Section -->
            <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-2">Testimoni</h2>
                <div class="grid grid-cols-1 gap-6">
                    <?php foreach ($data['testimonials'] as $index => $testimonial): ?>
                    <div class="border p-4 rounded-lg bg-gray-50">
                         <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="md:col-span-2">
                                <label class="block text-gray-600 text-sm mb-1">Isi Testimoni</label>
                                <textarea name="testimonial_text[]" class="w-full border rounded p-2 h-20"><?= htmlspecialchars($testimonial['text']) ?></textarea>
                            </div>
                            <div>
                                <label class="block text-gray-600 text-sm mb-1">Nama</label>
                                <input type="text" name="testimonial_author[]" value="<?= htmlspecialchars($testimonial['author']) ?>" class="w-full border rounded p-2 mb-2">
                                <label class="block text-gray-600 text-sm mb-1">Peran/Jabatan</label>
                                <input type="text" name="testimonial_role[]" value="<?= htmlspecialchars($testimonial['role']) ?>" class="w-full border rounded p-2">
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Contact Section -->
            <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                <h2 class="text-2xl font-bold mb-6 text-gray-800 border-b pb-2">Kontak</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Alamat</label>
                        <input type="text" name="contact_address" value="<?= htmlspecialchars($data['contact']['address']) ?>" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Telepon</label>
                        <input type="text" name="contact_phone" value="<?= htmlspecialchars($data['contact']['phone']) ?>" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Email</label>
                        <input type="text" name="contact_email" value="<?= htmlspecialchars($data['contact']['email']) ?>" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Jam Operasional</label>
                        <input type="text" name="contact_hours" value="<?= htmlspecialchars($data['contact']['hours']) ?>" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>
            </div>

            <div class="fixed bottom-6 right-6">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-8 rounded-full shadow-2xl transition-all transform hover:scale-105 flex items-center gap-2">
                    <i class="fa-solid fa-save"></i> Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</body>
</html>
