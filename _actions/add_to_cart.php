<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];

    // Cart session မရှိသေးရင် အသစ်တည်ဆောက်မယ်
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Cart ထဲမှာ ရှိပြီးသားဆိုရင် qty ပေါင်းမယ်၊ မရှိရင် အသစ်ထည့်မယ်
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$id] = [
            "name" => $name,
            "price" => $price,
            "qty" => $qty
        ];
    }

    // မူလစာမျက်နှာကို ပြန်ပို့မယ်
    header("Location: ../index.php?status=success");
    exit();
}