[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel)](https://laravel.com)
[![Tailwind](https://img.shields.io/badge/Tailwind-v4-06B6D4?style=for-the-badge&logo=tailwind-css)](https://tailwindcss.com)

### **TeamOps**
A high-performance portal for managing companies, personnel, and task execution pipelines.

### Preview
![Website](docs/website.png)

### ERD Diagram
![ERD](docs/erd-full.png)

### Setup Instructions
```bash
git clone https://github.com/JessmrvnC/team-ops.git
cd team-ops
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --force
php artisan db:seed --force
php artisan serve
```

### Access Credentials
- **Admin:** `admin@gmail.com` / `admin`
- **Standard:** `operator@example.com` / `password`
