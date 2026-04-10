<?php 
session_start();
include '../includes/db_connect.php';
// Admin Login စစ်ဆေးရန် (လိုအပ်လျှင်)
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { 
    header("Location: /QuickBite/login.php"); 
    exit(); 
}

// --- Status Update လုပ်ခြင်း (Action) ---
if (isset($_GET['action']) && isset($_GET['id'])) {
    $order_id = $_GET['id'];
    $new_status = $_GET['action']; // 'completed' or 'cancelled'
    
    $update_stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $update_stmt->execute([$new_status, $order_id]);
    
    header("Location: orders.php?msg=Status Updated Successfully");
    exit();
}

// --- အော်ဒါအားလုံးကို ဆွဲထုတ်ခြင်း ---
$stmt = $conn->query("SELECT * FROM orders ORDER BY order_date DESC");
$orders = $stmt->fetchAll();

include 'includes/header_admin.php'; 
?>

<style>
    .status-pill {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }
    /* ပို့ဆောင်နေဆဲ status အတွက် အရောင် (ဥပမာ- အပြာရောင် သို့မဟုတ် အဝါရောင်) */
    .status-pending { background: #fff5ee; color: #ff6600; }
    .status-preparing { background: #fef3c7; color: #d97706; }
    .status-delivering { background: #e0f2fe; color: #0284c7; } 
    .status-completed { background: #e7f9ee; color: #2ecc71; }
    .status-cancelled { background: #fee2e2; color: #dc2626; }

    .action-btn {
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 12px;
        text-decoration: none;
        margin-right: 5px;
        display: inline-block;
        transition: 0.2s;
    }
    .btn-complete { background: #2ecc71; color: white; }
    .btn-cancel { background: #e74c3c; color: white; }
    .btn-view { background: #3498db; color: white; }
    
    .action-btn:hover { opacity: 0.8; transform: translateY(-1px); }
    
    table { width: 100%; border-collapse: collapse; background: #fff; }
    th { text-align: left; padding: 15px; border-bottom: 2px solid #f8f9fa; color: #888; font-size: 14px; }
    td { padding: 15px; border-bottom: 1px solid #f8f9fa; font-size: 14px; vertical-align: middle; }
</style>

<div class="page-title" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h2>Manage Orders</h2>
        <p style="color: #888;">ဖောက်သည်များ၏ မှာယူမှုအားလုံးကို ဤနေရာတွင် စီမံခန့်ခွဲနိုင်ပါသည်။</p>
    </div>
    <?php if(isset($_GET['msg'])): ?>
        <div style="background: #e7f9ee; color: #2ecc71; padding: 10px 20px; border-radius: 10px; font-size: 14px;">
            <i class="fas fa-check-circle"></i> <?= $_GET['msg'] ?>
        </div>
    <?php endif; ?>
</div>

<div class="admin-card">
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer Details</th>
                    <th>Address & Payment</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th style="text-align: right;">Manage Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($orders) > 0): ?>
                    <?php foreach($orders as $order): ?>
                    <tr>
                        <td><strong>#<?= $order['id'] ?></strong></td>
                        <td>
                            <div style="font-weight: 600; color: #333;"><?= htmlspecialchars($order['customer_name']) ?></div>
                            <div style="font-size: 12px; color: #888;"><i class="fas fa-phone-alt"></i> <?= $order['phone'] ?></div>
                            <div style="font-size: 11px; color: #aaa;"><?= date('d M Y, h:i A', strtotime($order['order_date'])) ?></div>
                        </td>
                        <td>
                            <div style="max-width: 200px; font-size: 13px; line-height: 1.4;"><?= htmlspecialchars($order['delivery_address']) ?></div>
                            <div style="font-size: 11px; color: #ff6600; font-weight: 600; margin-top: 4px;">
                                <i class="fas fa-credit-card"></i> <?= strtoupper($order['payment_method']) ?>
                            </div>
                        </td>
                        <td><strong style="color: #333;"><?= number_format($order['total_amount']) ?> MMK</strong></td>
                        <td>
                            <span class="status-pill status-<?= $order['status'] ?>">
                                <?= $order['status'] ?>
                            </span>
                        </td>
                        <td style="text-align: right;">
                            <div class="action-group" style="display: flex; justify-content: flex-end; gap: 5px;">
                                
                                <?php if($order['status'] == 'pending'): ?>
                                    <a href="actions/update_status.php?action=preparing&id=<?= $order['id'] ?>" class="action-btn btn-complete" title="Accept Order">
                                        <i class="fas fa-check"></i>
                                    </a>

                                <?php elseif($order['status'] == 'preparing'): ?>
                                    <a href="actions/update_status.php?action=delivering&id=<?= $order['id'] ?>" class="action-btn btn-next" style="background: #3498db; color: white;" title="Mark as delivering">
                                        <i class="fas fa-motorcycle"></i>
                                    </a>

                                <?php elseif($order['status'] == 'delivering'): ?>
                                    <a href="actions/update_status.php?action=completed&id=<?= $order['id'] ?>" class="action-btn btn-complete" title="Complete Order">
                                        <i class="fas fa-check-double"></i>
                                    </a>
                                <?php endif; ?>

                                <?php if($order['status'] != 'completed' && $order['status'] != 'cancelled'): ?>
                                    <a href="actions/update_status.php?action=cancelled&id=<?= $order['id'] ?>" class="action-btn btn-cancel" onclick="return confirm('Cancel this order?')" title="Cancel">
                                        <i class="fas fa-times"></i>
                                    </a>
                                <?php endif; ?>

                                <a href="order_detail.php?id=<?= $order['id'] ?>" class="action-btn btn-view" title="View Details" style="background: #6c757d; color: white;">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px; color: #999;">မှာယူထားသော အော်ဒါမှတ်တမ်း မရှိသေးပါ။</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer_admin.php'; ?> 