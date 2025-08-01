<?php
// Start session and include DB connection
session_start();
include_once 'dbconnection.php';

// Handle AJAX form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {
    $category = $_POST['category'];
    $code = $_POST['code'];
    $date = date('Y-m-d');
    $stmt = $conn->prepare("INSERT INTO categories (category, code, date) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $category, $code, $date);
    $stmt->execute();
    $id = $conn->insert_id;
    $stmt->close();
    // Return the new row as JSON
    echo json_encode([
        'id' => $id,
        'category' => htmlspecialchars($category),
        'code' => htmlspecialchars($code),
        'date' => $date
    ]);
    exit;
}

// Handle delete action
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param('i', $delete_id);
    $stmt->execute();
    $stmt->close();
    // Redirect to avoid resubmission
    header('Location: manage_cate.php');
    exit;
}

// Handle edit action (show edit form and update)
$edit_category = null;
if (isset($_GET['edit'])) {
    $edit_id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ? LIMIT 1");
    $stmt->bind_param('i', $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows > 0) {
        $edit_category = $result->fetch_assoc();
    }
    $stmt->close();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id'])) {
    $edit_id = intval($_POST['edit_id']);
    $category = $_POST['category'];
    $code = $_POST['code'];
    $stmt = $conn->prepare("UPDATE categories SET category=?, code=? WHERE id=?");
    $stmt->bind_param('ssi', $category, $code, $edit_id);
    $stmt->execute();
    $stmt->close();
    header('Location: manage_cate.php');
    exit;
}

