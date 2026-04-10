<?php 
include 'includes/db_connect.php';
include 'includes/header.php';

// ၁။ Login ဝင်ထားခြင်း ရှိမရှိ စစ်ဆေးမယ် (Login မဝင်ရသေးရင် ပေးမကြည့်ဘူး)
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

// ၂။ Cart ထဲမှာ ပစ္စည်းရှိမရှိ စစ်ဆေးမယ်
if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

// ၃။ Menu Items တွေကို Database ကနေ ဆွဲထုတ်မယ်
$stmt = $conn->query("SELECT * FROM menu_items");
$menu_items = $stmt->fetchAll(PDO::FETCH_UNIQUE);

$total_amount = 0;
foreach ($_SESSION['cart'] as $id => $item) {
    if (isset($menu_items[$id])) {
        $total_amount += $menu_items[$id]['price'] * $item['qty'];
    }
}
?>

<div class="container" style="max-width: 900px; margin: 40px auto; padding: 20px;">
    <h2 style="margin-bottom: 30px;">Checkout <span>Process</span> 💳</h2>

    <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px;">
        
        <div style="background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <h3 style="margin-bottom: 20px;"><i class="fas fa-truck"></i> Delivery Details</h3>
            
            <form action="_actions/confirm_order.php" method="POST" class="auth-form">
                <div class="input-group">
                    <label>Recipient Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($_SESSION['user']['name']) ?>" required>
                </div>

                <div class="input-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" placeholder="09xxxxxxxxx" required>
                </div>

                <div class="input-group">
                    <label>Delivery Address</label>
                    <textarea name="address" style="padding: 14px; border: 1px solid #ddd; border-radius: 12px; height: 100px; outline: none;" placeholder="အိမ်အမှတ်၊ လမ်း၊ မြို့နယ်..." required></textarea>
                </div>

                <div class="input-group">
                    <label>Payment Method</label>
                    <select name="payment_method" style="padding: 14px; border: 1px solid #ddd; border-radius: 12px; outline: none;">
                        <option value="cod">Cash on Delivery (COD)</option>
                        <option value="kpay">KBZPay</option>
                        <option value="ayapay">AYAPay</option>
                    </select>
                </div>

                <button type="submit" class="nav-btn" style="width: 100%; margin-top: 20px; padding: 15px; font-weight: bold;">
                    Confirm & Place Order
                </button>
            </form>
        </div>

        <div style="background: #fff; padding: 25px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); height: fit-content;">
            <h3 style="margin-bottom: 20px;">Order Summary</h3>
            
            <?php foreach ($_SESSION['cart'] as $id => $item): 
                $db_data = $menu_items[$id] ?? null;
                if (!$db_data) continue;
            ?>
                <div style="display: flex; justify-content: space-between; margin-bottom: 15px; font-size: 14px;">
                    <span><?= htmlspecialchars($db_data['name']) ?> (x<?= $item['qty'] ?>)</span>
                    <span style="font-weight: bold;"><?= number_format($db_data['price'] * $item['qty']) ?> MMK</span>
                </div>
            <?php endforeach; ?>

            <hr style="border: 0; border-top: 1px dashed #ddd; margin: 15px 0;">
            
            <div style="display: flex; justify-content: space-between; font-size: 18px; font-weight: bold;">
                <span>Total:</span>
                <span style="color: #ff6600;"><?= number_format($total_amount) ?> MMK</span>
            </div>

            <div style="margin-top: 20px; font-size: 12px; color: #888; background: #fef9f5; padding: 10px; border-radius: 10px;">
                <i class="fas fa-info-circle"></i> ပစ္စည်းရောက်မှ ငွေချေစနစ် (COD) ဖြင့် လက်ခံဆောင်ရွက်ပေးနေပါသည်။
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>