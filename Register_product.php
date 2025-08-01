<?php

    session_start();
    require 'dbconnection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $category = $_POST['category'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $date = date('Y-m-d'); 
    $photoPath = '';

    if (!empty($_FILES['photo']['name'])) {
        $photoPath = 'uploads/' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $photoPath);
    }

    if ($id !== '') {
        // Update in database by id
        if ($photoPath) {
            $updateSql = "UPDATE tblproduct SET `Product Category`=?, ProductName=?, ProductImage=?, ProductPrice=?, PostingDate=? WHERE id=?";
            $stmt = $conn->prepare($updateSql);
            if (!$stmt) {
                die('Prepare failed (UPDATE): ' . $conn->error . '<br>SQL: ' . $updateSql);
            }
            $stmt->bind_param("sssisi", $category, $name, $photoPath, $price, $date, $id);
        } else {
            $updateSql = "UPDATE tblproduct SET `Product Category`=?, ProductName=?, ProductPrice=?, PostingDate=? WHERE id=?";
            $stmt = $conn->prepare($updateSql);
            if (!$stmt) {
                die('Prepare failed (UPDATE): ' . $conn->error . '<br>SQL: ' . $updateSql);
            }
            $stmt->bind_param("ssisi", $category, $name, $price, $date, $id);
        }
        $stmt->execute();
        $stmt->close();
    } else {
        // Insert into database only if not editing (id is empty)
        $insertSql = "INSERT INTO tblproduct (`Product Category`, ProductName, ProductImage, ProductPrice, PostingDate) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($insertSql);
        if (!$stmt) {
            die('Prepare failed (INSERT): ' . $conn->error . '<br>SQL: ' . $insertSql);
        }
        $stmt->bind_param("sssis", $category, $name, $photoPath, $price, $date);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    // Delete from database by id
    $delStmt = $conn->prepare("DELETE FROM tblproduct WHERE id=?");
    $delStmt->bind_param("i", $id);
    $delStmt->execute();
    $delStmt->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$editId = isset($_GET['edit']) ? $_GET['edit'] : '';
$editProduct = null;
if ($editId !== '') {
    $stmt = $conn->prepare("SELECT * FROM tblproduct WHERE id=? LIMIT 1");
    $stmt->bind_param("i", $editId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $editProduct = [
            'name' => $row['ProductName'],
            'category' => $row['Product Category'],
            'price' => $row['ProductPrice'],
            'photo' => $row['ProductImage'],
            'date' => $row['PostingDate']
        ];
    }
    $stmt->close();
}

// Fetch all products from the database
$productRows = [];
$result = $conn->query("SELECT * FROM tblproduct ORDER BY id ASC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $productRows[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
 <title>Register Product</title>
    <style>
        body { 
            font-family: Arial; 
            margin: 30px; 
            
            background-image: url('.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
        }
          h2 {
            text-align: center;
            font-size: 40px;
            margin-bottom: 40px;
            color: #fff;
            animation: glow 1s ease-in-out infinite alternate;
        }
        label { 
            display: block; 
            margin-top: 10px; 
            font-weight: bold
             
        }
        input, select { 
            width: 300px; 
            padding: 6px; 
            margin-top: 5px; 
             border-radius: 5px;
        }
        .form-section { 
            margin-bottom: 20px; 
            
        }
        button { 
            background-color:#dfaf69; 
            color: #666; 
            padding: 10px 20px; 
            border: none; 
            margin-top: 15px;
            border-radius: 5px; 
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
            transition: transform 0.15s cubic-bezier(.4,1.4,.6,1), box-shadow 0.15s,  0.18s;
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
        .product-table-wrap {
            overflow-x: auto;
            margin-bottom: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 24px #9c27b0;
            background: #fff;
            padding: 18px 0 18px 0;
        }
        table.product-table {
            width: 98%;
            border-collapse: collapse;
            margin: 20px auto;
            font-family: Arial;
            outline: 2px solid #9c27b0;
            background: #fff;
        }
        .product-table th, .product-table td {
            border: 1.5px solid #9c27b0;
            padding: 18px 20px;
            font-size: 20px;
            text-align: center;
            background: #fff;
            color: #9c27b0;
        }
        .product-table th {
            background-color: #9c27b0;
            color: #fff;
        }
        .product-table tr {
            height: 48px;
            transition: box-shadow 0.2s, 0.2s;
        }
        .product-table tr:hover td {
            background: #f3e6fa;
            box-shadow: 0 4px 16px #9c27b055;
        }
        .product-table .no-product {
            color: #9c27b0;
            font-size: 22px;
            text-align: center;
            background: #fff;
            border-radius: 8px;
        }
        .action-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: none;
            margin: 0 4px;
            font-size: 22px;
            font-weight: bold;
            background: linear-gradient(135deg, #fff 60%, #f3e6fa 100%);
            box-shadow: 0 4px 16px #9c27b055, 0 2px 0 #7b1fa2 inset;
            color: #9c27b0;
            cursor: pointer;
            transition:  0.18s, box-shadow 0.18s, transform 0.13s;
            outline: none;
            position: relative;
        }
        .action-btn.edit {
            background: linear-gradient(135deg, #fff 60%, #e1bee7 100%);
            color: #7b1fa2;
        }
        .action-btn.delete {
            background: linear-gradient(135deg, #fff 60%, #ffebee 100%);
            color: #d32f2f;
        }
        .action-btn.edit:hover {
            background: linear-gradient(135deg, #7b1fa2 80%, #9c27b0 100%) !important;
            color: #fff;
            transform: scale(1.12) rotate(-8deg);
            box-shadow: 0 8px 24px #9c27b055;
        }
        .action-btn.delete:hover {
            background: linear-gradient(135deg, #d32f2f 80%, #ff1744 100%);
            color: #fff;
            transform: scale(1.12) rotate(8deg);
            box-shadow: 0 8px 24px #d32f2f33;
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
   <h2>Register Product</h2>
<div class="container" style="max-width: 1100px; margin: 30px auto; background: none; box-shadow: none; padding: 0; display: block;">
        <div style="background:#f9f9f9; border-radius:16px; box-shadow:0 4px 24px #9c27b055; padding:30px; margin-bottom:32px; max-width: 700px; margin-left: auto; margin-right: auto;">
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $editId ?>">
                 <div class="form-section">
                    <label>Product Name</label>
                    <input type="text" name="name" value="<?= $editProduct['name'] ?? '' ?>" required style="width:50%; padding:12px; border-radius:8px; border:1.5px solid #9c27b0; margin-bottom:18px;">
                </div>
                <div class="form-section">
                    <label>Product Category</label>
                    <select name="category" required style="width:50%; padding:12px; border-radius:8px; border:1.5px solid #9c27b0; margin-bottom:18px;">
                        <option value="">Select Category</option>
                        <option value="Chick" <?= $editProduct && $editProduct['category'] == 'Chick' ? 'selected' : '' ?>>Chick</option>
                        <option value="Birds" <?= $editProduct && $editProduct['category'] == 'Birds' ? 'selected' : '' ?>>Birds</option>
                         <option value="egg" <?= $editProduct && $editProduct['category'] == 'egg' ? 'selected' : '' ?>>Egg</option>
                        <option value="meat" <?= $editProduct && $editProduct['category'] == 'meat' ? 'selected' : '' ?>>Meat</option>
                    </select>
                </div>
                <div class="form-section">
                    <label>Product Price</label>
                    <input type="number" name="price" value="<?= $editProduct['price'] ?? '' ?>" required style="width:50%; padding:12px; border-radius:8px; border:1.5px solid #9c27b0; margin-bottom:18px;">
                </div>
                <div class="form-section">
                    <label>Product Picture</label>
                    <div class="photo-preview">
                        <img id="photoPreviewImg" src="" alt="Preview" style="display:none; width:100px; height:100px; border-radius:50%; object-fit:cover; margin-bottom:10px; box-shadow:0 2px 8px #9c27b0;">
                        <br>
                        <label for="photoInput" id="choosePhotoBtn" class="btn-3d" style="margin-top:10px;">Choose Photo</label>
                        <input id="photoInput" type="file" name="photo" accept="image/*" style="display:none;">
                    </div>
                </div>
                <button type="submit" class="btn-3d" style="width:120px; margin-top:10px;">Save</button>
            </form>
        </div>
        <div class="product-table-wrap" style="margin-bottom:0;">
            <table class="product-table">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Product Name</th>
                    <th>Product Category</th>
                    <th>Product Price</th>
                    <th>Posting Date</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!empty($productRows)): foreach ($productRows as $i => $product): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 10px; justify-content: center; background: none;">
                            <?php if (!empty($product['ProductImage'])): ?>
                                <img src="uploads/<?= htmlspecialchars(basename($product['ProductImage'])) ?>" alt="photo" style="width:60px; height:60px; border-radius:50%; object-fit:cover; box-shadow:0 2px 8px #ccc;">
                            <?php endif; ?>
                            <span><?= htmlspecialchars($product['ProductName']) ?></span>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($product['Product Category']) ?></td>
                    <td><?= htmlspecialchars($product['ProductPrice']) ?></td>
                    <td><?= htmlspecialchars(substr($product['PostingDate'], 0, 10)) ?></td>
                    <td class="action-icons">
                        <a href="?edit=<?= $product['id'] ?>" class="action-btn edit" title="Edit"><span style="font-size:20px;">✏️</span></a>
                        <a href="?delete=<?= $product['id'] ?>" class="action-btn delete" title="Delete" onclick="return confirm('Delete this product?')"><span style="font-size:20px;">🗑️</span></a>
                    
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="6" class="no-product">No products found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>


<script>
    
    // Open edit modal and fill data
    function openEditModal(index) {
        var products = <?php echo json_encode($_SESSION['products']); ?>;
        var product = products[index];
        document.getElementById('edit_id').value = index;
        document.getElementById('edit_name').value = product.name;
        document.getElementById('edit_category').value = product.category;
        document.getElementById('edit_price').value = product.price;
        document.getElementById('editModal').style.display = 'flex';
    }
    document.getElementById('closeEditModal').onclick = function() {
        document.getElementById('editModal').style.display = 'none';
    };
    window.onclick = function(event) {
        var modal = document.getElementById('editModal');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    };
    // Handle update
    document.getElementById('editForm').onsubmit = function(e) {
        e.preventDefault();
        var id = document.getElementById('edit_id').value;
        var name = document.getElementById('edit_name').value;
        var category = document.getElementById('edit_category').value;
        var price = document.getElementById('edit_price').value;
        var form = document.createElement('form');
        form.method = 'POST';
        form.style.display = 'none';
        form.innerHTML = '<input name="id" value="'+id+'">' +
                         '<input name="name" value="'+name+'">' +
                         '<input name="category" value="'+category+'">' +
                         '<input name="price" value="'+price+'">';
        document.body.appendChild(form);
        form.submit();
    };
</script>
<style>
.photo-preview { text-align: center; margin-bottom: 18px; }
#choosePhotoBtn { display: inline-block; background-color: #9c27b0 !important; color: white !important; padding: 10px 24px; border-radius: 12px; cursor: pointer; margin-top: 12px; transition:  0.2s, color 0.2s; font-size: 16px; width: 120px; border: none; box-shadow: 0 6px 18px -4px #9c27b055, 0 1.5px 0 #7b1fa2 inset; }
#choosePhotoBtn:active { transform: translateY(2px) scale(0.98) rotateX(8deg); box-shadow: 0 2px 8px -2px #9c27b055; }
#choosePhotoBtn:hover, #choosePhotoBtn:focus { background: #7b1fa2 !important; color: #fff !important; box-shadow: 0 10px 24px -6px #9c27b055, 0 2px 0 #7b1fa2 inset; outline: none; transform: translateY(-2px) scale(1.03) rotateX(-4deg); }
</style>
<script>
// Show photo preview before submit
const photoInput = document.getElementById('photoInput');
const photoPreviewImg = document.getElementById('photoPreviewImg');
photoInput.addEventListener('change', function(event) {
    if (event.target.files && event.target.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            photoPreviewImg.src = e.target.result;
            photoPreviewImg.style.display = 'inline-block';
        };
        reader.readAsDataURL(event.target.files[0]);
    } else {
        photoPreviewImg.src = '';
        photoPreviewImg.style.display = 'none';
    }
});
</script>
</body>
</html>



