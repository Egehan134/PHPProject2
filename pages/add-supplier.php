<?php
/**
 * ===============================================
 * Add New Supplier Page
 * Member 3: Suppliers CRUD
 * ===============================================
 * 
 * This page allows users to add a new supplier.
 * The form collects supplier contact and company information.
 */

// Include database connection and session check
require_once '../config/db.php';
require_once '../includes/session-check.php';

// Set page title
$pageTitle = 'Add Supplier - Warehouse & Inventory Management System';

// Initialize variables
$error_message = '';
$success_message = '';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get and trim form inputs
    $company_name = trim($_POST['company_name'] ?? '');
    $contact_name = trim($_POST['contact_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');
    
    // Validate form inputs
    if (empty($company_name)) {
        $error_message = 'Company name is required.';
    } elseif (empty($contact_name)) {
        $error_message = 'Contact person name is required.';
    } elseif (empty($phone)) {
        $error_message = 'Phone number is required.';
    } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } else {
        try {
            // Prepare INSERT statement to add new supplier
            $stmt = $pdo->prepare("
                INSERT INTO suppliers 
                (company_name, contact_name, phone, email, address)
                VALUES (?, ?, ?, ?, ?)
            ");
            
            // Execute with form data
            $stmt->execute([
                $company_name,
                $contact_name,
                $phone,
                $email,
                $address
            ]);
            
            // Redirect to suppliers page with success message
            header("Location: suppliers.php?success=added");
            exit();
            
        } catch (PDOException $e) {
            $error_message = "Database error: " . $e->getMessage();
        }
    }
}

// Include page header and sidebar
require_once '../includes/header.php';
require_once '../includes/sidebar.php';
?>

<!-- Add Supplier Form Content -->
<div class="container-fluid">
    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="display-6">
            <i class="bi bi-plus-circle"></i> Add New Supplier
        </h1>
        <p class="text-muted">Add a new supplier to your supplier network</p>
    </div>

    <!-- Display Error Message -->
    <?php if (!empty($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle"></i>
            <?php echo htmlspecialchars($error_message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Add Supplier Form -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Supplier Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="" class="needs-validation" novalidate>
                        
                        <!-- Company Name Field -->
                        <div class="mb-3">
                            <label for="company_name" class="form-label">
                                <i class="bi bi-shop"></i> Company Name
                            </label>
                            <input type="text" class="form-control" id="company_name" 
                                   name="company_name" placeholder="e.g., Global Supplies Inc" 
                                   required>
                            <div class="invalid-feedback">
                                Company name is required.
                            </div>
                        </div>

                        <!-- Contact Person Name Field -->
                        <div class="mb-3">
                            <label for="contact_name" class="form-label">
                                <i class="bi bi-person"></i> Contact Person
                            </label>
                            <input type="text" class="form-control" id="contact_name" 
                                   name="contact_name" placeholder="e.g., John Smith" 
                                   required>
                            <div class="invalid-feedback">
                                Contact person name is required.
                            </div>
                        </div>

                        <!-- Phone Number Field -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    <i class="bi bi-telephone"></i> Phone Number
                                </label>
                                <input type="tel" class="form-control" id="phone" 
                                       name="phone" placeholder="e.g., 555-0101" 
                                       required>
                                <div class="invalid-feedback">
                                    Phone number is required.
                                </div>
                            </div>

                            <!-- Email Address Field -->
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope"></i> Email Address
                                </label>
                                <input type="email" class="form-control" id="email" 
                                       name="email" placeholder="e.g., contact@company.com">
                                <small class="text-muted">Optional</small>
                                <div class="invalid-feedback">
                                    Please enter a valid email address.
                                </div>
                            </div>
                        </div>

                        <!-- Address Field -->
                        <div class="mb-3">
                            <label for="address" class="form-label">
                                <i class="bi bi-geo-alt"></i> Address
                            </label>
                            <textarea class="form-control" id="address" name="address" 
                                      rows="3" placeholder="e.g., 123 Business Ave, City, State">
                            </textarea>
                            <small class="text-muted">Optional</small>
                        </div>

                        <!-- Form Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-plus-circle"></i> Add Supplier
                            </button>
                            <a href="suppliers.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="col-lg-4">
            <div class="card bg-light">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Help</h5>
                </div>
                <div class="card-body">
                    <h6>Supplier Fields:</h6>
                    <ul class="small">
                        <li><strong>Company Name:</strong> Official name of the supplier company</li>
                        <li><strong>Contact Person:</strong> Name of the primary contact at the company</li>
                        <li><strong>Phone Number:</strong> Contact phone number</li>
                        <li><strong>Email Address:</strong> Contact email (optional)</li>
                        <li><strong>Address:</strong> Physical address (optional)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include page footer
require_once '../includes/footer.php';
?>
