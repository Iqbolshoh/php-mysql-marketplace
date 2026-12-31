# 🛒 PHP MySQL Marketplace

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-4-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![jQuery](https://img.shields.io/badge/jQuery-3-0769AD?style=flat-square&logo=jquery&logoColor=white)
![AdminLTE](https://img.shields.io/badge/AdminLTE-3-3C8DBC?style=flat-square)
![No Composer](https://img.shields.io/badge/composer-not_needed-lightgrey?style=flat-square)
![License](https://img.shields.io/badge/license-MIT-green?style=flat-square)

**PHP MySQL Marketplace** is a multi-role **online store** written in plain **PHP** and **MySQL**. Customers browse products by category, open a product page with a photo gallery, keep a **wishlist** and a **shopping cart** and see a **checkout summary**. **Sellers** get their own AdminLTE panel to publish products with up to 7 photos and remove them. The **admin** sees store statistics and can **block or unblock** any seller or customer. There is no framework, no Composer and no build step: import one `.sql` file and run it.

![Home page](./screenshots/home.jpg)

## 📑 Table of Contents

- [Features](#-features)
- [Screenshots](#-screenshots)
- [Demo Accounts](#-demo-accounts)
- [Getting Started](#-getting-started)
- [Project Structure](#-project-structure)
- [Database](#-database)
- [Tech Stack](#-tech-stack)
- [Contributing](#-contributing)
- [License](#-license)
- [Connect with Me](#-connect-with-me)

## ✨ Features

### 🛍 Customer storefront
- 🏠 **Home page** with category carousels, a full product grid, a price range and the live product count.
- 🗂 **Categories**: Phone, Tablet, Computer and Television, seeded with 42 real products and 200+ photos.
- 🔎 **Product page** with a photo gallery, old vs current price, description, stock, rating, sales count and related products.
- ❤️ **Wishlist**: save products, move them to the cart or remove them.
- 🛒 **Shopping cart**: change quantities in place, remove items after a confirmation dialog, header badges and a running total.
- 🧾 **Checkout summary** with the customer's details and old/current price totals.
- 📱 **Responsive** layout with a slide-in mobile menu.

### 🏪 Seller panel
- 📦 **My Products** grid with quick view and delete.
- ➕ **Add Product** form: name, category, old and current price, description, quantity and up to **7 images**.
- 🖼 Uploads must be real images (jpg, png, gif, webp) and get random file names.

### 🛡 Admin panel
- 📊 **Dashboard counters**: sellers, customers, categories and products.
- 🚫 **Block / unblock** sellers and customers in one click; blocked accounts land on an "Access Denied" page.

### 🔐 Accounts and security
- 👤 **Sign up** as a customer or a seller, with live "already taken" checks for username, email and phone.
- 🔑 **Log in** with role-based redirects (admin → `/admin/`, seller → `/seller/`, customer → `/`) and a logout confirmation.
- 🧱 **Prepared statements** for every query built from user input, a role whitelist on sign-up and a fresh session id on login.

## 📸 Screenshots

### 🛍 Storefront

| Home | Product grid |
| :---: | :---: |
| ![Home](./screenshots/home.jpg) | ![Product grid](./screenshots/home-products.jpg) |
| **Category page** | **Product page** |
| ![Category](./screenshots/category.jpg) | ![Product](./screenshots/product.jpg) |
| **Related products** | **Added to cart** |
| ![Related products](./screenshots/related-products.jpg) | ![Added to cart](./screenshots/add-to-cart.jpg) |
| **Shopping cart** | **Remove from cart** |
| ![Cart](./screenshots/cart.jpg) | ![Remove from cart](./screenshots/remove-from-cart.jpg) |
| **Wishlist** | **Checkout summary** |
| ![Wishlist](./screenshots/wishlist.jpg) | ![Checkout](./screenshots/checkout.jpg) |
| **Log in** | **Sign up** |
| ![Login](./screenshots/login.jpg) | ![Sign up](./screenshots/signup.jpg) |
| **Logout confirmation** | |
| ![Logout](./screenshots/logout.jpg) | |

### 🏪 Seller and 🛡 Admin panels

| Seller: my products | Seller: add product |
| :---: | :---: |
| ![Seller products](./screenshots/seller-products.jpg) | ![Add product](./screenshots/seller-add-product.jpg) |
| **Seller: product view** | **Admin: sellers** |
| ![Seller product](./screenshots/seller-product.jpg) | ![Admin sellers](./screenshots/admin-sellers.jpg) |
| **Admin: customers** | |
| ![Admin users](./screenshots/admin-users.jpg) | |

### 📱 Mobile

| Login | Home | Menu | Product |
| :---: | :---: | :---: | :---: |
| ![Mobile login](./screenshots/mobile-login.jpg) | ![Mobile home](./screenshots/mobile-home.jpg) | ![Mobile menu](./screenshots/mobile-menu.jpg) | ![Mobile product](./screenshots/mobile-product.jpg) |
| **Cart** | **Checkout** | **Seller panel** | |
| ![Mobile cart](./screenshots/mobile-cart.jpg) | ![Mobile checkout](./screenshots/mobile-checkout.jpg) | ![Mobile seller](./screenshots/mobile-seller.jpg) | |

## 🔑 Demo Accounts

Every seeded account uses the password **`IQBOLSHOH`**.

| Role | Username | Opens |
| --- | --- | --- |
| 🛡 Admin | `Iqbolshoh` | `/admin/` |
| 🏪 Seller | `seller` | `/seller/` |
| 🛍 Customer | `user` or `userAKA` | `/` |

## 🚀 Getting Started

### ✅ Requirements
- **PHP 7.4 or newer** (tested on PHP 8.5) with the `mysqli` extension
- **MySQL 5.7+** or **MariaDB 10.3+**
- Any web server: Apache, Nginx, XAMPP/OpenServer or PHP's built-in server

### 1️⃣ Clone the repository
```bash
git clone https://github.com/Iqbolshoh/php-mysql-marketplace.git
cd php-mysql-marketplace
```

### 2️⃣ Import the database
`database.sql` creates the `marketplace` database (utf8mb4), all tables and the demo data:
```bash
mysql -u root -p < database.sql
```

### 3️⃣ Configure the connection
Open `config.php` and set your credentials in the `Database` constructor:
```php
$servername = "localhost";
$username = "root";
$password = "";          // your MySQL password
$dbname = "marketplace";
```

### 4️⃣ Run it
```bash
php -S localhost:8000
```
Open <http://localhost:8000/login/> and sign in with one of the [demo accounts](#-demo-accounts). With Apache or XAMPP, put the folder in your web root and open `http://localhost/php-mysql-marketplace/`.

> 📂 The web server needs write access to `src/images/products/` so sellers can upload photos.

## 🗂 Project Structure

```text
php-mysql-marketplace/
├── index.php              # Home: category carousels + product grid
├── category.php           # Products of one category
├── shop-details.php       # Product page with gallery and related products
├── shoping-cart.php       # Shopping cart
├── heart.php              # Wishlist
├── checkout.php           # Checkout summary
├── add_to_cart.php        # AJAX: add to cart
├── update-cart.php        # AJAX: change quantity
├── remove_cart.php        # AJAX: remove from cart
├── add_to_wishlist.php    # AJAX: add to wishlist
├── remove_heart.php       # AJAX: remove from wishlist
├── blocked_page.php       # Shown to blocked accounts
├── check.php              # Customer guard (login, status, role)
├── config.php             # Database class: connection + query helpers
├── database.sql           # Schema + demo data
├── includes/              # Storefront header and footer
├── login/  signup/  logout/
├── admin/                 # Admin panel: sellers, customers, block/unblock
├── seller/                # Seller panel: my products, add/delete product
├── screenshots/           # README screenshots
└── src/                   # CSS, JS, images and product photos
```

## 🗄 Database

| Table | Purpose |
| --- | --- |
| `accounts` | Admins, sellers and customers: name, phone, email, username, password hash, role, status |
| `categories` | Product categories |
| `products` | Name, category, seller, old/current price, description, rating, quantity |
| `product_images` | Photo file names per product |
| `cart` | Cart lines: user, product, quantity |
| `wishes` | Wishlist entries: user, product |

## 🛠 Tech Stack

- 🐘 **PHP** (no framework) with **mysqli** prepared statements
- 🐬 **MySQL / MariaDB**
- 🎨 **Bootstrap 4**, the **Ogani** storefront theme and **AdminLTE 3** for the panels
- ⚡ **jQuery**, Owl Carousel, jQuery UI, DataTables and **SweetAlert2**

## 🤝 Contributing

Contributions are welcome! Some ideas:
- 🔎 Make the search box and the price range actually filter products
- 📦 Turn checkout into real orders with an order history
- ✏️ Let sellers edit their products
- 🔒 Move password hashing to `password_hash()` with a migration for old hashes

Fork the repo, create a branch, commit your change and open a pull request.

## 📄 License

This project is released under the [MIT License](./LICENSE).

## 📬 Connect with Me

💬 I love meeting new people and discussing tech, business, and creative ideas. Let's connect! You can reach me on these platforms:

<div align="center">

[![Website](https://img.shields.io/badge/Website-4285F4?style=for-the-badge&logo=googlechrome&logoColor=white)](https://iqbolshoh.uz)
[![Gmail](https://img.shields.io/badge/Gmail-EA4335?style=for-the-badge&logo=gmail&logoColor=white)](mailto:iilhomjonov777@gmail.com)
[![GitHub](https://img.shields.io/badge/GitHub-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/iqbolshoh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-0A66C2?style=for-the-badge&logo=linkedin&logoColor=white)](https://linkedin.com/in/iqbolshoh)
[![Telegram](https://img.shields.io/badge/Telegram-26A5E4?style=for-the-badge&logo=telegram&logoColor=white)](https://t.me/+998997799333)
[![WhatsApp](https://img.shields.io/badge/WhatsApp-25D366?style=for-the-badge&logo=whatsapp&logoColor=white)](https://wa.me/998997799333)
[![Instagram](https://img.shields.io/badge/Instagram-E4405F?style=for-the-badge&logo=instagram&logoColor=white)](https://instagram.com/iqbolshoh.dev)
[![X](https://img.shields.io/badge/X-000000?style=for-the-badge&logo=x&logoColor=white)](https://x.com/iqbolshoh_dev)
[![YouTube](https://img.shields.io/badge/YouTube-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/@iqbolshoh_dev)

</div>
