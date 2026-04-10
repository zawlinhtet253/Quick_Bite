<?php
session_start();
// Path ကို သင့် folder structure အတိုင်း ပြန်စစ်ပါ (../ သို့မဟုတ် ../../)
include '../../includes/db_connect.php'; 

// POST အစား GET နဲ့ စစ်ပါမယ်
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // ၁။ နာမည်အရင်ယူမယ် (Message မှာ ပြချင်လို့)
        $stmt = $conn->prepare("SELECT name FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        $cat = $stmt->fetch();

        if ($cat) {
            $name = $cat['name'];
            
            // ၂။ ပြီးမှ ဖျက်မယ်
            $delete = $conn->prepare("DELETE FROM categories WHERE id = ?");
            $delete->execute([$id]);
            
            $_SESSION['msg'] = "Category '$name' ကို အောင်မြင်စွာ ဖျက်သိမ်းပြီးပါပြီ။";
        } else {
            $_SESSION['error'] = "Category ရှာမတွေ့ပါ။";
        }
    } catch (PDOException $e) {
        // Foreign key error တက်ရင် (ဥပမာ- Menu item တွေ ကျန်နေသေးရင်)
        $_SESSION['error'] = "Category ကို ဖျက်၍မရပါ။ (Menu တွေနဲ့ ချိတ်ဆက်နေပါသည်)";
    }
} else {
    $_SESSION['error'] = "ID မပါရှိပါ။";
}

header("Location: ../categories.php");
exit();