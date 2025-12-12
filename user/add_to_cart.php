<?php
session_start();

// Periksa apakah parameter yang dibutuhkan tersedia
if (isset($_GET['name']) && isset($_GET['price'])) {
    $product = [
        'name' => $_GET['name'],
        'price' => (int) $_GET['price']
    ];

    // Tambahkan produk ke keranjang
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $_SESSION['cart'][] = $product;
}

// Redirect kembali ke halaman shop
header('Location: shop.php');
exit();
