<?php
    require "config.php";
    session_start();
    $logged_in = isset($_SESSION['user_id']);
    
    
    $success_message = '';
    $error_message = '';
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $message = trim($_POST['message']);
        
        
        if (empty($name) || empty($email) || empty($message)) {
            $error_message = "Kérjük, töltsd ki minden mezőt!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Kérjük, érvényes email címet adj meg!";
        } else {
            
            $success_message = "Köszönjük üzenetedet, " . htmlspecialchars($name) . "! Hamarosan válaszolunk.";
            
            
            $name = $email = $message = '';
        }
    }
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LUMIÈRE VINTAGE | Kapcsolat</title>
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
                    <li><a href="index.php">Kezdőlap</a></li>
                    <li><a href="shop.php">Bolt</a></li>
                    <li><a href="about.php">Rólunk</a></li>
                    <li><a href="contact.php" class="active">Kapcsolat</a></li>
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

    <section class="contact-section">
        <div class="container">
            <h2>Lépj velünk kapcsolatba</h2>
            
            <?php if ($success_message): ?>
                <div class="alert success" style="background-color: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                    <?php echo $success_message; ?>
                </div>
            <?php elseif ($error_message): ?>
                <div class="alert error" style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 4px;">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>
            
            <div class="contact-form">
                <form action="contact.php" method="POST">
                    <div class="form-group">
                        <label for="name">Név</label>
                        <input type="text" id="name" name="name" required value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email cím</label>
                        <input type="email" id="email" name="email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Üzenet</label>
                        <textarea id="message" name="message" rows="5" required><?php echo isset($message) ? htmlspecialchars($message) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn">Üzenet küldése</button>
                </form>
            </div>
            
            <div class="contact-info" style="margin-top: 50px; text-align: center;">
                <div style="display: flex; justify-content: center; gap: 50px; flex-wrap: wrap;">
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt" style="font-size: 2rem; color: var(--coral); margin-bottom: 15px;"></i>
                        <h3>Címünk</h3>
                        <p>1061 Budapest, Andrássy út 32.</p>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-phone-alt" style="font-size: 2rem; color: var(--coral); margin-bottom: 15px;"></i>
                        <h3>Telefon</h3>
                        <p>+36 30 123 4567</p>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-envelope" style="font-size: 2rem; color: var(--coral); margin-bottom: 15px;"></i>
                        <h3>Email</h3>
                        <p>info@lumierevintage.hu</p>
                    </div>
                </div>
                
                <div class="social-links" style="margin-top: 40px;">
                    <h3 style="margin-bottom: 20px;">Kövess minket közösségi médián</h3>
                    <div class="social-icons" style="justify-content: center;">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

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