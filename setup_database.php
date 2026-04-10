<?php
include 'includes/db_connect.php';

try {
    // ၁။ Table အားလုံးကို ဆောက်ခြင်း
    $sql = "
        CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(50) NOT NULL,
            emoji VARCHAR(10)
        );

        CREATE TABLE IF NOT EXISTS menu_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            category_id INT,
            name VARCHAR(100) NOT NULL,
            cuisine VARCHAR(100),
            price DECIMAL(10,2) NOT NULL,
            emoji VARCHAR(10),
            rating VARCHAR(10),
            time VARCHAR(20),
            badge VARCHAR(20),
            bg_color VARCHAR(20),
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
        );

        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL, -- 255 က Hash အတွက် အကောင်းဆုံးပါ
            role ENUM('admin', 'user') DEFAULT 'user',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        );

        CREATE TABLE IF NOT EXISTS orders ( 
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT,
            total_amount DECIMAL(10,2) NOT NULL,
            -- STATUS မှာ 'preparing' နဲ့ 'delivering' ကို သေချာထည့်ပေးထားပါတယ်
            status ENUM('pending', 'preparing', 'delivering', 'completed', 'cancelled') DEFAULT 'pending',
            delivery_address TEXT,
            customer_name VARCHAR(100), -- Admin table မှာ ပြဖို့အတွက်
            phone VARCHAR(20),          -- Admin table မှာ ပြဖို့အတွက် 
            payment_method VARCHAR(20) DEFAULT 'COD',
            order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        );

        CREATE TABLE IF NOT EXISTS order_items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            order_id INT,
            item_id INT,
            quantity INT NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
            FOREIGN KEY (item_id) REFERENCES menu_items(id) ON DELETE CASCADE
        );
    ";
    $conn->exec($sql);
    echo "<b>Step 1:</b> Tables created/updated successfully!<br>";

    // ၂။ Data အဟောင်းများကို ရှင်းလင်းခြင်း
    $conn->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $conn->exec("TRUNCATE TABLE categories");
    $conn->exec("TRUNCATE TABLE menu_items");
    $conn->exec("TRUNCATE TABLE users");
    $conn->exec("SET FOREIGN_KEY_CHECKS = 1;");

    // ၃။ Categories (အမျိုးအစား ၈ ခု) ထည့်ခြင်း
    $conn->exec("INSERT INTO categories (id, name, emoji) VALUES 
        (1, 'Pizza', '🍕'), 
        (2, 'Burgers', '🍔'), 
        (3, 'Sushi', '🍣'), 
        (4, 'Indian', '🍛'), 
        (5, 'Chinese', '🍜'), 
        (6, 'Desserts', '🍰'),
        (7, 'Healthy', '🥗'),
        (8, 'Tacos', '🌮')
    ");

    // ၄။ Menu Items (HTML ထဲမှာပါတဲ့ Restaurant Cards ၆ ခု) ထည့်ခြင်း
    $conn->exec("INSERT INTO menu_items (category_id, name, cuisine, price, emoji, rating, time, badge, bg_color) VALUES 
        (1, 'Pizza Palace', 'Italian · Pizza', 15000, '🍕', '4.8', '20 min', 'Popular', '#fff3e0'),
        (2, 'Burger House', 'American · Burgers', 8500, '🍔', '4.6', '25 min', 'Popular', '#fce4ec'),
        (3, 'Sushi World', 'Japanese · Sushi', 12000, '🍣', '4.7', '30 min', 'New', '#e8f5e9'),
        (4, 'Spice Garden', 'Indian · Curry', 9000, '🍛', '4.5', '35 min', NULL, '#ede7f6'),
        (5, 'Dragon Noodles', 'Chinese · Noodles', 7500, '🍜', '4.4', '20 min', 'New', '#e3f2fd'),
        (6, 'Sweet Treats', 'Desserts · Bakery', 5000, '🍰', '4.9', '15 min', 'Popular', '#fff8e1')
    ");

    // ၅။ Users (Hash လုပ်ပြီး သေချာထည့်ခြင်း)
    $password_to_hash = "password"; 
    $hashed_pass = password_hash($password_to_hash, PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['Admin User', 'admin@quickbite.com', $hashed_pass, 'admin']);
    $stmt->execute(['Alice', 'alice@gmail.com', $hashed_pass, 'user']);
    
    echo "<b>Step 2:</b> Test accounts created with proper Hashing.<br>";
    echo "<h2>Setup Complete! 🎉</h2>";
    echo "Login: <b>alice@gmail.com</b> / Password: <b>password</b>";

} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>