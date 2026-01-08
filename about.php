<?php
require "config.php";
session_start();
$logged_in = isset($_SESSION['user_id']);

$title = "Rólunk";
$company_name = "LUMIÈRE";
$company_description = "A LUMIÈRE az egyik legnagyobb online ruházati bolt, amely divatos vintage ruhákat kínál minden korosztálynak. Célunk, hogy megadjuk a legjobb vásárlási élményt, és segítünk, hogy mindenki megtalálja az egyéni stílusát.";
$mission_statement = "Elkötelezettek vagyunk amellett, hogy minden vásárlónk számára biztosítsuk a legjobb minőségű termékeket, egyedi stílust és gyors kiszolgálást. Vásárlás nálunk mindig kényelmes és élvezetes!";
$vision_statement = "Célunk, hogy vezető szerepet töltsünk be az online ruházati piacon, és mindenki számára megmutathassuk a vintage ruhák szépségét!";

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
<section class="about-us">
        <h2>Rólunk</h2>
        <p><strong>Mi vagyunk a <?php echo $company_name; ?>,</strong> és szenvedéllyel választjuk ki a legjobb vintage ruhákat a mai divat világából, hogy mindig naprakészen élvezhesd az aktuális divatot!</p>
        
        <h3>Célunk</h3>
        <p><?php echo $mission_statement; ?></p>
        
        <h3>Elképzelésünk</h3>
        <p><?php echo $vision_statement; ?></p>
        
        <h3>Cégünk története</h3>
        <p><?php echo $company_description; ?></p>
        
        <p>Ha bármilyen kérdésed lenne, ne habozz kapcsolatba lépni velünk! :)</p>
    </section>

    <footer>
        <p>&copy; 2025 <?php echo $company_name; ?> - Minden jog fenntartva</p>
    </footer>


</body>



    
</body>
</html>