<?php
session_start();
include '../../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $emoji = $_POST['emoji'];

    $sql = "INSERT INTO categories (name, emoji) VALUES (?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt->execute([$name, $emoji])) {
        $_SESSION['msg'] = "Category '$name' ကို အောင်မြင်စွာ ထည့်သွင်းပြီးပါပြီ။";
    }
    header("Location: ../categories.php");
    exit();
}