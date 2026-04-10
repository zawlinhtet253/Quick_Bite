<?php
session_start();
include "../includes/db_connect.php"; // Database connection ကို အရင်ယူမယ်

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

if (empty($email) || empty($password)) {
    header("Location: ../login.php?error=empty_fields");
    exit();
}

try {
    // ၁။ Database ထဲမှာ အဲ့ဒီ Email နဲ့ User ရှိမရှိ အရင်ရှာမယ်
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if ($user) {
        // ၂။ User ရှိရင် Password မှန်မမှန် စစ်မယ် (password_verify ကို သုံးရပါမယ်)
        if (password_verify($password, $user['password'])) {
            
            // Password မှန်ရင် Session ထဲ သိမ်းမယ်
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ];

            // ၃။ Role အလိုက် သွားရမယ့် Page ကို ခွဲမယ်
            if ($user['role'] == 'admin') {
                header("Location: ../admin/index.php");
            } else {
                header("Location: ../index.php");
            }
            exit();

        } else {
            // Password မှားရင်
            header("Location: ../login.php?error=incorrect_password");
            exit();
        }
    } else {
        // Email မရှိရင်
        header("Location: ../login.php?error=no_user");
        exit();
    }

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}