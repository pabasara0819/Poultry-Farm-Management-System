<?php
session_start();
require_once 'dbconnection.php';

// Redirect to login if not logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

$username = $_SESSION['username'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Fetch current password hash from DB
    $stmt = $conn->prepare('SELECT password FROM users WHERE username=? LIMIT 1');
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    if (!$user || !password_verify($current_password, $user['password'])) {
        $error = 'Current password is incorrect.';
    } elseif ($new_password !== $confirm_password) {
        $error = 'New password and confirm password do not match.';
    } elseif (strlen($new_password) < 6) {
        $error = 'New password must be at least 6 characters.';
    } else {
        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('UPDATE users SET password=? WHERE username=?');
        $stmt->bind_param('ss', $new_hash, $username);
        if ($stmt->execute()) {
            $success = 'Password changed successfully!';
        } else {
            $error = 'Failed to update password.';
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Settings - Change Password</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
            background: #f6f0fa;
        }
        h2 {
            text-align: center;
            font-size: 40px;
            margin-bottom: 40px;
            color: #fff;
            animation: glow 1s ease-in-out infinite alternate;
        }
        .settings-form-wrap {
            max-width: 700px;
            margin: 0 auto 40px auto;
            background: #f9f9f9;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 24px #9c27b055;
        }
        .settings-form {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
        }
        .settings-form label {
            display: block;
            margin-bottom: 8px;
            color: #9c27b0;
            font-weight: 500;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
            margin-top: 18px;
        }
        .settings-form input[type="password"] {
            width: 50%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1.5px solid #9c27b0;
            border-radius: 8px;
            font-size: 16px;
        }
        .settings-form button {
            background: linear-gradient(135deg, #9c27b0 60%, #7b1fa2 100%) !important;
            color: #fff !important;
            border: none;
            border-radius: 12px;
            padding: 14px 32px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 6px 18px -4px #9c27b055, 0 1.5px 0 #7b1fa2 inset;
            transition: transform 0.15s cubic-bezier(.4,1.4,.6,1), box-shadow 0.15s, background 0.18s;
            perspective: 400px;
            position: relative;
            display: inline-block;
        }
        .settings-form button:active {
            transform: translateY(2px) scale(0.98) rotateX(8deg);
            box-shadow: 0 2px 8px -2px #9c27b055;
        }
        .settings-form button:hover, .settings-form button:focus {
            background: linear-gradient(135deg, #7b1fa2 80%, #9c27b0 100%) !important;
            box-shadow: 0 10px 24px -6px #9c27b055, 0 2px 0 #7b1fa2 inset;
            outline: none;
            transform: translateY(-2px) scale(1.03) rotateX(-4deg);
        }
        .success { color: green; margin-bottom: 12px; }
        .error { color: red; margin-bottom: 12px; }
        @-webkit-keyframes glow {
  from {
    text-shadow: 0 0 10pxrgb rgb(206, 55, 143), 0 0 20px rgb(206, 55, 143), 0 0 30px rgb(206, 55, 143), 0 0 40px rgb(206, 55, 143), 0 0 50px rgb(206, 55, 143), 0 0 60px rgb(206, 55, 143), 0 0 70px rgb(206, 55, 143);
  }
  
  to {
    text-shadow: 0 0 20px rgb(206, 55, 143), 0 0 30px rgb(206, 55, 143), 0 0 40px rgb(206, 55, 143), 0 0 50px rgb(206, 55, 143), 0 0 60px rgb(206, 55, 143), 0 0 70px rgb(206, 55, 143), 0 0 80px rgb(206, 55, 143);
  }
}
.back-btn-3d {
    background: #9c27b0;
    color: #fff;
    padding: 8px 18px;
    border-radius: 8px;
    font-weight: bold;
    text-decoration: none;
    font-size: 16px;
    box-shadow: 2px 2px 8px #9c27b055, -2px -2px 8px #fff;
    display: inline-block;
    border: none;
    transition: background 0.2s, color 0.2s, transform 0.15s, box-shadow 0.15s;
    position: relative;
}
.back-btn-3d:hover, .back-btn-3d:focus {
    background: #7b1fa2;
    color: #fff;
    transform: translateY(-3px) scale(1.08) rotateY(10deg);
    box-shadow: 4px 4px 16px #9c27b055, -4px -4px 16px #fff;
}
    </style>
</head>
<body>
    <div style="margin-bottom: 18px; text-align:left;">
        <a href="dashboard.php" class="back-btn-3d">&#8592; </a>
    </div>
    <h2>Change Password</h2>
    
    <div class="settings-form-wrap" >
        
    
        <form class="settings-form" method="post" autocomplete="off" >
            <?php if ($success): ?><div class="success"><?php echo $success; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
            <div style="margin-bottom:0;">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" required placeholder="Enter current password">
            </div>
            <div style="margin-bottom:0;">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" required placeholder="Enter new password">
            </div>
            <div style="margin-bottom:0;">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required placeholder="Re-enter new password">
            </div>
            <button type="submit" style="margin-top:18px; min-width:140px;">Change</button>
        </form>
    </div>
</body>
</html>
