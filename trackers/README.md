# ExpenseWise — Expense Tracker Web App
### Class Project | PHP + PostgreSQL

---

## 📁 Project Structure

```
expense_tracker/
├── config/
│   └── db.php          ← PostgreSQL connection settings
├── assets/
│   ├── css/style.css   ← All styles (responsive)
│   └── js/main.js      ← Client-side enhancements
├── login.php           ← Login page
├── logout.php          ← Session destroy + redirect
├── index.php           ← Dashboard (view all expenses + summary)
├── add.php             ← Add new expense
├── edit.php            ← Edit existing expense
├── delete.php          ← Delete expense
├── database.sql        ← PostgreSQL schema + seed data
└── README.md           ← This file
```

---

## ⚙️ Setup Instructions

### 1. Set Up PostgreSQL Database

1. Open pgAdmin or psql terminal.
2. Create a new database named `expense_tracker`.
3. Run the SQL file:
   ```
   psql -U postgres -d expense_tracker -f database.sql
   ```

### 2. Configure Database Connection

Open `config/db.php` and update:
```php
define('DB_HOST', 'localhost');
define('DB_PORT', '54321');
define('DB_NAME', 'expense_tracker');
define('DB_USER', 'postgres');       // your PostgreSQL username
define('DB_PASS', 'eal123');  // your PostgreSQL password
```

### 3. Run with PHP

Use XAMPP, WAMP, or PHP's built-in server:
```
cd expense_tracker
php -S localhost:8000
```
Then open: http://localhost:8000/login.php

---

## 🔐 Demo Login Credentials

| Field    | Value       |
|----------|-------------|
| Username | `Earl` |
| Password | `earl123` |

---

## ✅ Features Implemented

- [x] **Login / Logout** with session management
- [x] **Add Expense** with validation
- [x] **View Expenses** with filter by category & date range
- [x] **Edit Expense** (pre-filled form)
- [x] **Delete Expense** with confirmation
- [x] **Summary Cards** — total + per-category breakdown
- [x] **15 pre-loaded seed records** for demo navigation
- [x] **PostgreSQL** via PDO with prepared statements (SQL injection safe)
- [x] **Responsive design** — works on mobile, tablet, desktop
- [x] **Flash messages** for user feedback
- [x] **Ethical design** — no dark patterns, clear data ownership

---

## 🛠 Technologies Used

| Layer    | Technology       |
|----------|-----------------|
| Frontend | HTML5, CSS3, JS |
| Backend  | PHP 8+          |
| Database | PostgreSQL       |
| ORM/DB   | PDO              |

---

## 🔒 Security Notes

- Passwords stored with `password_hash()` (bcrypt)
- All queries use **PDO prepared statements** (no SQL injection)
- All user output escaped with `htmlspecialchars()` (no XSS)
- Session-based authentication guards all pages
- Ownership checks on edit/delete (users can't touch others' data)
