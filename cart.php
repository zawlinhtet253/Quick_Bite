<?php 
include 'includes/db_connect.php';
include 'includes/header.php'; // Header ထဲမှာ <html>, <nav> အကုန်ပါပြီးသား ဖြစ်ရပါမယ်

// ၁။ Cart ထဲမှာ ပစ္စည်းရှိမရှိ အရင်စစ်မယ်
$cart_empty = empty($_SESSION['cart']);

// ၂။ Menu Items အားလုံးကို Database ကနေ ဆွဲထုတ်ထားမယ်
$stmt = $conn->query("SELECT * FROM menu_items");
$menu_items = $stmt->fetchAll(PDO::FETCH_UNIQUE);
?>

<div class="container" style="max-width: 1100px; margin: 40px auto; padding: 20px;">
    <?php if (isset($_SESSION['error'])): ?>
        <div style="background-color: #fee2e2; border-left: 5px solid #ef4444; color: #b91c1c; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-exclamation-circle" style="font-size: 20px;"></i>
            <div>
                <strong style="display: block;">မှာယူ၍မရသေးပါ!</strong>
                <span style="font-size: 14px;"><?= $_SESSION['error']; ?></span>
            </div>
            <?php unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    <h2 style="margin-bottom: 30px; font-weight: 600;">Your <span>Shopping Cart</span> 🛒</h2>

    <?php if ($cart_empty): ?>
        <div style="text-align: center; padding: 80px 20px; background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <i class="fas fa-shopping-basket" style="font-size: 60px; color: #ddd; margin-bottom: 20px;"></i>
            <h3>Your cart is empty!</h3>
            <p style="color: #888;">Delicious food is just a few clicks away.</p>
            <a href="index.php" class="nav-btn" style="display: inline-block; margin-top: 20px; text-decoration: none;">Browse Restaurants</a>
        </div>
    <?php else: ?>
        <div style="background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: #fafafa; color: #666; font-size: 14px;">
                    <tr>
                        <th style="padding: 20px; text-align: left;">Item</th>
                        <th style="padding: 20px; text-align: center;">Price</th>
                        <th style="padding: 20px; text-align: center;">Quantity</th>
                        <th style="padding: 20px; text-align: right;">Subtotal</th>
                        <th style="padding: 20px;"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total_amount = 0;
                    foreach ($_SESSION['cart'] as $id => $item): 
                        $db_data = $menu_items[$id] ?? null;
                        if (!$db_data) continue;
                        $subtotal = $db_data['price'] * $item['qty'];
                        $total_amount += $subtotal;
                    ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 20px;">
                           <div style="display: flex; align-items: center; gap: 15px;">
                                <div style="background: <?= $db_data['bg_color'] ?>; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; border-radius: 12px; font-size: 22px;">
                                    <?= $db_data['emoji'] ?>
                                </div>
                                <span style="font-weight: 600;"><?= htmlspecialchars($db_data['name']) ?></span>
                           </div>
                        </td>
                        <td style="padding: 20px; text-align: center; color: #666;">
                            <?= number_format($db_data['price']) ?> MMK
                        </td>
                        <td style="padding: 20px; text-align: center;">
                            <div style="display: flex; align-items: center; justify-content: center; gap: 12px;">
                                <a href="_actions/update_cart.php?id=<?= $id ?>&action=decrease" class="qty-btn">-</a>
                                <span style="font-weight: bold; min-width: 25px;"><?= $item['qty'] ?></span>
                                <a href="_actions/update_cart.php?id=<?= $id ?>&action=increase" class="qty-btn">+</a>
                            </div>
                        </td>
                        <td style="padding: 20px; text-align: right; font-weight: bold; color: #ff6600;">
                            <?= number_format($subtotal) ?> MMK
                        </td>
                        <td style="padding: 20px; text-align: center;">
                            <a href="_actions/remove_from_cart.php?id=<?= $id ?>" style="color: #ff4757;"><i class="fas fa-trash-alt"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div style="padding: 35px; text-align: right; background: #fffcf9; border-top: 2px dashed #eee;">
                <p style="color: #777; margin-bottom: 5px; font-size: 14px;">Total Payable Amount</p>
                <h2 style="color: #333; margin: 0;">Total: <span style="color: #ff6600; font-size: 32px;"><?= number_format($total_amount) ?> MMK</span></h2>
                
                <div style="margin-top: 25px; display: flex; justify-content: flex-end; gap: 15px;">
                    <a href="index.php" style="text-decoration: none; color: #666; padding: 12px 25px; border-radius: 12px; border: 1px solid #ddd; font-weight: 500;">Back to Shop</a>
                    <a href="checkout.php" class="nav-btn" style="text-decoration: none; padding: 12px 45px; border-radius: 12px; font-weight: bold; box-shadow: 0 4px 15px rgba(255, 102, 0, 0.3);">Checkout Now</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>