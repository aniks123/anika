<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$session_id = $_SESSION['user_id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$session_id' OR google_id = '$session_id'");
$user = mysqli_fetch_assoc($query);

if (!$user) {

    die("Error: User ID $session_id not found in 'anika_store.users' table. Please check if your DB connection is correct.");
}

$real_id = $user['id']; 

$user_name = $_SESSION['user_name'] ?? ($user['name'] ?? 'Guest');
$user_role = $_SESSION['user_role'] ?? 'user';

$nav_image = (isset($_SESSION['user_image']) && !empty($_SESSION['user_image']))
    ? $_SESSION['user_image']
    : (!empty($user['profile_pic']) ? $user['profile_pic'] : 'https://ui-avatars.com/api/?name=' . urlencode($user_name));

$cart_count = 0;
$cart_query = mysqli_query($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id = '$session_id'");
$cart_data = mysqli_fetch_assoc($cart_query);
$cart_count = ($cart_data && isset($cart_data['total']) && $cart_data['total'] > 0) ? $cart_data['total'] : 0;

if (isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . '_' . $_FILES['image']['name'];  
        $target = "assets/" . $image_name;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
            // Gigamit ang profile_pic column base sa imong phpMyAdmin
            $update_query = "UPDATE users SET name='$name', email='$email', profile_pic='$target' WHERE id='$real_id'";
            $_SESSION['user_image'] = $target;
        }
    } else {
        $update_query = "UPDATE users SET name='$name', email='$email' WHERE id='$real_id'";
    }

    if (mysqli_query($conn, $update_query)) {
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        header("Location: profile.php?status=updated");
        exit();
    } else {
        echo "Update Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile - Anika Clothing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/anika.css">
    <style>
        body { background-color: var(--cream); font-family: 'Inter', sans-serif; }
        .edit-card { border-radius: 20px; border: none; max-width: 450px; margin: 80px auto; }
    </style>
</head>
<body class="anika-body">
    <nav class="navbar navbar-expand-lg navbar-light anika-topbar sticky-top">
        <div class="container">
            <a class="navbar-brand anika-brand" href="index.php">ANIKA CLOTHING</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUpdateProfile" aria-controls="navbarUpdateProfile" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarUpdateProfile">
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

    <div class="container">
        <div class="anika-surface p-4 edit-card">
            <h4 class="fw-bold mb-4 text-center">Edit Profile</h4>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="mb-3 text-center">
                    <img src="<?= !empty($user['profile_pic']) ? $user['profile_pic'] : 'https://ui-avatars.com/api/?name='.urlencode($user['name']) ?>" 
                         class="rounded-circle mb-3" style="width: 100px; height: 100px; object-fit: cover; border: 3px solid #eee;">
                </div>
                <div class="mb-3">
                    <label class="small fw-bold">Full Name</label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold">Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold">New Profile Picture</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <div class="d-grid gap-2 mt-4">
                    <button type="submit" name="update_profile" class="btn anika-primary-btn rounded-pill">Update Changes</button>
                    <a href="profile.php" class="btn anika-ghost-btn rounded-pill">Cancel</a>
                </div>
            </form>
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