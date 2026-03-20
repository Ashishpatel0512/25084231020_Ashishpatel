# 🛒 Product Inventory Manager
### Laravel 10 Project — MSC CA & IT SEM 2

---

## 📋 Project Features
- ✅ Authentication (Login / Register / Logout)
- ✅ Dashboard with Stats & Low Stock Alerts
- ✅ Product Management (Add, Edit, Delete, View)
- ✅ Category Management
- ✅ Form Validation with Error Messages
- ✅ Session Management (Last Visited Time)
- ✅ Custom 404 Error Page
- ✅ CSRF Security Protection
- ✅ Middleware (Auth Protection)
- ✅ Blade Templates

---

## ⚙️ Requirements
- PHP 8.1+
- Composer
- Node.js & NPM
- MySQL (XAMPP recommended)
- Git

---

## 🚀 Installation Steps

### Step 1 — Clone or Download Project
```bash
git clone https://github.com/YOUR_USERNAME/YOUR_REPO_NAME.git
```
**OR** Download ZIP and extract it.

---

### Step 2 — Go to Project Folder
```bash
cd inventory_manager
```

---

### Step 3 — Install PHP Dependencies
```bash
composer install
```

---

### Step 4 — Install Node Dependencies
```bash
npm install
npm run build
```

---

### Step 5 — Setup Environment File
```bash
cp .env.example .env
php artisan key:generate
```

---

### Step 6 — Configure Database
Open `.env` file and update:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventory_manager
DB_USERNAME=root
DB_PASSWORD=
```

---

### Step 7 — Create Database
Open phpMyAdmin → http://localhost/phpmyadmin
- Click **New**
- Database name: `inventory_manager`
- Click **Create**

---

### Step 8 — Run Migrations + Seed Data
```bash
php artisan migrate:fresh --seed
```
This will create all tables and add:
- ✅ 5 Categories (Electronics, Clothing, Groceries, Furniture, Sports)
- ✅ 10 Products with prices and stock levels

---

### Step 9 — Start Server
```bash
php artisan serve
```

---

### Step 10 — Open Browser
```
http://127.0.0.1:8000
```

---

## 🧪 Test the Project

| Page | URL |
|------|-----|
| Register | http://127.0.0.1:8000/register |
| Login | http://127.0.0.1:8000/login |
| Dashboard | http://127.0.0.1:8000/dashboard |
| All Products | http://127.0.0.1:8000/products |
| Add Product | http://127.0.0.1:8000/products/create |
| All Categories | http://127.0.0.1:8000/categories |
| 404 Page | http://127.0.0.1:8000/abcxyz |

---

## 📦 Default Seeded Data

### Categories (5)
| ID | Name | Description |
|----|------|-------------|
| 1 | Electronics | Electronic gadgets and devices |
| 2 | Clothing | Men and Women clothing items |
| 3 | Groceries | Daily use food and grocery items |
| 4 | Furniture | Home and office furniture |
| 5 | Sports | Sports and fitness equipment |

### Products (10)
| Name | SKU | Category | Price | Stock |
|------|-----|----------|-------|-------|
| Samsung Galaxy M34 | ELC-001 | Electronics | ₹18,999 | 25 |
| boAt Rockerz 450 | ELC-002 | Electronics | ₹1,299 | 8 |
| HP Laptop 15s | ELC-003 | Electronics | ₹52,999 | 3 |
| Men Casual T-Shirt | CLT-001 | Clothing | ₹499 | 50 |
| Women Kurti Set | CLT-002 | Clothing | ₹899 | 7 |
| Tata Salt 1kg | GRC-001 | Groceries | ₹28 | 200 |
| Aashirvaad Atta 5kg | GRC-002 | Groceries | ₹245 | 4 |
| Office Chair | FRN-001 | Furniture | ₹7,499 | 12 |
| Cosco Cricket Bat | SPT-001 | Sports | ₹899 | 2 |
| Yoga Mat | SPT-002 | Sports | ₹599 | 18 |

---

## 🔧 Useful Commands

```bash
# Fresh migration with seed data
php artisan migrate:fresh --seed

# Only seed data (without dropping tables)
php artisan db:seed

# Clear all cache
php artisan optimize:clear

# Fix storage permissions (if error)
php artisan storage:link

# Check all routes
php artisan route:list

# Start development server
php artisan serve
```

---

## 📁 Project Structure
```
inventory_manager/
├── app/
│   ├── Http/Controllers/
│   │   ├── DashboardController.php
│   │   ├── ProductController.php
│   │   └── CategoryController.php
│   └── Models/
│       ├── Product.php
│       └── Category.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── dashboard.blade.php
│   ├── products/
│   └── categories/
└── routes/web.php
```

---

## 👨‍💻 Tech Stack
- **Framework**: Laravel 10
- **Frontend**: Bootstrap 5.3
- **Icons**: Font Awesome 6.5
- **Database**: MySQL
- **Auth**: Laravel UI

---

## 📸 Screenshots
See `screenshots/` folder for project output screenshots.