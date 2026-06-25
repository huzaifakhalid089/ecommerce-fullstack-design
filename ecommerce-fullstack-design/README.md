# DHC E-Commerce Store

A complete PHP e-commerce website with MySQL database.

## Features

- User Registration & Login System
- Product Browsing by Categories
- Shopping Cart Management
- Checkout System
- Order Management
- Admin Panel
- Contact Form
- Responsive Design

## Setup Instructions

### 1. Database Setup
1. Open XAMPP Control Panel
2. Start Apache and MySQL
3. Go to phpMyAdmin (http://localhost/phpmyadmin)
4. Create a new database named `dhc_ecommerce`
5. Import the SQL file from `config/database.sql`

### 2. Project Setup
1. Place the project folder in `C:\xampp\htdocs\DHC`
2. Ensure the folder structure is correct:
   ```
   DHC/
   ├── config/
   │   ├── database.php
   │   └── database.sql
   ├── includes/
   │   ├── functions.php
   │   ├── header.php
   │   └── footer.php
   ├── admin/
   │   └── index.php
   ├── assets/
   │   ├── css/
   │   │   └── style.css
   │   └── js/
   │       └── main.js
   ├── index.php
   ├── shop.php
   ├── product.php
   ├── cart.php
   ├── checkout.php
   ├── login.php
   ├── register.php
   ├── logout.php
   └── contact.php
   ```

### 3. Access the Website
- Frontend: http://localhost/DHC/
- Admin Panel: http://localhost/DHC/admin/

### 4. Default Admin Credentials
- Email: admin@dhc.com
- Password: admin123

## Project Structure

### Core Files
- `config/database.php` - Database connection
- `config/database.sql` - Database schema with sample data
- `includes/functions.php` - Helper functions
- `includes/header.php` - Common header template
- `includes/footer.php` - Common footer template

### Main Pages
- `index.php` - Home page with featured products
- `shop.php` - Product listing with category filter
- `product.php` - Product details page
- `cart.php` - Shopping cart
- `checkout.php` - Checkout page
- `contact.php` - Contact form

### Authentication
- `login.php` - User login
- `register.php` - User registration
- `logout.php` - Logout handler

### Admin Panel
- `admin/index.php` - Admin dashboard with product/order management

## Technologies Used
- PHP 7.4+
- MySQL
- HTML5
- CSS3
- JavaScript (Vanilla)
- Font Awesome 6.0

## Features in Detail

### For Customers
- Browse products by category
- View product details
- Add products to cart
- Update cart quantities
- Remove items from cart
- Place orders
- Contact store

### For Admin
- Dashboard with statistics
- Add new products
- Delete products
- View recent orders
- Manage inventory

## Database Tables
- `users` - User accounts
- `categories` - Product categories
- `products` - Product information
- `cart` - Shopping cart items
- `orders` - Order records
- `order_items` - Order details
- `contact_messages` - Contact form submissions

## Notes
- Default database credentials: username: `root`, password: empty
- Sample data is included in database.sql
- Password for admin account is hashed: `admin123`
- Cart works for both logged-in and guest users
- All forms have basic validation
- Responsive design for mobile devices

## Future Enhancements
- Product search functionality
- Product image upload
- Order tracking
- Email notifications
- Payment gateway integration
- Product reviews and ratings
- Wishlist functionality