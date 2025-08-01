<?php
require 'dbconnection.php';
$products = [];
$sql = "SELECT * FROM tblproduct ORDER BY id ASC";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sell Product</title>
    <style>
        body {
            font-family: Arial;
            background: url('.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        h2 {
            text-align: center;
            font-size: 40px;
            margin-bottom: 40px;
            color: #fff;
            animation: glow 1s ease-in-out infinite alternate;
        }
        table {
            width: 90%;
            border-collapse: collapse;
            margin: 20px auto;
            font-family: Arial;
            box-shadow: 0 2px 12px #9c27b0;
        }
        th, td {
            border: 1px solid #9c27b0;
            padding: 10px;
            text-align: center;
            color: black;
        }
        th {
            background-color: #9c27b0;
            color: #fff;
        }
        img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            box-shadow: 0 2px 8px #ccc;
        }
        input[type=number] {
            width: 50px;
            text-align: center;
        }
        button {
            background-color: #9c27b0;
            color: #fff;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            box-shadow: 0 2px 8px #9c27b055;
            transition:  0.2s, color 0.2s;
        }
        button:hover {
            background-color: #7b1fa2;
            color: #fff;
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
        button[type="submit"][name="add"] {
            background: linear-gradient(135deg, #9c27b0 60%, #7b1fa2 100%);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 10px 28px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 6px 18px -4px #9c27b055, 0 1.5px 0 #7b1fa2 inset;
            transition: transform 0.15s cubic-bezier(.4,1.4,.6,1), box-shadow 0.15s,  0.18s;
            perspective: 400px;
            position: relative;
        }
        button[type="submit"][name="add"]:active {
            transform: translateY(2px) scale(0.98) rotateX(8deg);
            box-shadow: 0 2px 8px -2px #9c27b055;
        }
        button[type="submit"][name="add"]:hover, button[type="submit"][name="add"]:focus {
            background: linear-gradient(135deg, #7b1fa2 80%, #9c27b0 100%);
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
</head>
<body>
    <div style="margin-bottom: 18px; text-align:left;">
        <a href="dashboard.php" class="back-btn-3d">&#8592; </a>
   </div>
    <h2>Sell Product</h2>
<form method="POST" action="add_to_cart.php">
<table>
    <tr>
        <th>No</th>
        <th>Product Image</th>
        <th>Product Name</th>
        <th>Product Category</th>
        <th>Pricing</th>
        <th>Quantity</th>
        <th>Action</th>
    </tr>
    <?php foreach ($products as $index => $product): ?>
    <tr>
        <td><?= $index + 1 ?></td>
        <td><img src="uploads/<?= htmlspecialchars(basename($product['ProductImage'])) ?>" alt="image"></td>
        <td><?= htmlspecialchars($product['ProductName']) ?></td>
        <td><?= htmlspecialchars($product['Product Category']) ?></td>
        <td><?= number_format($product['ProductPrice']) ?></td>
        <td><input type="number" name="quantity[<?= $index ?>]" value="1" min="1"></td>
        <td><button type="submit" name="add" value="<?= $index ?>">Add to Cart</button></td>
    </tr>
    <?php endforeach; ?>
</table>
</form>
</body>
</html>
