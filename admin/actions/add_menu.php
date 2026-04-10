<?php
session_start();
include '../../includes/db_connect.php';

// Security Check
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Unauthorized access");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Form data တွေကို လက်ခံမယ်
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $cuisine = $_POST['cuisine'];
    $price = $_POST['price'];
    $emoji = $_POST['emoji'];
    $rating = $_POST['rating'] ?: '5.0';
    $time = $_POST['time'] ?: '20 min';
    $badge = $_POST['badge'];
    $bg_color = $_POST['bg_color'] ?: '#f0f0f0';

    try {
        $sql = "INSERT INTO menu_items (category_id, name, cuisine, price, emoji, rating, time, badge, bg_color) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$category_id, $name, $cuisine, $price, $emoji, $rating, $time, $badge, $bg_color]);

        $_SESSION['msg'] = "Menu item '$name' added successfully!";
        header("Location: ../menu.php");
        exit();

    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    header("Location: ../add_menu.php");
    exit();
}