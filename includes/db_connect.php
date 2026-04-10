<?php
$host = "localhost";
$user = "root";      // Default user က root ပါ
$pass = "";          // Default password က မရှိပါဘူး
$db_name = "quick_bite"; // သင်ဆောက်ထားတဲ့ Database နာမည်

// ချိတ်ဆက်မှု လုပ်ဆောင်ခြင်း (PDO နည်းလမ်းက ပိုကောင်းပြီး ပိုလုံခြုံပါတယ်)
try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $user, $pass);
    // Error တက်ရင် သိနိုင်အောင် ပြင်ဆင်ခြင်း
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully"; // စမ်းသပ်ချိန်မှာပဲ သုံးပါ
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>