<?php
/**
 * ===============================================
 * Suppliers List Page
 * Member 3: Suppliers CRUD
 * ===============================================
 * 
 * This page displays all suppliers in a table format.
 * Users can view, edit, and delete suppliers from this page.
 */

// Include database connection and session check
require_once '../config/db.php';
require_once '../includes/session-check.php';

// Set page title
$pageTitle = 'Suppliers - Warehouse & Inventory Management System';

// Initialize variables
$suppliers = [];
$error_message = '';
$success_message = '';

// Check for success/error messages from form submission
if (isset($_GET['success'])) {
    $success_message = 'Supplier ' . htmlspecialchars($_GET['success']) . ' successfully!';
}
if (isset($_GET['error'])) {
    $error_message = 'Error: ' . htmlspecialchars($_GET['error']);
}

try {
    // Prepare SQL query to fetch all suppliers
    $stmt = $pdo->prepare("
        SELECT 
            id,
            company_name,
            contact_name,
            phone,
            email,
            address,
            created_at
        FROM suppliers
        ORDER BY company_name ASC
    ");
    
    // Execute the prepared statement
    $stmt->execute();
    
    // Fetch all suppliers as associative array
    $suppliers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // Handle database errors
    $error_message = "Error retrieving suppliers: " . $e->getMessage();
}

// Include page header and sidebar
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- Suppliers List Content -->
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="display-6">
                <i class="bi bi-shop"></i> Suppliers Management
            </h1>
            <p class="text-muted">View and manage all suppliers</p>
        </div>
        <!-- Add New Supplier Button -->
        <a href="add-supplier.php" class="btn btn-success btn-lg">
            <i class="bi bi-plus-circle"></i> Add New Supplier
        </a>
    </div>

    <!-- Display Success Message -->
    <?php if (!empty($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i>
            <?php echo $success_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Display Error Message -->
    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle"></i>
            <?php echo $error_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Suppliers Table -->
    <?php if (count($suppliers) > 0): ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <!-- Table Header -->
                <thead class="table-light">
                    <tr>
                        <th><i class="bi bi-hash"></i> ID</th>
                        <th><i class="bi bi-shop"></i> Company Name</th>
                        <th><i class="bi bi-person"></i> Contact Person</th>
                        <th><i class="bi bi-telephone"></i> Phone</th>
                        <th><i class="bi bi-envelope"></i> Email</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                
                <!-- Table Body -->
                <tbody>
                    <?php foreach ($suppliers as $supplier): ?>
                        <tr>
                            <!-- Supplier ID -->
                            <td>
                                <strong>#<?php echo $supplier['id']; ?></strong>
                            </td>
                            
                            <!-- Company Name -->
                            <td>
                                <strong><?php echo htmlspecialchars($supplier['company_name']); ?></strong>
                            </td>
                            
                            <!-- Contact Person Name -->
                            <td>
                                <?php echo htmlspecialchars($supplier['contact_name']); ?>
                            </td>
                            
                            <!-- Phone Number -->
                            <td>
                                <a href="tel:<?php echo htmlspecialchars($supplier['phone']); ?>">
                                    <?php echo htmlspecialchars($supplier['phone']); ?>
                                </a>
                            </td>
                            
                            <!-- Email Address -->
                            <td>
                                <?php if (!empty($supplier['email'])): ?>
                                    <a href="mailto:<?php echo htmlspecialchars($supplier['email']); ?>">
                                        <?php echo htmlspecialchars($supplier['email']); ?>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </td>
                            
                            <!-- Address -->
                            <td>
                                <small class="text-muted">
                                    <?php echo htmlspecialchars($supplier['address'] ?? 'N/A'); ?>
                                </small>
                            </td>
                            
                            <!-- Action Buttons -->
                            <td class="action-buttons">
                                <!-- Edit Button -->
                                <a href="edit-supplier.php?id=<?php echo $supplier['id']; ?>" 
                                   class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                
                                <!-- Delete Button -->
                                <a href="delete-supplier.php?id=<?php echo $supplier['id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirmDelete('<?php echo htmlspecialchars($supplier['company_name']); ?>');">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <!-- No Suppliers Message -->
        <div class="alert alert-info" role="alert">
            <i class="bi bi-info-circle"></i>
            <strong>No suppliers found.</strong> 
            <a href="add-supplier.php">Add your first supplier</a>
        </div>
    <?php endif; ?>
</div>

<?php
// Include page footer
require_once '../includes/footer.php';
?>
