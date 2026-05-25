# B2B Smart Warehouse and Inventory Management System

## 📚 Project Overview

This is a university-level B2B Smart Warehouse and Inventory Management System built with **Vanilla PHP** and **Bootstrap 5**. The system helps manage products, suppliers, and users with a simple yet effective interface.

**Technology Stack:**
- Backend: PHP 7.4+
- Database: MySQL/MariaDB
- Frontend: HTML5, Bootstrap 5 CDN, JavaScript
- Security: PDO with Prepared Statements

---

## 📁 Project Structure

```
PHPProject2/
│
├── config/
│   └── db.php                    # Database configuration and connection
│
├── includes/
│   ├── header.php                # HTML header and navigation bar
│   ├── footer.php                # HTML footer and closing tags
│   ├── sidebar.php               # Sidebar navigation menu
│   └── session-check.php         # Session verification for protected pages
│
├── assets/
│   ├── css/
│   │   └── style.css             # Custom CSS styling
│   └── js/
│       └── main.js               # JavaScript for interactive features
│
├── pages/
│   ├── index.php                 # Dashboard with low stock alerts
│   ├── login.php                 # User authentication page
│   ├── logout.php                # User logout handler
│   ├── products.php              # List all products
│   ├── add-product.php           # Add new product form
│   ├── edit-product.php          # Edit product form
│   ├── delete-product.php        # Delete product handler
│   ├── suppliers.php             # List all suppliers
│   ├── add-supplier.php          # Add new supplier form
│   ├── edit-supplier.php         # Edit supplier form
│   └── delete-supplier.php       # Delete supplier handler
│
├── database/
│   └── schema.sql                # MySQL database schema
│
└── README.md                      # This file
```

---

## 🗄️ Database Schema

### Tables

#### users
```sql
- id (PRIMARY KEY)
- name (VARCHAR 100)
- email (VARCHAR 100, UNIQUE)
- password (VARCHAR 255, hashed)
- role (ENUM: 'admin', 'staff')
- created_at (TIMESTAMP)
```

#### suppliers
```sql
- id (PRIMARY KEY)
- company_name (VARCHAR 150)
- contact_name (VARCHAR 100)
- phone (VARCHAR 20)
- email (VARCHAR 100)
- address (VARCHAR 255)
- created_at (TIMESTAMP)
```

#### products
```sql
- id (PRIMARY KEY)
- product_name (VARCHAR 150)
- stock_quantity (INT)
- critical_level (INT)
- supplier_id (FOREIGN KEY)
- price (DECIMAL 10,2)
- description (TEXT)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

---

## 🚀 Setup Instructions

### Step 1: Database Setup

1. Open **phpMyAdmin** or MySQL client
2. Create a new database:
   ```sql
   CREATE DATABASE warehouse_inventory;
   ```
3. Import the schema:
   - Open `database/schema.sql` in phpMyAdmin
   - OR copy and paste the SQL content into your MySQL client
4. Verify tables and data are created

### Step 2: Web Server Setup

1. Copy the entire `PHPProject2` folder to your web server root:
   - **Windows (XAMPP):** `C:\xampp\htdocs\PHPProject2`
   - **Linux (Apache):** `/var/www/html/PHPProject2`

2. Ensure your web server is running:
   - XAMPP, WAMP, or LAMP

### Step 3: Database Configuration

1. Edit `config/db.php`
2. Update credentials if needed:
   ```php
   define('DB_HOST', 'localhost');    // Your host
   define('DB_NAME', 'warehouse_inventory');
   define('DB_USER', 'root');         // Your username
   define('DB_PASS', '');             // Your password
   ```

### Step 4: Access the Application

1. Open your browser
2. Navigate to: `http://localhost/PHPProject2/pages/login.php`

---

## 🔐 Demo Login Credentials

| Role  | Email                    | Password |
|-------|--------------------------|----------|
| Admin | admin@warehouse.com      | password |
| Staff | staff@warehouse.com      | staff    |

> ⚠️ **IMPORTANT:** Change these credentials before deployment to production!

---

## 👥 Team Member Tasks Distribution

### Member 1: Interface and Templates
**Files Created:**
- `includes/header.php` - Top navigation bar
- `includes/footer.php` - Footer and closing HTML
- `includes/sidebar.php` - Side navigation menu
- `assets/css/style.css` - Custom styling
- `assets/js/main.js` - Interactive JavaScript

**Responsibilities:**
- Design consistent HTML structure
- Create responsive Bootstrap components
- Style application using CSS
- Add interactive features with JavaScript

---

### Member 2: Products CRUD
**Files Created:**
- `pages/products.php` - Display all products in table
- `pages/add-product.php` - Form to add new products
- `pages/edit-product.php` - Form to edit existing products
- `pages/delete-product.php` - Delete product handler

**Responsibilities:**
- Implement product listing with proper formatting
- Create product addition form with validation
- Implement product editing functionality
- Handle product deletion with confirmation
- Fetch suppliers dynamically for dropdown

---

