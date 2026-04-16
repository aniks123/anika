<?php
session_start();
include '../config/db.php'; 

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$products = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products - Anika Clothing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/anika.css">
    <style>
        body { background-color: var(--cream); display: flex; font-family: 'Inter', sans-serif; }
        .sidebar { width: 250px; min-height: 100vh; background: var(--card); color: var(--text); padding-top: 20px; position: fixed; border-right: 1px solid rgba(238,220,199,.8); }
        .sidebar h4 { color: var(--beige); font-weight: 900; text-align: center; margin-bottom: 30px; }
        .sidebar a { color: var(--muted); text-decoration: none; padding: 12px 25px; display: block; }
        .sidebar a.active { background: rgba(238,220,199,.25); color: var(--text); border-left: 4px solid var(--beige); }
        .main-content { margin-left: 250px; width: 100%; padding: 40px; }
        .product-card { border: none; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); background: white; }
        .preview-img { width: 60px; height: 75px; object-fit: cover; border-radius: 8px; background: #eee; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4>ADMIN PANEL</h4>
        <a href="admin_dashboard.php"><i class="bi bi-grid-fill me-2"></i> Dashboard</a>
        <a href="admin_products.php" class="active"><i class="bi bi-bag-fill me-2"></i> Manage Products</a>
        <a href="view_transactions.php"><i class="bi bi-receipt me-2"></i> View Transactions</a>
        <hr class="mx-3 opacity-25">
        <a href="../logout.php" class="text-danger"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Product Management</h2>
            <a href="add_product.php" class="btn btn-success rounded-pill px-4"><i class="bi bi-plus-lg"></i> Add New Product</a>
        </div>
        <?php if (isset($_GET['success']) && $_GET['success'] === 'ProductDeleted'): ?>
            <div class="alert alert-success">Product deleted successfully.</div>
        <?php elseif (isset($_GET['error']) && $_GET['error'] === 'InvalidProduct'): ?>
            <div class="alert alert-warning">Invalid product selected.</div>
        <?php elseif (isset($_GET['error']) && $_GET['error'] === 'ProductNotFound'): ?>
            <div class="alert alert-warning">Product not found.</div>
        <?php endif; ?>
        <div class="card product-card">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr class="text-center">
                        <th>ID</th>
                        <th>Preview</th>
                        <th class="text-start">Product Name</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($p = mysqli_fetch_assoc($products)): ?>
                    <tr class="text-center">
                        <td class="fw-bold">#<?= $p['id'] ?></td>
                        <td>
                            <?php 
                            $img_file = $p['image'];
                            $path = "../assets/" . $img_file; 
                            $path_for_browser = "../assets/" . rawurlencode($img_file);

                            if (!empty($img_file) && file_exists($path)): ?>
                                <img src="<?= $path_for_browser ?>" class="preview-img" alt="<?= htmlspecialchars($p['name']) ?>">
                            <?php else: ?>
                                <div class="text-muted small">No Image<br><?= htmlspecialchars($img_file) ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="text-start fw-bold"><?= $p['name'] ?></td>
                        <td class="text-success fw-bold">₱<?= number_format($p['price'], 2) ?></td>
                        <td>
                            <a href="edit_product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete_product.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Sigurado?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>