<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = mysqli_real_escape_string($conn, $_SESSION['user_id']);
$is_logged_in = true;
$user_name = $_SESSION['user_name'] ?? 'Guest';
$user_role = $_SESSION['user_role'] ?? 'user';

$nav_image = (isset($_SESSION['user_image']) && !empty($_SESSION['user_image']))
    ? $_SESSION['user_image']
    : 'https://ui-avatars.com/api/?name=' . urlencode($user_name);

$cart_count = 0;
$cart_query = mysqli_query($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id = '$user_id'");
$cart_data = mysqli_fetch_assoc($cart_query);
$cart_count = ($cart_data && isset($cart_data['total']) && $cart_data['total'] > 0) ? $cart_data['total'] : 0;

// 2. KUHAON ANG DATA GIKAN SA DATABASE (Dili sa Session!)
// Gigamit nato ang JOIN para makuha ang pangalan ug presyo gikan sa products table
$query = "SELECT c.id AS cart_id, p.name, p.price, c.quantity 
          FROM cart c 
          JOIN products p ON c.product_id = p.id 
          WHERE c.user_id = '$user_id'";

$result = mysqli_query($conn, $query);
$total = 0;

// 3. Kon walay nakit-an sa DATABASE, diha pa mo-alert
if (mysqli_num_rows($result) == 0) {
    echo "<script>alert('Your cart is empty!'); window.location.href='index.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart - Anika Clothing</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/anika.css">
</head>
<body class="anika-body">
    <nav class="navbar navbar-expand-lg navbar-light anika-topbar sticky-top">
        <div class="container">
            <a class="navbar-brand anika-brand" href="index.php">ANIKA CLOTHING</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCart" aria-controls="navbarCart" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCart">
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
                            <img src="<?= $nav_image ?>" style="width:32px;height:32px;border-radius:50%;object-fit:cover;border:2px solid rgba(238,220,199,.75);" alt="Account avatar">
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

    <div class="container mt-5">
        <h2 class="fw-bold mb-4">Shopping Cart</h2>
        <div class="anika-surface p-4">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): 
                        $subtotal = $row['price'] * $row['quantity'];
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td><?= $row['name'] ?></td>
                        <td>₱<?= number_format($row['price'], 2) ?></td>
                        <td><?= $row['quantity'] ?></td>
                        <td>₱<?= number_format($subtotal, 2) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total Amount:</th>
                        <th>₱<?= number_format($total, 2) ?></th>
                    </tr>
                </tfoot>
            </table>
            
            <div class="d-flex justify-content-between mt-4">
                <a href="index.php" class="btn anika-ghost-btn rounded-pill">Continue Shopping</a>
                <form action="place_order.php" method="POST">
                    <input type="hidden" name="total" value="<?= $total ?>">
                    <button type="submit" class="btn anika-primary-btn px-5 rounded-pill">Place Order</button>
                </form>
                <a href="clear_cart.php" class="btn btn-outline-danger rounded-pill">Clear Cart</a>
            </div>
        </div>
    </div>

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