### Member 3: Suppliers CRUD
**Files Created:**
- `pages/suppliers.php` - Display all suppliers in table
- `pages/add-supplier.php` - Form to add new suppliers
- `pages/edit-supplier.php` - Form to edit existing suppliers
- `pages/delete-supplier.php` - Delete supplier handler

**Responsibilities:**
- Implement supplier listing with contact information
- Create supplier addition form with validation
- Implement supplier editing functionality
- Handle supplier deletion with safety checks
- Prevent deletion if products reference the supplier

---

### Member 4: System & Session Management
**Files Created:**
- `config/db.php` - Database connection and PDO setup
- `includes/session-check.php` - Session verification functions
- `pages/login.php` - User authentication form
- `pages/logout.php` - Session destruction handler
- `pages/index.php` - Dashboard with low stock alerts

**Responsibilities:**
- Configure secure database connections
- Implement session management
- Create login form with credential verification
- Display dashboard with inventory statistics
- Show red warning alerts for products below critical stock levels
- Enforce role-based access control (Admin vs Staff)

---

## 🔒 Security Features

### SQL Injection Prevention
- All database queries use **PDO Prepared Statements**
- User inputs are never directly inserted into SQL

### XSS Prevention
- All user outputs use `htmlspecialchars()` function
- Prevents malicious script injection

### Session Management
- Sessions verified on protected pages
- Automatic redirect to login if not authenticated
- Secure password hashing with `password_verify()`

### Role-Based Access Control
- Admin and Staff roles with different privileges
- Functions to check user role before showing options

---

## 📝 Code Quality Standards

### Comments
- Every file has a header comment explaining its purpose
- Complex logic includes inline comments
- All functions have documentation comments

### Variable Naming
- Descriptive variable names in English
- Consistent naming convention (snake_case for variables, camelCase for functions)
- No abbreviations that reduce readability

### Error Handling
- Try-catch blocks for database operations
- User-friendly error messages
- Server logs for debugging

### Validation
- Form input validation on both client and server side
- Minimum/maximum length checks
- Email and phone format validation

---

## 🔧 Common Operations

### Adding a New Page

1. Create file in `pages/` directory
2. Include at the top:
   ```php
   require_once '../config/db.php';
   require_once '../includes/session-check.php';
   ```
3. Include header and sidebar:
   ```php
   require_once '../includes/header.php';
   require_once '../includes/sidebar.php';
   ```
4. Include footer at bottom:
   ```php
   require_once '../includes/footer.php';
   ```

### Adding a Database Query

Use prepared statements:
```php
$stmt = $pdo->prepare("SELECT * FROM table WHERE id = ?");
$stmt->execute([$id]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);
```

### Displaying Messages

Success message:
```php
<div class="alert alert-success">Operation successful!</div>
```

Error message:
```php
<div class="alert alert-danger">Error occurred!</div>
```

---

## 🐛 Troubleshooting

### Database Connection Failed
- Check `DB_HOST`, `DB_USER`, `DB_PASS` in `config/db.php`
- Ensure MySQL server is running
- Verify database `warehouse_inventory` exists

### Login Page Blank
- Check `config/db.php` exists and is readable
- Verify database connection credentials
- Check PHP error logs

### Styling Not Applied
- Ensure internet connection (Bootstrap CDN)
- Check `assets/css/style.css` path is correct
- Clear browser cache

### Can't Delete Supplier
- Products are linked to this supplier
- Delete associated products first
- Then delete the supplier

---

## 📊 Sample Data

The database schema includes sample data:
- 2 Users (Admin and Staff)
- 3 Suppliers (Global Supplies Inc, Tech Parts Ltd, Quality Goods Co)
- 5 Products with varying stock levels

Some products have low stock to demonstrate the alert system on the dashboard.

---

## 🎯 Features

✅ User Authentication (Login/Logout)  
✅ Dashboard with Low Stock Alerts  
✅ Product Management (Create, Read, Update, Delete)  
✅ Supplier Management (Create, Read, Update, Delete)  
✅ Role-Based Access Control (Admin/Staff)  
✅ Responsive Design (Mobile & Desktop)  
✅ Real-time Stock Status Indicators  
✅ SQL Injection Protection (PDO)  
✅ Session Management  
✅ Form Validation  

---

## 📚 Learning Outcomes

This project demonstrates:
- PHP backend development
- MySQL database design and queries
- PDO prepared statements for security
- HTML5 semantic markup
- Bootstrap responsive framework
- Session and authentication management
- Form validation and error handling
- Clean code structure and documentation

---

## 🤝 Contributing

Each team member should:
1. Work on their assigned files only
2. Follow the coding standards provided
3. Add meaningful comments
4. Test their code thoroughly
5. Communicate any issues to the team

---

## 📄 License

This is a university project for educational purposes.

---

## 👨‍💻 Support

For issues or questions about the code:
1. Check the troubleshooting section
2. Review comments in the relevant PHP files
3. Check MySQL database schema
4. Ensure all files are in correct directories

---

**Last Updated:** May 25, 2026  
**Version:** 1.0  
**Status:** University Project - Top Scoring Quality
