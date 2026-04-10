<?php 
session_start();
include '../includes/db_connect.php';

// Category အားလုံးကို ဆွဲထုတ်ခြင်း
$stmt = $conn->query("SELECT * FROM categories ORDER BY id DESC");
$categories = $stmt->fetchAll();

include 'includes/header_admin.php'; 
?>
<style>
    .btn-delete { background: #e74c3c; color: white; }
</style>

<div style="max-width: 900px; margin: 40px auto; padding: 0 20px;">
    <h2 style="text-align: center; margin-bottom: 30px;">Manage <span>Categories</span></h2>

    <?php if(isset($_SESSION['msg'])): ?>
        <div style="background: #e7f9ee; color: #2ecc71; padding: 12px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #f7c4bb;">
            <i class="fas fa-check-circle"></i> <?= $_SESSION['msg']; unset($_SESSION['msg']); ?>
        </div>
    <?php endif; ?>

    <div style="background: #fff; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 40px;">
        <form action="actions/add_category.php" method="POST" style="display: flex; gap: 15px; align-items: flex-end;">
            <div style="flex: 2;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Category Name</label>
                <input type="text" name="name" placeholder="e.g. Italian" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            <div style="flex: 1;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Emoji</label>
                <input type="text" name="emoji" placeholder="🍕" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            <button type="submit" style="background: #ff6600; color: white; border: none; padding: 12px 25px; border-radius: 8px; cursor: pointer; font-weight: bold; height: 45px;">
                + Add New
            </button>
        </form>
    </div>

    <table style="width: 100%; border-collapse: collapse; background: #fff; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
        <thead>
            <tr style="background: #f8f9fa; text-align: left; border-bottom: 2px solid #eee;">
                <th style="padding: 15px;">Emoji</th>
                <th style="padding: 15px;">Category Name</th>
                <th style="padding: 15px; text-align: center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($categories as $cat): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 15px; font-size: 24px;"><?= $cat['emoji'] ?></td>
                    <td style="padding: 15px; font-weight: 600;"><?= htmlspecialchars($cat['name']) ?></td>
                    <td style="padding: 15px; display: flex; justify-content: center; gap: 10px;">
                        <a href="edit_category.php?id=<?= $cat['id'] ?>" style="background: #f39c12; color: white; padding: 8px; border-radius: 8px; text-decoration: none;">
                            <i class="fas fa-edit"></i>
                        </a>
                        
                        <a href="actions/delete_category.php?id=<?= $cat['id'] ?>" class="action-btn btn-delete" 
                           onclick="return confirm('ဒီ Categories ကို ဖျက်ဖို့ သေချာပြီလား?')" title="Delete" style="padding: 6px 10px; border-radius: 6px;">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer_admin.php'; ?>