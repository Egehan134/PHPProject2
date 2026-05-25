# 🎯 MEMBER TASK CARDS
## B2B Smart Warehouse & Inventory Management System

---

# 👤 MEMBER 1: Interface and Templates

## Your Assignment
You are responsible for the **user interface, design, and interactive features** of the entire application.

## Files You Created (5 files)

### 1️⃣ `includes/header.php`
- Navigation bar at top of all pages
- Logo and branding
- User info display (name, role)
- Logout button
- Bootstrap CDN links

**Location:** Every page includes this at the top

### 2️⃣ `includes/footer.php`
- Footer content
- HTML closing tags
- Bootstrap JavaScript
- Main JavaScript file inclusion

**Location:** Every page includes this at the bottom

### 3️⃣ `includes/sidebar.php`
- Left sidebar navigation menu
- Dashboard, Products, Suppliers links
- Admin-only section
- Active page highlighting

**Location:** Every page with content includes this

### 4️⃣ `assets/css/style.css`
- All custom CSS styling
- Button styles, colors, fonts
- Table styling
- Form styling
- Alert styling
- Responsive design

**How to Modify:** Edit colors, fonts, spacing here

### 5️⃣ `assets/js/main.js`
- JavaScript functions used on all pages
- Delete confirmations
- Form validations
- Alert auto-hide
- Utility functions

## Key Responsibilities

✅ **Styling:** All pages look consistent and professional  
✅ **Responsive Design:** Works on mobile and desktop  
✅ **Navigation:** All links work and highlight correctly  
✅ **User Experience:** Clean, intuitive interface  
✅ **Performance:** CSS and JS load quickly  

## Testing Your Work

1. Open `http://localhost/PHPProject2/pages/login.php`
2. Login with admin@warehouse.com / password
3. Check:
   - Header displays correctly
   - Sidebar menu visible
   - Footer at bottom
   - Styling looks professional
   - Active menu item highlighted
   - Colors consistent throughout
   - Mobile responsive (use Dev Tools F12)

## Modifications You Can Make

- Change colors in `style.css`
- Adjust font sizes
- Modify button styles
- Add animations
- Update logo/branding
- Adjust spacing/padding
- Add hover effects

## Tips for Success

- Test all pages (Dashboard, Products, Suppliers)
- Check mobile layout (resize to 480px, 768px)
- Verify Bootstrap CDN loads (needs internet)
- Keep CSS organized with comments
- Don't modify other members' PHP logic

---

# 👤 MEMBER 2: Products CRUD

## Your Assignment
You are responsible for **all product management** - creating, reading, updating, and deleting products.

## Files You Created (4 files)

### 1️⃣ `pages/products.php` (130+ lines)
**Purpose:** Display all products

**Features:**
- Table showing all products
- Product ID, name, supplier, stock, critical level
- Stock status (green/red badge)
- Edit and Delete buttons
- Add New Product button

**Database Query:** Selects from products and suppliers tables

**Testing:**
- Should display 5 sample products
- Red badge for low stock items
- Edit button works
- Delete button works

### 2️⃣ `pages/add-product.php` (160+ lines)
**Purpose:** Add new product form

**Form Fields:**
- Product Name (required)
- Supplier (dropdown - fetches from database)
- Stock Quantity (number field)
- Critical Level (minimum before alert)
- Price (currency)
- Description (textarea)

**Features:**
- Form validation
- Supplier dropdown populated from database
- Submit button saves to database
- Cancel button returns to list

**Testing:**
- Fill form with test product
- Submit - should add to database
- Should appear in products list
- Supplier dropdown should show all suppliers

### 3️⃣ `pages/edit-product.php` (190+ lines)
**Purpose:** Edit existing product

**Features:**
- Form pre-fills with current product data
- Same fields as add-product
- Update instead of insert
- Display product metadata (created/updated dates)
- Stock status indicator
- Links to quick actions

**Testing:**
- Click Edit on any product
- Form should show current values
- Change values
- Click Save
- Changes should appear in list
- If you change stock below critical, dashboard should show alert

