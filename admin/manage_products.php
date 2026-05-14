<?php
session_start();
require_once 'auth_check.php'; // Ensure only you (admin) are here
require_once '../config/db.php';

// Fetch all products with their category name using a JOIN
$query = "SELECT p.*, c.name as category_name 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          ORDER BY p.created_at DESC";
$products = $pdo->query($query)->fetchAll();

// We will use a simplified header for the admin area
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products | TechStore Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .product-img { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
        .table-card { border: none; border-radius: 15px; overflow: hidden; }
    </style>
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-boxes-stacked me-2"></i>Product Inventory</h2>
        <div>
            <a href="index.php" class="btn btn-outline-secondary me-2">Dashboard</a>
            <a href="add_product.php" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Add New Product</a>
        </div>
    </div>

    <div class="card table-card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="ps-4">Image</th>
                        <th>Product Details</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                    <tr>
                        <td class="ps-4">
                            <img src="../assets/products/<?php echo htmlspecialchars($p['image']); ?>" class="product-img shadow-sm">
                        </td>
                        <td>
                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($p['title']); ?></div>
                            <small class="text-muted">ID: #<?php echo $p['id']; ?></small>
                        </td>
                        <td>
                            <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-3">
                                <?php echo htmlspecialchars($p['category_name'] ?? 'Uncategorized'); ?>
                            </span>
                        </td>
                        <td class="fw-bold">$<?php echo number_format($p['price'], 2); ?></td>
                        <td>
                            <?php if ($p['stock'] <= 5): ?>
                                <span class="text-danger fw-bold"><i class="fa-solid fa-triangle-exclamation me-1"></i><?php echo $p['stock']; ?></span>
                            <?php else: ?>
                                <span class="text-success"><?php echo $p['stock']; ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="edit_product.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-primary" title="Update">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <a href="delete_product.php?id=<?php echo $p['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger" 
                                   onclick="return confirm('Are you sure you want to delete this product?');" title="Delete">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>