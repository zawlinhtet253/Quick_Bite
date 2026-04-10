<?php 
session_start();
include '../includes/db_connect.php';

// Admin Security Check
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') { 
    header("Location: ../login.php"); 
    exit(); 
}

// Users အားလုံးကို ဆွဲထုတ်မယ် (Admin ရော User ရော)
$stmt = $conn->query("SELECT id, name, email, role, created_at FROM users ORDER BY id DESC");
$customers = $stmt->fetchAll();

include 'includes/header_admin.php'; 
?>

<style>
    .admin-card { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); }
    table { width: 100%; border-collapse: collapse; }
    th { text-align: left; padding: 15px; color: #888; font-size: 13px; border-bottom: 2px solid #f8f9fa; }
    td { padding: 15px; border-bottom: 1px solid #f8f9fa; vertical-align: middle; }

    /* Role Badges */
    .role-badge { padding: 5px 12px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
    .role-admin { background: #fee2e2; color: #ef4444; } /* Red for Admin */
    .role-user { background: #f0fdf4; color: #22c55e; }  /* Green for User */

    .user-avatar { width: 40px; height: 40px; border-radius: 50%; background: #eee; display: flex; align-items: center; justify-content: center; color: #555; font-weight: bold; }
    
    .action-btn { padding: 8px; border-radius: 6px; color: #888; transition: 0.3s; text-decoration: none; }
    .action-btn:hover { background: #f8f9fa; color: #e74c3c; }
</style>

<div class="page-header" style="margin-bottom: 25px;">
    <h2 style="margin: 0;">Customer Management</h2>
    <p style="color: #888; font-size: 14px; margin-top: 5px;">Register လုပ်ထားသော အသုံးပြုသူများစာရင်း။</p>
</div>

<div class="admin-card">
    <table>
        <thead>
            <tr>
                <th>User Info</th>
                <th>Email Address</th>
                <th>Account Role</th>
                <th>Joined Date</th>
                <th style="text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($customers as $customer): ?>
            <tr>
                <td>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div class="user-avatar">
                            <?= strtoupper(substr($customer['name'], 0, 1)) ?>
                        </div>
                        <div>
                            <span style="font-weight: 600; color: #333; display: block;"><?= htmlspecialchars($customer['name']) ?></span>
                            <span style="font-size: 11px; color: #aaa;">ID: #<?= $customer['id'] ?></span>
                        </div>
                    </div>
                </td>
                <td>
                    <span style="color: #555; font-size: 14px;"><?= htmlspecialchars($customer['email']) ?></span>
                </td>
                <td>
                    <span class="role-badge role-<?= $customer['role'] ?>">
                        <?= $customer['role'] ?>
                    </span>
                </td>
                <td>
                    <div style="font-size: 13px; color: #666;"><?= date('d M Y', strtotime($customer['created_at'])) ?></div>
                </td>
                <td style="text-align: right;">
                    <?php if($customer['id'] != $_SESSION['user']['id']): ?>
                        <a href="actions/delete_user.php?id=<?= $customer['id'] ?>" class="action-btn" 
                           onclick="return confirm('ဒီ User ကို ဖျက်ဖို့ သေချာပြီလား?')" title="Delete User">
                            <i class="fas fa-user-slash"></i>
                        </a>
                    <?php else: ?>
                        <span style="font-size: 11px; color: #ccc; font-style: italic;">You</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer_admin.php'; ?>