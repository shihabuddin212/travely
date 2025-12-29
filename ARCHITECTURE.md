# Travely.com.bd - Architecture Overview

## System Architecture Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                         USER LAYER                               │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐        │
│  │ Mobile   │  │ Tablet   │  │ Desktop  │  │  Admin   │        │
│  │ Browsers │  │ Browsers │  │ Browsers │  │  Panel   │        │
│  └──────────┘  └──────────┘  └──────────┘  └──────────┘        │
└───────────────────────┬─────────────────────────────────────────┘
                        │ HTTPS
┌───────────────────────┴─────────────────────────────────────────┐
│                    FRONTEND LAYER                                │
│  ┌────────────────────────────────────────────────────┐         │
│  │  HTML5 + Tailwind CSS + Alpine.js                  │         │
│  │  - Responsive Design                                │         │
│  │  - Progressive Enhancement                          │         │
│  │  - Mobile-First Approach                            │         │
│  └────────────────────────────────────────────────────┘         │
└───────────────────────┬─────────────────────────────────────────┘
                        │
┌───────────────────────┴─────────────────────────────────────────┐
│                   WEB SERVER LAYER                               │
│  ┌────────────────────────────────────────────────────┐         │
│  │  Apache + mod_rewrite + .htaccess                   │         │
│  │  - URL Routing                                      │         │
│  │  - GZIP Compression                                 │         │
│  │  - Static Asset Caching                             │         │
│  │  - Security Headers                                 │         │
│  └────────────────────────────────────────────────────┘         │
└───────────────────────┬─────────────────────────────────────────┘
                        │
┌───────────────────────┴─────────────────────────────────────────┐
│                 APPLICATION LAYER (PHP 8.2)                      │
│  ┌────────────────────────────────────────────────────┐         │
│  │  Slim Framework 4 (MVC Architecture)                │         │
│  │                                                      │         │
│  │  ┌──────────────┐  ┌──────────────┐  ┌──────────┐ │         │
│  │  │ Controllers  │  │  Middleware  │  │  Router  │ │         │
│  │  │ - Home       │  │ - Auth       │  │          │ │         │
│  │  │ - Bus        │  │ - CSRF       │  │  Routes  │ │         │
│  │  │ - Tour       │  │ - Rate Limit │  │  Handler │ │         │
│  │  │ - Hotel      │  │              │  │          │ │         │
│  │  │ - Booking    │  └──────────────┘  └──────────┘ │         │
│  │  │ - Payment    │                                  │         │
│  │  │ - Auth       │                                  │         │
│  │  └──────────────┘                                  │         │
│  │                                                      │         │
│  │  ┌──────────────┐  ┌──────────────┐               │         │
│  │  │   Models     │  │   Services   │               │         │
│  │  │ - User       │  │ - Payment    │               │         │
│  │  │ - Bus        │  │ - Email      │               │         │
│  │  │ - Tour       │  │ - SMS        │               │         │
│  │  │ - Hotel      │  │ - Cache      │               │         │
│  │  │ - Booking    │  │ - PDF        │               │         │
│  │  └──────────────┘  └──────────────┘               │         │
│  │                                                      │         │
│  │  ┌──────────────────────────────────────────────┐ │         │
│  │  │            Views (PHP Templates)              │ │         │
│  │  │  - layouts/main.php                          │ │         │
│  │  │  - home/index.php                            │ │         │
│  │  │  - bus/search.php, detail.php                │ │         │
│  │  │  - tours/index.php, detail.php               │ │         │
│  │  │  - hotels/index.php, detail.php              │ │         │
│  │  │  - auth/login.php, register.php              │ │         │
│  │  └──────────────────────────────────────────────┘ │         │
│  └────────────────────────────────────────────────────┘         │
└───────────────────────┬─────────────────────────────────────────┘
                        │
