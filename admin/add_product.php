<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
require_once 'auth_check.php';
require_once '../config/db.php';

// Fetch categories for the dropdown menu
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];
    
    // Image Upload Logic
    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $upload_dir = "../assets/products/";
    
    // Generate a unique name to prevent overwriting existing files
    $unique_image_name = time() . "_" . $image_name;

    if (move_uploaded_file($image_tmp, $upload_dir . $unique_image_name)) {
        $stmt = $pdo->prepare("INSERT INTO products (title, description, price, stock, category_id, image) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $description, $price, $stock, $category_id, $unique_image_name])) {
            $message = "<div class='alert alert-success shadow-sm'>Product added successfully!</div>";
        } else {
            $message = "<div class='alert alert-danger shadow-sm'>Database error. Could not save product.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger shadow-sm'>Failed to upload image. Check folder permissions.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product | TechAdmin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 p-4 rounded-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">Add New Product</h2>
                    <a href="manage_products.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        <i class="fa-solid fa-arrow-left me-1"></i> Back
                    </a>
                </div>

                <?php echo $message; ?>

                <form action="add_product.php" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Product Title</label>
                            <input type="text" name="title" class="form-control rounded-3" placeholder="e.g. MacBook Pro M3" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Category</label>
                            <select name="category_id" class="form-select rounded-3" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control rounded-3" rows="4" placeholder="Detail the specs here..." required></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Price ($)</label>
                            <input type="number" step="0.01" name="price" class="form-control rounded-3" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Stock Quantity</label>
                            <input type="number" name="stock" class="form-control rounded-3" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Product Image</label>
                        <input type="file" name="image" class="form-control rounded-3" accept="image/*" required>
                        <div class="form-text mt-2"><i class="fa-solid fa-circle-info me-1"></i> Files are saved to <code>assets/products/</code></div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3 shadow-sm">
                        <i class="fa-solid fa-cloud-arrow-up me-2"></i> Upload Product
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>