# SIAP Warmindo - Sistem Informasi Antar Pesanan Warmindo

Aplikasi POS (Point of Sale) untuk mengelola pesanan warmindo dengan fitur label otomatis untuk mengurangi kesalahan pengantaran hingga 95%.

## Features

- 🎯 **POS System** - Input pesanan dengan mudah dan cepat
- 🍜 **Menu Management** - Kelola menu dan kategori
- 🔥 **Kitchen Display** - Monitor pesanan yang sedang dimasak
- 💰 **Payment Processing** - Cash & QRIS payment method
- 📊 **Dashboard Analytics** - Real-time statistics
- 📜 **Order History** - Riwayat transaksi lengkap
- 👤 **User Management** - Profile dan subscription management

## Tech Stack

- **Backend:** Laravel 10.x
- **Frontend:** Blade Templates + Tailwind CSS
- **Database:** MySQL
- **Icons:** Font Awesome 6

## Installation

### Prerequisites
- PHP >= 8.1
- Composer
- Node.js & NPM
- MySQL

### Steps

1. Clone repository
```bash
git clone [your-repo-url]
cd siap-warmindo
```

2. Install dependencies
```bash
composer install
npm install
```

3. Setup environment
```bash
cp .env.example .env
php artisan key:generate
```

4. Configure database in `.env`
```env
DB_DATABASE=siap_warmindo
DB_USERNAME=root
DB_PASSWORD=
```

5. Run migrations & seeders
```bash
php artisan migrate --seed
```

6. Create storage link
```bash
php artisan storage:link
```

7. Build assets
```bash
npm run build
```

8. Run development server
```bash
php artisan serve
```

Visit: `http://localhost:8000`

### Demo Account
- Email: `demo@siapwarmindo.com`
- Password: `password`

## Production Deployment

1. Set environment to production in `.env`
```env
APP_ENV=production
APP_DEBUG=false
```

2. Optimize for production
```bash
composer install --optimize-autoloader --no-dev
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. Set proper permissions
```bash
chmod -R 775 storage bootstrap/cache
```

## License

This project is proprietary software.

## Support

Email: hello@siapwarmindo.com
Phone: +62 812 3456-789
