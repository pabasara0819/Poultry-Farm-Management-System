<?php
session_start();
$company = isset($_SESSION['company']) && is_array($_SESSION['company']) ? $_SESSION['company'] : [];
$company_defaults = [
    'name' => 'Your Company',
    'logo' => '',
    'registration_no' => '',
    'address' => '',
    'email' => '',
    'phone' => ''
];
$company = array_merge($company_defaults, $company);
$logoPath = !empty($company['logo']) ? $company['logo'] : 'images/Dashboard/logo.jpg';
// Fix: If the logo path does not start with 'images/' or 'uploads/', prepend 'uploads/' only if the file exists there
if (!empty($company['logo']) && !preg_match('/^images\//', $company['logo']) && !preg_match('/^uploads\//', $company['logo'])) {
    if (file_exists(__DIR__ . '/uploads/' . basename($company['logo']))) {
        $logoPath = 'uploads/' . basename($company['logo']);
    }
}

// Fetch logged-in user info
require_once 'dbconnection.php';
$user = null;
if (isset($_SESSION['username'])) {
    $stmt = $conn->prepare("SELECT username, photo FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param('s', $_SESSION['username']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
    }
    $stmt->close();
}

// Fetch stats from database
$usersCount = 0;
$productsCount = 0;
$categoriesCount = 0;
$salesCount = 0;
$invoicesCount = 0;
$storeItemsCount = 0;

