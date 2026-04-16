<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$total_p = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM products"));
$total_c = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM categories"));
$total_o = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM orders"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Anika Clothing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/anika.css">
    <style>
        body { background-color: var(--cream); font-family: 'Inter', sans-serif; display: flex; }
        .sidebar { width: 250px; min-height: 100vh; background: #212529; color: white; padding-top: 20px; position: fixed; }
        .sidebar { background: var(--card); color: var(--text); border-right: 1px solid rgba(238,220,199,.8); }
        .sidebar h4 { color: var(--beige); font-weight: 900; text-align: center; margin-bottom: 30px; }
        .sidebar a { color: var(--muted); text-decoration: none; padding: 12px 25px; display: block; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: rgba(238,220,199,.25); color: var(--text); border-left: 4px solid var(--beige); }
        .main-content { margin-left: 250px; width: 100%; padding: 40px; }
        .stat-card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); background: white; padding: 25px; text-align: center; border-bottom: 4px solid #0d6efd; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h4>ADMIN PANEL</h4>
        <a href="admin_dashboard.php" class="active"><i class="bi bi-grid-fill me-2"></i> Dashboard</a>
        <a href="admin_products.php"><i class="bi bi-bag-fill me-2"></i> Manage Products</a>
        <a href="view_transactions.php"><i class="bi bi-receipt me-2"></i> View Transactions</a>
        <a href="manage_users.php" class="list-group-item list-group-item-action bg-transparent text-white border-0"><i class="bi bi-people me-2"></i> Manage Users</a>
        <a href="categories.php"><i class="bi bi-tags-fill me-2"></i> Manage Categories</a>
        <hr class="mx-3 opacity-25">
        <a href="../index.php"><i class="bi bi-shop me-2"></i> View Shop</a>
        <a href="../logout.php" class="text-danger"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
    </div>

    <div class="main-content">
        <h2 class="fw-bold mb-4">Dashboard Overview</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card" style="border-color: #0d6efd;">
                    <i class="bi bi-bag-heart text-primary fs-1"></i>
                    <h6 class="text-muted fw-bold small mt-2">TOTAL PRODUCTS</h6>
                    <h1 class="fw-bold m-0"><?= $total_p ?></h1>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card" style="border-color: #ffc107;">
                    <i class="bi bi-grid-3x3-gap text-warning fs-1"></i>
                    <h6 class="text-muted fw-bold small mt-2">CATEGORIES</h6>
                    <h1 class="fw-bold m-0"><?= $total_c ?></h1>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card" style="border-color: #198754;">
                    <i class="bi bi-cart-check text-success fs-1"></i>
                    <h6 class="text-muted fw-bold small mt-2">TOTAL ORDERS</h6>
                    <h1 class="fw-bold m-0"><?= $total_o ?></h1>
                </div>
            </div>
        </div>
    </div>
</body>
</html>