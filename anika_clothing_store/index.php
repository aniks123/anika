<?php 
    session_start(); 
    include 'config/db.php'; 

    $is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    
    $cart_count = 0;
    if ($is_logged_in) {
        $uid = $_SESSION['user_id'];
        // Gi-update nako ang query para sa saktong pag-count
        $cart_query = mysqli_query($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id = '$uid'");
        $cart_data = mysqli_fetch_assoc($cart_query);
        $cart_count = ($cart_data['total'] > 0) ? $cart_data['total'] : 0;
    }

    $nav_image = ($is_logged_in && isset($_SESSION['user_image'])) 
                 ? $_SESSION['user_image'] 
                 : 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['user_name'] ?? 'Guest');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anika Clothing Store</title> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root{
            --cream:#FDF7F0;
            --beige:#EEDCC7;
            --text:#2B1F1A;
            --muted:rgba(43,31,26,.72);
            --card:#ffffff;
            --border:rgba(238,220,199,.92);
            --shadow:0 10px 30px rgba(43,31,26,.06);
            --radius:18px;
        }

        body.anika{
            font-family: 'Inter', sans-serif;
            background:var(--cream);
            color:var(--text);
        }

        /* Navbar */
        .navbar-anika{
            background:rgba(253,247,240,.92);
            border-bottom:1px solid rgba(238,220,199,.7);
            backdrop-filter: blur(10px);
        }
        .navbar-anika .navbar-brand{
            font-weight:800;
            letter-spacing:.08em;
            color:var(--text) !important;
        }
        .navbar-anika .nav-link{
            color:var(--text) !important;
            font-weight:700;
        }
        .navbar-anika .dropdown-menu{
            border:1px solid rgba(238,220,199,.95);
            border-radius:14px;
            padding:8px;
        }
        .navbar-anika .dropdown-item{
            border-radius:12px;
            font-weight:600;
        }
        .navbar-anika .dropdown-item:hover{
            background:rgba(238,220,199,.25);
        }

        .cart-btn{
            border:1px solid rgba(238,220,199,.95);
            background:rgba(238,220,199,.18);
            border-radius:999px;
            font-weight:800;
            color:var(--text) !important;
        }
        .cart-btn:hover{
            background:rgba(238,220,199,.28);
        }

        .account-avatar{
            width:32px;
            height:32px;
            border-radius:50%;
            object-fit:cover;
            border:2px solid rgba(238,220,199,.75);
        }

        /* Hero */
        .hero{
            max-width:1180px;
            margin:18px auto 0;
            padding:0 18px;
        }
        .hero-card{
            border:1px solid rgba(238,220,199,.72);
            border-radius:24px;
            overflow:hidden;
            box-shadow:var(--shadow);
        }
        .hero-grid{
            display:grid;
            grid-template-columns: 1.08fr .92fr;
            min-height:340px;
        }
        .hero-photo{
            position:relative;
            background:
                linear-gradient(135deg, rgba(238,220,199,.56), rgba(253,247,240,.1)),
                url('https://images.unsplash.com/photo-1520975916090-3105956dac38?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
        }
        .hero-photo:after{
            content:"";
            position:absolute; inset:0;
            background:radial-gradient(circle at 25% 22%, rgba(255,255,255,.62), rgba(253,247,240,0) 55%);
        }
        .hero-copy{
            padding:34px 28px;
            background:linear-gradient(180deg, rgba(253,247,240,.92), rgba(253,247,240,1));
            display:flex;
            flex-direction:column;
            justify-content:center;
        }
        .hero-copy h1{
            margin:0 0 10px;
            font-size:46px;
            line-height:1.06;
            letter-spacing:-.02em;
            font-weight:900;
        }
        .hero-copy p{
            margin:0 0 18px;
            color:var(--muted);
            font-weight:550;
            max-width:48ch;
        }
        .btn-anika-primary{
            border-radius:999px;
            padding:12px 18px;
            background:var(--text);
            color:#fff;
            border:none;
            font-weight:900;
            text-decoration:none;
            display:inline-flex;
            align-items:center;
            justify-content:center;
        }
        .btn-anika-primary:hover{ filter:brightness(1.05); }
        .btn-anika-ghost{
            border-radius:999px;
            padding:12px 18px;
            border:1px solid rgba(238,220,199,.95);
            background:transparent;
            color:var(--text);
            font-weight:900;
            text-decoration:none;
            display:inline-flex;
            align-items:center;
            justify-content:center;
        }
        .btn-anika-ghost:hover{ background:rgba(238,220,199,.22); }

        /* Store section */
        .store-wrap{
            max-width:1180px;
            margin:0 auto;
            padding:0 18px 50px;
        }
        .section-title{
            font-size:26px;
            font-weight:900;
            letter-spacing:-.01em;
            margin:0 0 14px;
        }

        .product-card{
            height:560px;
            background:var(--card);
            border:1px solid rgba(238,220,199,.8);
            border-radius:20px;
            box-shadow:0 8px 22px rgba(43,31,26,.05);
            overflow:hidden;
            transition: transform .18s ease, box-shadow .18s ease;
        }
        .product-card:hover{
            transform: translateY(-4px);
            box-shadow:0 14px 35px rgba(43,31,26,.08);
        }
        .product-card img{
            width:100%;
            height:280px;
            object-fit:cover;
            background:rgba(238,220,199,.18);
        }
        .product-meta{
            padding:14px;
            display:flex;
            flex-direction:column;
            justify-content:space-between;
            height: calc(560px - 280px);
        }
        .product-name{
            font-weight:900;
            font-size:14px;
            margin:0 0 6px;
            text-transform:none;
        }
        .product-desc{
            color:var(--muted);
            font-weight:550;
            font-size:13px;
            margin:0 0 10px;
            line-height:1.3;
            min-height:34px;
        }
        .product-price{
            font-weight:950;
            letter-spacing:-.01em;
        }
        .add-btn{
            width:100%;
            border-radius:999px;
            padding:11px 14px;
            border:1px solid rgba(238,220,199,.95);
            background:rgba(238,220,199,.35);
            color:var(--text);
            font-weight:950;
            text-decoration:none;
            display:inline-flex;
            align-items:center;
            justify-content:center;
        }
        .add-btn:hover{
            background:rgba(238,220,199,.55);
        }

        /* Footer */
        footer.anika-footer{
            border-top:1px solid rgba(238,220,199,.7);
            background:rgba(255,255,255,.4);
            padding:26px 0 40px;
        }
        footer.anika-footer input{
            border-radius:999px;
            border:1px solid rgba(238,220,199,.95);
            padding:12px 14px;
            min-width:280px;
            background:#fff;
            font-family:inherit;
            font-weight:650;
        }
        .sub-btn{
            border:none;
            border-radius:999px;
            padding:12px 16px;
            background:var(--text);
            color:#fff;
            font-weight:900;
        }

        @media (max-width: 992px){
            .hero-grid{ grid-template-columns:1fr; }
            .hero-photo{ min-height:220px; }
            .hero-copy h1{ font-size:38px; }
            .product-card{ height:520px; }
            .product-card img{ height:240px; }
            .product-meta{ height: calc(520px - 240px); }
        }
    </style>
</head>
<body class="anika">
    <nav class="navbar navbar-expand-lg navbar-light navbar-anika sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">ANIKA CLOTHING</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto align-items-center gap-2">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Products
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="index.php">All Products</a></li>
                            <li><a class="dropdown-item" href="index.php">New Arrivals</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?php if($is_logged_in): ?>
                                <img src="<?= $nav_image ?>" class="account-avatar" alt="Account avatar">
                                <span>Account</span>
                            <?php else: ?>
                                <i class="bi bi-person-circle"></i>
                                <span>Account</span>
                            <?php endif; ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <?php if($is_logged_in): ?>
                                <li>
                                    <a class="dropdown-item" href="profile.php">
                                        <i class="bi bi-person me-2"></i> My Profile/History
                                    </a>
                                </li>
                                <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                                    <li>
                                        <a class="dropdown-item" href="admin/admin_dashboard.php">
                                            <i class="bi bi-shield-lock me-2"></i> Admin Panel
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="logout.php">
                                        <i class="bi bi-box-arrow-left me-2"></i> Logout Account
                                    </a>
                                </li>
                            <?php else: ?>
                                <li>
                                    <a class="dropdown-item" href="login.php">
                                        <i class="bi bi-box-arrow-in-right me-2"></i> Login
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </li>
                </ul>

                <a href="javascript:void(0)" onclick="checkCart()" class="btn cart-btn position-relative px-3 ms-lg-3">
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

    <section class="hero">
        <div class="hero-card">
            <div class="hero-grid">
                <div class="hero-photo" aria-hidden="true"></div>
                <div class="hero-copy">
                    <h1>Discover Your Next Favorite Fit</h1>
                    <p>Minimal, modern essentials with a nude-and-cream aesthetic. Clean styling, studio-quality lighting, and easy shopping.</p>
                    <div class="d-flex flex-wrap gap-3">
                        <a class="btn-anika-primary" href="index.php">Shop New Arrivals</a>
                        <a class="btn-anika-ghost" href="index.php#products">Explore Products</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="products">
        <div class="store-wrap">
            <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-pill px-4" role="alert">
                    <i class="bi bi-check-circle me-2"></i> Item added to cart successfully!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif(isset($_GET['status']) && $_GET['status'] == 'invalid-product'): ?>
                <div class="alert alert-warning alert-dismissible fade show rounded-pill px-4" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i> Invalid product selected.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h2 class="section-title">Featured Products</h2>
                    <p class="mb-0" style="color: var(--muted); font-weight:600;">Premium Quality Jeans for your lifestyle</p>
                </div>
            </div>
            
            <div class="row g-4">
                <?php 
                    $query = "SELECT * FROM products";
                    $result = mysqli_query($conn, $query);

                    if(mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="col-12 col-md-6 col-lg-3">
                    <div class="product-card">
                        <?php $product_image = !empty($row['image']) ? 'assets/' . rawurlencode($row['image']) : 'https://placehold.co/600x800?text=No+Image'; ?>
                        <img src="<?= $product_image ?>" alt="<?= htmlspecialchars($row['name']) ?>" onerror="this.src='https://placehold.co/600x800?text=No+Image'">
                        <div class="product-meta text-center">
                            <div>
                                <div class="product-name"><?= htmlspecialchars($row['name']) ?></div>
                                <div class="product-desc"><?= htmlspecialchars($row['description']) ?></div>
                                <div class="product-price">₱<?= number_format($row['price'], 2) ?></div>
                            </div>

                            <a href="add_to_cart.php?id=<?= (int)$row['id'] ?>" class="add-btn"
                               onclick="<?= !$is_logged_in ? "alert('Please login first to add items to your cart.'); return false;" : "" ?>">
                               Add to Cart
                            </a>
                        </div>
                    </div>
                </div>
                <?php
                        }
                    } else {
                        echo "<div class='col-12'><p class='text-center py-5'>No products found.</p></div>";
                    }
                ?>
            </div>
        </div>
    </section>

    <footer class="anika-footer">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                <div class="fw-bold" style="font-weight:900;">Anika Clothing</div>
                <form class="d-flex gap-3 align-items-center flex-wrap" action="#" method="POST" onsubmit="return false;">
                    <input type="email" placeholder="Email address" required aria-label="Email address">
                    <button type="submit" class="sub-btn">Subscribe</button>
                </form>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    function checkCart() {
        // Mukuha og value gikan sa PHP $cart_count
        let count = <?= (int)$cart_count ?>;
        
        if (count === 0) {
            alert("Your cart is empty! Please add items first.");
        } else {
            window.location.href = 'cart.php';
        }
    }
    </script>
</body>
</html>