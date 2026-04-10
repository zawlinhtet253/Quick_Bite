<?php
session_start();

// ၁။ Security Check: တိုက်ရိုက်ဝင်လာခြင်းကို တားဆီးရန်
if (!isset($_SESSION['order_success'])) {
    header("Location: index.php");
    exit();
}

// ၂။ Message ကို ယူပြီး Session ကို ရှင်းထုတ်ရန်
$success_msg = $_SESSION['order_success'];
unset($_SESSION['order_success']);

// ၃။ Header ကို ခေါ်ယူခြင်း
include 'includes/header.php'; 
?>

<style>
    .order-success-container {
        background: linear-gradient(135deg, #fff5ee, #ffe0c4); /* Hero Section နဲ့ တူအောင် ညှိထားတာပါ */
        min-height: calc(100vh - 150px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
    }

    .success-card {
        background: #fff;
        padding: 50px 40px;
        border-radius: 20px; /* Project Standard Radius */
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        max-width: 500px;
        width: 100%;
        text-align: center;
    }

    .success-icon-circle {
        width: 90px;
        height: 90px;
        background: #fff5ee;
        color: #ff6600;
        border: 2px solid #ffd5b0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        font-size: 40px;
    }

    .success-card h2 {
        font-size: 28px;
        color: #333;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .success-card h2 span {
        color: #ff6600;
    }

    .success-card p {
        color: #666;
        font-size: 15px;
        line-height: 1.6;
    }

    .msg-box {
        background: #fafafa;
        border-left: 4px solid #ff6600;
        padding: 15px;
        border-radius: 10px;
        margin: 25px 0;
        text-align: left;
    }

    .msg-box p {
        margin: 0;
        color: #444;
        font-weight: 500;
    }

    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 15px;
        margin-top: 30px;
    }

    .btn-main {
        background: #ff6600;
        color: #fff;
        padding: 14px;
        border-radius: 12px;
        font-weight: bold;
        text-decoration: none;
        transition: 0.3s;
        border: none;
    }

    .btn-main:hover {
        background: #e05500;
        transform: translateY(-2px);
    }

    .btn-secondary-outline {
        background: #fff;
        color: #555;
        padding: 14px;
        border-radius: 12px;
        font-weight: bold;
        text-decoration: none;
        border: 1px solid #ddd;
        transition: 0.3s;
    }

    .btn-secondary-outline:hover {
        background: #f8f9fa;
        border-color: #ff6600;
        color: #ff6600;
    }
</style>

<div class="order-success-container">
    <div class="success-card">
        <div class="success-icon-circle">
            <i class="fas fa-check"></i>
        </div>

        <h2>Order <span>Confirmed!</span></h2>
        <p>သင့်ရဲ့ မှာယူမှု အောင်မြင်သွားပါပြီ။ လူကြီးမင်းဆီသို့ အမြန်ဆုံး ပို့ဆောင်ပေးသွားပါမည်။</p>
        
        <div class="msg-box">
            <p><i class="fas fa-info-circle" style="color: #ff6600; margin-right: 8px;"></i> <?php echo htmlspecialchars($success_msg); ?></p>
        </div>

        <p style="font-size: 13px; color: #999;">
            ကျွန်ုပ်တို့၏ စားသောက်ဆိုင်မှ သင့်အတွက် အကောင်းဆုံး ပြင်ဆင်နေပါပြီ။ Delivery ရောက်ခါနီးတွင် ဖုန်းဆက်သွယ်ပေးပါမည်။
        </p>

        <div class="action-buttons">
            <a href="index.php" class="btn-main">
                <i class="fas fa-shopping-bag" style="margin-right: 8px;"></i> နောက်ထပ် မှာယူရန်
            </a>
            <a href="order_history.php" class="btn-secondary-outline">
                <i class="fas fa-receipt" style="margin-right: 8px;"></i> မှာယူမှုမှတ်တမ်း ကြည့်ရန်
            </a>
        </div>
    </div>
</div>

<?php 
// ၄။ Footer ကို ခေါ်ယူခြင်း
include 'includes/footer.php'; 
?>