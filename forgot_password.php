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

$success = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        // Check if user exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email=? AND mobile=? LIMIT 1");
        $stmt->bind_param('ss', $email, $mobile);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
            $update->bind_param('si', $hashed, $row['id']);
            if ($update->execute()) {
                // Password reset successful, redirect to dashboard
                header('Location: dashboard.php');
                exit();
            } else {
                $error = 'Failed to reset password. Please try again.';
            }
            $update->close();
        } else {
            $error = 'No user found with that email and mobile number.';
        }
        $stmt->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <style>
        body { background: #f6f3f9; }
        .login-container { background: #fff; border-radius: 8px; margin: 80px auto; padding: 40px; max-width: 400px; box-shadow: 0 2px 8px rgba(0,0,0,0.07); }
        .form-group { margin-bottom: 18px; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; }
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
        .success { color: #27ae60; text-align: center; margin-bottom: 10px; }
        .have-account { text-align: center; margin-top: 18px; font-size: 15px; }
        .have-account a { color:#9c27b0 ; text-decoration: none; font-weight: 500; }
        .have-account a:hover, .have-account a:focus { color:#7b1fa2; text-decoration: underline; }
    </style>
</head>
<body>
<div class="login-container">
    <?php if ($error): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
    <?php if ($success): ?><div class="success"><?php echo $success; ?></div><?php endif; ?>
    <form method="POST" autocomplete="off">
        <div class="form-group">
            <input type="email" name="email" placeholder="Email Address" required>
        </div>
        <div class="form-group">
            <input type="text" name="mobile" placeholder="Mobile Number" required>
        </div>
        <div class="form-group">
            <input type="password" name="new_password" placeholder="New Password" required>
        </div>
        <div class="form-group">
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
        </div>
        <button type="submit" class="btn-login">Reset</button>
    </form>
    <div class="have-account">Have Account <a href="login.php">Click here</a></div>
</div>
</body>
</html>