### 4️⃣ `pages/delete-product.php` (25 lines)
**Purpose:** Delete product from database

**Features:**
- Verify product exists
- Delete from database
- Redirect with success message
- Uses prepared statements (safe)

**Testing:**
- Count products before delete
- Click Delete on a product
- Confirm deletion
- Count should decrease by 1
- Check products.php list updated

## Key Responsibilities

✅ **CRUD Operations:** All Create, Read, Update, Delete working  
✅ **Form Validation:** Required fields checked  
✅ **Database Integration:** Uses PDO prepared statements  
✅ **Error Handling:** Shows error messages  
✅ **Supplier Linking:** Products linked to suppliers  

## Complete Testing Checklist

- [ ] Products list shows all 5 sample products
- [ ] Table displays all columns correctly
- [ ] Stock status badges show (green/red)
- [ ] Click "Add New Product" - form opens
- [ ] Fill form with test data
- [ ] Supplier dropdown works
- [ ] Submit - product added to database
- [ ] New product appears in list
- [ ] Click Edit on a product
- [ ] Form pre-fills with current data
- [ ] Change some values
- [ ] Save - changes appear in list
- [ ] Click Delete on a product
- [ ] Confirm - product removed
- [ ] Product count decreases
- [ ] Test validation (leave required field empty)
- [ ] Error message should show

## Important Notes

⚠️ **Suppliers First:** When user adds product, suppliers must exist (created by Member 3)  
⚠️ **Foreign Keys:** Products linked to suppliers via foreign key  
⚠️ **Critical Level:** Used by Member 4 for low stock alerts  
⚠️ **Stock Quantity:** Changes here update dashboard alerts immediately  

## Tips for Success

- Test with various product names
- Try negative numbers - should be rejected
- Try deleting a product - check dashboard updates
- When editing stock, check if low stock alert changes
- Verify supplier dropdown always shows all available suppliers

---

# 👤 MEMBER 3: Suppliers CRUD

## Your Assignment
You are responsible for **all supplier management** - creating, reading, updating, and deleting suppliers.

## Files You Created (4 files)

### 1️⃣ `pages/suppliers.php` (130+ lines)
**Purpose:** Display all suppliers

**Features:**
- Table showing all suppliers
- Company name, contact person, phone, email
- Phone numbers as clickable tel: links
- Email as clickable mailto: links
- Edit and Delete buttons
- Add New Supplier button

**Database Query:** Selects all suppliers ordered by name

**Testing:**
- Should display 3 sample suppliers
- Phone numbers clickable on mobile
- Email addresses clickable
- Edit button works
- Delete button works

### 2️⃣ `pages/add-supplier.php` (145+ lines)
**Purpose:** Add new supplier form

**Form Fields:**
- Company Name (required)
- Contact Person (required)
- Phone Number (required)
- Email Address (optional, with validation)
- Address (optional, textarea)

**Features:**
- Form validation
- Email format validation (if provided)
- Submit button saves to database
- Cancel button returns to list
- Help sidebar with field descriptions

**Testing:**
- Fill form with test supplier
- Leave email empty - should still save
- Submit - should add to database
- Should appear in suppliers list
- Try invalid email - should reject

### 3️⃣ `pages/edit-supplier.php` (175+ lines)
**Purpose:** Edit existing supplier

**Features:**
- Form pre-fills with current supplier data
- Same fields as add-supplier
- Update instead of insert
- Supplier ID display
- Quick action links

**Testing:**
- Click Edit on any supplier
- Form should show current values
- Change contact person or phone
- Click Save
- Changes should appear in list

### 4️⃣ `pages/delete-supplier.php` (40 lines)
**Purpose:** Delete supplier from database

**Important Features:**
- **CHECKS IF PRODUCTS EXIST FIRST**
- If products linked to supplier: shows error
- If no products: deletes supplier
- Uses prepared statements (safe)

**Testing:**
- Try deleting a supplier with products
- Should show error: "Cannot delete supplier with associated products"
- Delete all products from a supplier first
- Then delete the supplier - should work

