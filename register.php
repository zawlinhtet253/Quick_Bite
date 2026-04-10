<?php 
include 'includes/header.php'; 
?>

<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <h2>Join <span>QuickBite</span> 🍔</h2>
            <p>Create your account to start ordering!</p>
        </div>

        <?php if(isset($_SESSION['error'])): ?>
            <div style="color: #d9534f; background: #fdf2f2; padding: 12px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; text-align: center; border: 1px solid #f5c6cb;">
                <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="_actions/register.php" method="POST" class="auth-form">
            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>

            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="example@mail.com" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="At least 6 characters" required>
            </div>

            <div class="input-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" placeholder="Repeat your password" required>
            </div>

            <button type="submit" class="nav-btn" style="width: 100%; margin-top: 15px; padding: 14px; font-weight: bold;">
                Create Account
            </button>
        </form>

        <div class="login-footer">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>