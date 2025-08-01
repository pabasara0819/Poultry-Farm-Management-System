<?php
session_start();
require_once 'dbconnection.php';

// Handle user registration and photo upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register_user'])) {
    $permissions = $_POST['permissions'];
    $staff_id = $_POST['staff_id'];
    $username = $_POST['username'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $mobile = $_POST['mobile'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $registration_date = date('Y-m-d H:i:s');
    $photo_path = '';

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo_name = time() . '_' . uniqid() . '.' . $ext;
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $photo_path = $upload_dir . $photo_name;
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo_path);
    }

    $stmt = $conn->prepare("INSERT INTO users (permissions, staff_id, username, first_name, last_name, mobile, email, password, registration_date, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param('ssssssssss', $permissions, $staff_id, $username, $first_name, $last_name, $mobile, $email, $password, $registration_date, $photo_path);
    $stmt->execute();
    $stmt->close();
    $success = true;
}

// Fetch users
$users = [];
$result = $conn->query("SELECT * FROM users ORDER BY registration_date DESC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register User</title>
    <style>
        body { font-family: Arial; margin: 40px; background: #fff; }
        h2 {
            text-align: center;
            font-size: 40px;
            margin-bottom: 40px;
            color: #fff;
            animation: glow 1s ease-in-out infinite alternate;
        }
        .form-wrap { 
            max-width: 600px; 
            margin: 0 auto 40px auto; 
            background: #f9f9f9; 
            padding: 30px; 
            border-radius: 16px; 
            box-shadow: 0 4px 24px #9c27b055; 
        }
        .form-row { 
            display: flex; 
            gap: 16px; 
            margin-bottom: 18px; 
        }
        .form-row input, .form-row select { 
            flex: 1; 
            padding: 12px; 
            font-size: 16px; 
            border-radius: 8px; 
            border: 1.5px solid #9c27b0; 
        }
        .form-row input[type="file"] { 
            border: none; 
        }
        .form-btn { 
            background: #9c27b0; 
            color: #fff; 
            border: none; 
            border-radius: 12px; 
            padding: 14px 32px; 
            font-size: 18px; 
            font-weight: bold; 
            cursor: pointer; 
            margin-top: 10px; 
            transition:  0.2s; }
        .form-btn:hover { 
            background: #7b1fa2; 
        }
        .photo-preview { 
            text-align: center; 
            margin-bottom: 18px; 
        }
        .photo-preview img { 
            width: 100px; 
            height: 100px; 
            border-radius: 50%; 
            object-fit: cover; 
            box-shadow: 0 2px 8px #9c27b0; 
        }
        .user-table-wrap { 
            overflow-x: auto; 
            border-radius: 16px; 
            box-shadow: 0 4px 24px #9c27b055 ; 
            background: #fff; 
            padding: 18px 0; 
        }
        table.user-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin: 20px auto; 
            font-family: Arial; 
            outline: 2px solid #9c27b0; 
            background: #fff; 
        }
        .user-table th, .user-table td { 
            border: 1.5px solid #9c27b0; 
            padding: 12px 16px; 
            font-size: 18px; 
            text-align: center; 
            background: #fff; 
            color: #9c27b0; 
        }
        .user-table th { 
            background-color: #9c27b0; 
            color: #fff; 
        }
        .user-table img { 
            width: 60px; 
            height: 60px; 
            border-radius: 50%; 
            object-fit: cover; 
            box-shadow: 0 2px 8px #9c27b0; 
        }
        .no-users { 
            color: #9c27b0; 
            font-size: 22px; 
            text-align: center; 
            background: #fff; 
            border-radius: 8px; 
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
            transition:  0.2s, color 0.2s, transform 0.15s, box-shadow 0.15s;
            position: relative;
        }
        .back-btn-3d:hover, .back-btn-3d:focus {
            background: #7b1fa2;
            color: #fff;
            transform: translateY(-3px) scale(1.08) rotateY(10deg);
            box-shadow: 4px 4px 16px #9c27b055, -4px -4px 16px #fff;
        }
    
        .btn-3d {
            background: linear-gradient(135deg, #9c27b0 60%, #7b1fa2 100%) !important;
            color: #fff !important;
            border: none;
            border-radius: 12px;
            padding: 12px 32px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 6px 18px -4px #9c27b055, 0 1.5px 0 #7b1fa2 inset;
            transition: transform 0.15s cubic-bezier(.4,1.4,.6,1), box-shadow 0.15s,0.18s;
            perspective: 400px;
            position: relative;
            display: inline-block;
        }
        .btn-3d:active {
            transform: translateY(2px) scale(0.98) rotateX(8deg);
            box-shadow: 0 2px 8px -2px #9c27b055;
        }
        .btn-3d:hover, .btn-3d:focus {
            background: linear-gradient(135deg, #7b1fa2 80%, #9c27b0 100%) !important;
            box-shadow: 0 10px 24px -6px #9c27b055, 0 2px 0 #7b1fa2 inset;
            outline: none;
            transform: translateY(-2px) scale(1.03) rotateX(-4deg);
        }
        #choosePhotoBtn {
            display: inline-block;
            background-color: #9c27b0 !important;
            color: white !important;
            padding: 10px 24px;
            border-radius: 12px;
            cursor: pointer;
            margin-top: 12px;
            transition:  0.2s, color 0.2s;
            font-size: 16px;
            width: 120px;
            border: none;
            box-shadow: 0 6px 18px -4px #9c27b055, 0 1.5px 0 #7b1fa2 inset;
        }
        #choosePhotoBtn:active {
            transform: translateY(2px) scale(0.98) rotateX(8deg);
            box-shadow: 0 2px 8px -2px #9c27b055;
        }
        #choosePhotoBtn:hover, #choosePhotoBtn:focus {
            background: #7b1fa2 !important;
            color: #fff !important;
            box-shadow: 0 10px 24px -6px #9c27b055, 0 2px 0 #7b1fa2 inset;
            outline: none;
            transform: translateY(-2px) scale(1.03) rotateX(-4deg);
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
    <script>
    function previewPhoto(input) {
        var preview = document.getElementById('photoPreview');
        var placeholder = document.getElementById('photoPlaceholder');
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.src = '';
            preview.style.display = 'none';
            placeholder.style.display = 'block';
        }
    }
    </script>