┌───────────────────────┴─────────────────────────────────────────┐
│                    DATABASE LAYER                                │
│  ┌────────────────────────────────────────────────────┐         │
│  │  MySQL 8.0 / MariaDB 10.6+                          │         │
│  │                                                      │         │
│  │  Core Tables:                                        │         │
│  │  ├─ users, auth_tokens                              │         │
│  │  ├─ bus_operators, bus_routes, bus_schedules        │         │
│  │  ├─ bus_seats, bus_bookings                         │         │
│  │  ├─ tour_packages, tour_dates, tour_bookings        │         │
│  │  ├─ hotels, room_types, room_inventory              │         │
│  │  ├─ hotel_bookings                                  │         │
│  │  ├─ payments, invoices                              │         │
│  │  ├─ promotions, reviews                             │         │
│  │  ├─ content_pages, settings                         │         │
│  │  └─ logs, queue_jobs                                │         │
│  │                                                      │         │
│  │  Optimizations:                                      │         │
│  │  ✓ Strategic indexes                                │         │
│  │  ✓ UTF8MB4 charset                                  │         │
│  │  ✓ InnoDB engine                                    │         │
│  │  ✓ Foreign key constraints                          │         │
│  └────────────────────────────────────────────────────┘         │
└───────────────────────┬─────────────────────────────────────────┘
                        │
┌───────────────────────┴─────────────────────────────────────────┐
│                  EXTERNAL SERVICES                               │
│  ┌─────────────┐  ┌─────────────┐  ┌─────────────┐             │
│  │ SSLCommerz  │  │   bKash     │  │   Nagad     │             │
│  │  Payment    │  │  Payment    │  │  Payment    │             │
│  └─────────────┘  └─────────────┘  └─────────────┘             │
│                                                                   │
│  ┌─────────────┐  ┌─────────────┐                               │
│  │ SMTP Server │  │ SMS Gateway │                               │
│  │   (Email)   │  │ (SSL Wireless)                             │
│  └─────────────┘  └─────────────┘                               │
└──────────────────────────────────────────────────────────────────┘
```

## Data Flow Diagrams

### Booking Flow

```
User Search
    ↓
Search Controller → Model → Database
    ↓
Display Results
    ↓
User Selects → Seat Selection
    ↓
Add to Cart → Session Storage
    ↓
Checkout → Booking Controller
    ↓
Create Booking Record (status: pending)
    ↓
Payment Controller → Payment Gateway
    ↓
Gateway Callback → Verify Signature
    ↓
Update Booking (status: confirmed)
    ↓
Generate Invoice PDF
    ↓
Queue Email/SMS → Background Job
    ↓
Confirmation Sent to User
```

### User Authentication Flow

```
Login Request
    ↓
AuthController::login()
    ↓
User Model::authenticate()
    ↓
Verify Email + Password (bcrypt)
    ↓
Create Session
    │
    ├─ Set user_id
    ├─ Set user_name
    └─ Set user_role
    ↓
Redirect to Dashboard/Home
```

### Payment Processing Flow

```
User Submits Payment
    ↓
PaymentController::initiate()
    ↓
Create Payment Record (status: pending)
    ↓
Redirect to Gateway
    │
    ├─ SSLCommerz
    ├─ bKash
    └─ Nagad
    ↓
User Completes Payment
    ↓
Gateway Callback
    ↓
PaymentController::callback()
    ↓
Verify Signature/Hash
    ↓
Update Payment (status: completed)
    ↓
Update Booking (status: confirmed)
    ↓
Generate Invoice
    ↓
