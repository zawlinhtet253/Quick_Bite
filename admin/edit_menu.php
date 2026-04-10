<?php 
session_start();
include '../includes/db_connect.php';

// Admin Auth Check (သင့်မူလအတိုင်း)
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { 
    header("Location: ../login.php"); 
    exit(); 
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

$cat_stmt = $conn->query("SELECT * FROM categories");
$categories = $cat_stmt->fetchAll();

include 'includes/header_admin.php'; 
?>

<style>
    :root {
        --primary-color: #ff6600;
        --bg-light: #f8f9fa;
        --text-dark: #2d3436;
    }

    body { background-color: var(--bg-light); font-family: 'Segoe UI', sans-serif; }

    .edit-container { max-width: 700px; margin: 50px auto; padding: 0 20px; }

    .form-card {
        background: #fff;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: 1px solid #eee;
    }

    .form-header { text-align: center; margin-bottom: 35px; }
    .form-header h2 { color: var(--text-dark); font-size: 24px; font-weight: 700; margin-bottom: 10px; }
    .form-header p { color: #636e72; font-size: 14px; }

    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #444; font-size: 14px; }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #f1f1f1;
        border-radius: 10px;
        font-size: 15px;
        transition: all 0.3s;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: var(--primary-color);
        outline: none;
        box-shadow: 0 0 0 4px rgba(255, 102, 0, 0.1);
    }

    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

    .btn-submit {
        background: linear-gradient(135deg, #ff8c00, #ff6600);
        color: white;
        border: none;
        padding: 15px;
        border-radius: 12px;
        width: 100%;
        cursor: pointer;
        font-size: 16px;
        font-weight: 600;
        margin-top: 20px;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 102, 0, 0.3);
    }

    .btn-back {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: #636e72;
        text-decoration: none;
        font-size: 14px;
    }

    .color-preview {
        display: inline-block;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin-right: 5px;
    }
</style>

<div class="edit-container">
    <div class="form-card">
        <div class="form-header">
            <h2>✏️ Edit Menu Item</h2>
            <p>Update the information for <strong><?= htmlspecialchars($item['name']) ?></strong></p>
        </div>

        <div class="form-card" style="background: #fff; border-radius: 15px; padding: 40px; max-width: 800px; margin: 0 auto; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
            <form action="actions/edit_menu.php" method="POST">
                <input type="hidden" name="id" value="<?= $item['id'] ?>">

                <div class="form-group" style="margin-bottom: 20px;">
                    <label style="font-weight: 600; display: block; margin-bottom: 8px;">Item Name</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($item['name']) ?>" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                </div>

                <div class="grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group">
                        <label style="font-weight: 600; display: block; margin-bottom: 8px;">Category</label>
                        <select name="category_id" class="form-control" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $item['category_id'] ? 'selected' : '' ?>>
                                    <?= $cat['emoji'] ?> <?= $cat['name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label style="font-weight: 600; display: block; margin-bottom: 8px;">Cuisine (e.g. Italian)</label>
                        <input type="text" name="cuisine" class="form-control" value="<?= htmlspecialchars($item['cuisine']) ?>" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                    </div>
                </div>

                <div class="grid-2" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group">
                        <label style="font-weight: 600; display: block; margin-bottom: 8px;">Price (MMK)</label>
                        <input type="number" name="price" class="form-control" value="<?= $item['price'] ?>" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                    </div>
                    <div class="form-group">
                        <label style="font-weight: 600; display: block; margin-bottom: 8px;">Emoji (Icon)</label>
                        <input type="text" name="emoji" class="form-control" value="<?= htmlspecialchars($item['emoji']) ?>" placeholder="🍕" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                    </div>
                </div>

                <div class="grid-3" style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                    <div class="form-group">
                        <label style="font-weight: 600; display: block; margin-bottom: 8px;">Rating (e.g. 4.8)</label>
                        <input type="text" name="rating" class="form-control" value="<?= $item['rating'] ?>" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                    </div>
                    <div class="form-group">
                        <label style="font-weight: 600; display: block; margin-bottom: 8px;">Time (e.g. 20 min)</label>
                        <input type="text" name="time" class="form-control" value="<?= $item['time'] ?>" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                    </div>
                    <div class="form-group">
                        <label style="font-weight: 600; display: block; margin-bottom: 8px;">Badge</label>
                        <select name="badge" class="form-control" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px;">
                            <option value="" <?= $item['badge'] == '' ? 'selected' : '' ?>>None</option>
                            <option value="Popular" <?= $item['badge'] == 'Popular' ? 'selected' : '' ?>>Popular</option>
                            <option value="New" <?= $item['badge'] == 'New' ? 'selected' : '' ?>>New</option>
                        </select>
                    </div>
                </div>

                <div class="form-group" style="margin-bottom: 30px;">
                    <label style="font-weight: 600; display: block; margin-bottom: 8px;">Card Background Color</label>
                    <input type="color" name="bg_color" value="<?= $item['bg_color'] ?>" style="width: 100%; height: 45px; border: 1px solid #ddd; border-radius: 8px; cursor: pointer;">
                </div>

                <button type="submit" style="background: #ff6600; color: white; border: none; padding: 15px; border-radius: 10px; width: 100%; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s;">
                    Update Menu Item
                </button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer_admin.php'; ?>