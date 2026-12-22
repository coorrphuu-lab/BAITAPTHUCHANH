<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli('localhost', 'root', '');
    $conn->set_charset('utf8mb4');
    $conn->query('CREATE DATABASE IF NOT EXISTS THOITRANG CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $conn->select_db('THOITRANG');

    $conn->query("
        CREATE TABLE IF NOT EXISTS categories (
            id INT NOT NULL AUTO_INCREMENT,
            name VARCHAR(100) NOT NULL,
            PRIMARY KEY (id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $conn->query("
        CREATE TABLE IF NOT EXISTS products (
            id INT NOT NULL AUTO_INCREMENT,
            name VARCHAR(255) NOT NULL,
            category_id INT NOT NULL,
            image VARCHAR(255) NOT NULL,
            description TEXT,
            price DECIMAL(12,2) NOT NULL,
            saleprice DECIMAL(5,2) NOT NULL DEFAULT 0,
            created DATETIME NOT NULL,
            quantity INT NOT NULL DEFAULT 0,
            keyword VARCHAR(255),
            status TINYINT NOT NULL DEFAULT 0,
            PRIMARY KEY (id),
            INDEX idx_products_category (category_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");

    $categoryCount = $conn->query('SELECT COUNT(*) AS total FROM categories')->fetch_assoc();
    if ((int) $categoryCount['total'] === 0) {
        $conn->query("
            INSERT INTO categories (name) VALUES
                ('Thời trang nam'),
                ('Thời trang nữ'),
                ('Giày dép'),
                ('Phụ kiện')
        ");
    }
} catch (Throwable $e) {
    throw new RuntimeException('Không thể kết nối hoặc khởi tạo cơ sở dữ liệu MySQL: ' . $e->getMessage(), 0, $e);
}