Send Confirmation
```

## Caching Strategy

```
┌─────────────────────────────────────┐
│         Cache Layers                │
├─────────────────────────────────────┤
│                                     │
│  1. Browser Cache (1 year)         │
│     - Static assets (CSS/JS/Images) │
│                                     │
│  2. Full-Page Cache (5-15 min)     │
│     - Homepage                      │
│     - Listing pages                 │
│     - Static pages                  │
│                                     │
│  3. Query Cache (MySQL)             │
│     - Frequent searches             │
│     - Popular routes/tours          │
│                                     │
│  4. OPcache (PHP)                   │
│     - Compiled PHP scripts          │
│                                     │
└─────────────────────────────────────┘
```

## Security Layers

```
┌─────────────────────────────────────┐
│       Security Measures             │
├─────────────────────────────────────┤
│                                     │
│  Layer 1: Network                   │
│  ├─ HTTPS/SSL Encryption           │
│  ├─ Secure Headers                  │
│  └─ HSTS Enabled                    │
│                                     │
│  Layer 2: Application               │
│  ├─ CSRF Token Validation          │
│  ├─ XSS Prevention                  │
│  ├─ SQL Injection (PDO)            │
│  ├─ Rate Limiting                   │
│  └─ Input Sanitization              │
│                                     │
│  Layer 3: Authentication            │
│  ├─ Password Hashing (bcrypt)      │
│  ├─ Secure Sessions                 │
│  └─ Token Expiry                    │
│                                     │
│  Layer 4: Authorization             │
│  ├─ Role-Based Access              │
│  ├─ Middleware Protection           │
│  └─ Resource Ownership Check        │
│                                     │
└─────────────────────────────────────┘
```

## File Structure & Responsibilities

```
┌─────────────────────────────────────────────────────────┐
│  Directory              Purpose                          │
├─────────────────────────────────────────────────────────┤
│  /app                   Application code                 │
│    /Controllers         Handle HTTP requests             │
│    /Models              Database interactions            │
│    /Views               HTML templates                   │
│    /Core                Framework core classes           │
│    /Middleware          Request filtering                │
│    /Services            Business logic                   │
│    /bin                 CLI scripts (cron)               │
│                                                           │
│  /public                Web-accessible files             │
│    /assets              Static resources                 │
│    index.php            Entry point                      │
│    .htaccess            Apache rules                     │
│                                                           │
│  /database              Database files                   │
│    schema.sql           DB structure                     │
│                                                           │
│  /storage               Runtime data                     │
│    /cache               Cached content                   │
│    /logs                Error/access logs                │
│    /uploads             User files                       │
│    /backups             Database backups                 │
│                                                           │
│  /vendor                Composer dependencies            │
│                                                           │
│  Root Files                                              │
│    .env                 Environment config               │
│    composer.json        Dependency manager               │
│    README.md            Project overview                 │
│    QUICKSTART.md        Setup guide                      │
│    DEPLOYMENT.md        Deploy instructions              │
└─────────────────────────────────────────────────────────┘
```

## Performance Metrics (Target)

```
┌──────────────────────────────────┐
│  Metric          Target           │
├──────────────────────────────────┤
│  Page Load       < 3 seconds      │
│  Time to First   < 1 second       │
│  Byte (TTFB)                      │
│  Database Query  < 100ms          │
│  API Response    < 200ms          │
│  Uptime          99.9%            │
│  Memory Usage    < 128MB          │
│  Disk I/O        Optimized        │
└──────────────────────────────────┘
```

## Deployment Environments

```
┌────────────────────────────────────────────────┐
│  Environment     Purpose          Config       │
├────────────────────────────────────────────────┤
│  Development     Local testing    Debug ON     │
│                                   Error display│
│                                   Test DB      │
│                                                 │
│  Staging         Pre-production   Debug OFF    │
│                  UAT testing      Clone of prod│
│                                   Test payments│
│                                                 │
│  Production      Live site        Debug OFF    │
│                                   SSL enforced │
│                                   Live payments│
│                                   Monitoring ON│
└────────────────────────────────────────────────┘
```

## Technology Choices - Why?

```
┌─────────────────────────────────────────────────────────┐
│  Technology        Reason for Choice                     │
├─────────────────────────────────────────────────────────┤
│  PHP 8.2           ✓ Shared hosting friendly            │
│                    ✓ Low memory footprint               │
│                    ✓ Mature ecosystem                   │
│                                                          │
│  Slim Framework    ✓ Lightweight (vs Laravel)           │
│                    ✓ Fast routing                       │
│                    ✓ Minimal overhead                   │
│                                                          │
│  MySQL/MariaDB     ✓ Available on all hosting           │
│                    ✓ Reliable & proven                  │
│                    ✓ Good performance                   │
│                                                          │
│  Tailwind CSS      ✓ Small bundle size                  │
│                    ✓ Utility-first approach             │
│                    ✓ Easy customization                 │
│                                                          │
│  Alpine.js         ✓ Minimal JS (15KB)                  │
│                    ✓ No build step                      │
│                    ✓ Vue-like syntax                    │
│                                                          │
│  Apache            ✓ Standard on shared hosting         │
│                    ✓ .htaccess support                  │
│                    ✓ mod_rewrite available              │
└─────────────────────────────────────────────────────────┘
```

---

**Architecture Version:** 1.0  
**Last Updated:** December 21, 2025  
**Status:** Production Ready ✅
