<?php
// Format angka ke Rupiah
function rp($amount) {
    return 'Rp ' . number_format((float)$amount, 0, ',', '.');
}

// Shortcut keamanan output HTML
function e($str) {
    return htmlspecialchars((string)($str ?? ''), ENT_QUOTES, 'UTF-8');
}

// Handle Upload Foto Produk (JPG, PNG, WEBP, maks 2MB)
function handleImageUpload($file_input_name,$upload_dir = 'uploads/products/') {
    if (!isset($_FILES[$file_input_name]) || $_FILES[$file_input_name]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];$ext = strtolower(pathinfo($_FILES[$file_input_name]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext,$allowed)) {
        throw new Exception("Format foto tidak didukung. Gunakan JPG, PNG, atau WEBP.");
    }
    if ($_FILES[$file_input_name]['size'] > 2 * 1024 * 1024) {
        throw new Exception("Ukuran foto maksimal 2MB.");
    }
    $filename = 'prod_' . uniqid() . '.' . $ext;
    if (move_uploaded_file($_FILES[$file_input_name]['tmp_name'], $upload_dir .$filename)) {
        return $filename;
    }
    return null;
}

// Tampilkan Foto Produk atau Placeholder SVG Netral
function productImageTag($image, $name,$class = 'prod-thumb') {
    if (!empty($image) && file_exists('uploads/products/' .$image)) {
        return '<img src="uploads/products/' . e($image) . '" alt="' . e($name) . '" class="' . $class . '">';
    }
    return '<div class="' . $class . ' img-placeholder" title="Belum ada foto">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
            <circle cx="8.5" cy="8.5" r="1.5"></circle>
            <polyline points="21 15 16 10 5 21"></polyline>
        </svg>
    </div>';
}