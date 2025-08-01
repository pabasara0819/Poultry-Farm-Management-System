<?php
session_start();
require_once 'dbconnection.php';

// Fetch invoices from database
$invoices = [];
$sql = "SELECT * FROM invoices ORDER BY id DESC";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $invoices[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Invoices</title>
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
        .invoice-table-wrap {
            overflow-x: auto;
            margin-bottom: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 24px #9c27b0;
            background: #fff;
            padding: 18px 0 18px 0;
        }
        table.invoice-table {
            width: 90%;
            border-collapse: collapse;
            margin: 20px auto;
            font-family: Arial;
            outline: 2px solid #9c27b0;
            background: #fff;
        }
        .invoice-table th, .invoice-table td {
            border: 1.5px solid #9c27b0;
            padding: 18px 20px;
            font-size: 20px;
            text-align: center;
            background: #fff;
            color: #9c27b0;
        }
        .invoice-table th {
            background-color: #9c27b0;
            color: #fff;
        }
        .invoice-table td {
            background: #fff;
            color: #9c27b0;
            box-shadow: none;
            border-radius: 0;
        }
        .invoice-table tr {
            height: 48px;
            transition: box-shadow 0.2s,  0.2s;
        }
        .invoice-table tr:hover td {
            background: #f3e6fa;
            box-shadow: 0 4px 16px #9c27b055;
        }
        .invoice-table img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 2px 8px #9c27b0;
        }
        .invoice-table .num, .invoice-table .inv-no, .invoice-table .cust-name, .invoice-table .cust-contact, .invoice-table .pay-method, .invoice-table .pay-date {
            color: #9c27b0;
        }
        .invoice-table .action-cell {
            text-align: center;
        }
        .invoice-table .no-invoice {
            color: #9c27b0;
            font-size: 22px;
            text-align: center;
            background: #fff;
            border-radius: 8px;
        }
        .action-btn {
            background: linear-gradient(135deg, #9c27b0 60%, #7b1fa2 100%) !important;
            color: #fff !important;
            border: none;
            border-radius: 12px;
            padding: 12px 32px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 6px 18px -4px #9c27b055, 0 1.5px 0 #7b1fa2 inset;
            transition: transform 0.15s cubic-bezier(.4,1.4,.6,1), box-shadow 0.15s,  0.18s;
            perspective: 400px;
            position: relative;
        }
        .action-btn:active {
            transform: translateY(2px) scale(0.98) rotateX(8deg);
            box-shadow: 0 2px 8px -2px #9c27b055;
        }
        .action-btn:hover, .action-btn:focus {
            background: linear-gradient(135deg, #7b1fa2 80%, #9c27b0 100%) !important;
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
    <h2>Invoices</h2>
    <div class="invoice-table-wrap">
    <table class="invoice-table">
        <thead>
        <tr>
            <th>#</th>
            <th>Invoice Number</th>
            <th>Customer Name</th>
            <th>Contact Number</th>
            <th>Payment Method</th>
            <th>Payment Date</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        <?php if (!empty($invoices)): ?>
            <?php foreach ($invoices as $i => $inv): ?>
                <tr>
                    <td class="num">#<?= $i + 1 ?></td>
                    <td class="inv-no"><span>INV-</span><?= htmlspecialchars($inv['invoice_number']) ?></td>
                    <td class="cust-name"><?= htmlspecialchars($inv['customer_name']) ?></td>
                    <td class="cust-contact"><?= htmlspecialchars($inv['customer_mobile']) ?></td>
                    <td class="pay-method"><?= htmlspecialchars($inv['payment_mode']) ?></td>
                    <td class="pay-date"><?= htmlspecialchars($inv['invoice_date']) ?></td>
                    <td class="action-cell">
    <form method="get" action="checkout.php" style="margin:0; display:inline-block;">
        <input type="hidden" name="invoice_id" value="<?= $inv['id'] ?>">
        <button class="action-btn" type="submit" >Invoice</button>
    </form>
</td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7" class="no-invoice">No invoices found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</body>
</html>
