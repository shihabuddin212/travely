# Travely.com.bd - Deployment Guide for Shared Hosting (Putulhost)

## Pre-Deployment Checklist

- [ ] PHP 8.2 available on hosting
- [ ] MySQL/MariaDB database created
- [ ] Domain pointed to hosting
- [ ] SSL certificate ready (Let's Encrypt)
- [ ] Payment gateway credentials obtained
- [ ] Email/SMS credentials configured

## Step-by-Step Deployment

### 1. Prepare Files Locally

```bash
# Install dependencies
composer install --no-dev --optimize-autoloader

# Create .env file
copy .env.example .env

# Edit .env with production settings
# Set APP_ENV=production
# Set APP_DEBUG=false
# Add all credentials
```

### 2. Upload Files via cPanel File Manager or FTP

**Upload Structure:**
```
/home/username/
└── public_html/           (or your domain folder)
    ├── app/
    ├── database/
    ├── storage/
    ├── vendor/
    ├── public/
    │   ├── assets/
    │   ├── index.php
    │   └── .htaccess
    ├── .env
    ├── composer.json
    └── README.md
```

### 3. Configure cPanel

#### A. Point Domain to /public Directory

**Method 1: Using .htaccess in root**
Create `.htaccess` in root (one level above public):
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

**Method 2: Using cPanel Domain Settings**
- Go to cPanel → Domains
- Edit your domain
- Change "Document Root" to: `/public_html/public` (or `/your-domain/public`)

#### B. Set PHP Version
- Go to cPanel → Select PHP Version
- Choose PHP 8.2 or higher

#### C. Import Database
1. Go to cPanel → phpMyAdmin
2. Create new database: `travely_db`
3. Import: `database/schema.sql`
4. Create database user and grant privileges

### 4. Configure .env File

Edit via cPanel File Manager or FTP:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_HOST=localhost
DB_NAME=your_db_name
DB_USER=your_db_user
DB_PASS=your_db_password

# Add all other credentials
```

### 5. Set File Permissions

Via cPanel File Manager:
- `/storage` → 755 (recursive)
- `/storage/cache` → 755
- `/storage/logs` → 755
- `/storage/uploads` → 755

### 6. Enable SSL (HTTPS)

**Option A: AutoSSL (Free)**
- Go to cPanel → SSL/TLS Status
- Enable AutoSSL for your domain
- Wait 10-15 minutes for certificate

**Option B: Let's Encrypt**
- Go to cPanel → SSL/TLS
- Install free SSL certificate

### 7. Setup Cron Jobs

Go to cPanel → Cron Jobs

**Queue Runner (Every 5 minutes):**
```
*/5 * * * * /usr/bin/php /home/username/public_html/app/bin/queue-runner.php
```

**Daily Backup (2 AM):**
```
0 2 * * * /usr/bin/php /home/username/public_html/app/bin/daily-backup.php
```

### 8. Test Website

1. Visit: `https://yourdomain.com`
2. Check homepage loads
3. Test search functionality
4. Try registration/login
5. Test a booking flow
6. Verify payment gateway redirect

### 9. Admin Access

1. Go to: `https://yourdomain.com/login`
2. Email: `admin@travely.com.bd`
3. Password: `password`
4. **IMPORTANT:** Change password immediately!
5. Go to: `https://yourdomain.com/admin`

### 10. Post-Deployment Tasks

- [ ] Change default admin password
- [ ] Test all payment gateways
- [ ] Configure email settings
- [ ] Test SMS notifications
- [ ] Add sample bus routes/tours/hotels
- [ ] Create static pages (About, Terms, etc.)
- [ ] Test booking flow end-to-end
- [ ] Setup error email alerts
- [ ] Configure backup email destination
- [ ] Test cron jobs manually

## Common Issues & Fixes

### Issue: 500 Internal Server Error

**Fix:**
- Check `.htaccess` syntax
- Verify PHP version is 8.2+
- Check error logs: cPanel → Errors
- Ensure `vendor/` folder uploaded
- Check file permissions (755 for directories, 644 for files)

### Issue: Database Connection Failed

**Fix:**
- Verify `.env` database credentials
- Check database user has permissions
- Confirm database exists
- Try `localhost` or `127.0.0.1` for DB_HOST

### Issue: Blank Page After Upload

**Fix:**
- Check PHP error logs
- Enable error display temporarily
- Verify all files uploaded
- Check composer dependencies installed

### Issue: CSS/JS Not Loading

**Fix:**
- Check `.htaccess` in /public
- Verify asset paths are correct
- Clear browser cache
- Check file permissions

### Issue: Routes Not Working (404)

**Fix:**
- Ensure mod_rewrite enabled
- Check `.htaccess` in /public directory
- Verify domain points to /public
- Check Apache AllowOverride is set

## Performance Optimization

### Enable OPcache
Add to `.user.ini` in root:
```ini
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=10000
opcache.revalidate_freq=60
```

### Enable Page Caching
Already configured in application.

### Optimize Images
Use WebP format and compress all images before upload.

### Use CDN (Optional)
- Cloudflare (Free tier available)
- Configure DNS through Cloudflare
- Enable "Always Use HTTPS"

## Monitoring

### Setup Error Notifications

Edit `app/bootstrap.php` to email errors:
```php
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    // Log to file
    error_log("Error: $errstr in $errfile:$errline");
    
    // Email admin for critical errors
    if ($errno === E_ERROR || $errno === E_USER_ERROR) {
        mail(
            $_ENV['ADMIN_EMAIL'],
            'Critical Error on Travely.com.bd',
            "Error: $errstr\nFile: $errfile:$errline"
        );
    }
});
```

### Check Logs Regularly
- `/storage/logs/` - Application logs
- cPanel → Errors - Server errors
- cPanel → Metrics - Visitor stats

## Backup Strategy

### Automated Backups
- Database: Daily via cron (keeps 30 days)
- Files: Weekly via cPanel backup feature

### Manual Backup
1. cPanel → Backup Wizard
2. Download Full Backup
3. Store offsite (Google Drive, Dropbox)

## Security Checklist

- [x] HTTPS enabled and enforced
- [x] Default admin password changed
- [x] `.env` file not publicly accessible
- [x] Database user has limited privileges
- [x] File upload validation enabled
- [x] CSRF protection enabled
- [x] SQL injection prevention (PDO)
- [x] XSS protection enabled
- [x] Rate limiting configured

## Support

If you encounter issues:

1. Check error logs: `/storage/logs/`
2. Check cPanel error log
3. Review this deployment guide
4. Contact hosting support for server issues

## Maintenance

### Regular Tasks (Weekly)
- Check error logs
- Monitor disk space
- Review backup logs
- Check payment gateway status

### Monthly Tasks
- Update dependencies: `composer update`
- Review security patches
- Analyze performance metrics
- Test backup restoration

---

**Deployment Date:** _______________
**Deployed By:** _______________
**Domain:** _______________
**Hosting:** Putulhost (or other)
