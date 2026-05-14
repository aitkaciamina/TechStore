<?php
session_start();
require_once 'auth_check.php';
require_once '../config/db.php';

// 1. Fetch the data you want to export
// Since we don't have an 'orders' table yet, we will export an Inventory Report
$query = "SELECT p.id, p.title, c.name as category, p.price, p.stock 
          FROM products p 
          LEFT JOIN categories c ON p.category_id = c.id 
          ORDER BY p.id ASC";
$stmt = $pdo->query($query);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 2. Set the filename with the current date
$filename = "TechStore_Inventory_" . date('Y-m-d') . ".csv";

// 3. Set headers to force download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

// 4. Open the "output" stream
$output = fopen('php://output', 'w');

// 5. Set the column headers for the CSV
fputcsv($output, array('ID', 'Product Name', 'Category', 'Price ($)', 'Stock Quantity'));

// 6. Loop through the database data and add it to the CSV
if (count($data) > 0) {
    foreach ($data as $row) {
        fputcsv($output, $row);
    }
}

fclose($output);
exit();