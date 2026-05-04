<?php
session_start(); // دەستپێکردنی سێشن بۆ ئەوەی چوونەژوورەوەت لەبیر نەچێت

$error_message = '';

// Handling the Logout Logic
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Handling the Login Logic
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simple check: admin / 1234
    if ($username === 'admin' && $password === '1234') {
        $_SESSION['is_logged_in'] = TRUE;
    } else {
        $error_message = "ناوی بەکارهێنەر یان وشەی نهێنی هەڵەیە!";
    }
}

$is_logged_in = isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'];
?>

<!DOCTYPE html>
<html lang="ku" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $is_logged_in ? "LAN STORE - فڕۆشگا" : "چوونەژوورەوە"; ?></title>
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #eaeded;
            margin: 0;
            padding: 0;
            transition: background-color 0.3s, color 0.3s;
            overflow-x: hidden;
        }

        /* --- Login Styles --- */
        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-card {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 350px;
            text-align: center;
        }
        .login-card h2 { color: #111; margin-bottom: 20px; }
        .login-card input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #a6a6a6;
            border-radius: 3px;
            box-sizing: border-box;
        }
        .login-card button {
            width: 100%;
            padding: 12px;
            background-color: #0ee066;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-weight: bold;
        }
        .error { color: red; font-size: 14px; margin-bottom: 10px; }

        /* --- Layout Styles --- */
        header {
            background-color: #131921;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .nav-logo { font-size: 22px; font-weight: bold; color: #ff9900; display: flex; align-items: center; gap: 10px; }
        .menu-icon { font-size: 25px; cursor: pointer; background: none; border: none; color: white; }

        .hero { background: #fff; padding: 20px; text-align: center; margin-bottom: 10px; }

        /* --- Drawer (Sidebar) --- */
        .drawer {
            position: fixed;
            top: 0;
            right: -300px;
            width: 280px;
            height: 100%;
            background-color: white;
            z-index: 2000;
            transition: 0.3s;
            box-shadow: -5px 0 15px rgba(0,0,0,0.2);
        }
        .drawer.active { right: 0; }
        .drawer-header { background: #232f3e; color: white; padding: 20px; font-weight: bold; }
        .drawer-content a { display: block; padding: 15px; color: #333; text-decoration: none; border-bottom: 1px solid #eee; }
        .drawer-content a:hover { background: #f6f6f6; }
        .overlay {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            display: none; z-index: 1500;
        }
        .overlay.active { display: block; }

        /* --- Carousel --- */
        .carousel-wrapper {
            max-width: 1100px;
            margin: 10px auto;
            position: relative;
            overflow: hidden;
            border-radius: 8px;
        }
        .carousel-container { display: flex; transition: 0.5s ease-in-out; }
        .carousel-slide { min-width: 100%; height: 350px; }
        .carousel-slide img { width: 100%; height: 100%; object-fit: cover; }
        .carousel-btn {
            position: absolute; top: 50%; transform: translateY(-50%);
            background: rgba(0,0,0,0.3); color: white; border: none;
            padding: 10px; cursor: pointer; z-index: 5;
        }
        .next-btn { left: 10px; }
        .prev-btn { right: 10px; }

        /* --- Grid --- */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            padding: 20px;
        }
        .product-card { background: white; padding: 15px; border-radius: 5px; text-align: center; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .product-card img { max-width: 100%; height: 180px; object-fit: contain; }
        .price { color: #B12704; font-size: 18px; font-weight: bold; }
        .buy-btn { background: #ffd814; border: 1px solid #a88734; padding: 8px; width: 100%; border-radius: 5px; cursor: pointer; margin-top: 10px; }

        /* --- Dark Mode --- */
        body.dark-theme { background-color: #1a1a1a; color: white; }
        .dark-theme .product-card, .dark-theme .hero, .dark-theme .drawer { background: #2d2d2d; color: white; }
        .dark-theme .drawer-content a { color: white; border-bottom-color: #444; }
        
        .theme-toggle-btn {
            position: fixed; bottom: 20px; left: 20px; z-index: 2000;
            padding: 10px; background: #ff9900; border: none; border-radius: 50px; cursor: pointer; font-weight: bold;
        }
    </style>
</head>
<body>

<button class="theme-toggle-btn" onclick="toggleTheme()">🌙/☀️ گۆڕینی دۆخ</button>

<div class="overlay" id="overlay" onclick="toggleDrawer()"></div>

<div class="drawer" id="sideDrawer">
    <div class="drawer-header">بەرێوەبەرایەتی LAN STORE</div>
    <div class="drawer-content">
        <a href="#">🏠 سەرەکی</a>
        <a href="#">💻 لاپتۆپەکان</a>
        <a href="#">📱 مۆبایلەکان</a>
        <a href="?logout=true" style="color: red;">🚪 چوونەدەرەوە</a>
    </div>
</div>

<?php if (!$is_logged_in): ?>
    <div class="login-container">
        <div class="login-card">
            <h2>چوونەژوورەوە</h2>
            <?php if ($error_message): ?>
                <div class="error"><?php echo $error_message; ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="text" name="username" placeholder="ناوی بەکارهێنەر (admin)" required>
                <input type="password" name="password" placeholder="وشەی نهێنی (1234)" required>
                <button type="submit">بەردەوام بە</button>
            </form>
        </div>
    </div>

<?php else: ?>
    <header>
        <div class="nav-logo">
            <button class="menu-icon" onclick="toggleDrawer()">☰</button>
            LAN STORE
        </div>
        <div>بەخێربێیت، Admin | <a href="?logout=true" style="color:white;">Logout</a></div>
    </header>

    <div class="hero">
        <h1>LAN STORE</h1>
        <p>باشترین پێداویستییە ئەلیکترۆنییەکان لێرە بەردەستە</p>
    </div>

    <div class="carousel-wrapper">
        <button class="carousel-btn prev-btn" onclick="moveSlide(-1)">❯</button>
        <button class="carousel-btn next-btn" onclick="moveSlide(1)">❮</button>
        <div class="carousel-container" id="carouselContainer">
            <div class="carousel-slide"><img src="https://thumbs.dreamstime.com/b/off-discount-promotion-sale-brilliant-poster-sale-discount-labels-off-discount-promotion-sale-brilliant-poster-sale-188683514.jpg"></div>
            <div class="carousel-slide"><img src="https://www.deccanchronicle.com/h-upload/2025/01/10/1880313-17.webp"></div>
            <div class="carousel-slide"><img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRybbMq9nYurtKPzuR6_XBo1tIobGyuAACPAQ&s"></div>
        </div>
    </div>

    <div class="product-grid">
        <!-- نموونەی کاڵاکان -->
        <div class="product-card">
            <img src="https://m.media-amazon.com/images/I/81vnNsRDo6L._AC_UF894,1000_QL80_.jpg">
            <h3>MSI Katana Laptop</h3>
            <div class="price">$899.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://www.digitechgadgets.com.pk/cdn/shop/files/AppleiPhone17Pro4.jpg?v=1762721576&width=1946">
            <h3>iPhone 17 Pro Max</h3>
            <div class="price">$1199.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://cdn.mos.cms.futurecdn.net/UZdqRXXVyMqVELiCvRHbS7.jpg">
            <h3>Sony Headphones</h3>
            <div class="price">$248.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://static0.pocketlintimages.com/wordpress/wp-content/uploads/wm/2025/01/galaxy-s25-ultra-header-1.jpg">
            <h3>GALAXY S25 Ultra</h3>
            <div class="price">$329.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div> 
         <div class="product-card">
            <img src="https://i5.walmartimages.com/seo/iBUYPWER-Gaming-Desktop-PC-SlateMR-203i-Intel-i5-11400F-8GB-DDR4-3000Memory-GeForce-GT-1030-2GB-480GB-SSD-RGB-Windows-10-Home-64-Bit_60731a45-86f2-415e-b156-4ef761b0659b.1274440b178dfb0e567c1e92d30dda90.png">
            <h3>PC GAMING</h3>
            <div class="price">$899.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://preview.redd.it/thoughts-on-my-keyb-v0-3kb8vuun7gxg1.jpg?width=640&crop=smart&auto=webp&s=8f662d121c73be63a38799a3b15d9bbb76d254e5">
            <h3>RED SWITCH KEYBOARD</h3>
            <div class="price">$1199.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRP8Bip2dAGCRgdX4gySBjpgFMgpELIz93yYQ&s">
            <h3>LOGITIC MOUSE</h3>
            <div class="price">$248.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSKzeHg5LNqrU-4-ZX-I7-BFanqp84kmPJ5pQ&s">
            <h3>PINK KEYBOARD</h3>
            <div class="price">$329.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
         <div class="product-card">
            <img src="https://i5.walmartimages.com/seo/Microsoft-Xbox-Series-X-1TB-SSD-Gaming-Console-with-1-Xbox-Wireless-Controller-Black-2160p-Resolution-8K-HDR-Wi-Fi-w-Batteries_7731b7a3-2b2c-4cdd-b79a-56958896fc7c.7579fef99ebf8da06c02e6a2ecb62f4f.jpeg?odnHeight=768&odnWidth=768&odnBg=FFFFFF">
            <h3>XBOX SERIS X</h3>
            <div class="price">$899.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://cdn.mos.cms.futurecdn.net/A92fAFp8GUDRCcdSBJbUKd.jpg">
            <h3>PLAYSTION 5</h3>
            <div class="price">$1199.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRybbMq9nYurtKPzuR6_XBo1tIobGyuAACPAQ&s">
            <h3>NETANDO</h3>
            <div class="price">$248.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://www.jibalzone.com/media/5456/conversions/651573f0882b5_image-(4)-slider.jpg">
            <h3>Apple Watch S9</h3>
            <div class="price">$329.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
            <div class="product-card">
            <img src="https://m.media-amazon.com/images/I/81vnNsRDo6L._AC_UF894,1000_QL80_.jpg">
            <h3>MSI Katana Laptop</h3>
            <div class="price">$899.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://www.digitechgadgets.com.pk/cdn/shop/files/AppleiPhone17Pro4.jpg?v=1762721576&width=1946">
            <h3>iPhone 17 Pro Max</h3>
            <div class="price">$1199.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://cdn.mos.cms.futurecdn.net/UZdqRXXVyMqVELiCvRHbS7.jpg">
            <h3>Sony Headphones</h3>
            <div class="price">$248.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://static0.pocketlintimages.com/wordpress/wp-content/uploads/wm/2025/01/galaxy-s25-ultra-header-1.jpg">
            <h3>Apple Watch S9</h3>
            <div class="price">$329.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div> 
         <div class="product-card">
            <img src="https://i5.walmartimages.com/seo/iBUYPWER-Gaming-Desktop-PC-SlateMR-203i-Intel-i5-11400F-8GB-DDR4-3000Memory-GeForce-GT-1030-2GB-480GB-SSD-RGB-Windows-10-Home-64-Bit_60731a45-86f2-415e-b156-4ef761b0659b.1274440b178dfb0e567c1e92d30dda90.png">
            <h3>MSI Katana Laptop</h3>
            <div class="price">$899.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://preview.redd.it/thoughts-on-my-keyb-v0-3kb8vuun7gxg1.jpg?width=640&crop=smart&auto=webp&s=8f662d121c73be63a38799a3b15d9bbb76d254e5">
            <h3>iPhone 17 Pro Max</h3>
            <div class="price">$1199.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRP8Bip2dAGCRgdX4gySBjpgFMgpELIz93yYQ&s">
            <h3>Sony Headphones</h3>
            <div class="price">$248.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSKzeHg5LNqrU-4-ZX-I7-BFanqp84kmPJ5pQ&s">
            <h3>Apple Watch S9</h3>
            <div class="price">$329.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
         <div class="product-card">
            <img src="https://i5.walmartimages.com/seo/Microsoft-Xbox-Series-X-1TB-SSD-Gaming-Console-with-1-Xbox-Wireless-Controller-Black-2160p-Resolution-8K-HDR-Wi-Fi-w-Batteries_7731b7a3-2b2c-4cdd-b79a-56958896fc7c.7579fef99ebf8da06c02e6a2ecb62f4f.jpeg?odnHeight=768&odnWidth=768&odnBg=FFFFFF">
            <h3>MSI Katana Laptop</h3>
            <div class="price">$899.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://cdn.mos.cms.futurecdn.net/A92fAFp8GUDRCcdSBJbUKd.jpg">
            <h3>iPhone 17 Pro Max</h3>
            <div class="price">$1199.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRybbMq9nYurtKPzuR6_XBo1tIobGyuAACPAQ&s">
            <h3>Sony Headphones</h3>
            <div class="price">$248.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
        <div class="product-card">
            <img src="https://www.jibalzone.com/media/5456/conversions/651573f0882b5_image-(4)-slider.jpg">
            <h3>Apple Watch S9</h3>
            <div class="price">$329.00</div>
            <button class="buy-btn">بیکڕە</button>
        </div>
    </div>
<?php endif; ?>

<script>
    function toggleTheme() {
        document.body.classList.toggle('dark-theme');
    }

    function toggleDrawer() {
        document.getElementById('sideDrawer').classList.toggle('active');
        document.getElementById('overlay').classList.toggle('active');
    }

    let currentSlide = 0;
    const slides = document.querySelectorAll('.carousel-slide');
    const container = document.getElementById('carouselContainer');

    function moveSlide(direction) {
        currentSlide += direction;
        if (currentSlide >= slides.length) currentSlide = 0;
        if (currentSlide < 0) currentSlide = slides.length - 1;
        
        // لەبەر ئەوەی زمانەکە کوردییە (RTL)، بە پۆزەتیڤ ئەیجوڵێنین بۆ لای چەپ
        container.style.transform = `translateX(${currentSlide * 100}%)`;
    }

    setInterval(() => moveSlide(1), 5000);
</script>

</body>
</html>