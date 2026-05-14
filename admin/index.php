<?php
session_start();

// Security Check - using the correct key we found earlier
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once '../config/db.php';

// Fetch Dynamic Stats
$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$productCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$categoryCount = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$lowStockCount = $pdo->query("SELECT COUNT(*) FROM products WHERE stock < 5")->fetchColumn();

// Fetch Recent Products (just for a "Latest Activity" table)
$recentProducts = $pdo->query("SELECT title, price, stock FROM products ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | TechStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 250px; }
        body { background-color: #f8f9fa; font-family: 'Inter', sans-serif; }
        
        /* Sidebar Styling */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            background: #212529;
            color: white;
            transition: all 0.3s;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 1rem 1.5rem;
            border-left: 4px solid transparent;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.1);
            border-left-color: #0d6efd;
        }
        
        /* Content Area */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem;
        }
        
        .stat-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); }
        
        .icon-shape {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }
    </style>
</head>
<body>
<?php
// Query 1: Products per Category (for Bar Chart)
$catStats = $pdo->query("SELECT c.name, COUNT(p.id) as total 
                         FROM categories c 
                         LEFT JOIN products p ON c.id = p.category_id 
                         GROUP BY c.id")->fetchAll();

$catLabels = [];
$catCounts = [];
foreach($catStats as $stat) {
    $catLabels[] = $stat['name'];
    $catCounts[] = $stat['total'];
}

// Query 2: Stock Status (for Pie Chart)
$inStock = $pdo->query("SELECT COUNT(*) FROM products WHERE stock > 0")->fetchColumn();
$outOfStock = $pdo->query("SELECT COUNT(*) FROM products WHERE stock <= 0")->fetchColumn();

?>

<!-- Sidebar -->
<div class="sidebar">
    <div class="p-4">
        <h4 class="fw-bold"><i class="fa-solid fa-microchip me-2 text-primary"></i>Tech<span class="text-primary">Admin</span></h4>
    </div>
    <nav class="nav flex-column">
        <a class="nav-link active" href="index.php"><i class="fa-solid fa-chart-line me-2"></i> Dashboard</a>
        <a class="nav-link" href="manage_categories.php"><i class="fa-solid fa-layer-group me-2"></i> Categories</a>
        <a class="nav-link" href="manage_users.php"><i class="fa-solid fa-users me-2"></i> Users</a>
        <hr class="mx-3 opacity-25">
        <a class="nav-link text-info" href="../index.php"><i class="fa-solid fa-eye me-2"></i> View Shop</a>
        <a class="nav-link text-danger" href="../logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
    </nav>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Dashboard Overview</h2>
            <p class="text-muted">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>.</p>
        </div>
        <div class="text-muted small">
            <i class="fa-regular fa-calendar me-1"></i> <?php echo date('l, F jS'); ?>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-shape bg-primary text-white me-3 shadow-sm"><i class="fa-solid fa-users"></i></div>
                    <div>
                        <h6 class="text-muted mb-0">Total Users</h6>
                        <h3 class="fw-bold mb-0"><?php echo $userCount; ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-shape bg-success text-white me-3 shadow-sm"><i class="fa-solid fa-laptop"></i></div>
                    <div>
                        <h6 class="text-muted mb-0">Products</h6>
                        <h3 class="fw-bold mb-0"><?php echo $productCount; ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-shape bg-warning text-dark me-3 shadow-sm"><i class="fa-solid fa-tags"></i></div>
                    <div>
                        <h6 class="text-muted mb-0">Categories</h6>
                        <h3 class="fw-bold mb-0"><?php echo $categoryCount; ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="icon-shape bg-danger text-white me-3 shadow-sm"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    <div>
                        <h6 class="text-muted mb-0">Low Stock</h6>
                        <h3 class="fw-bold mb-0"><?php echo $lowStockCount; ?></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Statistics Graphs -->
<div class="row mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-4">Inventory by Category</h5>
            <canvas id="categoryChart" style="max-height: 300px;"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h5 class="fw-bold mb-4">Stock Availability</h5>
            <canvas id="stockPieChart" style="max-height: 300px;"></canvas>
        </div>
    </div>
</div>

<!-- Load Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Bar Chart: Products per Category
const ctxBar = document.getElementById('categoryChart').getContext('2d');
new Chart(ctxBar, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($catLabels); ?>,
        datasets: [{
            label: 'Number of Products',
            data: <?php echo json_encode($catCounts); ?>,
            backgroundColor: '#0d6efd',
            borderRadius: 8
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});

// Pie Chart: Stock Availability
const ctxPie = document.getElementById('stockPieChart').getContext('2d');
new Chart(ctxPie, {
    type: 'doughnut',
    data: {
        labels: ['In Stock', 'Out of Stock'],
        datasets: [{
            data: [<?php echo $inStock; ?>, <?php echo $outOfStock; ?>],
            backgroundColor: ['#198754', '#dc3545'],
            hoverOffset: 4
        }]
    },
    options: { responsive: true }
});
</script>
    <!-- Activity Section -->
    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="fw-bold mb-0">Recently Added Products</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Product</th>
                                    <th>Price</th>
                                    <th>Stock</th>
                                    <th class="text-end pe-4">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recentProducts as $rp): ?>
                                <tr>
                                    <td class="ps-4 fw-medium"><?php echo htmlspecialchars($rp['title']); ?></td>
                                    <td>$<?php echo number_format($rp['price'], 2); ?></td>
                                    <td><?php echo $rp['stock']; ?></td>
                                    <td class="text-end pe-4">
                                        <span class="badge rounded-pill <?php echo ($rp['stock'] > 0) ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger'; ?>">
                                            <?php echo ($rp['stock'] > 0) ? 'Active' : 'Out of Stock'; ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Quick Actions</h5>
                <a href="add_product.php" class="btn btn-primary w-100 mb-2 py-2 rounded-3"><i class="fa-solid fa-plus me-2"></i> Add New Product</a>
                <a href="manage_categories.php" class="btn btn-outline-secondary w-100 mb-2 py-2 rounded-3"><i class="fa-solid fa-folder-plus me-2"></i> Manage Categories</a>
                <a href="export_sales.php" class="btn btn-outline-dark w-100 py-2 rounded-3"><i class="fa-solid fa-download me-2"></i> Export Sales Report</a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>