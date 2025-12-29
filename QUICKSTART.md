# 🚀 Quick Start Guide - Travely.com.bd

Get your travel booking platform running in minutes!

## ⚡ Fast Setup (5 minutes)

### Step 1: Install Dependencies

```powershell
cd "C:\Users\su123\OneDrive - Green University of Bangladesh\Desktop\Travely"
composer install
```

### Step 2: Configure Environment

```powershell
# Copy environment file
copy .env.example .env

# Edit .env file with your settings
notepad .env
```

**Minimum required settings:**
```env
DB_HOST=localhost
DB_NAME=travely_db
DB_USER=root
DB_PASS=your_password
```

### Step 3: Create Database

```sql
-- In MySQL/phpMyAdmin
CREATE DATABASE travely_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Import schema
source database/schema.sql;
```

Or via command line:
```powershell
mysql -u root -p -e "CREATE DATABASE travely_db"
mysql -u root -p travely_db < database/schema.sql
```

### Step 4: Start Local Server

```powershell
# Using PHP built-in server
cd public
php -S localhost:8000
```

Visit: **http://localhost:8000**

## 🎉 You're Ready!

### Test the Installation

1. **Homepage:** http://localhost:8000
2. **Login:** http://localhost:8000/login
   - Email: `admin@travely.com.bd`
   - Password: `password`
3. **Admin:** http://localhost:8000/admin

## 📝 Next Steps

### 1. Change Admin Password
```sql
-- In phpMyAdmin or MySQL CLI
UPDATE users 
SET password_hash = '$2y$10$YOUR_NEW_HASHED_PASSWORD' 
WHERE email = 'admin@travely.com.bd';
```

Generate password hash in PHP:
```php
<?php echo password_hash('your_new_password', PASSWORD_BCRYPT); ?>
```

### 2. Add Sample Data

#### Add a Bus Operator
```sql
INSERT INTO bus_operators (name, contact, email, status) VALUES
('Green Line Paribahan', '+8801700000000', 'contact@greenline.com', 'active');
```

#### Add a Bus Route
```sql
INSERT INTO bus_routes (operator_id, origin, destination, distance_km, status) VALUES
(1, 'Dhaka', 'Chittagong', 264, 'active');
```

#### Add a Bus Schedule
```sql
INSERT INTO bus_schedules (route_id, bus_type, departure_time, arrival_time, base_fare, total_seats, status) VALUES
(1, 'AC Business', '08:00:00', '14:00:00', 600.00, 40, 'active');
```

#### Add a Tour Package
```sql
INSERT INTO tour_packages (title, slug, destination, duration_days, base_price, description, status) VALUES
('Cox''s Bazar Beach Holiday', 'coxs-bazar-beach-holiday', 'Cox''s Bazar', 3, 5500.00, 
'Experience the world''s longest natural sea beach', 'active');
```

#### Add a Hotel
```sql
INSERT INTO hotels (name, slug, city, address, rating, status) VALUES
('Sea Pearl Beach Resort', 'sea-pearl-beach-resort', 'Cox''s Bazar', 
'Kolatoli Beach Road', 4.5, 'active');
```

### 3. Configure Payment Gateways

#### SSLCommerz (Sandbox for testing)
```env
SSLCOMMERZ_STORE_ID=testbox
SSLCOMMERZ_STORE_PASSWORD=qwerty
SSLCOMMERZ_MODE=sandbox
```

Get production credentials from: https://www.sslcommerz.com/

#### bKash (Testing)
```env
BKASH_APP_KEY=your_app_key
BKASH_APP_SECRET=your_app_secret
BKASH_USERNAME=your_username
BKASH_PASSWORD=your_password
BKASH_MODE=sandbox
```

### 4. Configure Email (Optional)

#### Using Gmail SMTP
```env
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@gmail.com
MAIL_FROM_NAME="Travely.com.bd"
```

**Note:** Enable "Less secure app access" or use App Password in Gmail.

### 5. Configure SMS (Optional)

For Bangladesh SMS providers:

**SSL Wireless:**
```env
SMS_PROVIDER=ssl_wireless
SMS_API_TOKEN=your_api_token
SMS_SENDER_ID=8809601000000
```

## 🔧 Development Tips

### Enable Debug Mode
```env
APP_ENV=development
APP_DEBUG=true
```

### Check Logs
```powershell
# View error logs
type storage/logs/error.log
```

### Clear Cache
```powershell
# Delete cache files
Remove-Item storage/cache/* -Recurse
```

### Test Payment Flow (Sandbox)

1. Make a test booking
2. Use SSLCommerz test cards:
   - Card: 4111 1111 1111 1111
   - CVV: 123
   - Expiry: 12/25

## 🐛 Common Issues

### Issue: Database Connection Failed
**Fix:**
```env
# Try using 127.0.0.1 instead of localhost
DB_HOST=127.0.0.1
```

### Issue: 404 on All Pages
**Fix:**
- Ensure `.htaccess` exists in `/public`
- Check Apache mod_rewrite is enabled
- Verify document root points to `/public`

### Issue: Composer Not Found
**Fix:**
```powershell
# Install Composer
# Download from: https://getcomposer.org/download/
```

### Issue: PHP Version Too Old
**Fix:**
- Install PHP 8.2+ from: https://windows.php.net/download/
- Or use XAMPP 8.2+

### Issue: CSS/JS Not Loading
**Fix:**
```powershell
# Check file permissions
# Ensure public/assets folder exists
```

## 📚 Learning Resources

### Slim Framework
- Docs: https://www.slimframework.com/docs/

### Tailwind CSS
- Docs: https://tailwindcss.com/docs

### Alpine.js
- Docs: https://alpinejs.dev/start-here

### PHP 8.2
- Manual: https://www.php.net/manual/en/

## 🌐 Production Deployment

When ready for production, see:
- **[DEPLOYMENT.md](DEPLOYMENT.md)** - Complete deployment guide
- **[PROJECT_DOCUMENTATION.md](PROJECT_DOCUMENTATION.md)** - Full docs

## 💡 Quick Commands Reference

```powershell
# Start development server
cd public; php -S localhost:8000

# Install dependencies
composer install

# Update dependencies
composer update

# Run database migrations
mysql -u root -p travely_db < database/schema.sql

# Create database backup
mysqldump -u root -p travely_db > backup.sql

# Clear cache
Remove-Item storage/cache/* -Recurse

# View logs
type storage/logs/error.log
```

## ✅ Production Checklist

Before going live:

- [ ] Change admin password
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Configure real payment gateways
- [ ] Setup SSL certificate
- [ ] Configure email/SMS
- [ ] Test all booking flows
- [ ] Setup automated backups
- [ ] Add real content (routes, tours, hotels)
- [ ] Test on mobile devices
- [ ] Run security scan

## 🆘 Need Help?

- **Documentation:** Read `PROJECT_DOCUMENTATION.md`
- **Deployment:** Read `DEPLOYMENT.md`
- **Issues:** Check error logs in `storage/logs/`

---

**Happy Building! 🎉**

Visit: http://localhost:8000
