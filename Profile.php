<?php
session_start();
require_once 'dbconnection.php';

// Redirect to login if not logged in
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Fetch user by session username
$username = $_SESSION['username'];
$user = null;
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_username = trim($_POST['username']);
    $photo_path = '';
    // Handle profile picture upload
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $photo_path = 'uploads/' . time() . '_' . uniqid() . '.' . $ext;
        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $photo_path)) {
            // Success
        } else {
            $error = 'Failed to upload profile picture.';
        }
    }
    // Update user info
    $update_sql = "UPDATE users SET username=?, photo=IF(?='', photo, ?) WHERE username=?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param('ssss', $new_username, $photo_path, $photo_path, $username);
    if ($stmt->execute()) {
        $success = 'Profile updated successfully!';
        $_SESSION['username'] = $new_username;
        $username = $new_username;
    } else {
        $error = 'Failed to update profile.';
    }
    $stmt->close();
}
// Fetch updated user info
$stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
}
$stmt->close();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
    <style>
        body {
            font-family: Arial;
            margin: 40px;
            background: #fff;
        }
        h2 {
            text-align: center;
            font-size: 40px;
            margin-bottom: 40px;
            color: #fff;
            animation: glow 1s ease-in-out infinite alternate;
        }
        .profile-form-wrap {
            max-width: 600px;
            margin: 0 auto 40px auto;
            background: #f9f9f9;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 24px #9c27b055;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }
        .profile-form {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }
        .profile-form label {
            display: block;
            margin-bottom: 8px;
            color: #9c27b0;
            font-weight: 500;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
            /* background, border-radius, padding, and box-shadow removed for flat style */
            margin-top: 18px;
        }
        .profile-form input[type="text"], .profile-form input[type="file"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1.5px solid #9c27b0;
            border-radius: 8px;
            font-size: 16px;
        }
        .profile-form button {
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
        .profile-form button:active {
            transform: translateY(2px) scale(0.98) rotateX(8deg);
            box-shadow: 0 2px 8px -2px #9c27b055;
        }
        .profile-form button:hover, .profile-form button:focus {
            background: linear-gradient(135deg, #7b1fa2 80%, #9c27b0 100%) !important;
            box-shadow: 0 10px 24px -6px #9c27b055, 0 2px 0 #7b1fa2 inset;
            outline: none;
            transform: translateY(-2px) scale(1.03) rotateX(-4deg);
        }
        .photo-preview {
            text-align: center;
            margin-bottom: 18px;
        }
        .photo-preview-circle {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg,#f9f9f9 70%,#ede7f6 100%);
            display: inline-block;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 8px #9c27b0;
            text-align: center;
            border: 3px solid #9c27b0;
        }
        .photo-preview-circle img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
        }
        .success { color: green; margin-bottom: 12px; }
        .error { color: red; margin-bottom: 12px; }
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
             @-webkit-keyframes glow {
  from {
    text-shadow: 0 0 10pxrgb rgb(206, 55, 143), 0 0 20px rgb(206, 55, 143), 0 0 30px rgb(206, 55, 143), 0 0 40px rgb(206, 55, 143), 0 0 50px rgb(206, 55, 143), 0 0 60px rgb(206, 55, 143), 0 0 70px rgb(206, 55, 143);
  }
  
  to {
    text-shadow: 0 0 20px rgb(206, 55, 143), 0 0 30px rgb(206, 55, 143), 0 0 40px rgb(206, 55, 143), 0 0 50px rgb(206, 55, 143), 0 0 60px rgb(206, 55, 143), 0 0 70px rgb(206, 55, 143), 0 0 80px rgb(206, 55, 143);
  }
}
    </style>
</head>
<body>
    <div style="margin-bottom: 18px; text-align:left;">
        <a href="dashboard.php" class="back-btn-3d">&#8592; </a>
   </div>
    <h2>Profile</h2>
    <div class="profile-form-wrap">
    <form class="profile-form" method="post" enctype="multipart/form-data">
        <?php if ($success): ?><div class="success"><?php echo $success; ?></div><?php endif; ?>
        <?php if ($error): ?><div class="error"><?php echo $error; ?></div><?php endif; ?>
        <label for="username">User Name</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" required>
        <label for="profile_pic">Profile Picture</label>
        <div class="photo-preview">
            <div class="photo-preview-circle">
                <img src="<?php echo htmlspecialchars($user['photo'] ?? ''); ?>" alt="Profile Picture" />
            </div>
        </div>
        <input type="file" id="profile_pic" name="profile_pic" accept="image/*">
        <button type="submit">Update Profile</button>
    </form>
    </div>
</body>
</html>
