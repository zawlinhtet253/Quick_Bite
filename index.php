<?php 
include 'includes/db_connect.php';
include 'includes/header.php'; // ဒီထဲမှာ session_start(); ပါပြီးသားမို့ ထပ်မလိုတော့ပါ

// ၁။ Categories များကို Database မှ ဆွဲထုတ်ခြင်း
$cat_stmt = $conn->query("SELECT * FROM categories");
$categories = $cat_stmt->fetchAll();

// ၂။ Menu Items (Restaurants) များကို Database မှ ဆွဲထုတ်ခြင်း
$menu_stmt = $conn->query("SELECT * FROM menu_items");
$menu_items = $menu_stmt->fetchAll();
?>
<style>
    /* Responsive Grid Logic */
    .restaurant-grid {
        display: grid;
        /* Desktop မှာ ၄ ခု */
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
        width: 100%;
    }

    /* Tablet မှာ ၂ ခုစီပြမယ် (Screen 1024px အောက်) */
    @media (max-width: 1024px) {
        .restaurant-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    /* ဖုန်းမှာ ၁ ခုစီပဲပြမယ် (Screen 600px အောက်) */
    @media (max-width: 600px) {
        .restaurant-grid {
            grid-template-columns: repeat(1, 1fr);
            gap: 20px;
        }
        .restaurants {
            padding: 40px 15px !important;
        }
    }

    /* Button Hover Effect */
    .add-to-cart-btn:hover {
        background: #e65c00 !important;
        transform: scale(1.02);
    }
</style>

    <section class="hero" id="home">
        <div class="hero-text">
            <h1>Order Food, <br><span>Fast &amp; Fresh</span></h1>
            <p>Satisfy your cravings with QuickBite. Discover the best local restaurants delivered right to your door!</p>
            <form action="" class="search-bar">
                <input type="text" name="address" placeholder="Enter your delivery address..." />
                <button type="submit">🔍 Find Food</button>
            </form>
            <div class="hero-stats">
                <div><strong>500+</strong><span>Restaurants</span></div>
                <div><strong>50K+</strong><span>Customers</span></div>
                <div><strong>30 Min</strong><span>Avg. Delivery</span></div>
            </div>
        </div>
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=500&q=80" alt="Food" />
        </div>
    </section>

    <section class="categories">
        <h2 class="section-title">Browse by <span>Category</span></h2>
        <div class="category-grid">
            <?php foreach ($categories as $cat): ?>
                <div class="category-card">
                    <span class="emoji"><?php echo $cat['emoji']; ?></span>
                    <p><?php echo $cat['name']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="restaurants" id="restaurants" style="padding: 60px 20px; max-width: 1200px; margin: 0 auto; background: #fafafa; border-radius: 30px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <h2 class="section-title" style="text-align: center; margin-bottom: 10px; font-size: 32px;">Popular <span style="color: #ff6600;">Restaurants</span></h2>
    <p class="section-sub" style="text-align: center; color: #777; margin-bottom: 40px;">Top-rated places near you</p>
    
        <div class="restaurant-grid">
            <?php foreach($menu_items as $item): ?>
                <div class="restaurant-card" style="background: #fff; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: 0.3s; display: flex; flex-direction: column; height: 100%;">
                    
                    <div class="card-img-bg" style="background: <?= $item['bg_color'] ?>; height: 180px; display: flex; align-items: center; justify-content: center; font-size: 70px;">
                        <?= $item['emoji'] ?>
                    </div>

                    <div class="card-body" style="padding: 20px; position: relative; flex-grow: 1; display: flex; flex-direction: column;">
                        
                        <?php if($item['badge']): ?>
                            <span class="badge" style="position: absolute; top: -15px; left: 15px; background: <?= ($item['badge'] == 'New') ? '#2ecc71' : '#ff6600' ?>; color: #fff; padding: 4px 15px; border-radius: 20px; font-size: 11px; font-weight: bold; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                                <?= $item['badge'] ?>
                            </span>
                        <?php endif; ?>

                        <h3 style="margin: 5px 0; font-size: 18px; color: #333; font-weight: 700;"><?= htmlspecialchars($item['name']) ?></h3>
                        <p class="cuisine" style="color: #888; font-size: 13px; margin-bottom: 15px;"><?= htmlspecialchars($item['cuisine']) ?></p>
                        
                        <div class="card-meta" style="display: flex; gap: 15px; align-items: center; margin-top: auto; margin-bottom: 15px; font-size: 13px; color: #555;">
                            <span style="color: #ffb400; font-weight: bold;">⭐ <?= $item['rating'] ?></span>
                            <span><i class="far fa-clock"></i> <?= $item['time'] ?></span>
                            <span style="color: #888;">Free delivery</span>
                        </div>

                        <div style="font-weight: bold; color: #ff6600; margin-bottom: 15px; font-size: 16px;">
                            <?= number_format($item['price']) ?> MMK
                        </div>

                        <form action="_actions/add_to_cart.php" method="POST" style="margin: 0; margin-top: auto;">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <input type="hidden" name="name" value="<?= $item['name'] ?>">
                            <input type="hidden" name="price" value="<?= $item['price'] ?>">
                            <input type="hidden" name="qty" value="1">
                            
                            <button type="submit" class="add-to-cart-btn" 
                                style="width: 100%; background: #ff6600; color: white; border: none; padding: 12px; border-radius: 12px; font-weight: bold; font-size: 14px; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(255, 102, 0, 0.2);">
                                <i class="fas fa-shopping-basket"></i> Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <section id="offers" style="padding: 60px 20px; background: #fff5f0;">
        <h2 style="text-align: center;">Special <span style="color: #ff6600;">Offers</span> 🎁</h2>
        <div class="offers-container">
            <p style="text-align: center;">ယနေ့အတွက် အထူးလျော့ဈေးများကို ဤနေရာတွင် ကြည့်ရှုနိုင်ပါသည်။</p>
        </div>
    </section>
        


    <?php include 'includes/footer.php'; ?>

