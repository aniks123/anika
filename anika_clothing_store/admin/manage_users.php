<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id = '$id'");
    header("Location: manage_users.php?status=deleted");
}

$users = mysqli_query($conn, "SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/anika.css">
    <style>
        body { background-color: var(--cream); font-family: 'Inter', sans-serif; }
        .sidebar { width: 250px; height: 100vh; position: fixed; background: var(--card); color: var(--text); border-right: 1px solid rgba(238,220,199,.8); }
        .main-content { margin-left: 250px; padding: 40px; }
        .user-img { width: 40px; height: 40px; object-fit: cover; border-radius: 50%; }

        .sidebar a {
            color: var(--muted) !important;
        }
        .sidebar a.active {
            color: var(--text) !important;
            border-left: 4px solid var(--beige) !important;
            background: rgba(238,220,199,.25) !important;
        }
    </style>
</head>
<body>

    <div class="sidebar p-3">
        <h4 class="text-center fw-bold mb-4">ADMIN PANEL</h4>
        <div class="list-group list-group-flush">
            <a href="admin_dashboard.php" class="list-group-item list-group-item-action bg-transparent text-white border-0"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            <a href="admin_products.php" class="list-group-item list-group-item-action bg-transparent text-white border-0"><i class="bi bi-bag me-2"></i> Manage Products</a>
            <a href="manage_users.php" class="list-group-item list-group-item-action bg-transparent text-white border-0 active fw-bold"><i class="bi bi-people me-2"></i> Manage Users</a>
            <a href="view_transactions.php" class="list-group-item list-group-item-action bg-transparent text-white border-0"><i class="bi bi-list-check me-2"></i> View Transactions</a>
            <hr>
            <a href="../index.php" class="list-group-item list-group-item-action bg-transparent text-white border-0"><i class="bi bi-shop me-2"></i> View Shop</a>
        </div>
    </div>

    <div class="main-content">
        <h2 class="fw-bold mb-4">User Management</h2>
        
        <div class="card shadow-sm border-0 rounded-4 p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($u = mysqli_fetch_assoc($users)): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                        <?php 
                            $img_src = $u['profile_pic'];
                            if (!filter_var($img_src, FILTER_VALIDATE_URL)) {
                                $img_src = "../" . $img_src; 
            }
        ?>
        <img src="<?= $img_src ?>" class="user-img me-3" onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($u['name']) ?>'">
        <span class="fw-semibold"><?= htmlspecialchars($u['name']) ?></span>
    </div>
</td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><span class="badge rounded-pill <?= $u['role'] == 'admin' ? 'bg-danger' : 'bg-primary' ?>"><?= $u['role'] ?></span></td>
                            <td class="text-muted small"><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                            <td>
                                <?php if($u['id'] != $_SESSION['user_id']): ?>
                                <a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Sigurado ka i-delete ni?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>