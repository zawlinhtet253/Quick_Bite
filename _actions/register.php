<?php
session_start();
include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // အချက်အလက် စစ်ဆေးခြင်း
    if (empty($name) || empty($email) || empty($password)) {
        $_SESSION['error'] = "All fields are required!";
        header("Location: ../register.php");
        exit();
    }

    // Password နှစ်ခု တူ၊ မတူ စစ်ဆေးခြင်း
    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match!";
        header("Location: ../register.php");
        exit();
    }

    // Password အရှည် စစ်ဆေးခြင်း
    if (strlen($password) < 6) {
        $_SESSION['error'] = "Password must be at least 6 characters!";
        header("Location: ../register.php");
        exit();
    }

    try {
        // Email ရှိပြီးသားလား စစ်မယ်
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->rowCount() > 0) {
            $_SESSION['error'] = "Email already registered!";
            header("Location: ../register.php");
            exit();
        }

        // သိမ်းဆည်းခြင်း
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')";
        $conn->prepare($sql)->execute([$name, $email, $hashed]);

        $_SESSION['success'] = "Account created! Please login.";
        header("Location: ../login.php");
        exit();

    } catch (PDOException $e) {
        $_SESSION['error'] = "Registration failed. Try again.";
        header("Location: ../register.php");
        exit();
    }
}