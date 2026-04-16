<?php
session_start();
include '../config/db.php'; 
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Transactions - Anika Clothing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/anika.css">
    <style>
        body { background-color: var(--cream); display: flex; flex-direction: column; align-items: center; padding: 50px 0; font-family: 'Inter', sans-serif; }
        .main-wrapper { width: 100%; max-width: 900px; padding: 0 20px; }
        .table-card { background: white; border-radius: 15px; box-shadow: var(--shadow); border: 1px solid var(--border); overflow: hidden; }
        .btn-back { background: var(--beige); color: var(--text); font-weight: 900; border-radius: 10px; padding: 10px 20px; text-decoration: none; margin-bottom: 20px; display: inline-block; }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <a href="admin_dashboard.php" class="btn-back shadow-sm">
            <i class="bi bi-arrow-left"></i> Back to Dashboard
        </a>
        <div class="card table-card">
            <div class="card-header bg-dark text-white p-4">
                <h5 class="mb-0">Customer Transactions</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead class="table-light">
                        <tr>
                            <th class="p-3">ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="p-3 fw-bold">#<?= $row['id'] ?></td>
                            <td><?= $row['customer_name'] ?? $row['user_id'] ?? 'Guest' ?></td>
                            <td class="fw-bold text-success">₱<?= number_format($row['total_price'] ?? $row['total_amount'] ?? 0, 2) ?></td>
                            <td><span class="badge bg-warning text-dark"><?= $row['status'] ?? 'Pending' ?></span></td>
                            <td class="text-muted small"><?= $row['created_at'] ?? $row['order_date'] ?? 'N/A' ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>