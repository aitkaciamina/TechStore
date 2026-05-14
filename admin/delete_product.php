<?php
require_once 'auth_check.php';
require_once '../config/db.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // 1. Get the image name before deleting the record
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $p = $stmt->fetch();

    if ($p) {
        // 2. Delete the physical file
        $filePath = "../assets/products/" . $p['image'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // 3. Delete from Database
        $del = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $del->execute([$id]);
    }
}

header("Location: manage_products.php");
exit();