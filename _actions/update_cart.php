<?php
session_start();

if (isset($_GET['id']) && isset($_GET['action'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];

    if (isset($_SESSION['cart'][$id])) {
        if ($action === 'increase') {
            $_SESSION['cart'][$id]['qty'] += 1;
        } elseif ($action === 'decrease') {
            $_SESSION['cart'][$id]['qty'] -= 1;
            
            // အရေအတွက် ၀ ဖြစ်သွားရင် Cart ထဲကနေ အလိုအလျောက် ဖျက်မယ်
            if ($_SESSION['cart'][$id]['qty'] < 1) {
                unset($_SESSION['cart'][$id]);
            }
        }
    }
}

// ပြင်ဆင်ပြီးရင် Cart page ကို ပြန်ပို့မယ်
header("Location: ../cart.php");
exit();