<?php 
session_start();
include '../includes/db_connect.php';

// Admin Security Check
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { 
    header("Location: ../login.php"); 
    exit(); 
}

// Category တွေကို Dropdown မှာပြဖို့ ဆွဲထုတ်မယ်
$cat_stmt = $conn->query("SELECT * FROM categories");
$categories = $cat_stmt->fetchAll();

include 'includes/header_admin.php'; 
?>

<style>
    .form-card { background: #fff; border-radius: 15px; padding: 30px; max-width: 800px; margin: 0 auto; box-shadow: 0 5px 25px rgba(0,0,0,0.05); }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; font-size: 14px; }
    .form-control { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; transition: 0.3s; }
    .form-control:focus { border-color: #ff6600; outline: none; box-shadow: 0 0 0 3px rgba(255,102,0,0.1); }
    .btn-submit { background: #ff6600; color: white; border: none; padding: 12px 30px; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%; font-size: 16px; margin-top: 10px; }
    .btn-submit:hover { background: #e65c00; }
    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
</style>

<div class="page-header" style="text-align: center; margin-bottom: 30px;">
    <h2>Add New Menu Item</h2>
    <p style="color: #888;">မီနူးအသစ်ကို အချက်အလက်အပြည့်အစုံဖြင့် ဤနေရာတွင် ထည့်သွင်းပါ။</p>
</div>

<div class="form-card">
    <form action="./actions/add_menu.php"method="POST">
        <div class="grid-2">
            <div class="form-group">
                <label>Item Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Cheese Burger" required>
            </div>
            <div class="form-group">
                <label>Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= $cat['emoji'] ?> <?= $cat['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Cuisine Type</label>
                <input type="text" name="cuisine" class="form-control" placeholder="e.g. American · Burgers">
            </div>
            <div class="form-group">
                <label>Price (MMK)</label>
                <input type="number" name="price" class="form-control" placeholder="8500" required>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Emoji Icon</label>
                <input type="text" name="emoji" class="form-control" placeholder="🍔" required>
            </div>
            <div class="form-group" style="margin-bottom: 30px;">
                <label style="font-weight: 600; display: block; margin-bottom: 8px;">Card Background Color</label>
                <input type="color" name="bg_color" value="<?= $item['bg_color'] ?>" style="width: 100%; height: 45px; border: 1px solid #ddd; border-radius: 8px; cursor: pointer;">
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label>Rating</label>
                <input type="text" name="rating" class="form-control" value="5.0">
            </div>
            <div class="form-group">
                <label>Delivery Time</label>
                <input type="text" name="time" class="form-control" placeholder="25 min">
            </div>
        </div>

        <div class="form-group">
            <label>Badge (Optional)</label>
            <input type="text" name="badge" class="form-control" placeholder="e.g. Popular, New, 15% Off">
        </div>

        <button type="submit" class="btn-submit">Save Menu Item</button>
        <a href="menu.php" style="display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; font-size: 14px;">Cancel & Go Back</a>
    </form>
</div>

<?php include 'includes/footer_admin.php'; ?>