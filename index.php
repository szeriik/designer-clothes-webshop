<?php
session_start();
require "config.php";


$logged_in = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUMIÈRE VINTAGE | Használt Designer Ruhák</title>
    <link rel="stylesheet" href="css/style2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <h1>LUMIÈRE<span>VINTAGE</span></h1>
                <h4>Designer ruhák másodkézből</h4>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php" class="active">Kezdőlap</a></li>
                    <li><a href="shop.php">Bolt</a></li>
                    <li><a href="about.php">Rólunk</a></li>
                    <li><a href="contact.php">Kapcsolat</a></li>
                    <?php if($logged_in): ?>
                        <li><a href="profile.php"><i class="fas fa-user"></i></a></li>
                        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i></a></li>
                    <?php else: ?>
                        <li><a href="login.php"><i class="fas fa-sign-in-alt"></i>Bejelentkezés</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
		<div class="hero-content">
        <h2>Exkluzív Designer Darabok</h2>
        <p>Fedezd fel gyűjteményünkben a legritkább luxusmárkák használt, de tökéletes állapotú darabjait</p>
        <a href="shop.php" class="btn">Böngészés most</a>
		</div>
		</section>

        <section class="featured">
            <div class="container">
                <h2>Kiemelt Termékek</h2>
                <div class="products-grid">
                    <!-- 1ruha -->
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('images/product1.jpg')"></div>
                        <div class="product-details">
                            <h3>Chanel Tweed Kabát</h3>
                            <p class="brand">Chanel</p>
                            <p class="price">289.900 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>
                    
                    <!-- 2ruha -->
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('images/product2.jpg')"></div>
                        <div class="product-details">
                            <h3>Louis Vuitton Táska</h3>
                            <p class="brand">Louis Vuitton</p>
                            <p class="price">420.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>
                    
                    <!-- 3ruha -->
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('images/product3.jpg')"></div>
                        <div class="product-details">
                            <h3>Gucci Selyemóra</h3>
                            <p class="brand">Gucci</p>
                            <p class="price">95.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="about-preview">
            <div class="container">
                <div class="about-content">
                    <h2>Miért válassz minket?</h2>
                    <p>Luxus Vintage kizárólag hitelesített, minőségi designer darabokat kínál. Minden termékünket szakértőink ellenőrzik, hogy csak a legjobb állapotú ruhákat és kiegészítőket ajánljuk Önnek.</p>
                    <a href="about.php" class="btn-outline">Több információ</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-columns">
                <div class="footer-column">
                    <h4>LUMIÈRE VINTAGE</h4>
                    <p>Designer ruhák másodkézből kiváló állapotban és megfizethető áron.</p>
                </div>
                
                <div class="footer-column">
                    <h4>Navigáció</h4>
                    <ul>
                        <li><a href="index.php">Kezdőlap</a></li>
                        <li><a href="shop.php">Bolt</a></li>
                        <li><a href="about.php">Rólunk</a></li>
                        <li><a href="contact.php">Kapcsolat</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4>Kapcsolat</h4>
                    <ul>
                        <li><i class="fas fa-map-marker-alt"></i> 1061 Budapest, Andrássy út 32.</li>
                        <li><i class="fas fa-phone-alt"></i> +36 30 123 4567</li>
                        <li><i class="fas fa-envelope"></i> info@lumierevintage.hu</li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h4>Nyitvatartás</h4>
                    <ul>
                        <li>Hétfő-Péntek: 10:00-18:00</li>
                        <li>Szombat: 10:00-15:00</li>
                        <li>Vasárnap: Zárva</li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright" style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1);">
                <p>&copy; <?php echo date('Y'); ?> LUMIÈRE VINTAGE. Minden jog fenntartva.</p>
            </div>
        </div>
    </footer>
</body>
</html>