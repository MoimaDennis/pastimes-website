# Pastimes — Pre-Owned Branded Clothing Store
## WEDE6021/w — Web Development (Intermediate) POE

---

## Project Overview
Pastimes is a PHP/MySQL eCommerce web application for buying and selling second-hand branded clothing in South Africa. It runs on XAMPP (Apache + MySQL) as a local server environment.

---

## How to Run the Application

### Requirements
- XAMPP installed (Apache + MySQL running)
- PHP 8.x
- MySQL / MariaDB

### Setup Steps
1. Copy the `pastimes` folder to: `C:\xampp\htdocs\pastimes\`
2. Open XAMPP Control Panel and START Apache and MySQL.
3. Open your browser and go to: `http://localhost/phpmyadmin`
4. Click **New** and create a database called: `clothingstore`
5. Click the `clothingstore` database, then click **Import**
6. Select the file `myClothingstore.sql` and click **Go**
7. Open your browser and go to: `http://localhost/pastimes/`

---

## Login Credentials

| Role     | Email                        | Password    |
|----------|------------------------------|-------------|
| Admin    | admin@pastimes.co.za         | Password1!  |
| Buyer    | j.doe@pastimes.co.za         | Password1!  |
| Seller   | v.mazibuko@pastimes.co.za    | Password1!  |

---

## Features

### Customer (Buyer)
- Browse all clothing items in a table with images
- AddToCart: adds items to session-based shopping cart
- ShowCart: view cart contents at any time
- Adding the same item again increases quantity (no duplicate row)
- Continue Shopping: cart stays intact when returning to browse
- Checkout: writes entries to tblOrderLine, decrements stock, shows orderNum and sessionId
- Checkout redirects to login/register page if user is not logged in
- Purchase History Report: shows all past orders with grand total at bottom

### Administrator
- Separate admin login at: `http://localhost/pastimes/admin_login.php`
- Dashboard with user stats
- Add, Edit, Delete users
- Verify pending seller accounts
- Add, Edit, Delete clothing items (tblClothes table)

---

## Database Tables
- `tblUser` — registered users (buyers, sellers, admins)
- `tblClothes` — clothing items for sale
- `tblOrder` — parent order record (orderNum, sessionId, total)
- `tblOrderLine` — individual items per order (quantity decremented on checkout)

---

## File Structure
pastimes/

├── index.php          — Home page with hero slideshow

├── shop.php           — Browse all clothing (table with AddToCart + ShowCart)

├── cart.php           — Shopping cart

├── checkout.php       — Checkout process

├── history.php        — Purchase history report

├── login.php          — User login

├── register.php       — User registration

├── logout.php         — Session destroy

├── user.php           — Logged-in user dashboard

├── admin.php          — Admin dashboard (users + clothes)

├── admin_login.php    — Admin login

├── myClothingstore.sql — Database export

├── README.md          — This file

├── css/style.css      — Stylesheet

├── images/            — Product images

├── videos/            — Hero video files

└── includes/

└── DBConn.php     — Database connection

---

## Group Name: [Your Group Name]
## Module: WEB DEVELOPMENT (INTERMEDIATE) — WEDE6021/w