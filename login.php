<?php
session_start();
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "poultryfarmon";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $stmt = $conn->prepare("SELECT id, username, email, password, permissions FROM users WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param('ss', $user, $user);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        // Secure password check (works for both hashed and plain text passwords)
        if (password_verify($pass, $row['password']) || $pass === $row['password']) {
            $_SESSION['username'] = $row['username'];
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid password.';
        }
    } else {
        $error = 'User not found.';
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SIGN IN</title>
    <style>
        body { background: #f6f3f9; }
        .login-container { background: #fff; border-radius: 8px; margin: 80px auto; padding: 40px; max-width: 400px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); }
        
        .form-group { margin-bottom: 18px; }
        input[type="text"], input[type="password"] { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-login {
            width: 100%;
            background: linear-gradient(90deg, #9c27b0 60%, #7b1fa2 100%);
            color: #fff;
            padding: 12px;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: bold;
            box-shadow: 0 6px 18px -4px #9c27b055, 0 1.5px 0 #7b1fa2 inset;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.2s, color 0.2s, transform 0.15s, box-shadow 0.15s;
        }
        .btn-login:active {
            transform: translateY(2px) scale(0.98) rotateX(8deg);
            box-shadow: 0 2px 8px -2px #9c27b055;
        }
        .btn-login:hover, .btn-login:focus {
            background: linear-gradient(90deg, #7b1fa2 80%, #9c27b0 100%);
            color: #fff;
            box-shadow: 0 10px 24px -6px #9c27b055, 0 2px 0 #7b1fa2 inset;
            outline: none;
            transform: translateY(-2px) scale(1.03) rotateX(-4deg);
        }
        .error { color: #e74c3c; text-align: center; margin-bottom: 10px; }
        .forgot-link {
            color: #9c27b0;
            font-weight: 500;
            text-decoration: none;
            font-size: 15px;
            transition: color 0.18s;
            cursor: pointer;
        }
        .forgot-link:hover, .forgot-link:focus {
            color:#7b1fa2 ;
            text-decoration: underline;
        }
    </style>
</head>
<body>
<?php

?>
<div class="login-container">
    
    <?php if ($error): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
    <form method="POST" autocomplete="off">
        <div class="form-group">
            <input type="text" name="username" placeholder="Username or Email" required>
        </div>
        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>
        <button type="submit" class="btn-login">SIGN IN </button>
        <div style="text-align:center; margin-top:16px;">
            <a href="forgot_password.php" class="forgot-link">Forgot password?</a>
        </div>
    </form>
</div>
</body>
</html>
