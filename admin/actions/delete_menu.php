<?php
session_start();
include '../../includes/db_connect.php';

// ၁။ Admin ဟုတ်မဟုတ် အရင်စစ်မယ်
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// ၂။ ID ရမရ စစ်မယ် (URL ကနေ လာတာပဲဖြစ်ဖြစ် Form ကနေ လာတာပဲဖြစ်ဖြစ်)
$id = $_POST['id'] ?? $_GET['id'] ?? null;

if ($id) {
    try {
        // ၃။ Database ကနေ ဖျက်မယ်
        $stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ?");
        $stmt->execute([$id]);

        // အောင်မြင်ရင် Manage page ကို ပြန်ပို့မယ်
        $_SESSION['deleted'] = "Menu item '$name' deleted successfully!";
        header("Location: ../menu.php");
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    $_SESSION['deleted'] = "တစ်ခုခုမှား ယွင်းနေပါသည်။   ";
    header("Location: ../menu.php");
}