## Key Responsibilities

✅ **CRUD Operations:** All Create, Read, Update, Delete working  
✅ **Form Validation:** Email format, required fields  
✅ **Referential Integrity:** Prevents deletion if products exist  
✅ **Contact Information:** Phone and email links  
✅ **Database Integration:** Uses PDO prepared statements  

## Complete Testing Checklist

- [ ] Suppliers list shows all 3 sample suppliers
- [ ] Table displays all columns
- [ ] Phone numbers formatted correctly
- [ ] Click phone number - tel: link works
- [ ] Click email - mailto: link works
- [ ] Click "Add New Supplier"
- [ ] Fill form completely
- [ ] Submit - supplier added
- [ ] New supplier appears in list
- [ ] Click Edit on supplier
- [ ] Form pre-fills correctly
- [ ] Change contact name or phone
- [ ] Save - changes appear in list
- [ ] Try deleting supplier with products
- [ ] Error message appears (expected)
- [ ] Delete products first
- [ ] Then delete supplier - should work

## Important Notes

⚠️ **Foreign Key Constraint:** You cannot delete a supplier if products reference it  
⚠️ **Relationship:** Suppliers are fetched in Member 2's add-product form  
⚠️ **Dependency:** Products depend on suppliers existing  

## Tips for Success

- Test with realistic company names
- Try adding without email - should work
- Try invalid email format - should reject
- Verify edit updates all fields
- When deleting, explain why error occurred
- Remember: Member 2 needs your suppliers for products

---

# 👤 MEMBER 4: System & Session Management

## Your Assignment
You are responsible for **database setup, authentication, sessions, and the dashboard** with low stock alerts.

## Files You Created (5 files)

### 1️⃣ `config/db.php` (45 lines)
**Purpose:** Database connection and configuration

**Key Constants:**
```
DB_HOST = 'localhost'
DB_NAME = 'warehouse_inventory'
DB_USER = 'root'
DB_PASS = '' (your password)
```

**Function:** `getDatabaseConnection()`
- Creates PDO connection
- Returns global $pdo object
- Handles connection errors

**What to Do:**
- Set correct database credentials
- Test connection works
- Verify all pages can access database

### 2️⃣ `includes/session-check.php` (50 lines)
**Purpose:** Verify user is logged in before accessing protected pages

**What It Does:**
- Starts session if needed
- Checks if user_id exists in session
- Redirects to login if not authenticated
- Stores user info: user_id, user_name, user_role

**Functions Provided:**
- `isAdmin()` - Check if user is admin
- `requireAdmin()` - Require admin or die
- `isStaff()` - Check if user is staff

**How Other Members Use It:**
All protected pages include this at top:
```php
require_once '../includes/session-check.php';
```

### 3️⃣ `pages/login.php` (140+ lines)
**Purpose:** User authentication form

**Features:**
- Email and password inputs
- Verify credentials against users table
- Use password_verify() for security
- Create session on success
- Show error messages on failure
- Demo credentials display
- Beautiful gradient design

**Demo Accounts:**
```
Admin: admin@warehouse.com / password
Staff: staff@warehouse.com / password
```

**Testing:**
- Enter correct credentials - login works
- Enter wrong password - error shows
- Leave fields empty - error shows
- After login - redirected to dashboard
- Session created - can access other pages

### 4️⃣ `pages/logout.php` (25 lines)
**Purpose:** Logout and clear session

**What It Does:**
- Destroy session
- Clear session variables
- Delete session cookie
- Redirect to login

**Testing:**
- Click Logout in navbar
- Session destroyed
- Redirected to login
- Browser back button doesn't work
- Must login again to access pages

### 5️⃣ `pages/index.php` (170+ lines)
**Purpose:** Dashboard with statistics and low stock alerts

**Statistics Cards:**
1. Total Products (count from DB)
2. Total Suppliers (count from DB)
3. Low Stock Items (count below critical level)
4. Your Role (admin or staff)

**Low Stock Alert Table:**
- Shows products with stock < critical level
- Red warning badge for shortage
- Current stock and critical level
- Shortage amount calculated
- "Update Stock" button to edit

