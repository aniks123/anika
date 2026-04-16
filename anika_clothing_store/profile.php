<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php"); 
    exit();
}

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$user_name = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'Guest';
$user_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : '';
$user_role = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'user';

$user_image = (isset($_SESSION['user_image']) && !empty($_SESSION['user_image'])) 
              ? $_SESSION['user_image'] 
              : 'https://ui-avatars.com/api/?name=' . urlencode($user_name) . '&background=random&color=fff&size=128';

$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY order_date DESC");

$cart_count = 0;
$cart_query = mysqli_query($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id = '$user_id'");
$cart_data = mysqli_fetch_assoc($cart_query);
$cart_count = ($cart_data && isset($cart_data['total']) && $cart_data['total'] > 0) ? $cart_data['total'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Anika Clothing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/anika.css">
    <style>
        body { 
            background-color: var(--cream); 
            font-family: 'Inter', sans-serif;
        }
        .profile-card {
            border-radius: 20px;
            overflow: hidden;
            border: none;
        }
        .profile-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid #fff;
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s ease;
        }
        .profile-img:hover {
            transform: scale(1.05);
        }
        .order-card {
            border-radius: 20px;
            border: none;
        }
        .status-badge {
            padding: 8px 15px;
            border-radius: 50px;
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 600;
        }
        .btn-custom {
            transition: 0.3s;
        }
    </style>
</head>
<body class="anika-body">
    <nav class="navbar navbar-expand-lg navbar-light anika-topbar sticky-top">
        <div class="container">
            <a class="navbar-brand anika-brand" href="index.php">ANIKA CLOTHING</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarProfile" aria-controls="navbarProfile" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarProfile">
                <ul class="navbar-nav mx-auto align-items-center gap-2">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle anika-nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Products
                        </a>
                        <ul class="dropdown-menu anika-dropdown-menu">
                            <li><a class="dropdown-item anika-dropdown-item" href="index.php">All Products</a></li>
                            <li><a class="dropdown-item anika-dropdown-item" href="index.php">New Arrivals</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown ms-lg-2">
                        <a class="nav-link dropdown-toggle anika-nav-link d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="<?= $user_image ?>" class="account-avatar" alt="Account avatar">
                            <span>Account</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end anika-dropdown-menu">
                            <li>
                                <a class="dropdown-item anika-dropdown-item" href="profile.php">
                                    <i class="bi bi-person me-2"></i> My Profile/History
                                </a>
                            </li>
                            <?php if($user_role === 'admin'): ?>
                                <li>
                                    <a class="dropdown-item anika-dropdown-item" href="admin/admin_dashboard.php">
                                        <i class="bi bi-shield-lock me-2"></i> Admin Panel
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item anika-dropdown-item text-danger" href="logout.php">
                                    <i class="bi bi-box-arrow-left me-2"></i> Logout Account
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>

                <a href="cart.php" class="btn anika-cart-btn position-relative px-3 ms-lg-3">
                    <i class="bi bi-cart3 me-1"></i> Cart
                    <?php if($cart_count > 0): ?>
                        <span class="badge bg-danger rounded-pill position-absolute top-0 start-100 translate-middle">
                            <?= $cart_count ?>
                        </span>
                    <?php endif; ?>
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-5 mt-4">
        
        <?php if(isset($_GET['status']) && $_GET['status'] == 'updated'): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-pill px-4 mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> Your profile has been updated successfully!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card shadow-sm p-4 text-center profile-card bg-white">
                    <div class="mb-3 position-relative">
                        <img src="<?= $user_image ?>" class="profile-img" alt="Profile Picture">
                    </div>
                    <h5 class="fw-bold mb-1"><?= htmlspecialchars($user_name) ?></h5>
                    <p class="text-muted mb-0"><?= htmlspecialchars($user_email) ?></p>
                    
                    <hr class="opacity-25 my-4">
                    
                    <div class="d-grid gap-2">
                        <?php if ($user_role === 'admin'): ?>
                            <a href="admin/admin_dashboard.php" class="btn btn-warning rounded-pill py-2 btn-custom fw-bold">
                                <i class="bi bi-speedometer2 me-2"></i> Admin Dashboard
                            </a>
                        <?php endif; ?>

                        <a href="update_profile.php" class="btn btn-outline-dark rounded-pill py-2 btn-custom">
                            <i class="bi bi-pencil-square me-2"></i> Edit Profile
                        </a>

                        <a href="index.php" class="btn btn-dark rounded-pill py-2 btn-custom">
                            <i class="bi bi-shop me-2"></i> Back to Shop
                        </a>
                        <a href="logout.php" class="btn btn-outline-danger rounded-pill py-2 small btn-custom">
                            <i class="bi bi-box-arrow-left me-2"></i> Logout Account
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm p-4 order-card bg-white">
                    <h5 class="fw-bold mb-4">My Order History</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0 px-3">Order ID</th>
                                    <th class="border-0">Amount</th>
                                    <th class="border-0 text-center">Status</th>
                                    <th class="border-0">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(mysqli_num_rows($orders) > 0): ?>
                                    <?php while($o = mysqli_fetch_assoc($orders)): ?>
                                    <tr>
                                        <td class="px-3 fw-semibold text-primary">#<?= $o['id'] ?></td>
                                        <td class="fw-bold">₱<?= number_format($o['total_amount'], 2) ?></td>
                                        <td class="text-center">
                                            <span class="badge status-badge bg-success-subtle text-success border border-success-subtle">
                                                <?= $o['status'] ?>
                                            </span>
                                        </td>
                                        <td class="text-muted small"><?= date('M d, Y', strtotime($o['order_date'])) ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            You don't have any orders yet. Shop now, <?= htmlspecialchars($user_name); ?>!
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <footer class="anika-footer mt-5">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                <div class="fw-bold" style="font-weight:900;">Anika Clothing</div>
                <form class="d-flex gap-3 align-items-center flex-wrap" action="#" method="POST" onsubmit="return false;">
                    <input type="email" placeholder="Email address" required aria-label="Email address">
                    <button type="submit" class="anika-sub-btn">Subscribe</button>
                </form>
            </div>
        </div>
    </footer>
</body>
</html>