<?php
session_start();
include '../includes/db_connect.php';

// ၁။ Login နဲ့ Cart ရှိမရှိ အရင်စစ်မယ်
if (!isset($_SESSION['user']) || empty($_SESSION['cart'])) {
    header("Location: ../index.php");
    exit();
}

// ၂။ အချက်အလက်များကို Session နှင့် Form မှ ရယူခြင်း
$user_id = $_SESSION['user']['id'];
$customer_name = $_SESSION['user']['name']; 
$phone = $_POST['phone']; 
$address = $_POST['address'];
$payment_method = $_POST['payment_method'];

// ၃။ Menu Items ဈေးနှုန်းများကို DB မှ ယူခြင်း
$stmt = $conn->query("SELECT * FROM menu_items");
$menu_items = $stmt->fetchAll(PDO::FETCH_UNIQUE);

// ၄။ Total Amount တွက်ချက်ခြင်း
$total_amount = 0;
foreach ($_SESSION['cart'] as $id => $item) {
    if (isset($menu_items[$id])) {
        $total_amount += $menu_items[$id]['price'] * $item['qty'];
    }
}

// --- ၄.၅။ Pending Order ၃ ခုထက် ကျော်မကျော် စစ်ဆေးခြင်း (NEW LOGIC) ---
$check_sql = "SELECT COUNT(*) FROM orders WHERE user_id = ? AND status = 'pending'";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->execute([$user_id]);
$pending_orders = $check_stmt->fetchColumn();

if ($pending_orders >= 3) {
    // မှာယူခွင့် မပေးဘဲ error message နဲ့ cart ကို ပြန်လွှတ်မယ်
    $_SESSION['error'] = "လူကြီးမင်းတွင် Pending အော်ဒါ ၃ ခုရှိနေပါသဖြင့် ထပ်မံမှာယူ၍ မရသေးပါ။";
    header("Location: ../cart.php");
    exit();
}
// ------------------------------------------------------------------

try {
    $conn->beginTransaction();

    // ၅။ Orders Table ထဲကို သိမ်းခြင်း
    $sql_order = "INSERT INTO orders (user_id, customer_name, phone, total_amount, delivery_address, payment_method, status, order_date) 
                  VALUES (:user_id, :name, :phone, :total, :address, :payment, 'pending', NOW())";
    
    $stmt_order = $conn->prepare($sql_order);
    $stmt_order->execute([
        ':user_id' => $user_id,
        ':name' => $customer_name,
        ':phone' => $phone,
        ':total' => $total_amount,
        ':address' => $address,
        ':payment' => $payment_method
    ]);

    $order_id = $conn->lastInsertId();

    // ၆။ Order Items Table ထဲကို တစ်ခုချင်းစီ သိမ်းခြင်း
    $sql_items = "INSERT INTO order_items (order_id, item_id, quantity, price) 
                  VALUES (:order_id, :item_id, :qty, :price)";
    $stmt_items = $conn->prepare($sql_items);

    foreach ($_SESSION['cart'] as $id => $item) {
        if (isset($menu_items[$id])) {
            $stmt_items->execute([
                ':order_id' => $order_id,
                ':item_id' => $id,
                ':qty' => $item['qty'],
                ':price' => $menu_items[$id]['price']
            ]);
        }
    }

    $conn->commit();

    // ၇။ Cart ရှင်းပြီး Success Page သို့ လွှတ်ခြင်း
    unset($_SESSION['cart']);
    $_SESSION['order_success'] = "Order တင်ခြင်း အောင်မြင်ပါသည်။";
    header("Location: ../order_success.php");

} catch (Exception $e) {
    $conn->rollBack();
    die("Error placing order: " . $e->getMessage());
}