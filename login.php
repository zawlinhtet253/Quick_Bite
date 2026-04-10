<?php include 'includes/header.php'; ?>

<div class="login-container">
    <div class="login-card">
        
        <div class="login-header">
            <h2>Welcome <span>Back!</span></h2>
            <p>Login to order your favorite food</p>

            <?php if(isset($_GET['error'])): ?>
                <p style="color: #d9534f; background: #fdf2f2; padding: 10px; border-radius: 8px; font-size: 13px; margin-top: 10px;">
                    <?php 
                        if($_GET['error'] == 'incorrect_password') echo "Invalid email or password";
                        if($_GET['error'] == 'no_user') echo "Invalid email or password";
                    ?>
                </p>
            <?php endif; ?>
            <?php if(isset($_SESSION['success'])): ?>
                <div style="color: #28a745; background: #eafaf1; padding: 12px; border-radius: 10px; margin-bottom: 20px; font-size: 14px; text-align: center; border: 1px solid #d4edda;">
                    <i class="fas fa-check-circle"></i> <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
        </div>

        <form action="_actions/login.php" method="POST" class="auth-form">
                
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="input-group">
                <div class="input-row">
                    <label>Password</label>
                    <a href="#" style="font-size: 12px; color: #ff6600;">Forgot Password?</a>
                </div>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <label class="remember-me">
                <input type="checkbox" name="remember"> Remember me
            </label>

            <button type="submit" class="nav-btn" style="width: 100%; padding: 14px; font-size: 16px; font-weight: bold;">
                Sign In
            </button>

        </form>

        <div class="login-footer">
            <p>Don't have an account? 
                <a href="register.php">Create Account</a>
            </p>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>