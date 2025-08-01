<?php
session_start();
// Static product data for cart simulation (no DB)
$products = [
    [
        'name' => '1kg fresh meat',
        'category' => 'Meat',
        'price' => 1000,
        'image' => 'Product1.jpg',
        'company' => '',
    ],
    [
        'name' => 'local eggs',
        'category' => 'Eggs',
        'price' => 5000,
        'image' => 'Product2.jpg',
        'company' => '',
    ],
    [
        'name' => 'fried chicken',
        'category' => 'Meat',
        'price' => 15000,
        'image' => 'Product3.jpg',
        'company' => '',
    ],
    [
        'name' => 'kuroiler',
        'category' => 'Birds',
        'price' => 8000,
        'image' => 'Product4.jpg',
        'company' => '',
    ],
    [
        'name' => 'layers',
        'category' => 'Birds',
        'price' => 6000,
        'image' => 'Product5.jpg',
        'company' => '',
    ],
    [
        'name' => 'boilers',
        'category' => 'Birds',
        'price' => 9000,
        'image' => 'Product6.jpg',
        'company' => '',
    ],
    [
        'name' => 'young chick',
        'category' => 'Chick',
        'price' => 1000,
        'image' => 'Product7.jpg',
        'company' => '',
    ],
];

// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $index = $_POST['add'];
    $quantity = isset($_POST['quantity'][$index]) ? (int)$_POST['quantity'][$index] : 1;
    $product = $products[$index];
    $cartItem = [
        'id' => $index,
        'name' => $product['name'],
        'category' => $product['category'],
        'company' => $product['company'],
        'price' => $product['price'],
        'image' => $product['image'],
        'quantity' => $quantity
    ];
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $cartItem['id']) {
            $item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $_SESSION['cart'][] = $cartItem;
    }
    unset($item);
}
// Handle remove from cart
if (isset($_GET['remove'])) {
    $removeId = $_GET['remove'];
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $k => $item) {
            if ($item['id'] == $removeId) {
                unset($_SESSION['cart'][$k]);
            }
        }
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
}
// Handle empty cart
if (isset($_GET['empty'])) {
    unset($_SESSION['cart']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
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
        .cart-table {
            max-width: 1100px;
            margin: 40px auto 0 auto;
            background: #f9f9f9;
            border-radius: 16px;
            box-shadow: 0 4px 24px #9c27b055;
            padding: 30px 30px 40px 30px;
        }
        table.cart-table-main {
            width: 100%;
            border-collapse: collapse;
            margin: 20px auto;
            font-family: Arial;
            outline: 2px solid #9c27b0;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
        }
        .cart-table-main th, .cart-table-main td {
            border: 1.5px solid #9c27b0;
            padding: 18px 20px;
            font-size: 20px;
            text-align: center;
            background: #fff;
            color: #9c27b0;
        }
        .cart-table-main th {
            background-color: #9c27b0;
            color: #fff;
        }
        .cart-table-main tr {
            height: 48px;
            transition: box-shadow 0.2s,  0.2s;
        }
        .cart-table-main tr:hover td {
            background: #f3e6fa;
            box-shadow: 0 4px 16px #9c27b055;
        }
        .remove-btn {
            color: #fff;
            background: #e74c3c;
            border: none;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            font-size: 16px;
            cursor: pointer;
            transition:  0.2s;
        }
        .remove-btn:hover {
            background: #c0392b;
        }
        .empty-btn, .checkout-form button {
            background: linear-gradient(135deg, #9c27b0 60%, #7b1fa2 100%) !important;
            color: #fff !important;
            border: none;
            border-radius: 12px;
            padding: 10px 24px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 6px 18px -4px #9c27b055, 0 1.5px 0 #7b1fa2 inset;
            transition:  0.18s, color 0.18s, box-shadow 0.18s, transform 0.13s;
            margin-bottom: 10px;
        }
        .empty-btn:hover, .checkout-form button:hover {
            background: linear-gradient(135deg, #7b1fa2 80%, #9c27b0 100%) !important;
            color: #fff;
            transform: scale(1.05);
        }
        .checkout-form {
            margin: 50px auto 0 auto;
            max-width: 700px;
            background: #fff;
            border-radius: 16px;
            padding: 30px 30px 20px 30px;
            box-shadow: 0 4px 24px #9c27b055;
        }
        .checkout-form input[type=text], .checkout-form input[type=number], .checkout-form input[type=date] {
            width: 85%;
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 8px;
            border: 1.5px solid #9c27b0;
            font-size: 16px;
        }
        .checkout-form label {
            font-weight: bold;
            font-size: 18px;
            color: #9c27b0;
            margin-bottom: 6px;
            display: block;
        }
        .checkout-form .paymode {
            margin: 10px 0 18px 0;
        }
        .checkout-form fieldset {
            border: 1.5px solid #9c27b0;
            border-radius: 12px;
            padding: 18px 24px 10px 16px;
            margin-bottom: 18px;
            background: #f9f9f9;
            box-shadow: 0 2px 8px #f3e6fa;
        }
        .checkout-form legend {
            font-size: 24px;
            color: #9c27b0;
            font-weight: bold;
            padding: 0 10px;
        }
        .no-cart {
            color: #9c27b0;
            font-size: 28px;
            text-align: center;
            background: #fff;
            border-radius: 8px;
            padding: 30px;
            margin: 40px auto;
            box-shadow: 0 4px 24px #9c27b055;
            max-width: 700px;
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
    <h2 >Shopping Cart</h2>
<?php if (!empty($_SESSION['cart'])): ?>
    <div class="cart-table">
        
        <form method="get" action="add_to_cart.php">
            <button class="empty-btn" name="empty" value="1" type="submit">Empty Cart</button>
        </form>
        <table class="cart-table-main">
            <tr>
                <th>Product Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Price</th>
                <th>Remove</th>
            </tr>
            <?php $total = 0; foreach ($_SESSION['cart'] as $item): $itemTotal = $item['quantity'] * $item['price']; $total += $itemTotal; ?>
            <tr>
                <td><img src="images/Sell Product/<?= htmlspecialchars($item['image']) ?>" alt="" style="width:32px; height:32px; border-radius:50%; vertical-align:middle;"> <?= htmlspecialchars($item['name']) ?></td>
                <td><?= htmlspecialchars($item['category']) ?></td>
                <td><?= $item['quantity'] ?></td>
                <td><?= number_format($item['price']) ?></td>
                <td><?= number_format($itemTotal, 2) ?></td>
                <td style="text-align:center; vertical-align:middle;">
                    <form method="get" action="add_to_cart.php" style="margin:0; display:inline-block;">
                        <input type="hidden" name="remove" value="<?= $item['id'] ?>">
                        <button class="remove-btn" type="submit">&#10006;</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="4"></td>
                <td style="text-align:center; font-weight:bold; border-top:2px solid #9c27b0; background:#fffbe6; color:#9c27b0;">Total:<br><?= number_format($total,2) ?></td>
                <td></td>
            </tr>
        </table>
</div>   
        <form class="checkout-form" method="post" action="checkout.php">
            <fieldset>
                <legend>Enter Customer & Invoice Details</legend>
                <div style="display:flex; gap:30px; margin-bottom:16px; flex-wrap:wrap;">
                    <div style="flex:1; min-width:200px;">
                        <label>Date</label>
                        <input type="date" name="invoice_date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div style="flex:1; min-width:180px;">
                        <label>Invoice Number</label>
                        <input type="text" name="invoice_number" placeholder="Invoice Number" required>
                    </div>
                </div>
                <div style="display:flex; gap:30px; margin-bottom:16px; flex-wrap:wrap;">
                    <div style="flex:1; min-width:180px;">
                        <label>Customer Name</label>
                        <input type="text" name="customer_name" placeholder="Customer Name" required>
                    </div>
                    <div style="flex:1; min-width:180px;">
                        <label>Customer Mobile Number</label>
                        <input type="text" name="customer_mobile" placeholder="Mobile Number" required>
                    </div>
                </div>
                <div class="paymode">
                    <label>Payment Mode</label>
                    <input type="radio" name="payment_mode" value="Cash" required> Cash
                    <input type="radio" name="payment_mode" value="Card" required style="margin-left:10px;"> Card
                </div>
                <div style="text-align:right; width:100%; display:flex; justify-content:flex-end;">
                    <button type="submit">Checkout</button>
                </div>
            </fieldset>
        </form>
    
<?php else: ?>
    <div class="no-cart">Your cart is empty.</div>
<?php endif; ?>
</body>
</html>