// Fetch all categories
$categories = [];
$result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Category Register</title>
    <style>
        body { 
            background: #f6f3f8; 
            font-family: Arial; 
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
            margin-top: 18px; 
            font-weight: bold; 
        }
        input[type="text"] { 
            width: 100%; 
            padding: 12px; 
            margin-top: 6px; 
            border: 1.5px solid #9c27b0;
             border-radius: 8px; 
             margin-bottom: 18px; 
            }
        button { 
            background: linear-gradient(135deg, #9c27b0 60%, #7b1fa2 100%) !important; 
            color: #fff !important; 
            border: none; 
            border-radius: 12px; 
            padding: 12px 32px; 
            font-size: 16px; 
            font-weight: bold; 
            cursor: pointer; 
            box-shadow: 0 6px 18px -4px #9c27b055, 0 1.5px 0 #7b1fa2 inset; 
            transition: transform 0.15s cubic-bezier(.4,1.4,.6,1), box-shadow 0.15s, background 0.18s;
            perspective: 400px;
            position: relative;
            display: inline-block;
        }
        button:active {
            transform: translateY(2px) scale(0.98) rotateX(8deg);
            box-shadow: 0 2px 8px -2px #9c27b055;
        }
        button:hover, button:focus {
            background: linear-gradient(135deg, #7b1fa2 80%, #9c27b0 100%) !important;
            box-shadow: 0 10px 24px -6px #9c27b055, 0 2px 0 #7b1fa2 inset;
            outline: none;
            transform: translateY(-2px) scale(1.03) rotateX(-4deg);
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
        
        .cate-table-wrap {
            overflow-x: auto;
            margin-bottom: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 24px #9c27b0;
            background: #fff;
            padding: 18px 0 18px 0;
        }
        table.cate-table {
            width: 98%; 
            border-collapse: collapse;
            margin: 20px auto;
            font-family: Arial;
            outline: 2px solid #9c27b0;
            background: #fff;
        }
        .cate-table th, .cate-table td {
            border: 1.5px solid #9c27b0;
            padding: 18px 20px;
            font-size: 20px;
            text-align: center;
            background: #fff;
            color: #9c27b0;
        }
        .cate-table th {
            background-color: #9c27b0;
            color: #fff;
        }
        .cate-table tr {
            height: 48px;
            transition: box-shadow 0.2s,  0.2s;
        }
        .cate-table tr:hover td {
            background: #f3e6fa;
            box-shadow: 0 4px 16px #9c27b055;
        }
        .cate-table .no-cate {
            color: #9c27b0;
            font-size: 22px;
            text-align: center;
            background: #fff;
            border-radius: 8px;
        }
        
        .btn-3d.cancel {
    background: linear-gradient(135deg, #9c27b0 60%, #7b1fa2 100%) !important;
    color: #fff !important;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    box-shadow: 0 6px 18px -4px #9c27b055, 0 1.5px 0 #7b1fa2 inset;
    transition: transform 0.15s cubic-bezier(.4,1.4,.6,1), box-shadow 0.15s,  0.18s;
    perspective: 400px;
    position: relative;
    display: inline-block;
    text-align: center;
    line-height: 44px;
    height: 44px;
    padding: 0 32px;
}
.btn-3d.cancel:active {
    transform: translateY(2px) scale(0.98) rotateX(8deg);
    box-shadow: 0 2px 8px -2px #9c27b055;
}
.btn-3d.cancel:hover, .btn-3d.cancel:focus {
    background: linear-gradient(135deg, #7b1fa2 80%, #9c27b0 100%) !important;
    box-shadow: 0 10px 24px -6px #9c27b055, 0 2px 0 #7b1fa2 inset;
    outline: none;
    transform: translateY(-2px) scale(1.03) rotateX(-4deg);
    color: #fff;
}
.btn-3d,
.btn-3d.cancel {
    text-decoration: none !important;
}
    </style>
</head>
<body>
    <div style="margin-bottom: 18px; text-align:left;">
        <a href="dashboard.php" class="back-btn-3d">&#8592; </a>
   </div>
   <h2 >Category Register</h2>
<div class="container" style="max-width: 700px; margin: 30px auto; background: none; box-shadow: none; padding: 0; display: block;">
    <div style="background:#f9f9f9; border-radius:16px; box-shadow:0 4px 24px #9c27b055; padding:30px; margin-bottom:32px;">
        <?php if ($edit_category): ?>
            <form method="post" autocomplete="off">
                <input type="hidden" name="edit_id" value="<?= $edit_category['id'] ?>">
                <label style="font-weight:bold; margin-top:18px;">Category</label>
                <input type="text" name="category" value="<?= htmlspecialchars($edit_category['category']) ?>" required style="width:50%; padding:12px; border-radius:8px; border:1.5px solid #9c27b0; margin-bottom:18px;">
                <label style="font-weight:bold; margin-top:18px;">Code</label>
                <input type="text" name="code" value="<?= htmlspecialchars($edit_category['code']) ?>" required style="width:50%; padding:12px; border-radius:8px; border:1.5px solid #9c27b0; margin-bottom:18px;">
                <div style="width:100%; display:flex; justify-content:flex-start;">
                    <button type="submit" class="btn-3d" style="width:120px; margin-top:10px;">Update</button>
                    <a href="manage_cate.php" class="btn-3d cancel" style="width:60px; margin-top:10px; margin-left:10px;">Cancel</a>
                </div>
            </form>
        <?php else: ?>
            <form id="cateForm" method="post" autocomplete="off">
                <label style="font-weight:bold; margin-top:18px;">Category</label>
                <input type="text" name="category" placeholder="Enter Category" required style="width:50%; padding:12px; border-radius:8px; border:1.5px solid #9c27b0; margin-bottom:18px;">
                <label style="font-weight:bold; margin-top:18px;">Code</label>
                <input type="text" name="code" placeholder="Enter Code" required style="width:50%; padding:12px; border-radius:8px; border:1.5px solid #9c27b0; margin-bottom:18px;">
                <div style="width:100%; display:flex; justify-content:flex-start;">
                    <button type="submit" class="btn-3d" style="width:120px; margin-top:10px;">Save</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
        <div class="cate-table-wrap" style="margin-bottom:0;">
            <table class="cate-table" id="cateTable">
                <thead>
                <tr>
                    <th>No</th>
                    <th>Category</th>
                    <th>Category Code</th>
                    <th>Posting Date</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                <?php if (!empty($categories)): foreach ($categories as $i => $cat): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= htmlspecialchars($cat['category']) ?></td>
                    <td><?= htmlspecialchars($cat['code']) ?></td>
                    <td><?= htmlspecialchars($cat['date']) ?></td>
                   <td class="action-icons" style="display:flex; gap:10px; justify-content:center; align-items:center; background:#fff;">
    <a href="?edit=<?= $cat['id'] ?>" class="action-btn edit" title="Edit" style="display:inline-flex;align-items:center;justify-content:center;"><span style="font-size:20px;">✏️</span></a>
    <a href="?delete=<?= $cat['id'] ?>" class="action-btn delete" title="Delete" style="display:inline-flex;align-items:center;justify-content:center;" onclick="return confirm('Delete this category?')"><span style="font-size:20px;">🗑️</span></a>

</td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="5" class="no-cate">No categories found.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<script>
document.getElementById('cateForm').onsubmit = function(e) {
    e.preventDefault();
    var form = e.target;
    var formData = new FormData(form);
    formData.append('ajax', '1');
    fetch('', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        var table = document.getElementById('cateTable').getElementsByTagName('tbody')[0];
        var rowCount = table.rows.length;
        var row = table.insertRow(-1); 
        row.innerHTML = `<td>${rowCount + 1}</td><td>${data.category}</td><td>${data.code}</td><td>${data.date}</td><td class='action-icons' style="display:flex; gap:10px; justify-content:center; align-items:center; background:#fff;"><a href='?edit=${data.id}' class='action-btn edit' title='Edit' style='display:inline-flex;align-items:center;justify-content:center;'><span style='font-size:20px;'>✏️</span></a> <a href='?delete=${data.id}' class='action-btn delete' title='Delete' style='display:inline-flex;align-items:center;justify-content:center;' onclick="return confirm('Delete this category?')"><span style='font-size:20px;'>🗑️</span></a></td>`;
        form.reset();
    });
};
</script>
</body>
</html>
