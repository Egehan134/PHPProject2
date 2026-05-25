/**
 * ===============================================
 * Main JavaScript File
 * Member 1: Interface and Template
 * ===============================================
 * 
 * This file contains JavaScript for interactive features.
 */

// Document ready function
document.addEventListener('DOMContentLoaded', function() {
    
    /**
     * Function to show confirmation dialog before deleting items
     * Used for delete buttons in products and suppliers pages
     */
    window.confirmDelete = function(itemName) {
        return confirm('Are you sure you want to delete: ' + itemName + '?\n\nThis action cannot be undone.');
    };

    /**
     * Function to add Bootstrap validation styling to forms
     */
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    /**
     * Function to auto-hide alert messages after 5 seconds
     */
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});

/**
 * Function to format currency for display
 * Converts number to currency format (e.g., 1000 becomes $1,000.00)
 */
function formatCurrency(value) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(value);
}

/**
 * Function to validate email format
 * Returns true if email is valid, false otherwise
 */
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Function to validate phone number format
 * Returns true if phone is valid, false otherwise
 */
function validatePhone(phone) {
    const phoneRegex = /^\d{3}-?\d{3}-?\d{4}$/;
    return phoneRegex.test(phone);
}