// Registered users
$result = $conn->query("SELECT COUNT(*) as cnt FROM users");
if ($result && $row = $result->fetch_assoc()) {
    $usersCount = $row['cnt'];
}
// Total products
$result = $conn->query("SELECT COUNT(*) as cnt FROM tblproduct");
if ($result && $row = $result->fetch_assoc()) {
    $productsCount = $row['cnt'];
}
// Total categories(categories)
$result = $conn->query("SELECT COUNT(*) as cnt FROM categories");
if ($result && $row = $result->fetch_assoc()) {
    $categoriesCount = $row['cnt'];
}
// Total sales (invoice_items)
$result = $conn->query("SELECT COUNT(*) as cnt FROM invoice_items");
if ($result && $row = $result->fetch_assoc()) {
    $salesCount = $row['cnt'];
}
// Total invoices
$result = $conn->query("SELECT COUNT(*) as cnt FROM invoices");
if ($result && $row = $result->fetch_assoc()) {
    $invoicesCount = $row['cnt'];
}
// Store items (store_stock)
$result = $conn->query("SELECT COUNT(*) as cnt FROM store_stock");
if ($result && $row = $result->fetch_assoc()) {
    $storeItemsCount = $row['cnt'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Poultry Farm Management System</title>
  <style>
    :root {
      --main-purple: #9c27b0;
      --main-magenta: rgb(206, 55, 143);
    }

    body {
      font-family: Arial, sans-serif;
      margin: 0;
      display: flex;
      background-color:#d9b8df;
    }

    .top-navbar {
      width: 100vw;
      position: fixed;
      top: 0;
      left: 0;
      height: 64px;
      background: linear-gradient(90deg, #cea4d5 60%, var(--main-magenta) 100%);
      display: flex;
      align-items: center;
      box-shadow: 0 2px 12px var(--main-magenta);
      z-index: 1000;
      padding: 0 32px;
       
    }
    .top-navbar .company-logo {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #c17300;
      background: #fff;
      margin-left: 18px;
    }
    .top-navbar .company-name {
      font-size: 1.3rem;
      font-weight: 600;
      margin-left: 12px;
      color: #fff;
      text-shadow: 0 0 8px var(--main-magenta);
      letter-spacing: 0.5px;
    }
    .top-navbar .dropdown {
      position: relative;
      margin-left: 12px;
    }
    .top-navbar .dropdown-btn {
      background: none !important;
      color: black;
      border: none;
      border-radius: 50%;
      width: 38px;
      height: 38px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      cursor: pointer;
      transition: color 0.2s;
      box-shadow: none;
    }
    .top-navbar .dropdown-btn:hover {
      background: none !important;
      color: white;
    }
    .top-navbar .dropdown-content {
      display: none;
      position: absolute;
      top: 48px;
      right: 0;
      background:rgb(239, 187, 248) ;
      min-width: 320px;
      box-shadow: 0 4px 16px rgba(0,0,0,0.13);
      border-radius: 8px;
      padding: 18px 24px;
      z-index: 1001;
    }
    .top-navbar .dropdown-content.active {
      display: block;
    }
   
    .company-details-form label {
      font-weight: 500;
      color: #9c27b0;
      margin-bottom: 2px;
    }
   
    
    .company-details-form .logo-preview {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #9c27b0;
      box-shadow: 0 0 0 6px #f3e6fa, 0 2px 12px #9c27b055;
      margin: 0 auto 14px auto;
      display: block;
      background: #fff;
      transition: box-shadow 0.22s;
    }
    .company-details-form .logo-preview:hover {
      box-shadow: 0 0 0 10px #e040fb33, 0 4px 18px #9c27b088;
    }
    .company-details-form .company-detail-value {
      background: none;
      border: none;
      padding: 6px 0;
      font-size: 1rem;
      color: #333;
      margin-bottom: 8px;
      display: block;
    }
    @media (max-width: 700px) {
      .top-navbar { flex-direction: column; height: auto; padding: 10px; }
      .top-navbar .company-logo, .top-navbar .company-name, .top-navbar .dropdown { margin-left: 0; margin-top: 8px; }
    }
    body { padding-top: 64px; margin: 0; }

    .sidebar {
      width: 276px;
      background: linear-gradient(135deg, #9c27b0 0%, #e040fb 40%, #ffb300 100%);
      padding: 20px;
      box-shadow: 4px 0 24px 0 #e040fb55, 0 2px 8px #fffbe7 inset;
      height:122vh;
      position:relative;
      overflow:hidden;
    }
    .sidebar::before {
      content: '';
      position: absolute;
      top: -60px; left: -60px;
      width: 350px; height: 120px;
      background: radial-gradient(circle at 60% 40%, #fffbe7 0%, #ffb30033 100%);
      z-index: 0;
      border-radius: 50% 50% 0 0;
      opacity: 0.7;
    }
    .sidebar::after {
      content: '';
      position: absolute;
      bottom: 0; left: 0;
      width: 100%; height: 80px;
      background: linear-gradient(0deg, #fffbe7 0%, transparent 100%);
      opacity: 0.18;
      z-index: 0;
    }
    .sidebar .profile-pic {
      width: 100px;
      height: 100px;
      margin: 0 auto 14px auto;
      overflow: hidden;
      border-radius: 50%;
      border: 4px solid #9c27b0;
      box-shadow: 0 0 0 8px #f3e6fa, 0 2px 12px #9c27b055;
      background: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: box-shadow 0.22s;
    }
    .sidebar .profile-pic:hover {
      box-shadow: 0 0 0 12px #e040fb33, 0 4px 18px #9c27b088;
    }
    .sidebar .profile-pic img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      border-radius: 50%;
      background: #fff;
      filter: drop-shadow(0 2px 8px #fffbe7);
    }
    .sidebar .menu-item, .sidebar .submenu a {
      display: block;
      margin: 20px 0;
      padding: 10px 16px;
      text-decoration: none;
      color: #fff;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      background: linear-gradient(90deg, #9c27b0 60%, #e040fb 100%);
      box-shadow: 0 2px 8px #fffbe7 inset;
      position: relative;
      z-index: 1;
      transition:  0.18s, color 0.18s, box-shadow 0.18s, transform 0.18s;
    }
    .sidebar .menu-item.active,
    .sidebar .submenu a.active {
      background: linear-gradient(90deg, #ffb300 60%, #e040fb 100%) !important;
      color: #fff !important;
      box-shadow: 0 4px 16px #ffb30055, 0 2px 8px #fffbe7 inset;
      transform: scale(1.04);
    }
    .sidebar .menu-item:hover, .sidebar .submenu a:hover {
      background: linear-gradient(90deg, #e040fb 60%, #ffb300 100%);
      color: #fff;
      box-shadow: 0 6px 18px #e040fb55, 0 2px 8px #fffbe7 inset;
      transform: translateX(6px) scale(1.03);
    }
    .sidebar .submenu {
      margin-left: 20px;
      z-index: 1;
    }
    .sidebar .menu-item, .sidebar .submenu a {
      font-size: 1.08rem;
      letter-spacing: 0.5px;
    }
    .sidebar .menu-item::before {
      content: '';
      display: inline-block;
      width: 8px; height: 8px;
      border-radius: 50%;
      background: #fffbe7;
      margin-right: 10px;
      vertical-align: middle;
      box-shadow: 0 0 8px #ffb30099;
    }
    .sidebar .menu-item.active::before {
      background: #ffb300;
      box-shadow: 0 0 12px #fffbe7;
    }

    .content {
      flex: 1;
      padding: 20px;
      position: relative;
    

    }

        
      
.glow {
    font-size: 2.1rem;
    margin-left: 0;
    color: white;
    text-align: left;
    animation: glow 1s ease-in-out infinite alternate;
}
     @-webkit-keyframes glow {
  from {
    text-shadow: 0 0 10pxrgb rgb(206, 55, 143), 0 0 20px rgb(206, 55, 143), 0 0 30px rgb(206, 55, 143), 0 0 40px rgb(206, 55, 143), 0 0 50px rgb(206, 55, 143), 0 0 60px rgb(206, 55, 143), 0 0 70px rgb(206, 55, 143);
  }
  
  to {
    text-shadow: 0 0 20px rgb(206, 55, 143), 0 0 30px rgb(206, 55, 143), 0 0 40px rgb(206, 55, 143), 0 0 50px rgb(206, 55, 143), 0 0 60px rgb(206, 55, 143), 0 0 70px rgb(206, 55, 143), 0 0 80px rgb(206, 55, 143);
  }
}


  /* clock */
    .welcome{
      background-image: url('close-up-baby-chicken-straw.jpg');
      background-size: cover;
      background-position:center;
      background-repeat:no-repeat;
      width:100%;
    
      height:300px;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      

    }

  .datetime-container {
         
    
    border-radius:8px;
    opacity: 0.8;
    width: 40%;
    text-align: right;
    margin-left:60%;
  }
        
                            

        .date {
            font-size: 24px;
            color: #333;
            margin-bottom: 4%;
            margin-right:4%;
        }
        
        .time {
            font-size: 36px;
            font-weight: bold;
            color: #2c3e50;
            margin-right:4%;
        }
        
        .timezone {
            font-size: 14px;
            color: #7f8c8d;
            margin-top: 2%;
            margin-right:4%;
        }





   * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .dashboard-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .dashboard-header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .stats-container {
            margin-top:4%;
            margin-bottom:6%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 80px;
        }

        .stat-card {
            background: linear-gradient(135deg, #fff 60%, var(--main-magenta) 100%);
            border: 2px solid var(--main-purple);
            border-radius: 18px;
            padding: 22px 18px 18px 18px;
            box-shadow: 0 4px 18px 0 #9c27b055, 0 2px 8px #fffbe7 inset;
            transition: transform 0.3s, box-shadow 0.3s;
            position: relative;
            overflow: hidden;
            min-height: 140px;
            animation: statcard-pop 0.7s cubic-bezier(.4,1.4,.6,1);
        }
        .stat-card:hover {
            transform: translateY(-8px) scale(1.04) rotateZ(-1deg);
            box-shadow: 0 12px 32px #9c27b088, 0 2px 8px #fffbe7 inset;
            z-index: 2;
        }
        .stat-card .stat-icon {
            position: absolute;
            top: -18px;
            right: -18px;
            font-size: 54px;
            opacity: 0.13;
            pointer-events: none;
        }
        .stat-card.card-users {
            border-top: 5px solid #ff9800;
            background: linear-gradient(135deg, #fffbe7 60%, #ffe0b2 100%);
        }
        .stat-card.card-products {
            border-top: 5px solid #4caf50;
            background: linear-gradient(135deg, #e8f5e9 60%, #b2ffb2 100%);
        }
        .stat-card.card-sales {
            border-top: 5px solid #2196f3;
            background: linear-gradient(135deg, #e3f2fd 60%, #b3e5fc 100%);
        }
        .stat-card.card-weekly {
            border-top: 5px solid #e91e63;
            background: linear-gradient(135deg, #fce4ec 60%, #f8bbd0 100%);
        }
        .stat-card.card-yesterday {
            border-top: 5px solid #ffeb3b;
            background: linear-gradient(135deg, #fffde7 60%, #fff9c4 100%);
        }
        .stat-card.card-today {
            border-top: 5px solid #00bcd4;
            background: linear-gradient(135deg, #e0f7fa 60%, #b2ebf2 100%);
        }
        .stat-title {
            font-size: 17px;
            color: #333;
            margin-bottom: 10px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .stat-value {
            font-size: 32px;
            color: #222;
            font-weight: 700;
            margin-bottom: 2px;
        }
        .currency {
            font-size: 20px;
            color: var(--main-purple);
        }
        @keyframes statcard-pop {
            0% { transform: scale(0.92) translateY(20px); opacity: 0; }
            100% { transform: scale(1) translateY(0); opacity: 1; }
        }

        @media (max-width: 768px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
        }
    
    .sidebar-3d-btn {
  width: 100%;
  margin-bottom: 14px;
  padding: 10px 0 10px 0;
  background: linear-gradient(135deg, var(--main-purple) 60%, var(--main-magenta) 100%) !important;
  color: #fff !important;
  border: none;
  border-radius: 8px;
  font-size: 1.08rem;
  font-weight: 600;
  cursor: pointer;
  box-shadow: 0 6px 18px var(--main-magenta)33, 0 2px 4px #fffbe7 inset;
  display: flex;
  align-items: center;
  justify-content: flex-start;
  transition: transform 0.12s, box-shadow 0.12s;
}
.sidebar-3d-btn:last-child { margin-bottom: 0; }
.sidebar-3d-btn:hover {
  transform: translateY(-3px) scale(1.04);
  box-shadow: 0 12px 24px var(--main-magenta)44, 0 2px 8px #fffbe7 inset;
  background: linear-gradient(135deg, var(--main-magenta) 60%, var(--main-purple) 100%) !important;
}
.sidebar-plain-btn {
  background: #fff !important;
  color: #c17300;
  box-shadow: 0 2px 8px rgba(193,115,0,0.10);
  border: none;
  border-radius: 8px;
  font-size: 1.08rem;
  font-weight: 600;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: flex-start;
  margin-bottom: 14px;
  padding: 10px 0 10px 0;
  transition:  0.12s, color 0.12s;
}
.sidebar-plain-btn:last-child { margin-bottom: 0; }
.sidebar-plain-btn:hover {
  background: #e6c07a !important;
  color: #fff;
}
#sidebarDropdownPopup {
  background: transparent !important;
}
.sidebar-btn-icon {
  display: inline-flex;
  align-items: center;
  margin-right: 10px;
}
.signout-icon {
    margin-right: 18px;
    margin-left: 0;
    display: inline-flex;
    align-items: center;
    cursor: pointer;
    font-size: 1.7rem;
    color: #c17300;
    background: none;
    border: none;
    border-radius: 50%;
    width: 44px;
    height: 44px;
    justify-content: center;
    transition:  0.18s, color 0.18s;
}
#sidebarDropdownBtn:hover, #sidebarDropdownBtn:focus {
  
  color: white !important;
  
}

  </style>
</head>
<body>
<div class="top-navbar">
    <span onclick="window.location.href='login.php'" class="signout-icon" title="Sign Out" style="margin-right:18px; margin-left:0; display:inline-flex; align-items:center; cursor:pointer; font-size:1.7rem; color:#c17300; background:none; border:none; border-radius:50%; width:44px; height:44px; justify-content:center; transition:background 0.18s, color 0.18s;">
        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="rgb(206, 55, 143)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
    </span>
    <div style="flex:1"></div>
    <img src="<?php echo htmlspecialchars($logoPath); ?>" alt="Company Logo" class="company-logo">
    <span class="company-name"><?php echo htmlspecialchars($company['name']); ?></span>
    <div class="dropdown">
        <button class="dropdown-btn" id="companyDropdownBtn" title="Show company details">&#9660;</button>
        <div class="dropdown-content" id="companyDropdownContent">
            <form class="company-details-form" autocomplete="off">
                <img src="<?php echo htmlspecialchars($logoPath); ?>" alt="Logo" class="logo-preview">
                <label>Name</label>
                <span class="company-detail-value"><?php echo htmlspecialchars($company['name']); ?></span>
                <label>Registration No</label>
                <span class="company-detail-value"><?php echo htmlspecialchars($company['registration_no']); ?></span>
                <label>Address</label>
                <span class="company-detail-value"><?php echo htmlspecialchars($company['address']); ?></span>
                <label>Email</label>
                <span class="company-detail-value"><?php echo htmlspecialchars($company['email']); ?></span>
                <label>Phone</label>
                <span class="company-detail-value"><?php echo htmlspecialchars($company['phone']); ?></span>
            </form>
        </div>
    </div>
</div>

<div class="sidebar" style="position:relative;">
  <!-- User profile at upper sidebar -->
  <?php if ($user): ?>
    <div style="text-align:center; margin-bottom:18px;">
      <div class="profile-pic" style="margin:0 auto 8px auto; width:90px; height:90px; border:2px solid #fff;">
        <img src="<?php echo !empty($user['photo']) ? htmlspecialchars($user['photo']) : 'images/Dashboard/pfp.jpg'; ?>" alt="Profile Picture" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
      </div>
      <div style="color:#fff; font-weight:bold; font-size:1.6rem; margin-top:2px; text-shadow:1px 1px 4px #c17300;">
        <?php echo htmlspecialchars($user['username']); ?>
      </div>
    </div>
  <?php endif; ?>
  <!-- Dropdown Button at Upper Right Corner -->
  <div style="position:absolute; top:18px; right:18px; z-index:2;">
    <button id="sidebarDropdownBtn" style="background:none; color:#000; border:none; border-radius:50%; width:38px; height:38px; font-size:1.3rem; cursor:pointer; box-shadow:none;">
      &#9776;
    </button>
    <div id="sidebarDropdownPopup" style="display:none; position:absolute; top:48px; right:0; background:transparent; min-width:180px; box-shadow:none; border-radius:12px; padding:0; z-index:1001;">
      <button onclick="window.location.href='Profile.php'" class="sidebar-3d-btn sidebar-plain-btn">
      <span class="sidebar-btn-icon"><svg xmlns='http://www.w3.org/2000/svg' width='22' height='22' fill='none' viewBox='0 0 24 24'><circle cx='12' cy='8' r='4' stroke='#c17300' stroke-width='2' fill='none'/><path d='M4 20c0-4 4-6 8-6s8 2 8 6' stroke='#c17300' stroke-width='2' fill='none' stroke-linecap='round'/></svg></span>
      Profile
    </button>
    <button onclick="window.location.href='setting.php'" class="sidebar-3d-btn sidebar-plain-btn">
      <span class="sidebar-btn-icon"><svg xmlns='http://www.w3.org/2000/svg' width='22' height='22' fill='none' viewBox='0 0 24 24'><circle cx='12' cy='12' r='3' stroke='#c17300' stroke-width='2' fill='none'/><path d='M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06A1.65 1.65 0 0 0 15 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 8.6 15a1.65 1.65 0 0 0-1.82-.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.6a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 15 8.6a1.65 1.65 0 0 0 1.82.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 15z' stroke='#c17300' stroke-width='2' fill='none'/></svg></span>
      Setting
    </button>
    </div>
  </div>
  <!-- Removed Amal Silva and profile picture from sidebar -->

  <a href="dashboard.php" class="menu-item active">Dashboard</a>

  <div class="menu-item">Product Management</div>
  <div class="submenu">
    <a href="manage_cate.php">Manage Category</a>
    <a href="Register_product.php">Register Product</a>
  </div>

  <div class="menu-item">Farm Management</div>
  <div class="submenu">
    <a href="farm_profile.php">Farm Profile</a>
    <a href="manage_store.php">Manage Store</a>
  </div>

  <a href="sell_product.php" class="menu-item">Sell Product</a>
  <a href="Invoices.php" class="menu-item">Invoices</a>
  <a href="Register_user.php" class="menu-item">User Management</a>
  

</div>

<div class="content">
  <div class="welcome">
    <h1 class="glow" style="text-align:left; margin-bottom:0;">Welcome to the Poultry Farm Management System</h1>
    <div class="datetime-container">
      <div class="date" id="current-date"></div>
      <div class="time" id="current-time"></div>
      <div class="timezone" id="timezone"></div>
    </div>
</div>

<script>
//clock
 function updateDateTime() {
            const now = new Date();
            
            // Format date
            const optionsDate = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            document.getElementById('current-date').textContent = now.toLocaleDateString(undefined, optionsDate);
            
            // Format time
            const optionsTime = { 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit',
                hour12: true 
            };
            document.getElementById('current-time').textContent = now.toLocaleTimeString(undefined, optionsTime);
            
            // Display timezone
            document.getElementById('timezone').textContent = Intl.DateTimeFormat().resolvedOptions().timeZone;
        }
        
        // Update immediately
        updateDateTime();
        
        // Update every second
        setInterval(updateDateTime, 1000);


  // Highlight on click
  const allItems = document.querySelectorAll('.menu-item, .submenu a');
  allItems.forEach(item => {
    item.addEventListener('click', function (e) {
      allItems.forEach(i => i.classList.remove('active'));
      this.classList.add('active');
    });
  });

    // Dropdown logic placeholder (for future dropdown content)
  const btn = document.getElementById('companyDropdownBtn');
  const content = document.getElementById('companyDropdownContent');
  if(btn){
    btn.addEventListener('click', function(e) {
      e.stopPropagation();
      content.classList.toggle('active');
    });
  }
  document.addEventListener('click', function(e) {
    if (!content.contains(e.target) && e.target !== btn) {
      content.classList.remove('active');
    }
  });

  // Sidebar Dropdown logic
  const sidebarBtn = document.getElementById('sidebarDropdownBtn');
  const sidebarPopup = document.getElementById('sidebarDropdownPopup');
  if(sidebarBtn){
    sidebarBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      sidebarPopup.style.display = sidebarPopup.style.display === 'block' ? 'none' : 'block';
    });
  }
  document.addEventListener('click', function(e) {
    if (sidebarPopup && !sidebarPopup.contains(e.target) && e.target !== sidebarBtn) {
      sidebarPopup.style.display = 'none';
    }
  });
</script>

  <div class="dashboard-container">
        <div class="stats-container">
            <!-- Registered Users -->
            <div class="stat-card card-users">
                <span class="stat-icon">👤</span>
                <div class="stat-title">Registered Users</div>
                <div class="stat-value"><?php echo $usersCount; ?></div>
            </div>

            <!-- Total Products -->
            <div class="stat-card card-products">
                <span class="stat-icon">📦</span>
                <div class="stat-title">Total Products</div>
                <div class="stat-value"><?php echo $productsCount; ?></div>
            </div>

            <!-- Total Categories -->
            <div class="stat-card card-sales">
                <span class="stat-icon">💰</span>
                <div class="stat-title">Total Category</div>
                <div class="stat-value"><?php echo $categoriesCount; ?></div>
            </div>

            <!-- Total Sales -->
            <div class="stat-card card-weekly">
                <span class="stat-icon">📈</span>
                <div class="stat-title">Total Sales</div>
                <div class="stat-value"><?php echo $salesCount; ?></div>
            </div>

            <!-- Total Invoices -->
            <div class="stat-card card-yesterday">
                <span class="stat-icon">⏳</span>
                <div class="stat-title">Total Invoices</div>
                <div class="stat-value"><?php echo $invoicesCount; ?></div>
            </div>

            <!-- Store Items -->
            <div class="stat-card card-today">
                <span class="stat-icon">🌞</span>
                <div class="stat-title">Store Items</div>
                <div class="stat-value"><?php echo $storeItemsCount; ?></div>
            </div>
        </div>
    </div>

    <script>
        // You can add JavaScript functionality here
        document.addEventListener('DOMContentLoaded', function() {
            // Example: You could fetch real data from your backend here
            // fetchDashboardData();
            
            // Function to update the dashboard periodically
            setInterval(function() {
                // updateDashboard();
            }, 300000); // Update every 5 minutes
        });

        // Example function to fetch data from the backend
        function fetchDashboardData() {
            fetch('api/dashboard.php')
                .then(response => response.json())
                .then(data => {
                    // Update the DOM with the fetched data
                    document.querySelector('.stat-card:nth-child(1) .stat-value').textContent = data.users;
                    document.querySelector('.stat-card:nth-child(2) .stat-value').textContent = data.products;
                    // ... update other stats
                })
                .catch(error => console.error('Error fetching dashboard data:', error));
        }
    </script>


</div>
</body>
</html>


















