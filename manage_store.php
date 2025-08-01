<?php
session_start();
require 'dbconnection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poultry Farm Management - Item Register</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
      
       h1 {
            text-align: center;
            font-size: 40px;
            margin-bottom: 40px;
            color: #fff;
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
        

       
      
        .form-box h2 {
            margin-top: 0;
            color: #444;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .btn, .btn-save, .btn-out {
            display: inline-block;
            width: 8%;
            background: linear-gradient(135deg,#9c27b0 60%,#7b1fa2 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 14px 0;
            font-size: 18px;
            font-weight: bold;
            box-shadow: 0 6px 18px -4px #9c27b055,0 2px 0 #7b1fa2 inset;
            transition:  0.18s, box-shadow 0.18s, transform 0.13s;
            cursor: pointer;
            margin-top: 8px;
        }
        .btn:hover, .btn-save:hover, .btn-out:hover {
            background: linear-gradient(135deg,#7b1fa2 60%,#9c27b0 100%);
            color: #fff;
            transform: translateY(-2px) scale(1.04);
            box-shadow: 0 10px 24px -4px #9c27b055,0 2px 0 #7b1fa2 inset;
        }
        .btn-save {
            background: linear-gradient(135deg,#43cea2 60%,#185a9d 100%);
        }
        .btn-save:hover {
            background: linear-gradient(135deg,#185a9d 60%,#43cea2 100%);
        }
        
        .item-table-wrap {
            overflow-x: auto;
            margin-bottom: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 24px #9c27b0;
            background: #fff;
            padding: 18px 0 18px 0;
        }
        table.item-table {
            width: 90%;
            border-collapse: collapse;
            margin: 20px auto;
            font-family: Arial;
            outline: 2px solid #9c27b0;
            background: #fff;
        }
        .item-table th, .item-table td {
            border: 1.5px solid #9c27b0;
            padding: 18px 20px;
            font-size: 20px;
            text-align: center;
            background: #fff;
            color: #9c27b0;
        }
        .item-table th {
            background-color: #9c27b0;
            color: #fff;
        }
        .item-table tr {
            height: 48px;
            transition: box-shadow 0.2s,  0.2s;
        }
        .item-table tr:hover td {
            background: #f3e6fa;
            box-shadow: 0 4px 16px #9c27b055;
        }
        .item-table .no-item {
            color: #9c27b0;
            font-size: 22px;
            text-align: center;
            background: #fff;
            border-radius: 8px;
        }
       
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color:#9c27b0;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .search-box {
            margin-bottom: 20px;
        }
        .search-box input {
            padding: 8px;
            width: 300px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .status-message {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
            text-align: center;
        }
        .success {
            background-color: #dff0d8;
            color: #3c763d;
        }
        .error {
            background-color: #f2dede;
            color: #a94442;
        }
        @media (max-width: 768px) {
            .form-box {
                width: 100%;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <?php
    // Initialize status message
    $status_message = "";
    $status_class = "";
    
    // Handle form submissions
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Add new item
        if (isset($_POST['add_item'])) { // fixed: was 'store_stock', should be 'add_item'
            $date = $_POST['date'];
            $item = $_POST['item'];
            $quantity = $_POST['qty'];
            $rate = $_POST['rate'];
            $total = $quantity * $rate;
            
            $sql = "INSERT INTO store_stock (date, item, qty_remaining, rate, total) VALUES ('$date', '$item', $quantity, $rate, $total)";
            
            if  ($conn->query($sql)) {
                $status_message = "Item added successfully!";
                $status_class = "success";
            } else {
                $status_message = "Error adding item: " . $conn->error;
                $status_class = "error";
            }
        }

        // Handle delete item
        if (isset($_POST['delete_item'])) {
            $item_id = intval($_POST['item_id']);
            $delete_sql = "DELETE FROM store_stock WHERE id = $item_id";
            if ($conn->query($delete_sql)) {
                if ($conn->affected_rows > 0) {
                    $status_message = "Item deleted successfully!";
                    $status_class = "success";
                } else {
                    $status_message = "Error: Item not found!";
                    $status_class = "error";
                }
            } else {
                $status_message = "Error deleting item: " . $conn->error;
                $status_class = "error";
            }
        }
    }
    
    // Handle search
    $search = "";
    if (isset($_GET['search'])) {
        $search = $_GET['search'];
    }

    
    ?>
    
    <?php if (
        $status_message): ?>
        <div class="status-message <?php echo $status_class; ?>">
            <?php echo $status_message; ?>
        </div>
    <?php endif; ?>
    <div style="margin-bottom: 18px; text-align:left;">
        <a href="dashboard.php" class="back-btn-3d">&#8592; </a>
    </div>
    <h1>Item Register </h1>
    <div class="form-section" style="margin-left:140px ;margin-bottom: 36px; display:flex;">
        <div class="form-box" style="width:420px;  max-width:98vw;background:linear-gradient(135deg,#f9f9f9 70%,#ede7f6 100%);border-radius:16px;box-shadow:0 4px 24px #9c27b055;padding:32px 28px 28px 28px;">
            <h2 style="text-align:center;color:#9c27b0;font-size:28px;font-weight:bold;margin-bottom:24px;letter-spacing:1px;">Add New Item</h2>
            <form method="post" action="" autocomplete="off">
                <div class="form-group">
                    <label for="date">Date:</label>
                    <input type="date" id="date" name="date" required value="<?php echo date('Y-m-d'); ?>" style="width:100%;padding:12px 18px;border-radius:10px;border:2px solid #9c27b0;font-size:17px;margin-bottom:16px;">
                </div>
                <div class="form-group">
                    <label for="item">Item Name:</label>
                    <input type="text" id="item" name="item" required style="width:100%;padding:12px 18px;border-radius:10px;border:2px solid #9c27b0;font-size:17px;margin-bottom:16px;">
                </div>
                <div class="form-group">
                    <label for="qty">Quantity:</label>
                    <input type="number" id="qty" name="qty" required min="1" style="width:100%;padding:12px 18px;border-radius:10px;border:2px solid #9c27b0;font-size:17px;margin-bottom:16px;">
                </div>
                <div class="form-group">
                    <label for="rate">Rate (per unit):</label>
                    <input type="number" id="rate" name="rate" required min="0" step="0.01" style="width:100%;padding:12px 18px;border-radius:10px;border:2px solid #9c27b0;font-size:17px;margin-bottom:16px;">
                </div>
                <button type="submit" name="add_item" class="btn" style="width:100%;background:linear-gradient(135deg,#9c27b0 60%,#7b1fa2 100%);color:#fff;border:none;border-radius:12px;padding:14px 0;font-size:18px;font-weight:bold;box-shadow:0 6px 18px -4px #9c27b055,0 2px 0 #7b1fa2 inset;transition:background 0.18s,box-shadow 0.18s,transform 0.13s;">Add Item</button>
            </form>
        </div>
        <div class="form-box" style="width:420px; margin-left:50px; max-width:98vw;background:linear-gradient(135deg,#f9f9f9 70%,#ede7f6 100%);border-radius:16px;box-shadow:0 4px 24px #9c27b055;padding:32px 28px 28px 28px;">
            <h2 style="text-align:center;color:#9c27b0;font-size:28px;font-weight:bold;margin-bottom:24px;letter-spacing:1px;">Remove Item</h2>
            <form method="post" action="" autocomplete="off">
                <div class="form-group">
                    <label for="item_id">Item ID to Remove:</label>
                    <input type="number" id="item_id" name="item_id" required min="1" style="width:100%;padding:12px 18px;border-radius:10px;border:2px solid #9c27b0;font-size:17px;margin-bottom:16px;">
                </div>
                <button type="submit" name="delete_item" class="btn btn-out" style="width:100%;background:linear-gradient(135deg,#9c27b0 60%,#7b1fa2 100%);color:#fff;border:none;border-radius:12px;padding:14px 0;font-size:18px;font-weight:bold;box-shadow:0 6px 18px -4px #9c27b055,0 2px 0 #7b1fa2 inset;transition:background 0.18s,box-shadow 0.18s,transform 0.13s;">Delete Item</button>
            </form>
        </div>
    </div>
    <div class="search-box">
        <h2>Registered Items</h2>
        <form method="get" action="">
            <input type="text" name="search" placeholder="Search item..." value="<?php echo htmlspecialchars($search); ?>">
            <button class="btn" type="submit">Search</button>
        </form>
    </div>
    <div class="item-table-wrap">
        <table class="item-table">
            <thead>
                <tr>
                    <th>Serial No.</th>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Item Name</th>
                    <th>Quantity</th>
                    <th>Rate</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM store_stock";
                if (!empty($search)) {
                    $search_safe = $conn->real_escape_string($search);
                    $sql .= " WHERE item LIKE '%$search_safe%'";
                }
                $sql .= " ORDER BY id DESC";
                $result = $conn->query($sql);
                $serial_no = 1;
                if ($result && $result->num_rows > 0):
                while ($row = $result->fetch_assoc()):
                ?>
                <tr>
                <td><?php echo $serial_no++; ?></td>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><?php echo htmlspecialchars($row['item']); ?></td>
                <td><?php echo $row['qty_remaining']; ?></td>
                <td><?php echo $row['rate']; ?></td>
                <td><?php echo $row['total']; ?></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="7" class="no-item">No items found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>