</head>
<body>
    <div style="margin-bottom: 18px; text-align:left;">
        <a href="dashboard.php" class="back-btn-3d">&#8592; </a>
    </div>
    <h2>Register User</h2>
    <div class="form-wrap">
        <?php if (!empty($success)): ?>
            <div style="color: green; text-align:center; margin-bottom: 18px;">User registered successfully!</div>
        <?php endif; ?>
        <form method="POST" enctype="multipart/form-data" autocomplete="off">
            <div class="photo-preview">
                <div id="photoCircle" style="width:100px;height:100px;border-radius:50%;background:linear-gradient(135deg,#f9f9f9 70%,#ede7f6 100%);display:inline-block;position:relative;overflow:hidden;box-shadow:0 2px 8px #9c27b0;text-align:center;border:3px solid #9c27b0;">
                    <img id="photoPreview" 
                        src="<?php if (!empty($success) && !empty($photo_path)) echo htmlspecialchars($photo_path); ?>" 
                        alt="Photo Preview" 
                        style="width:100px;height:100px;border-radius:50%;object-fit:cover;display:<?php echo (!empty($success) && !empty($photo_path)) ? 'block' : 'none'; ?>;position:absolute;top:0;left:0;" />
                </div>
                <br>
                <label for="photo-upload" id="choosePhotoBtn" class="btn-3d">Choose Photo</label>
                <input id="photo-upload" type="file" name="photo" accept="image/*" style="display:none;" onchange="previewPhoto(this)">
            </div>
            <div class="form-row">
                <select name="permissions" required>
                    <option value="">Select permissions</option>
                    <option value="admin">Owner</option>
                    <option value="staff">Supervisor</option>
                </select>
                <input type="text" name="staff_id" placeholder="Staff ID">
            </div>
            <div class="form-row">
                <input type="text" name="username" placeholder="User Name" required>
                <input type="text" name="first_name" placeholder="First Name" required>
            </div>
            <div class="form-row">
                <input type="text" name="last_name" placeholder="Last Name" required>
                <input type="text" name="mobile" placeholder="Mobile Number" required>
            </div>
            <div class="form-row">
                <input type="email" name="email" placeholder="Email Address" required>
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <div class="form-row">
                <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            </div>
            <button type="submit" name="register_user" class="form-btn btn-3d">Save</button>
        </form>
    </div>
    <div class="user-table-wrap">
        <table class="user-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Username</th>
                    <th>Name</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>Permissions</th>
                    <th>Date Registered</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $i => $user): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?php if (!empty($user['photo'])): ?><img src="<?= htmlspecialchars($user['photo']) ?>" alt="User Photo"><?php endif; ?></td>
                        <td><?= htmlspecialchars($user['username']) ?></td>
                        <td><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></td>
                        <td><?= htmlspecialchars($user['mobile']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td><?= htmlspecialchars($user['permissions']) ?></td>
                        <td><?= htmlspecialchars($user['registration_date']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="8" class="no-users">No users found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if (!empty($success)): ?>
        <script>
            window.onload = function() {
                alert('User registered successfully!');
            };
        </script>
    <?php endif; ?>
</body>
</html>
