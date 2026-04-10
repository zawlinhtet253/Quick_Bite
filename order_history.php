<?php
session_start();
include 'includes/db_connect.php';
include 'includes/header.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

try {
    // သင့် Database ထဲက column နာမည် order_date ကို ပြောင်းသုံးထားပါတယ်
    $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    $orders = [];
}
?>

<style>
    /* CSS ကတော့ အရင်အတိုင်းပဲ ထားလို့ရပါတယ် */
    .order-history-container { background: #f8f9fa; min-height: calc(100vh - 150px); padding: 60px 20px; }
    .history-card { background: #fff; max-width: 900px; margin: 0 auto; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); padding: 40px; }
    .history-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid #fff5ee; padding-bottom: 20px; }
    .history-header h2 span { color: #ff6600; }
    .order-item { border: 1px solid #eee; border-radius: 15px; padding: 20px; margin-bottom: 15px; display: grid; grid-template-columns: auto 1fr auto auto; align-items: center; gap: 20px; transition: 0.3s; }
    .order-item:hover { border-color: #ff6600; }
    .order-icon { width: 50px; height: 50px; background: #fff5ee; color: #ff6600; border-radius: 12px; display: flex; align-items: center; justify-content: center; }
    .order-status { padding: 6px 15px; border-radius: 20px; font-size: 12px; font-weight: bold; }
    .status-pending { background: #fff5ee; color: #ff9900; }
    .status-completed { background: #e7f9ee; color: #2ecc71; }
    .order-price { font-weight: bold; color: #333; }
</style>

<div class="order-history-container">
    <div class="history-card">
        <div class="history-header">
            <h2 style="font-weight: bold;">Order <span>History</span></h2>
            <a href="index.php" style="color: #ff6600; text-decoration: none; font-size: 14px; font-weight: bold;">+ Order More</a>
        </div>

        <?php if (count($orders) > 0): ?>
            <div class="order-list">
                <?php foreach ($orders as $order): ?>
                    <div class="order-item">
                        <div class="order-icon"><i class="fas fa-utensils"></i></div>
                        <div class="order-info">
                            <h4 style="margin:0;">Order #<?= $order['id'] ?></h4>
                            <p style="margin:0; font-size: 13px; color: #888;"><?= date('d M Y, h:i A', strtotime($order['order_date'])) ?></p>
                        </div>
                        <div>
                            <span class="order-status status-<?= $order['status'] ?>">
                                <?= ucfirst($order['status']) ?>
                            </span>
                        </div>
                        <div class="order-price">
                            <?= number_format($order['total_amount']) ?> MMK
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 50px;">
                <img src="https://cdn-icons-png.flaticon.com/512/17568/17568233.png" width="100" style="opacity: 0.3; margin-bottom: 20px;">
                <p style="color: #888;">မှာယူမှုမှတ်တမ်း မရှိသေးပါ။</p>
                <a href="index.php" class="btn" style="background: #ff6600; color: white; border-radius: 10px; padding: 10px 20px; text-decoration: none;">ပြန်လည်မှာယူရန်</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>