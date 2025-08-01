<?php
session_start();
$success = false;
if (!isset($_SESSION['company'])) {
    $_SESSION['company'] = [
        
        
     'name' => 'Poultry farm',
        'registration_no' => '1002',
        'address' => 'Ratnapura',
        'email' => 'poultryfarm@gmail.com',
        'phone' => '0770546590'
];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_FILES['logo']['name'])) {
        // Ensure uploads directory exists
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
        $logoPath = 'uploads/' . basename($_FILES['logo']['name']);
        move_uploaded_file($_FILES['logo']['tmp_name'], $logoPath);
        $_SESSION['company']['logo'] = $logoPath;
        // Immediately reload to show the new logo
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    $_SESSION['company']['name'] = $_POST['name'];
    $_SESSION['company']['registration_no'] = $_POST['registration_no'];
    $_SESSION['company']['address'] = $_POST['address'];
    $_SESSION['company']['email'] = $_POST['email'];
    $_SESSION['company']['phone'] = $_POST['phone'];

    $success = true;
}

$company = $_SESSION['company'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Company Details</title>
    <style>
        body {
            font-family: Arial;
            margin: 0;
            background: #f6f3f9;
            min-height: 100vh;
        }
         h2 {
            text-align: center;
            font-size: 40px;
            margin-bottom: 40px;
            color: #fff;
            animation: glow 1s ease-in-out infinite alternate;
        }
        .main-container {
            max-width: 1100px;
            margin: 40px auto 0 auto;
            background: rgba(255,255,255,0.93) url('.jpg') no-repeat center center;
            background-size: cover;
            border-radius: 14px;
            box-shadow: 0 2px 16px #9c27b0;
            padding: 40px 60px 36px 60px;
            min-height: 80vh;
        }
        label { display: block; 
            margin-top: 10px; 
            font-weight: bold; 
            color: black;
        }
        input[type="text"], input[type="email"], input[type="number"], input[type="file"] {
            width: 300px;
            padding: 14px 22px;
            margin-top: 5px;
            border-radius: 18px;
            border: 3px solid #9c27b0;
            color: black;
            background: linear-gradient(135deg, #fff 70%, #f3e6fa 100%);
            font-size: 18px;
            font-weight: normal;
            box-shadow: 0 10px 32px -6px #9c27b088, 0 4px 16px #fff inset, 0 1.5px 0 #9c27b0 inset;
            transition: box-shadow 0.22s, border-color 0.22s, transform 0.18s,  0.18s;
            outline: none;
        }
        input[type="text"]:focus, input[type="email"]:focus, input[type="number"]:focus, input[type="file"]:focus {
            border-color: #7b1fa2;
            background: linear-gradient(135deg, #f3e6fa 80%, #fff 100%);
            box-shadow: 0 18px 48px #9c27b088, 0 4px 16px #fff inset;
            transform: scale(1.06) rotateX(-3deg);
        }
        .form-group { margin-bottom: 15px; }
        .row { display: flex; 
               justify-content: space-between; 
               max-width: 800px; 
            }
        .col { flex: 0 0 48%; }
        .logo { width: 80px; height: auto; border: 2px solid #9c27b0; }
        .form-wrap { 
                max-width: 900px; 
                margin: 0 auto 40px auto;  
                background: #f9f9f9; 
                padding: 30px; 
                border-radius: 16px; 
                box-shadow: 0 4px 24px #9c27b055; 
            }
        .form-row { display: flex; gap: 16px; margin-bottom: 18px; }
        .form-row input { flex: 1; padding: 12px; font-size: 16px; border-radius: 8px; border: 1.5px solid #9c27b0; }
        .form-btn { 
            background: #9c27b0; 
            color: #fff; border: none; 
            border-radius: 12px; 
            padding: 14px 32px; 
            font-size: 18px; 
            font-weight: bold; 
            cursor: pointer; 
            margin-top: 10px; 
            transition:  0.2s;
        }
        .form-btn:hover { background: #7b1fa2; }
        .photo-preview img { 
            width: 100px; 
            height: 100px; 
            border-radius: 50%; 
            object-fit: cover; 
            box-shadow: 0 2px 8px #9c27b0; 
        }

        button, #chooseLogoBtn {
            background: linear-gradient(135deg, #9c27b0 60%, #7b1fa2 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 12px 32px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 6px 18px -4px #9c27b055, 0 1.5px 0 #7b1fa2 inset;
            transition: transform 0.15s cubic-bezier(.4,1.4,.6,1), box-shadow 0.15s,  0.18s;
            perspective: 400px;
            position: relative;
            display: inline-block;
        }
        button:active, #chooseLogoBtn:active {
            transform: translateY(2px) scale(0.98) rotateX(8deg);
            box-shadow: 0 2px 8px -2px #9c27b055;
        }
        button:hover, button:focus, #chooseLogoBtn:hover, #chooseLogoBtn:focus {
            background: linear-gradient(135deg, #7b1fa2 80%, #9c27b0 100%);
            box-shadow: 0 10px 24px -6px #9c27b055, 0 2px 0 #7b1fa2 inset;
            outline: none;
            transform: translateY(-2px) scale(1.03) rotateX(-4deg);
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
   <h2>Company Details</h2>
<?php if ($success): ?>
    <div id="success-message" style="position:fixed;top:0;left:0;right:0;margin:auto;text-align:center;z-index:2000;min-width:260px;max-width:90vw;background:#d4edda;color:#155724;padding:16px 24px 16px 24px;border-radius:0 0 8px 8px;border-bottom:1.5px solid #c3e6cb;box-shadow:0 4px 16px rgba(0,0,0,0.13);font-size:1.1rem;display:inline-block;">
        <span style="font-size:1.5em;">&#10003;</span>
        <span>Details uploaded successfully</span>
    </div>
    <script>
      setTimeout(function(){
        var msg = document.getElementById('success-message');
        if(msg) msg.style.display = 'none';
      }, 5000);
    </script>
<?php endif; ?> 
<div class="main-container" style="background:none;box-shadow:none;padding:0;max-width:none;width:100%;">
    <div class="form-wrap">
        <form method="post" enctype="multipart/form-data" autocomplete="off">
            <div class="photo-preview" style="text-align:center; margin-bottom:18px;">
                <?php
                $logoSrc = 'p.jpg';
                if (!empty($company['logo']) && file_exists($company['logo'])) {
                    $logoSrc = $company['logo'];
                }
                ?>
                <div id="logoCircle" style="width:100px;height:100px;border-radius:50%;background:linear-gradient(135deg,#f9f9f9 70%,#ede7f6 100%);display:inline-block;position:relative;overflow:hidden;box-shadow:0 2px 8px #9c27b0;text-align:center;border:3px solid #9c27b0;">
                    <img id="logoPreview" src="<?php echo htmlspecialchars($logoSrc); ?>" alt="Logo Preview" style="width:100px;height:100px;border-radius:50%;object-fit:cover;position:absolute;top:0;left:0;" />
                </div>
                <br>
                <label for="logo-upload" id="chooseLogoBtn" class="btn-3d" style="margin-top:12px;">Choose Logo</label>
                <input id="logo-upload" type="file" name="logo" accept="image/*" style="display:none;" onchange="previewLogo(event)">
            </div>
            <script>
            function previewLogo(event) {
                const [file] = event.target.files;
                if (file) {
                    document.getElementById('logoPreview').src = URL.createObjectURL(file);
                }
            }
            </script>
            <div class="form-row">
                <div style="flex:1;display:flex;flex-direction:column;">
                    <label for="name">Company name:</label>
                    <input type="text" id="name" name="name" placeholder="Company name" value="<?php echo htmlspecialchars($company['name']); ?>" required>
                </div>
                <div style="flex:1;display:flex;flex-direction:column;">
                    <label for="registration_no">Company reg no.:</label>
                    <input type="text" id="registration_no" name="registration_no" placeholder="Company reg no." value="<?php echo htmlspecialchars($company['registration_no']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div style="flex:1;display:flex;flex-direction:column;">
                    <label for="address">Physical address:</label>
                    <input type="text" id="address" name="address" placeholder="Physical address" value="<?php echo htmlspecialchars($company['address']); ?>" required>
                </div>
                <div style="flex:1;display:flex;flex-direction:column;">
                    <label for="email">Company email:</label>
                    <input type="email" id="email" name="email" placeholder="Company email" value="<?php echo htmlspecialchars($company['email']); ?>" required>
                </div>
            </div>
            <div class="form-row">
                <div style="flex:1;display:flex;flex-direction:column;">
                    <label for="phone">Contact Number:</label>
                    <input type="text" id="phone" name="phone" placeholder="Contact Number" value="<?php echo htmlspecialchars($company['phone']); ?>" required>
                </div>
            </div>
            <button type="submit" class="form-btn btn-3d" style="margin-top:10px;">Update</button>
        </form>
    </div>
</div>

<style>
</style>
</body>
</html>
