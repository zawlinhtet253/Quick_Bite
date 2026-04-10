<?php 
// ၁။ session_start() ကို အပေါ်ဆုံးမှာ တစ်ကြိမ်ပဲ ထားရပါမယ်
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>   
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>QuickBite - Online Food Delivery</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css"> 
</head>
<body>

<nav>
    <div class="logo">
        <a href="index.php">
            Quick<span>Bite</span> 🍔
        </a>
    </div>
    
    <ul class="nav-links">
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php#restaurants">Restaurants</a></li>
        <li><a href="index.php#offers">Offers</a></li>
        <li><a href="index.php#contact">Contact</a></li>
    </ul>

    <div class="nav-right" style="display: flex; align-items: center; gap: 25px;">
        <a href="cart.php" class="cart-icon" style="position: relative; font-size: 20px; color: #333; text-decoration: none;">
            <i class="fas fa-shopping-cart"></i>
            <?php 
            $cart_count = 0;
            if(isset($_SESSION['cart'])) {
                foreach($_SESSION['cart'] as $item) { $cart_count += $item['qty']; }
            }
            if($cart_count > 0): 
            ?>
                <span style="position: absolute; top: -10px; right: -12px; background: #ff4757; color: white; font-size: 10px; width: 18px; height: 18px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 2px solid #fff;">
                    <?= $cart_count ?>
                </span>
            <?php endif; ?>
        </a>

        <?php if(isset($_SESSION['user'])): ?>
            <div class="user-dropdown" style="position: relative;">
                <div class="user-name" onclick="toggleDropdown()" style="cursor: pointer; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-user-circle" style="font-size: 22px; color: #ff6600;"></i>
                    <b style="font-weight: 600;"><?= htmlspecialchars($_SESSION['user']['name']) ?></b>
                    <i class="fas fa-chevron-down" style="font-size: 10px; color: #888;"></i>
                </div>
                
                <div id="dropdownMenu" class="dropdown-content">
                    <a href="profile.php"><i class="fas fa-user-cog"></i> Profile</a>
                    <a href="order_history.php"><i class="fas fa-receipt"></i> My Orders</a>
                    <hr style="border: 0; border-top: 1px solid #eee; margin: 5px 0;">
                    <a href="_actions/logout.php" class="logout-item" onclick="return confirm('Are you sure to logout?');">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        <?php else: ?>
            <a href="login.php" class="nav-btn">Login / Sign Up</a>
        <?php endif; ?>
    </div>
</nav>

<script>
// Dropdown toggle function
function toggleDropdown() {
    const menu = document.getElementById("dropdownMenu");
    if(menu) menu.classList.toggle("show");
}

// Close dropdown when clicking outside
window.onclick = function(event) {
    if (!event.target.closest('.user-dropdown')) {
        const dropdowns = document.getElementsByClassName("dropdown-content");
        for (let i = 0; i < dropdowns.length; i++) {
            if (dropdowns[i].classList.contains('show')) {
                dropdowns[i].classList.remove('show');
            }
        }
    }
}
</script>