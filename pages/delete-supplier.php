<?php
/**
 * ===============================================
 * Delete Supplier Page
 * Member 3: Suppliers CRUD
 * ===============================================
 * 
 * This page handles deletion of a supplier.
 * It uses prepared statements to safely delete from the database.
 * Note: Due to foreign key constraints, ensure no products reference this supplier.
 */

// Include database connection and session check
require_once '../config/db.php';
require_once '../includes/session-check.php';

// Initialize variables
$supplier_id = intval($_GET['id'] ?? 0);
$error_message = '';

// Validate supplier ID
if ($supplier_id <= 0) {
    die("Invalid supplier ID.");
}

try {
    // First, check if this supplier is referenced by any products
    $stmt = $pdo->prepare("SELECT COUNT(*) as product_count FROM products WHERE supplier_id = ?");
    $stmt->execute([$supplier_id]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result['product_count'] > 0) {
        // Supplier has products, cannot delete due to foreign key constraint
        header("Location: suppliers.php?error=Cannot delete supplier with associated products");
        exit();
    }
    
    // Fetch the supplier to confirm it exists
    $stmt = $pdo->prepare("SELECT company_name FROM suppliers WHERE id = ?");
    $stmt->execute([$supplier_id]);
    $supplier = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Check if supplier exists
    if (!$supplier) {
        die("Supplier not found.");
    }
    
    // Prepare DELETE statement to safely remove the supplier
    $stmt = $pdo->prepare("DELETE FROM suppliers WHERE id = ?");
    $stmt->execute([$supplier_id]);
    
    // Redirect back to suppliers list with success message
    header("Location: suppliers.php?success=deleted");
    exit();
    
} catch (PDOException $e) {
    // Handle database errors
    die("Error deleting supplier: " . $e->getMessage());
}
?>
