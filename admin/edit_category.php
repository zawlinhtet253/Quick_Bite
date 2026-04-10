<?php
session_start();
include '../includes/db_connect.php';

// URL ကနေ ID ကို ယူမယ်
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: categories.php");
    exit();
}

// ပြင်မယ့် Category data ကို Database ကနေ ဆွဲထုတ်မယ်
$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch();

if (!$category) {
    $_SESSION['error'] = "Category ရှာမတွေ့ပါ။";
    header("Location: categories.php");
    exit();
}

include 'includes/header_admin.php';
?>

<div style="max-width: 600px; margin: 50px auto; padding: 0 20px;">
    <div style="background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <h3 style="margin-bottom: 25px; color: #333; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-edit" style="color: #ff6600;"></i> Edit Category
        </h3>

        <form action="actions/edit_category.php" method="POST">
            <input type="hidden" name="id" value="<?= $category['id'] ?>">

            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #555;">Category Name</label>
                <input type="text" name="name" 
                       value="<?= htmlspecialchars($category['name']) ?>" 
                       required 
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px;">
            </div>

            <div style="margin-bottom: 30px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #555;">Emoji (Icon)</label>
                <input type="text" name="emoji" 
                       value="<?= htmlspecialchars($category['emoji']) ?>" 
                       required 
                       style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 15px;">
                <small style="color: #888; display: block; margin-top: 5px;">ဥပမာ - 🍕, 🍔, 🍰</small>
            </div>

            <div style="display: flex; gap: 10px;">
                <button type="submit" style="flex: 2; background: #ff6600; color: white; border: none; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s;">
                    Update Category
                </button>
                <a href="categories.php" style="flex: 1; background: #f1f2f6; color: #333; text-decoration: none; text-align: center; padding: 12px; border-radius: 8px; font-weight: bold;">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer_admin.php'; ?>