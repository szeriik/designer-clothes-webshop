<?php
require "config.php";

$error = '';

if(isset($_POST['reg-btn'])) {
    $username = $_POST['username'];    
    $pass1 = $_POST['pass1'];
    $pass2 = $_POST['pass2'];
    $email = $_POST['email'];

    
    $check_user = $conn->query("SELECT * FROM users WHERE username='$username'");
    
    if(mysqli_num_rows($check_user) == 0) {
        if($pass1 == $pass2) {
            $hashed_pass = password_hash($pass1, PASSWORD_DEFAULT);
            $conn->query("INSERT INTO users (username, password, email) VALUES ('$username', '$hashed_pass', '$email')");
            
            
            $user_data = [
                'username' => $username,
                'email' => $email,
                'reg_date' => date('Y-m-d H:i:s')
            ];
            
            if (!file_exists('users')) {
                mkdir('users', 0755, true);
            }
            
            file_put_contents("users/{$username}.json", json_encode($user_data));
            
            header("Location: login.php");
            exit();
        } else {
            $error = "A jelszavak nem egyeznek!";
        }
    } else {
        $error = "Már létezik ilyen felhasználó!";
    }
}
?>


<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regisztáció</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container" id="Regisztráció">
        <h1 button>Regisztráció</h1>
        
        <?php if(!empty($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="post" action="">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Felhasználónév" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="pass1" placeholder="Jelszó" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="pass2" placeholder="Jelszó újra" required>              
            </div>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required>
            </div>
            <input type="submit" name="reg-btn" class="reg-btn" value="Regisztráció">
        </form>
        <p class="or"></p>
        <div class="icons">
            <i class="fab fa-facebook"></i>
        </div>
        <div class="link">
            <p>Van már felhasználód?</p>
            <button class="login-btn" onclick="window.location.href='login.php'">Bejelentkezés</button>
			
        </div>
    </div>
</body>
</html>