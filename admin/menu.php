<?php 
session_start();
include '../includes/db_connect.php';

// Admin Security Check
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { 
    header("Location: ../login.php"); 
    exit(); 
}

// Menu Items နဲ့ Category Name ကို Join ပြီး ဆွဲထုတ်မယ်
$query = "SELECT m.*, c.name as category_name 
          FROM menu_items m 
          LEFT JOIN categories c ON m.category_id = c.id 
          ORDER BY m.id DESC";
$stmt = $conn->query($query);
$menu_items = $stmt->fetchAll();

include 'includes/header_admin.php'; 
?>

<style>
    .admin-card { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; padding: 15px; color: #888; font-size: 13px; border-bottom: 2px solid #f8f9fa; }
    td { padding: 15px; border-bottom: 1px solid #f8f9fa; vertical-align: middle; }

    .item-icon { width: 45px; height: 45px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .badge-cate { background: #f0f7ff; color: #007bff; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 600; }
    .badge-popular { background: #fff3e0; color: #ff9800; font-size: 10px; padding: 2px 6px; border-radius: 4px; margin-left: 5px; }
    
    .action-group { display: flex; gap: 8px; justify-content: flex-end; }
    .btn-edit { background: #f39c12; color: white; }
    .btn-delete { background: #e74c3c; color: white; }
    .btn-add { background: #ff6600; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 14px; transition: 0.3s; }
    .btn-add:hover { background: #e65c00; box-shadow: 0 4px 15px rgba(255, 102, 0, 0.3); }
</style>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div>
        <h2 style="margin: 0;">Manage Menu Items</h2>
        <p style="color: #888; font-size: 14px; margin: 5px 0 0 0;">အစားအသောက် စာရင်းများကို ဤနေရာတွင် စီမံနိုင်ပါသည်။</p>
    </div>
    <a href="add_menu.php" class="btn-add">
        <i class="fas fa-plus"></i> Add New Item
    </a>
</div>

<?php if(isset($_SESSION['msg'])): ?>
    <div style="background: #e7f9ee; color: #2ecc71; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border: 1px solid #bbf7d0;">
        <i class="fas fa-check-circle"></i> <?= $_SESSION['msg']; unset($_SESSION['msg']); ?>
    </div>
<?php endif; ?>
<?php if(isset($_SESSION['deleted'])): ?>
    <div style="background: #fff5f5; color: #e74c3c; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; border: 1px solid #feb2b2; display: flex; align-items: center; gap: 10px;">
        <i class="fas fa-exclamation-circle"></i> 
        <?= $_SESSION['deleted']; unset($_SESSION['deleted']); ?>
    </div>
<?php endif; ?>

<div class="admin-card">
    <table>
        <thead>
            <tr>
                <th>Item Info</th>
                <th>Category</th>
                <th>Price</th>
                <th>Rating & Time</th>
                <th style="text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($menu_items as $item): ?>
            <tr>
                <td>
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div class="item-icon" style="background-color: <?= $item['bg_color'] ?>;">
                            <?= $item['emoji'] ?>
                        </div>
                        <div>
                            <span style="font-weight: 600; color: #333; display: block;"><?= htmlspecialchars($item['name']) ?></span>
                            <span style="font-size: 12px; color: #999;"><?= htmlspecialchars($item['cuisine']) ?></span>
                            <?php if($item['badge']): ?>
                                <span class="badge-popular"><?= $item['badge'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </td>
                <td>
                    <span class="badge-cate"><?= $item['category_name'] ?: 'No Category' ?></span>
                </td>
                <td>
                    <strong style="color: #333;"><?= number_format($item['price']) ?> MMK</strong>
                </td>
                <td>
                    <div style="font-size: 13px; color: #444;"><i class="fas fa-star" style="color: #f1c40f;"></i> <?= $item['rating'] ?></div>
                    <div style="font-size: 11px; color: #aaa; margin-top: 3px;"><i class="fas fa-clock"></i> <?= $item['time'] ?></div>
                </td>
                <td>
                    <div class="action-group">
                        <a href="edit_menu.php?id=<?= $item['id'] ?>" class="action-btn btn-edit" title="Edit" style="padding: 6px 10px; border-radius: 6px;">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="actions/delete_menu.php?id=<?= $item['id'] ?>" class="action-btn btn-delete" 
                           onclick="return confirm('ဒီ Menu ကို ဖျက်ဖို့ သေချာပြီလား?')" title="Delete" style="padding: 6px 10px; border-radius: 6px;">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer_admin.php'; ?>