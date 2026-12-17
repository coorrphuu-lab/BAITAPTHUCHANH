<?php
session_start();

if (isset($_SESSION['products'])) {
    $products = $_SESSION['products'];
} else {
    $_SESSION['products'] = [
        'product1' => [
            'name' => 'Ao Dai To Tam Thêu Tay Cao Cấp',
            'price' => 250,
        ],
        'product2' => [
            'name' => 'Ao Dai To Tam Thêu Tay Cao Cấp',
            'price' => 250,
        ],
        'product3' => [
            'name' => 'Ao Dai To Tam Thêu Tay Cao Cấp',
            'price' => 250,
        ],
        'product4' => [
            'name' => 'Ao Dai To Tam Thêu Tay Cao Cấp',
            'price' => 250,
        ],
    ];
    $products = $_SESSION['products'];
}

foreach ($products as $id => $product) {
    echo "ID: $id, Name: {$product['name']}, Price: {$product['price']}<br>";
}
