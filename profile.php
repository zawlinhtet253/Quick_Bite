<?php 
    include 'includes/header.php'; 

    if (!isset($_SESSION['user'])) {
        header('Location: login.php');
        exit();
    }

    $user = $_SESSION['user'];

?>

<div class="profile-container">
    <div class="profile-card">

        <!-- HEADER -->
        <div class="profile-header">
            <div class="profile-avatar">
                <?= strtoupper(substr($user['name'], 0, 1)) ?>
            </div>
            <h2><?= htmlspecialchars($user['name']) ?></h2>
            <p class="user-role">Customer Member</p>
        </div>

        <!-- BODY -->
        <div class="profile-body">
            <form action="_actions/update_profile.php" method="POST">

                <div class="profile-info-grid">

                    <!-- NAME -->
                    <div class="info-item">
                        <label>Full Name</label>
                        <input 
                            type="text" 
                            name="name" 
                            value="<?= htmlspecialchars($user['name']) ?>" 
                            required
                        >
                    </div>

                    <!-- EMAIL -->
                    <div class="info-item">
                        <label>Email Address</label>
                        <input 
                            type="email" 
                            value="<?= htmlspecialchars($user['email']) ?>" 
                            readonly
                        >
                        <small>* Email cannot be changed</small>
                    </div>

                    <!-- PHONE -->
                    <div class="info-item">
                        <label>Phone Number</label>
                        <input 
                            type="text" 
                            name="phone" 
                            value="<?= htmlspecialchars($user['phone'] ?? '') ?>" 
                            placeholder="Enter your phone number"
                        >
                    </div>

                    <!-- ADDRESS -->
                    <div class="info-item">
                        <label>Address</label>
                        <textarea 
                            name="address" 
                            placeholder="Enter your delivery address"
                        ><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                    </div>

                </div>

                <!-- ACTION BUTTONS -->
                <div class="profile-actions">
                    <button type="submit" class="save-btn">
                        💾 Update Profile
                    </button>

                    <a href="index.php" class="back-btn">
                        ← Back
                    </a>
                </div>

            </form>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>