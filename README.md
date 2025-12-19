
# Local Market Price Monitor

A Laravel-based web application for monitoring local market prices.

---

## 📌 Requirements
Make sure you have the following installed:

- Composer
- MySQL (or any supported database) xammp
- PHP >= 8.1
- Node.js & NPM
- Git

---

## 🚀 Installation & Setup

### 1️⃣ Clone the repository
```bash
git clone https://github.com/shams-dev238/local_market.git
cd local_market
composer install
npm install
cp .env.example .env
php artisan key:generate

6️⃣ Configure database

Edit the .env file and update:

DB_DATABASE=your_database_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

7️⃣ Run migrations
php artisan migrate

8️⃣ Compile assets
npm run dev

9️⃣ Run the application
php artisan serve

Visit:

http://127.0.0.1:8000
