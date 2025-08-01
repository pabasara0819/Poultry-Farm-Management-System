<?php
session_start();
require_once 'dbconnection.php';

// Initialize variables
$date = $invoice_number = $customer_name = $customer_mobile = $payment_mode = '';
$cart = [];
$total = 0;

// If invoice_id is provided, fetch invoice and items from DB
if (isset($_GET['invoice_id'])) {
    $invoice_id = intval($_GET['invoice_id']);
    // Fetch invoice
    $stmt = $conn->prepare("SELECT * FROM invoices WHERE id = ?");
    $stmt->bind_param("i", $invoice_id);
    $stmt->execute();
    $invoice = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($invoice) {
        $date = $invoice['invoice_date'];
        $invoice_number = $invoice['invoice_number'];
        $customer_name = $invoice['customer_name'];
        $customer_mobile = $invoice['customer_mobile'];
        $payment_mode = $invoice['payment_mode'];
        $total = $invoice['total'];
    }
    // Fetch items
    $cart = [];
    $item_stmt = $conn->prepare("SELECT * FROM invoice_items WHERE invoice_id = ?");
    $item_stmt->bind_param("i", $invoice_id);
    $item_stmt->execute();
    $result = $item_stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $cart[] = [
            'name' => $row['product_name'],
            'category' => $row['category'],
            'quantity' => $row['quantity'],
            'price' => $row['unit_price'],
            'image' => '', // No image in DB, so leave blank or set default
        ];
    }
    $item_stmt->close();
} else {
    // Get invoice data from POST (for after checkout)
    $date = $_POST['invoice_date'] ?? date('Y-m-d');
    $invoice_number = $_POST['invoice_number'] ?? rand(1000000000, 9999999999);
    $customer_name = $_POST['customer_name'] ?? '';
    $customer_mobile = $_POST['customer_mobile'] ?? '';
    $payment_mode = $_POST['payment_mode'] ?? '';
    $cart = $_SESSION['cart'] ?? [];
    $total = 0;

    // Save invoice to database if POST and cart not empty
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($cart)) {
        // Calculate total
        foreach ($cart as $item) {
            $total += $item['quantity'] * $item['price'];
        }
        // Insert invoice
        $stmt = $conn->prepare("INSERT INTO invoices (invoice_number, customer_name, customer_mobile, payment_mode, invoice_date, total) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssd", $invoice_number, $customer_name, $customer_mobile, $payment_mode, $date, $total);
        $stmt->execute();
        $invoice_id = $stmt->insert_id;
        $stmt->close();
        // Insert invoice items
        $item_stmt = $conn->prepare("INSERT INTO invoice_items (invoice_id, product_name, category, quantity, unit_price, price) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($cart as $item) {
            $itemTotal = $item['quantity'] * $item['price'];
            $item_stmt->bind_param("issidd", $invoice_id, $item['name'], $item['category'], $item['quantity'], $item['price'], $itemTotal);
            $item_stmt->execute();
        }
        $item_stmt->close();
        // Clear cart after checkout
        unset($_SESSION['cart']);
        // Redirect to self with invoice_id to show DB data
        header("Location: checkout.php?invoice_id=$invoice_id");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #faf8ff;
            margin: 0;
            padding: 0;
        }
        .invoice-container {
            max-width: 900px;
            margin: 30px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px #9c27b0;
            padding: 30px 40px 40px 40px;
            display: flex;
            flex-direction: column;
            align-items: left;
        }
        .brand {
            font-size: 32px;
            font-weight: bold;
            color: #9c27b0;
            text-align: center;
        }
        .subtitle {
            font-size: 18px;
            color: #9c27b0;
            margin-top: 6px;
            text-align: center;
        }
        .invoice-info {
            text-align: right;
            font-size: 16px;
            min-width: 320px;
        }
        .invoice-info b {
            color: #9c27b0;
        }
        .invoice-info span {
            display: block;
            margin-bottom: 2px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            background: #fff;
            box-shadow: 0 2px 12px #9c27b0;
        }
        th, td {
            border: 1px solid #9c27b0;
            padding: 12px 10px;
            text-align: left;
            font-size: 16px;
            color: #9c27b0;
        }
        th {
            background: #9c27b0;
            color: #fff;
        }
       
        .total-row td {
            font-size: 22px;
            font-weight: bold;
            text-align: right;
            border-top: 2px solid #9c27b0;
            color: #9c27b0;
        }
        .total-label {
            text-align: right;
            font-size: 20px;
            font-weight: bold;
            padding-right: 20px;
            color: #9c27b0;
        }
        .total-value {
            font-size: 24px;
            color: #9c27b0;
            font-weight: bold;
        }
        .back-link {
            display: block;
            margin-bottom: 18px;
            color: #9c27b0;
            text-decoration: underline;
            font-size: 16px;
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
        .invoice-details-view {
            background: #f9f9f9;
            border-radius: 16px;
            box-shadow: 0 4px 24px #9c27b055;
            padding: 30px 30px 18px 30px;
            border: 1.5px solid #9c27b0;
            margin-bottom: 30px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        .invoice-details-title {
            font-size: 32px;
            font-weight: bold;
            color: #9c27b0;
            text-align: center;
            margin-bottom: 24px;
            letter-spacing: 1px;
        }
        .form-row {
            display: flex;
            gap: 16px;
            margin-bottom: 18px;
        }
        .form-row label {
            width: 200px;
            font-weight: bold;
            color: #333;
            font-size: 18px;
            display: flex;
            align-items: center;
        }
        .form-row input {
            flex: 1;
            padding: 8px 12px;
            font-size: 16px;
            color: #222;
            background: #fffbe9;
            border-radius: 8px;
            border: 1.5px solid #9c27b0;
            font-weight: bold;
            display: flex;
            align-items: center;
        }
        .form-value {
            flex: 1;
            padding: 8px 12px;
            font-size: 16px;
            color: #222;
            
            
        
            font-weight: normal;
            display: flex;
            align-items: center;
        }
    </style>
</head>
<body>
       <div style="margin-top: 18px; margin-bottom: 18px; text-align:left;">
         <a href="dashboard.php" class="back-btn-3d">&#8592; </a>
       </div>
      <div class="invoice-details-view">
            <div class="invoice-details-title">Invoice / Receipt</div>
            <div class="form-row">
                <label>Date:</label>
                <div class="form-value"><?= htmlspecialchars($date) ?></div>
            </div>
            <div class="form-row">
                <label>Invoice / Receipt:</label>
                <div class="form-value"><?= htmlspecialchars($invoice_number) ?></div>
            </div>
            <div class="form-row">
                <label>Customer:</label>
                <div class="form-value"><?= htmlspecialchars($customer_name) ?></div>
            </div>
            <div class="form-row">
                <label>Customer Mobile No:</label>
                <div class="form-value"><?= htmlspecialchars($customer_mobile) ?></div>
            </div>
            <div class="form-row">
                <label>Payment Mode:</label>
                <div class="form-value"><?= htmlspecialchars($payment_mode) ?></div>
            </div>
        </div> 
<div class="invoice-container">
    <form method="post" action="" style="width:100%;">
      
        
        <table>
            <tr>
                <th>#</th>
                <th>Product Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Price</th>
            </tr>
            <?php foreach ($cart as $i => $item): 
                // If loaded from DB, item['image'] may be empty
                $itemTotal = $item['quantity'] * $item['price'];
            ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td>
                    <?php if (!empty($item['image'])): ?>
                        <img src="images/Sell Product/<?= htmlspecialchars($item['image']) ?>" class="product-img" alt=""> 
                    <?php endif; ?>
                    <?= htmlspecialchars($item['name']) ?>
                </td>
                <td><?= htmlspecialchars($item['category']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['price']) ?></td>
                <td><?= number_format($itemTotal) ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="5" class="total-label">Total</td>
                <td class="total-value"><?= number_format($total) ?></td>
            </tr>
        </table>
    </form>
</div>
</body>
</html>
