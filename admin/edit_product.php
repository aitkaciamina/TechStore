<?php
session_start();
require_once 'auth_check.php';
require_once '../config/db.php';

$message = "";

// 1. Validate ID
if (!isset($_GET['id'])) {
    header("Location: manage_products.php");
    exit();
}

$id = (int)$_GET['id'];

// 2. Fetch Current Product Data
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: manage_products.php");
    exit();
}

// 3. Fetch Categories for Dropdown
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

// 4. Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];
    $image_name = $product['image']; // Default to current image

    // If a new image is uploaded
    if (!empty($_FILES['image']['name'])) {
        $upload_dir = "../assets/products/";
        $new_image_name = time() . "_" . $_FILES['image']['name'];
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $new_image_name)) {
            // Delete old image file to save space
            if (file_exists($upload_dir . $product['image'])) {
                unlink($upload_dir . $product['image']);
            }
            $image_name = $new_image_name;
        }
    }

    // Update Query
    $update = $pdo->prepare("UPDATE products SET title = ?, description = ?, price = ?, stock = ?, category_id = ?, image = ? WHERE id = ?");
    
    if ($update->execute([$title, $description, $price, $stock, $category_id, $image_name, $id])) {
        $message = "<div class='alert alert-success'>Product updated successfully!</div>";
        // Refresh local data to show changes in form
        $product['image'] = $image_name;
    } else {
        $message = "<div class='alert alert-danger'>Failed to update database.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Product | TechAdmin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 p-4 rounded-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold mb-0">Edit Product #<?php echo $id; ?></h2>
                    <a href="manage_products.php" class="btn btn-outline-secondary btn-sm rounded-pill">Cancel</a>
                </div>

                <?php echo $message; ?>

                <form action="edit_product.php?id=<?php echo $id; ?>" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Product Title</label>
                            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($product['title']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Category</label>
                            <select name="category_id" class="form-select" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $product['category_id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Price ($)</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $product['price']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Stock</label>
                            <input type="number" name="stock" class="form-control" value="<?php echo $product['stock']; ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold d-block">Current Image</label>
                        <img src="../assets/products/<?php echo $product['image']; ?>" class="img-thumbnail mb-2" style="width: 120px;">
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Leave empty to keep the current image.</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Update Product Details</button>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>