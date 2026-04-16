<?php
session_start();
include '../config/db.php'; 

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

if (isset($_POST['upload_product'])) {
    $cat = (int) $_POST['p_category'];
    $name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $price = (float) $_POST['p_price'];
    $desc = mysqli_real_escape_string($conn, $_POST['p_desc']);
    
    $img = time() . '_' . basename($_FILES['p_image']['name']);
    $tmp_img = $_FILES['p_image']['tmp_name'];
    move_uploaded_file($tmp_img, "../assets/".$img);
    
    $sql = "INSERT INTO products (category_id, name, price, description, image) VALUES ('$cat', '$name', '$price', '$desc', '$img')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Product Added Successfully!'); window.location.href='admin_products.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product - Anika Clothing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/anika.css">
    <style>
        body { background-color: var(--cream); display: flex; justify-content: center; align-items: center; min-height: 100vh; font-family: 'Inter', sans-serif; }
        .form-container { background: var(--card); padding: 40px; border-radius: 15px; box-shadow: var(--shadow); border: 1px solid var(--border); width: 100%; max-width: 500px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h3 class="fw-bold mb-4 text-center">Add New Product</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="small fw-bold">Select Category</label>
                <select name="p_category" class="form-select" required>
                    <option value="">-- Choose --</option>
                    <?php 
                    $cats = mysqli_query($conn, "SELECT * FROM categories");
                    while($c = mysqli_fetch_assoc($cats)) { echo "<option value='".$c['id']."'>".$c['name']."</option>"; }
                    ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="small fw-bold">Product Name</label>
                <input type="text" name="p_name" class="form-control" placeholder="e.g. Vintage T-Shirt" required>
            </div>
            <div class="mb-3">
                <label class="small fw-bold">Price (₱)</label>
                <input type="number" step="0.01" name="p_price" class="form-control" placeholder="0.00" required>
            </div>
            <div class="mb-3">
                <label class="small fw-bold">Description</label>
                <textarea name="p_desc" class="form-control" rows="3" placeholder="Write something..."></textarea>
            </div>
            <div class="mb-4">
                <label class="small fw-bold">Product Image</label>
                <input type="file" name="p_image" class="form-control" required>
            </div>
            <button type="submit" name="upload_product" class="btn anika-primary-btn w-100 rounded-pill py-2 fw-bold">SAVE PRODUCT</button>
            <div class="text-center mt-3"><a href="admin_products.php" class="text-muted small">Cancel</a></div>
        </form>
    </div>
</body>
</html>