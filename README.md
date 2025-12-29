# Travely.com.bd

A lightweight travel booking platform optimized for shared hosting in Bangladesh.

## Features

- 🚌 **Bus Ticket Booking** - Search, book, and manage bus tickets
- 🏖️ **Tour Packages** - Browse and book curated tour packages
- 🏨 **Hotel Booking** - Find and reserve hotel rooms
- 💳 **Multiple Payment Methods** - SSLCommerz, bKash, Nagad support
- 📱 **Mobile-First Design** - Optimized for mobile devices
- ⚡ **Lightning Fast** - Built for shared hosting with caching

## Tech Stack

- **Backend**: PHP 8.2 + Slim Framework
- **Frontend**: HTML5 + Tailwind CSS + Alpine.js
- **Database**: MySQL/MariaDB
- **Server**: Apache with mod_rewrite

## Installation

### 1. Requirements

- PHP >= 8.2
- MySQL/MariaDB >= 5.7
- Apache with mod_rewrite enabled
- Composer

### 2. Setup Steps

```bash
# Clone or upload the project
cd /path/to/travely

# Install dependencies
composer install

# Copy environment file
copy .env.example .env

# Edit .env with your database credentials and API keys

# Import database
mysql -u username -p database_name < database/schema.sql
```

### 3. Configure Apache

Point your domain to the `public` directory:

```apache
DocumentRoot /path/to/travely/public
```

### 4. Set Permissions

```bash
chmod 755 -R public/
chmod 755 -R storage/
```

### 5. cPanel Deployment

1. Upload all files except `.git`
2. Point domain to `/public` directory
3. Import `database/schema.sql` via phpMyAdmin
4. Edit `.env` file with your credentials
5. Enable AutoSSL/Let's Encrypt for HTTPS

### 6. Cron Jobs (Optional)

Add these cron jobs in cPanel:

```
*/5 * * * * php /path/to/travely/app/bin/queue-runner.php
0 2 * * * php /path/to/travely/app/bin/daily-backup.php
```

## Configuration

### Environment Variables

Edit `.env` file:

- `DB_*` - Database credentials
- `SSLCOMMERZ_*` - Payment gateway credentials
- `MAIL_*` - Email configuration
- `SMS_*` - SMS gateway settings

### Default Admin Login

- Email: `admin@travely.com.bd`
- Password: `password` (⚠️ Change immediately!)

## Project Structure

```
travely/
├── app/
│   ├── Controllers/     # Request handlers
│   ├── Models/          # Database models
│   ├── Views/           # HTML templates
│   ├── Core/            # Core classes
│   ├── Middleware/      # Request middleware
│   └── Services/        # Business logic
├── database/
│   └── schema.sql       # Database schema
├── public/
│   ├── assets/          # CSS, JS, images
│   ├── index.php        # Entry point
│   └── .htaccess        # Apache config
├── storage/
│   ├── cache/           # Cache files
│   ├── logs/            # Log files
│   └── uploads/         # User uploads
├── .env.example         # Environment template
├── composer.json        # Dependencies
└── README.md           # This file
```

## Performance Optimization

- ✅ Full-page caching enabled (5-15 min TTL)
- ✅ Database query optimization with indexes
- ✅ GZIP compression enabled
- ✅ Asset caching (1 year for static files)
- ✅ WebP image support
- ✅ Lazy loading for images
- ✅ Minimal JavaScript (Alpine.js only)

## Security Features

- ✅ HTTPS enforcement
- ✅ CSRF protection
- ✅ SQL injection prevention (PDO prepared statements)
- ✅ XSS protection
- ✅ Password hashing (bcrypt)
- ✅ Rate limiting on sensitive endpoints
- ✅ Secure session configuration

## Payment Integration

### SSLCommerz

1. Get credentials from [SSLCommerz](https://www.sslcommerz.com/)
2. Add to `.env`:
   ```
   SSLCOMMERZ_STORE_ID=your_store_id
   SSLCOMMERZ_STORE_PASSWORD=your_password
   SSLCOMMERZ_MODE=live
   ```

### bKash

1. Register at [bKash Merchant](https://www.bkash.com/merchant)
2. Add credentials to `.env`

### Nagad

1. Register at [Nagad Merchant](https://nagad.com.bd/)
2. Add credentials to `.env`

## Support

For issues or questions:

- 📧 Email: travelybd@gmail.com
- Email: mshihab141@gmail.com
- 📞 Phone: +880 1771-506967

## License

Proprietary - All rights reserved

## Changelog

### Version 1.0.0 (2025-12-21)

- Initial release
- Bus ticket booking system
- Tour package management
- Hotel booking system
- Multi-gateway payment integration
- Admin dashboard
- Mobile-responsive design
