<?php
require "config.php";
session_start();

$error = '';

if(isset($_POST['login-btn'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        
        if(password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            header("Location: index.php");
            exit();
        } else {
            $error = "Hibás jelszó!";
        }
    } else {
        $error = "Nincs ilyen felhasználó!";
    }
    
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bejelentkezés</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .error-message {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container" id="Bejelentkezés">
        <h1>Bejelentkezés</h1>
        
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
                <input type="password" name="password" placeholder="Jelszó" required>
            </div>
            
            <p class="recover">
                <a href="#">Elfelejtetted a jelszavad?</a>
            </p>
            
            <input type="submit" name="login-btn" class="login-btn" value="Bejelentkezés">
        </form>
        
        <p class="or"></p>
        
        <div class="icons">
            <i class="fab fa-facebook"></i>
        </div>
        
        <div class="link">
            <p>Még nincs felhasználód?</p>
            <button class="reg-btn" onclick="window.location.href='reg.php'">Regisztráció</button>
        </div>
    </div>
</body>
</html>