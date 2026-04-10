<?php 
session_start();
include '../includes/db_connect.php';
// Admin Login စစ်ဆေးရန် (လိုအပ်လျှင်)
// session_start() ကို အပေါ်ဆုံးမှာ အမြဲထည့်ရပါမယ်
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// User login ဝင်မထားရင် သို့မဟုတ် Role က admin မဟုတ်ရင် login page ကို ပြန်ပို့မယ်
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: /QuickBite/login.php?error=unauthorized");
    exit();
}


// --- Dashboard Statistics ဆွဲထုတ်ခြင်း ---

// ၁။ စုစုပေါင်း အော်ဒါအရေအတွက်
$total_orders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();

// ၂။ Pending ဖြစ်နေဆဲ အော်ဒါများ
$pending_orders = $conn->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();

// ၃။ အောင်မြင်စွာ ပို့ဆောင်ပြီးသော အော်ဒါများမှ စုစုပေါင်းရရှိငွေ
$total_revenue = $conn->query("SELECT SUM(total_amount) FROM orders WHERE status = 'completed'")->fetchColumn();

// ၄။ နောက်ဆုံးမှာယူထားသော အော်ဒါ ၅ ခုကို ဆွဲထုတ်ခြင်း
$stmt = $conn->query("SELECT * FROM orders ORDER BY order_date DESC LIMIT 5");
$recent_orders = $stmt->fetchAll();

// Layout Header ကို ခေါ်ယူခြင်း
include 'includes/header_admin.php'; 
?>

<div class="page-title">
    <h2>Dashboard Overview</h2>
    <p style="color: #888;">QuickBite ရဲ့ လက်ရှိအခြေအနေကို တစ်နေရာတည်းမှာ ကြည့်ရှုနိုင်ပါတယ်။</p>
</div>

<style>
    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }
    .stat-card {
        background: #fff;
        padding: 25px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.02);
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .icon-blue { background: #eef2ff; color: #4338ca; }
    .icon-orange { background: #fff5ee; color: #ff6600; }
    .icon-green { background: #f0fdf4; color: #15803d; }

    .stat-info h3 { margin: 0; font-size: 24px; color: #333; }
    .stat-info p { margin: 0; color: #888; font-size: 14px; }

    /* Table Custom Styles */
    .status-pill {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }
    .status-pending { background: #fff5ee; color: #ff6600; }
    .status-completed { background: #e7f9ee; color: #2ecc71; }
    .status-cancelled { background: #feebeb; color: #e74c3c; }

    .table-responsive { width: 100%; overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th { text-align: left; padding: 15px; color: #666; border-bottom: 2px solid #f8f9fa; font-weight: 500; }
    td { padding: 15px; border-bottom: 1px solid #f8f9fa; color: #444; vertical-align: middle; }
</style>

<div class="stats-container">
    <div class="stat-card">
        <div class="stat-icon icon-blue"><i class="fas fa-shopping-basket"></i></div>
        <div class="stat-info">
            <h3><?= number_format($total_orders) ?></h3>
            <p>Total Orders</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon icon-orange"><i class="fas fa-clock"></i></div>
        <div class="stat-info">
            <h3><?= number_format($pending_orders) ?></h3>
            <p>Pending Orders</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon icon-green"><i class="fas fa-wallet"></i></div>
        <div class="stat-info">
            <h3><?= number_format($total_revenue ?: 0) ?> K</h3>
            <p>Total Revenue</p>
        </div>
    </div>
</div>

<div class="admin-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3 style="margin: 0; font-size: 18px;">Recent Orders</h3>
        <a href="orders.php" style="color: #ff6600; text-decoration: none; font-size: 14px; font-weight: 500;">View All <i class="fas fa-arrow-right"></i></a>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Total Amount</th>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th style="text-align: center;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($recent_orders) > 0): ?>
                    <?php foreach($recent_orders as $order): ?>
                    <tr>
                        <td>#<?= $order['id'] ?></td>
                        <td>
                            <div style="font-weight: 600;"><?= htmlspecialchars($order['customer_name']) ?></div>
                            <div style="font-size: 12px; color: #999;"><?= $order['phone'] ?></div>
                        </td>
                        <td style="font-weight: 600;"><?= number_format($order['total_amount']) ?> MMK</td>
                        <td style="color: #666; font-size: 13px;"><?= date('M d, Y h:i A', strtotime($order['order_date'])) ?></td>
                        <td>
                            <span class="status-pill status-<?= $order['status'] ?>">
                                <?= $order['status'] ?>
                            </span>
                        </td>
                        <td style="text-align: center;">
                            <a href="order_detail.php?id=<?= $order['id'] ?>" style="color: #555; background: #f0f0f0; padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 12px;">
                                Details
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px; color: #999;">မှာယူထားသော အော်ဒါ မရှိသေးပါ။</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php 
// Layout Footer ကို ခေါ်ယူခြင်း
include 'includes/footer_admin.php'; 
?>