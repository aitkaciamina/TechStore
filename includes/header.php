<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/db_fetch.php';

// Calculate total items for the red badge
$cart_count = 0;
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cart_count += $item['quantity'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechStore | Modern E-Commerce</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .navbar-brand { font-weight: bold; letter-spacing: 1px; }
        .nav-link:hover { color: #0d6efd !important; }
        .cart-count { font-size: 0.7rem; vertical-align: top; }
        .sticky-top { z-index: 1020; }
        /* Fix for dropdown hover/visibility */
        .dropdown-item:active { background-color: #0d6efd; }
        /* Enable Hover for Dropdowns */
        @media (min-width: 992px) {
    .nav-item.dropdown:hover .dropdown-menu {
        display: block;
        margin-top: 0; /* Prevents a gap that closes the menu */
    }
}
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fa-solid fa-bag-shopping text-primary me-2"></i>TECH<span class="text-primary">STORE</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php">Shop</a></li>
                
                <!-- Categories Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="catDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Categories
                    </a>
                    <ul class="dropdown-menu border-0 shadow-sm" aria-labelledby="catDropdown">
                        <?php if(!empty($categories)): ?>
                            <?php foreach($categories as $cat): ?>
                                <li>
                                    <a class="dropdown-item" href="category.php?id=<?php echo $cat['id']; ?>">
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li><a class="dropdown-item disabled">No categories found</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
            </ul>

            <!-- Search Bar -->
            <form class="d-flex me-3" action="search.php" method="GET">
                <input class="form-control me-2" type="search" name="query" placeholder="Search..." aria-label="Search">
                <button class="btn btn-outline-primary" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>

            <!-- DYNAMIC USER ACTIONS -->
            <div class="navbar-nav align-items-center">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <span class="nav-link me-2 text-dark">Hi, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></span>
                    <a href="logout.php" class="btn btn-sm btn-outline-danger me-2">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="nav-link"><i class="fa-regular fa-user me-1"></i> Login</a>
                    <a href="signup.php" class="nav-link me-2">Sign up</a>
                <?php endif; ?>
                
                <a href="cart.php" class="nav-link position-relative">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count">
                    <?php echo $cart_count; ?>
                    </span>
                </a>
            </div>
        </div>
    </div>
</nav>
<!-- Note: The closing </body> and </html> tags should be in your footer.php -->