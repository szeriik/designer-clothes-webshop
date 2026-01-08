<?php
	require "config.php";
	session_start();
	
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
	
	<section class="featured">
            <div class="container">
                <h2>Kiemelt Darabok:</h2>
                <div class="products-grid">
                    
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('images/product1.jpg')"></div>
                        <div class="product-details">
                            <h3>Chanel Tweed Kabát</h3>
                            <p class="brand">Chanel</p>
                            <p class="price">289.900 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>
                    
                    
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('images/product2.jpg')"></div>
                        <div class="product-details">
                            <h3>Louis Vuitton Táska</h3>
                            <p class="brand">Louis Vuitton</p>
                            <p class="price">420.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>
                    
                    
                    <div class="product-card">
                        <div class="product-image" style="background-image: url('images/product3.jpg')"></div>
                        <div class="product-details">
                            <h3>Gucci Selyemóra</h3>
                            <p class="brand">Gucci</p>
                            <p class="price">95.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>
					
					
					
					
					
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product4.png')"></div>
                        <div class="product-details">
                            <h3>Louis Vuitton Púlover</h3>
                            <p class="brand">Louis Vuitton</p>
                            <p class="price">650.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product5.png')"></div>
                        <div class="product-details">
                            <h3>Louis Vuitton x Supreme Púlover</h3>
                            <p class="brand">Louis Vuitton x Supreme</p>
                            <p class="price">1.200.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product6.png')"></div>
                        <div class="product-details">
                            <h3>Gucci Cipő</h3>
                            <p class="brand">Gucci</p>
                            <p class="price">213.900 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product7.png')"></div>
                        <div class="product-details">
                            <h3>Valentino Garavani Pulóver</h3>
                            <p class="brand">Valentino</p>
                            <p class="price">405.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product8.png')"></div>
                        <div class="product-details">
                            <h3>Prada Táska</h3>
                            <p class="brand">Prada</p>
                            <p class="price">589.900 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product9.png')"></div>
                        <div class="product-details">
                            <h3>Balenciaga Poló</h3>
                            <p class="brand">Balenciaga</p>
                            <p class="price">130.900 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product10.png')"></div>
                        <div class="product-details">
                            <h3>Prada Táska</h3>
                            <p class="brand">Prada</p>
                            <p class="price">270.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product11.png')"></div>
                        <div class="product-details">
                            <h3>Off White Sapka</h3>
                            <p class="brand">Off White</p>
                            <p class="price">88.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>	
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product12.png')"></div>
                        <div class="product-details">
                            <h3>Off White Cipő</h3>
                            <p class="brand">Off White</p>
                            <p class="price">150.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product13.png')"></div>
                        <div class="product-details">
                            <h3>Off White Cipő</h3>
                            <p class="brand">Off White</p>
                            <p class="price">190.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>	
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product14.png')"></div>
                        <div class="product-details">
                            <h3>Off White Cipő</h3>
                            <p class="brand">Off White</p>
                            <p class="price">310.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>	
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product15.png')"></div>
                        <div class="product-details">
                            <h3>Givenchy Poló</h3>
                            <p class="brand">Givenchy</p>
                            <p class="price">175.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>	
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product16.png')"></div>
                        <div class="product-details">
                            <h3>Givenchy Púlover</h3>
                            <p class="brand">Givenchy</p>
                            <p class="price">280.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>	
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product17.png')"></div>
                        <div class="product-details">
                            <h3>Prada Táskat</h3>
                            <p class="brand">Prada</p>
                            <p class="price">550.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>	
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product18.png')"></div>
                        <div class="product-details">
                            <h3>Prada Sapka</h3>
                            <p class="brand">Prada</p>
                            <p class="price">165.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>	
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product19.png')"></div>
                        <div class="product-details">
                            <h3>Balenciaga Ing</h3>
                            <p class="brand">Balenciaga</p>
                            <p class="price">355.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>	
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product20.png')"></div>
                        <div class="product-details">
                            <h3>Balenciaga Ing</h3>
                            <p class="brand">Balenciaga</p>
                            <p class="price">345.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>	
					<div class="product-card">
                        <div class="product-image" style="background-image: url('images/product21.png')"></div>
                        <div class="product-details">
                            <h3>Prada Cipő</h3>
                            <p class="brand">Prada</p>
                            <p class="price">175.000 Ft</p>
                            <a href="#" class="btn">Kosárba</a>
                        </div>
                    </div>	
                </div>
            </div>
        </section>	
	</main>

</body>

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