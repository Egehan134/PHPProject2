<?php
/**
 * ===============================================
 * Delete Product Page
 * Member 2: Products CRUD
 * ===============================================
 * 
 * This page handles deletion of a product.
 * It uses prepared statements to safely delete from the database.
 */

// Include database connection and session check
require_once '../config/db.php';
require_once '../includes/session-check.php';

// Initialize variables
$product_id = intval($_GET['id'] ?? 0);
$error_message = '';

// Validate product ID
if ($product_id <= 0) {
    die("Invalid product ID.");
}

try {
    // First, fetch the product to confirm it exists
    $stmt = $pdo->prepare("SELECT product_name FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Check if product exists
    if (!$product) {
        die("Product not found.");
    }
    
    // Prepare DELETE statement to safely remove the product
    // The foreign key constraint will handle any related data
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    
    // Redirect back to products list with success message
    header("Location: products.php?success=deleted");
    exit();
    
} catch (PDOException $e) {
    // Handle database errors
    die("Error deleting product: " . $e->getMessage());
}
?>
