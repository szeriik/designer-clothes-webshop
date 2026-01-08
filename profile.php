<?php

require "config.php";
session_start();

if (!isset($_COOKIE['id'])) {
    header("Location: login.php");
    exit;
}

$logged_in_id = intval($_COOKIE['id']);

// Bejelentkezett felhasználó adatainak lekérése
$felhasznalo_lekerdezes = "SELECT * FROM users WHERE id = $logged_in_id";
$felhasznalo_eredmeny = $conn->query($felhasznalo_lekerdezes);
$felhasznalo = $felhasznalo_eredmeny->fetch_assoc();

// Megtekintett profil (GET paraméterből vagy saját)
$userid = isset($_GET['userid']) ? intval($_GET['userid']) : $logged_in_id;
$profil_lekerdezes = "SELECT * FROM users WHERE id = $userid";
$profil_eredmeny = $conn->query($profil_lekerdezes);
$profil = $profil_eredmeny->fetch_assoc();

if (!$profil) {
    die("A felhasználó nem található.");
}

// Új poszt beküldése
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['post-btn']) && $userid === $logged_in_id) {
    $text = mysqli_real_escape_string($conn, trim($_POST['text']));
    $date = date("Y-m-d H:i:s");

    if (!empty($text)) {
        $conn->query("INSERT INTO posts VALUES(id, $userid, '$text', '$date')");
    }
}

// Profilkép feltöltése
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload-btn']) && $userid === $logged_in_id) {
    if (isset($_FILES['upload-file']) && $_FILES['upload-file']['error'] === UPLOAD_ERR_OK) {
        $file_name = basename($_FILES['upload-file']['name']);
        $file_name = mysqli_real_escape_string($conn, $file_name);
        $tmp_name = $_FILES['upload-file']['tmp_name'];
        $upload_dir = "users/" . $profil['username'] . "/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        // Régi kép törlése
        if (!empty($profil['prof_pic'])) {
            $old_path = $upload_dir . $profil['prof_pic'];
            if (file_exists($old_path)) unlink($old_path);
        }

        $target_file = $upload_dir . $file_name;
        if (move_uploaded_file($tmp_name, $target_file)) {
            $conn->query("UPDATE users SET prof_pic = '$file_name' WHERE id = $logged_in_id");
            header("Location: profile.php?userid=$logged_in_id");
            exit;
        } else {
            $upload_error = "A kép feltöltése sikertelen!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Profil | Lumière Vintage</title>
    <link rel="stylesheet" href="css/style3.css">
</head>
<body>
    <header>
        <h1>LUMIÈRE VINTAGE</h1>
        <nav>
            <a href="index.php">Kezdőlap</a>
            <a href="shop.php">Bolt</a>
            <a href="logout.php">Kijelentkezés</a>
        </nav>
    </header>

    <main class="content">
        <section class="profile">
            <h2>Profil</h2>

            <div class="profile-info">
                <div class="profile-img">
                    <?php
                        $pic = $profil['prof_pic'] ?? "";
                        $pic_path = "users/{$profil['username']}/$pic";
                        if ($pic && file_exists($pic_path)) {
                            echo "<img src='$pic_path' alt='Profilkép'>";
                        } else {
                            echo "<img src='images/deafult.jpg' alt='Alapértelmezett kép'>";
                        }
                    ?>
                </div>
                <p><strong>Felhasználónév:</strong> <?= htmlspecialchars($profil['username']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($profil['email']) ?></p>

                <?php if ($userid === $logged_in_id): ?>
                    <form method="post" enctype="multipart/form-data">
                        <input type="file" name="upload-file" accept="image/*" required>
                        <button type="submit" name="upload-btn">Profilkép feltöltése</button>
                    </form>
                    <?php if (isset($upload_error)) echo "<p style='color:red;'>$upload_error</p>"; ?>
                <?php endif; ?>
            </div>
        </section>

        <?php if ($userid === $logged_in_id): ?>
        <section class="new-post">
            <h2>Új poszt írása</h2>
            <form method="post">
                <textarea name="text" placeholder="Írj valamit..." required></textarea>
                <button type="submit" name="post-btn">Küldés</button>
            </form>
        </section>
        <?php endif; ?>

        <!-- Posztok -->
        <section class="posts">
            <h2>Eddigi posztok</h2>
            <?php
                $posts_query = "SELECT * FROM posts WHERE userid = '$userid' ORDER BY date DESC";
                $posts_result = $conn->query($posts_query);

                while ($post = $posts_result->fetch_assoc()) {
                    echo "<div class='post'>";
                    echo "<p>" . nl2br(htmlspecialchars($post['text'])) . "</p>";
                    echo "<span style='font-size:small;color:gray;'>" . $post['date'] . "</span>";
                    echo "</div>";
                }
            ?>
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
</html>