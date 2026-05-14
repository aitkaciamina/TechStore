<?php
session_start();
require_once 'auth_check.php';
require_once '../config/db.php';

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage_categories.php?msg=deleted");
    exit();
}

// Fetch all categories
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

// Check if we are in "Edit Mode"
$edit_cat = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $edit_cat = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Categories | TechStore Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-layer-group me-2 text-primary"></i>Categories</h2>
        <a href="index.php" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>

    <div class="row">
        <!-- FORM COLUMN: Add or Edit -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 p-4">
                <h4 class="fw-bold mb-3"><?php echo $edit_cat ? 'Edit Category' : 'Add New Category'; ?></h4>
                <form action="process_category.php" method="POST">
                    <?php if ($edit_cat): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_cat['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Category Name</label>
                        <input type="text" name="name" class="form-control" 
                               value="<?php echo $edit_cat ? htmlspecialchars($edit_cat['name']) : ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?php echo $edit_cat ? htmlspecialchars($edit_cat['description']) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" name="<?php echo $edit_cat ? 'update' : 'add'; ?>" class="btn btn-primary w-100">
                        <?php echo $edit_cat ? 'Update Category' : 'Create Category'; ?>
                    </button>
                    
                    <?php if ($edit_cat): ?>
                        <a href="manage_categories.php" class="btn btn-link w-100 mt-2 text-decoration-none text-muted">Cancel Edit</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- TABLE COLUMN: View All -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Name</th>
                                <th>Description</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $cat): ?>
                            <tr>
                                <td class="ps-4 fw-bold"><?php echo htmlspecialchars($cat['name']); ?></td>
                                <td class="text-muted small"><?php echo htmlspecialchars($cat['description']); ?></td>
                                <td class="text-end pe-4">
                                    <a href="manage_categories.php?edit=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-primary border-0 me-2">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="manage_categories.php?delete=<?php echo $cat['id']; ?>" 
                                       class="btn btn-sm btn-outline-danger border-0"
                                       onclick="return confirm('Deleting this category might affect products linked to it. Continue?');">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>