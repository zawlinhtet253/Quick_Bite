<?php
session_start();
include '../../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $emoji = $_POST['emoji'];

    $sql = "UPDATE categories SET name = ?, emoji = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt->execute([$name, $emoji, $id])) {
        $_SESSION['msg'] = "Category ကို အပ်ဒိတ်လုပ်ပြီးပါပြီ။";
    }
    header("Location: ../categories.php");
    exit();
}