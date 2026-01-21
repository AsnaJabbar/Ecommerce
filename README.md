# E-Commerce Platform
A full-stack E-Commerce application built with **Laravel 11** and **Vue 3**. This project features a complete shopping experience, user authentication, and an admin dashboard for product management.
![Project Status](https://img.shields.io/badge/status-completed-brightgreen)
![Laravel](https://img.shields.io/badge/backend-Laravel_11-red)
![Vue.js](https://img.shields.io/badge/frontend-Vue_3-green)
## 🚀 Features
### Customer Features
- **Browse Products**: Filter by price range and availability.
- **Shopping Cart**: Add, update, and remove items with real-time totals.
- **Secure Checkout**: Order placement with visual confirmation.
- **Order History**: View past orders and status.
- **User Authentication**: Secure registration and login.
- **Notifications**: Instant feedback using SweetAlert2.
- **Email Confirmations**: Automated emails upon order placement.
### Admin Features
- **Dashboard**: View real-time statistics (Total Orders, Revenue).
- **Product Management**: Create, edit, and delete products.
- **Image Uploads**: Drag-and-drop support for product images.
- **Inventory Control**: Real-time stock updates.
## 🛠️ Technology Stack
- **Backend**: Laravel 11, MySQL, Laravel Sanctum (Auth)
- **Frontend**: Vue.js 3, Vite, Pinia (State Management), Vue Router, Axios
- **Styling**: Custom CSS (Responsive Design)
## ⚙️ Installation
### Prerequisites
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL
### 1. Backend Setup (Laravel)
Navigate to the backend directory:
```bash
cd backend
```
Install PHP dependencies:
```bash
composer install
```
Set up environment variables:
```bash
cp .env.example .env
```
*Configure your database credentials in the `.env` file.*
Generate application key:
```bash
php artisan key:generate
```
Run migrations and seeders:
```bash
php artisan migrate --seed
php artisan db:seed --class=AdminUserSeeder
```
Link storage for images:
```bash
php artisan storage:link
```
Run the development server:
```bash
php artisan serve
```
*Backend url: http://127.0.0.1:8000*
### 2. Frontend Setup (Vue.js)
Navigate to the frontend directory:
```bash
cd frontend
```
Install Node dependencies:
```bash
npm install
```
Run the development server:
```bash
npm run dev
```
*Frontend url: http://localhost:5173*
## 🔑 Access
### Admin Account
- **Email**: `admin@admin.com`
- **Password**: `password`
### Regular User
- You can register a new account on the `/register` page.
## 📧 Email Testing
Local development uses the `log` driver. You can view sent emails in:
`backend/storage/logs/laravel.log`
## 📝 License
This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
