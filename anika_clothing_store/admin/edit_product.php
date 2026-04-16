<?php
session_start();
include '../config/db.php'; 

// 1. Check kon Admin ba ang nag-access
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// 2. Kuhaon ang data sa product nga i-edit
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
    $p = mysqli_fetch_assoc($res);

    if (!$p) {
        echo "Product not found!";
        exit();
    }
}

// 3. Logic para sa pag-SAVE sa changes
if (isset($_POST['update_product'])) {
    $p_id = (int) $_POST['p_id'];
    $cat = (int) $_POST['p_category'];
    $name = mysqli_real_escape_string($conn, $_POST['p_name']);
    $price = (float) $_POST['p_price'];
    $desc = mysqli_real_escape_string($conn, $_POST['p_desc']);
    
    // Check kon naay bag-ong image nga gi-upload
    if (!empty($_FILES['p_image']['name'])) {
        $img = time() . '_' . basename($_FILES['p_image']['name']);
        $tmp_img = $_FILES['p_image']['tmp_name'];
        move_uploaded_file($tmp_img, "../assets/".$img);
        $img_query = ", image='$img'";
    } else {
        $img_query = ""; // Kon wala, dili hilabtan ang karaan nga image
    }

    $sql = "UPDATE products SET 
            category_id='$cat', 
            name='$name', 
            price='$price', 
            description='$desc' 
            $img_query 
            WHERE id='$p_id'";

    if (mysqli_query($conn, $sql)) {
        // KANI NGA LINK DAPAT MATCH SA IMONG FILE LIST
        echo "<script>alert('Changes Saved!'); window.location.href='admin_products.php';</script>";
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product - Anika Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/anika.css">
    <style>
        body { background: var(--cream); padding: 40px; font-family: 'Inter', sans-serif; }
        .edit-card { max-width: 600px; margin: auto; background: var(--card); padding: 30px; border-radius: 20px; box-shadow: var(--shadow); border: 1px solid var(--border); }
        .current-img { width: 100px; height: 100px; object-fit: cover; border-radius: 10px; margin-bottom: 10px; border: 2px solid rgba(238,220,199,.7); }
    </style>
</head>
<body>

    <div class="edit-card">
        <h3 class="fw-bold mb-4">Edit Product</h3>
        
        <form action="edit_product.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="p_id" value="<?= $p['id'] ?>">

            <div class="mb-3">
                <label class="small fw-bold">Category</label>
                <select name="p_category" class="form-control" required>
                    <?php 
                    $cats = mysqli_query($conn, "SELECT * FROM categories");
                    while($c = mysqli_fetch_assoc($cats)) {
                        $sel = ($c['id'] == $p['category_id']) ? "selected" : "";
                        echo "<option value='".$c['id']."' $sel>".$c['name']."</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="small fw-bold">Product Name</label>
                <input type="text" name="p_name" class="form-control" value="<?= htmlspecialchars($p['name']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="small fw-bold">Price (₱)</label>
                <input type="number" step="0.01" name="p_price" class="form-control" value="<?= $p['price'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="small fw-bold">Description</label>
                <textarea name="p_desc" class="form-control" rows="3"><?= htmlspecialchars($p['description']) ?></textarea>
            </div>

            <div class="mb-4 text-center">
                <label class="small fw-bold d-block text-start">Product Image</label>
                <?php $current_image = !empty($p['image']) ? "../assets/" . rawurlencode($p['image']) : "https://placehold.co/200x200?text=No+Image"; ?>
                <img src="<?= $current_image ?>" class="current-img d-block mx-auto" onerror="this.src='https://placehold.co/200x200?text=No+Image'">
                <input type="file" name="p_image" class="form-control mt-2">
                <small class="text-muted">Leave blank if you don't want to change the image.</small>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" name="update_product" class="btn anika-primary-btn rounded-pill py-2 fw-bold shadow">SAVE CHANGES</button>
                <a href="admin_products.php" class="btn anika-ghost-btn rounded-pill py-2">CANCEL</a>
            </div>
        </form>
    </div>

</body>
</html>