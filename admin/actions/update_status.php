<?php
session_start();
include '../../includes/db_connect.php';

// Security: Admin ဟုတ်မှသာ အလုပ်လုပ်ခွင့်ပေးမယ်
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Unauthorized access");
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $order_id = $_GET['id'];
    $new_status = $_GET['action'];
    
    // ခွင့်ပြုထားတဲ့ status များ
    $allowed = ['pending', 'preparing', 'delivering', 'completed', 'cancelled'];
    
    if (in_array($new_status, $allowed)) {
        try {
            $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $order_id]);
            
            $_SESSION['msg'] = "Order #$order_id status updated to $new_status.";
        } catch (PDOException $e) {
            $_SESSION['msg'] = "Error: " . $e->getMessage();
        }
    }
}

header("Location: ../orders.php");
exit();