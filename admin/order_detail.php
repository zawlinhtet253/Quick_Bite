<?php
session_start();
include '../includes/db_connect.php';
include 'includes/header_admin.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: order_history.php");
    exit();
}
$order_id = $_GET['id'];
$user_id = $_SESSION['user']['id'];

try {
    // ၁။ Order အခြေခံအချက်အလက်
    // Admin ဖြစ်စေ User ဖြစ်စေ ကြည့်လို့ရအောင် user_id စစ်တာကို ခေတ္တဖြုတ်ပြီး စမ်းကြည့်ပါ
    $order_stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
    $order_stmt->execute([$order_id]);
    $order = $order_stmt->fetch();

    if (!$order) {
        die("<div class='container' style='padding:50px; text-align:center;'><h3>Order Not Found! (ID: ".htmlspecialchars($order_id).")</h3><a href='order_history.php'>Go Back</a></div>");
    }

    // ၂။ Order Items များ (JOIN ကို table name များ မှန်မမှန် စစ်ပါ)
    $items_stmt = $conn->prepare("
        SELECT oi.*, m.name as item_name 
        FROM order_items oi
        JOIN menu_items m ON oi.item_id = m.id  -- ဒီနေရာမှာ menu_item_id အစား item_id ကို ပြောင်းသုံးထားပါတယ်
        WHERE oi.order_id = ?
    ");
    $items_stmt->execute([$order_id]);
    $items = $items_stmt->fetchAll();

} catch (PDOException $e) {
    // ဘာမှားနေလဲ သိရအောင် error message ကို သေချာထုတ်ကြည့်ပါ
    die("Database Error: " . $e->getMessage());
}
?>

<style>
    .order-detail-container { background: #f8f9fa; min-height: calc(100vh - 150px); padding: 40px 20px; }
    .detail-card { background: #fff; max-width: 750px; margin: 0 auto; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #eee; }
    .detail-header { background: #ff6600; color: white; padding: 40px 30px; text-align: center; }
    .detail-body { padding: 40px; }
    
    /* Info Sections */
    .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin-bottom: 40px; }
    .info-box h5 { color: #888; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; }
    .info-box p { color: #333; font-weight: 500; margin: 0; line-height: 1.6; }

    /* Items Table */
    .item-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
    .item-table th { text-align: left; padding: 15px 0; border-bottom: 2px solid #f8f9fa; color: #888; font-size: 14px; }
    .item-table td { padding: 20px 0; border-bottom: 1px solid #f8f9fa; }
    
    .status-badge { display: inline-block; padding: 6px 18px; border-radius: 20px; font-size: 13px; font-weight: bold; margin-top: 15px; }
    .status-badge.preparing { background: #fff5ee; color: #ff6600; }
    .status-badge.delivering { background: #e3f2fd; color: #1976d2; }
    .status-badge.completed { background: #e7f9ee; color: #2ecc71; }
    
    .total-row { display: flex; justify-content: space-between; align-items: center; background: #fffcf9; padding: 20px; border-radius: 12px; }
</style>

<div class="order-detail-container">
    <div class="detail-card">
        <div class="detail-header">
            <i class="fas fa-receipt" style="font-size: 40px; margin-bottom: 15px; opacity: 0.8;"></i>
            <h2 style="margin:0;">Order #<?= $order['id'] ?></h2>
            <p style="margin: 5px 0; opacity: 0.9;">Placed on <?= date('d M Y, h:i A', strtotime($order['order_date'])) ?></p>
            
            <div class="status-badge <?= $order['status'] ?>">
                <i class="fas fa-circle" style="font-size: 8px; vertical-align: middle;"></i> 
                <?= ucfirst($order['status'] == 'shipped' ? 'delivering' : $order['status']) ?>
            </div>
        </div>

        <div class="detail-body">
            <div class="info-grid">
                <div class="info-box">
                    <h5>Delivery Details</h5>
                    <p><strong><?= htmlspecialchars($order['customer_name']) ?></strong></p>
                    <p><?= htmlspecialchars($order['phone']) ?></p>
                    <p style="font-size: 14px; color: #666;"><?= nl2br(htmlspecialchars($order['delivery_address'])) ?></p>
                </div>
                <div class="info-box">
                    <h5>Payment Method</h5>
                    <p><i class="fas fa-wallet" style="color: #ff6600;"></i> <?= strtoupper($order['payment_method']) ?></p>
                </div>
            </div>

            <h5 style="color: #888; font-size: 12px; text-transform: uppercase; margin-bottom: 15px;">Your Items</h5>
            <table class="item-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th style="text-align: center;">Qty</th>
                        <th style="text-align: right;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td>
                                <div style="font-weight: 600; color: #333;"><?= htmlspecialchars($item['item_name']) ?></div>
                                <div style="font-size: 12px; color: #999;"><?= number_format($item['price']) ?> MMK / unit</div>
                            </td>
                            <td style="text-align: center; color: #555;">x <?= $item['quantity'] ?></td>
                            <td style="text-align: right; font-weight: bold; color: #333;">
                                <?= number_format($item['quantity'] * $item['price']) ?> MMK
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="total-row">
                <span style="color: #555; font-weight: bold;">Grand Total</span>
                <span style="font-size: 24px; color: #ff6600; font-weight: 800;">
                    <?= number_format($order['total_amount']) ?> <small style="font-size: 14px;">MMK</small>
                </span>
            </div>

            <div style="margin-top: 50px; text-align: center;">
                <a href="order_history.php" style="color: #ff6600; text-decoration: none; font-weight: bold;">
                    <i class="fas fa-long-arrow-alt-left"></i> Back to Order History
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer_admin.php'; ?>