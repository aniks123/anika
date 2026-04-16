<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

if (isset($_POST['add_category'])) {
    $name = mysqli_real_escape_string($conn, $_POST['category_name']);
    mysqli_query($conn, "INSERT INTO categories (name) VALUES ('$name')");
    header("Location: categories.php?success=added");
    exit();
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM categories WHERE id = $id");
    header("Location: categories.php?success=deleted");
    exit();
}

$categories = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/anika.css">
    <style>
        /* Sidebar Styles base sa imong dashboard */
        body { background-color: var(--cream); font-family: 'Inter', sans-serif; display: flex; }
        .sidebar { 
            width: 250px; 
            min-height: 100vh; 
            background: var(--card); 
            color: var(--text); 
            padding-top: 20px; 
            position: fixed; 
            border-right: 1px solid rgba(238,220,199,.8);
        }
        .sidebar h4 { color: var(--beige); font-weight: 900; text-align: center; margin-bottom: 30px; }
        .sidebar a { 
            color: var(--muted); 
            text-decoration: none; 
            padding: 12px 25px; 
            display: block; 
            transition: 0.3s; 
        }
        .sidebar a:hover, .sidebar a.active { 
            background: rgba(238,220,199,.25); 
            color: var(--text); 
            border-left: 4px solid var(--beige); 
        }
        .main-content { margin-left: 250px; width: 100%; padding: 40px; }
        .stat-card { border: 1px solid var(--border); border-radius: 12px; box-shadow: var(--shadow); background: white; padding: 25px; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h4>ADMIN PANEL</h4>
        <a href="admin_dashboard.php"><i class="bi bi-grid-fill me-2"></i> Dashboard</a>
        <a href="admin_products.php"><i class="bi bi-bag-fill me-2"></i> Manage Products</a>
        <a href="categories.php" class="active"><i class="bi bi-tags-fill me-2"></i> Manage Categories</a>
        <a href="view_transactions.php"><i class="bi bi-receipt me-2"></i> View Transactions</a>
        <hr class="mx-3 opacity-25">
        <a href="../logout.php" class="text-danger"><i class="bi bi-box-arrow-left me-2"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Categories Management</h2>
        </div>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Category successfully <?= $_GET['success'] ?>!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card stat-card p-4">
                    <h5 class="fw-bold mb-3">Add New Category</h5>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="small text-muted mb-1">Category Name</label>
                            <input type="text" name="category_name" class="form-control" placeholder="e.g. Skinny Jeans" required>
                        </div>
                        <button type="submit" name="add_category" class="btn btn-dark w-100 rounded-pill">Save Category</button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card stat-card p-0 overflow-hidden">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Category Name</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($categories)): ?>
                            <tr>
                                <td class="ps-4 text-muted">#<?= $row['id'] ?></td>
                                <td class="fw-bold"><?= htmlspecialchars($row['name']) ?></td>
                                <td class="text-center">
                                    <a href="categories.php?delete=<?= $row['id'] ?>" 
                                       class="btn btn-outline-danger btn-sm rounded-pill px-3" 
                                       onclick="return confirm('Delete this category?')">
                                        <i class="bi bi-trash me-1"></i> Delete
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if(mysqli_num_rows($categories) == 0): ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted">No categories found.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>