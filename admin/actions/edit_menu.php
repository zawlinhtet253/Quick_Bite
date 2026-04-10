<?php
session_start();
include '../../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $bg_color = $_POST['bg_color'];

    try {
        $sql = "UPDATE menu_items SET 
                name = ?, 
                category_id = ?, 
                price = ?, 
                bg_color = ? 
                WHERE id = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([$name, $category_id, $price, $bg_color, $id]);

        $_SESSION['msg'] = "Menu updated successfully!";
        header("Location: ../menu.php");
        exit();

    } catch (PDOException $e) {
        die("Update Error: " . $e->getMessage());
    }
}