**Features:**
- All stock levels calculated from database
- Alert disappears if no low stock items
- Color-coded: Red for critical, yellow for warning
- Links to edit stock quickly

**Testing:**
- Login - dashboard shows
- Verify all 4 statistics correct
- Check low stock alert matches database
- Add product below critical level
- Refresh - product appears in alert
- Edit product stock above critical
- Alert should disappear
- Admin and Staff see same dashboard

## Key Responsibilities

✅ **Database Connection:** All pages can access database  
✅ **User Authentication:** Secure login/logout  
✅ **Session Management:** Sessions persist across pages  
✅ **Authorization:** Check if user logged in  
✅ **Dashboard Metrics:** Statistics calculated from database  
✅ **Low Stock Alerts:** Red warnings for inventory below critical level  

## Complete Testing Checklist - Database Setup

- [ ] Create database: warehouse_inventory
- [ ] Import schema.sql
- [ ] Verify 3 tables exist (users, suppliers, products)
- [ ] Verify sample data inserted
- [ ] Check users table has admin and staff

## Complete Testing Checklist - Login/Session

- [ ] Page loads: http://localhost/PHPProject2/pages/login.php
- [ ] Demo credentials displayed
- [ ] Try admin login - works
- [ ] Try staff login - works
- [ ] Try invalid password - error shows
- [ ] Try empty fields - error shows
- [ ] After login - redirected to dashboard
- [ ] Can access other pages without re-login
- [ ] Click Logout - session destroyed
- [ ] Try accessing products without login - redirects to login

## Complete Testing Checklist - Dashboard

- [ ] Dashboard loads after login
- [ ] Shows 4 statistics cards
- [ ] Total Products = 5
- [ ] Total Suppliers = 3
- [ ] Low Stock Items count matches products below critical
- [ ] Your Role shows correct (admin/staff)
- [ ] Low stock alert table displays
- [ ] Products sorted by stock level
- [ ] Red badges show shortage amount
- [ ] "Update Stock" buttons work
- [ ] If no low stock - shows "All Clear" message

## Important Configuration

⚠️ **Database Credentials:** Update in `config/db.php`
⚠️ **Demo Passwords:** CHANGE before production!
⚠️ **Session Timeout:** Can be configured in php.ini
⚠️ **Password Hashing:** Uses password_verify() with bcrypt

## Tips for Success

- Test login first - most critical
- Verify database connection before testing pages
- Check error messages for debugging
- Ensure session variables pass between pages
- Test logout completely clears access
- Dashboard metrics must match database exactly
- Low stock alerts must update in real-time

---

# 🤝 WORKING TOGETHER

## How Your Work Connects

```
Member 4: Database Setup
    ↓
Member 4: Create Login System
    ↓
Members 1, 2, 3: Build Features
    ↓
All Members: Test Integration
```

## Dependency Chain

- Member 4 creates database → All members use it
- Member 4 creates login → Members access protected pages
- Member 3 creates suppliers → Member 2 uses in dropdown
- Member 1 creates header/footer → All pages use
- All together → Complete system

## Communication Tips

- Tell team when you finish a section
- Report any errors found
- Ask questions early
- Share test results
- Review each other's code

---

# 📅 WEEKLY SCHEDULE

**Week 1:**
- Everyone creates their assigned files
- Test individual components
- Verify database works

**Week 2:**
- Integration testing
- Fix any issues
- Code review with team

**Week 3:**
- Final testing
- Documentation
- Prepare for submission

---

# 🎓 Good Luck!

Each member has a critical role. Together, you're building a professional, university-level system. 

**Remember:** The code quality should be excellent, all comments in English, proper error handling, and clean design.

**Questions?** Refer to PROJECT_SUMMARY.md for detailed information about each file.

---

*Your project is ready to build! Start with Member 4 setting up the database, then each member can work on their files independently.*

*Expected completion time: 3-4 hours total*  
*Estimated testing time: 1-2 hours*  
*Good luck! 🚀*
