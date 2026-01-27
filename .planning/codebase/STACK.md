# Technology Stack

**Analysis Date:** 2026-01-27

## Languages

**Primary:**
- PHP 8.1+ - Backend application framework and business logic

**Secondary:**
- JavaScript/Node.js - Frontend build tooling and asset compilation
- Blade templating - Laravel view rendering engine

## Runtime

**Environment:**
- PHP 8.1 (composer.json requires `^8.1`)
- Laravel 11.0 framework

**Package Manager:**
- Composer - PHP dependency management
- Lockfile: Present (composer.lock)
- Node Package Manager (npm) - JavaScript dependencies for build tools

## Frameworks

**Core:**
- Laravel Framework 11.0 - Full-stack web application framework
- Laravel Sanctum 4.0 - API token authentication and CSRF protection
- Laravel Tinker 2.8 - Interactive REPL for debugging

**Frontend:**
- Vite 4.0.0 - Modern JavaScript bundler and build tool
- Tailwind CSS 3.1.0 - Utility-first CSS framework
- Alpine.js 3.4.2 - Lightweight JavaScript framework for interactivity

**Testing:**
- PHPUnit 10.0 - PHP unit testing framework
- Mockery 1.4.4 - Object mocking library for testing
- Laravel Breeze 2.0 - Minimal authentication scaffolding
- Laravel Pest - Optional testing framework (plugin allowed in composer config)

**Build/Dev:**
- Laravel Vite Plugin 0.7.2 - Laravel integration for Vite
- Laravel Pint 1.0 - Code style fixer
- PostCSS 8.4.6 - CSS transformation tool
- Autoprefixer 10.4.2 - CSS vendor prefixing
- Tailwind Forms 0.5.2 - Form styling plugin
- Laravel Sail 1.18 - Docker development environment
- Spatie Laravel Ignition 2.0 - Error page handler
- Nunomaduro Collision 8.1 - Error formatter for CLI

## Key Dependencies

**Critical:**
- Firebase JWT 6.10 - JWT token generation and validation
- Guzzle HTTP 7.2 - HTTP client for external API calls
- Intervention Image 2.7 - Image manipulation and processing

**Video Processing:**
- pbmedia Laravel FFmpeg 8.6 - Laravel integration for FFmpeg
- php-ffmpeg 1.3 - PHP FFmpeg wrapper for video encoding and manipulation

**Payment Gateways:**
- Razorpay SDK 2.8 - Razorpay payment processing
- Stripe PHP SDK 12.5 - Stripe payment processing
- Paytm Checksum 1.1 - Paytm payment gateway checksum utilities
- Multiple payment gateway integrations available (see app/Models/payment_gateway/)

**Utilities:**
- Simple QR Code 4.2 - QR code generation

## Configuration

**Environment:**
- Configuration via `.env` file (present: `.env`, `.env.example`)
- Key environment variables:
  - `APP_NAME`, `APP_ENV`, `APP_DEBUG` - Application identity
  - `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` - Database connection
  - `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` - Email configuration
  - `RAZORPAY_KEY`, `RAZORPAY_SECRET` - Razorpay credentials (exposed in .env)
  - `AWS_*` - AWS S3 storage credentials
  - `PUSHER_*` - Pusher WebSocket service credentials
  - `REDIS_*` - Redis cache/queue connection
  - `MEMCACHED_HOST` - Memcached configuration

**Build:**
- `vite.config.js` - Vite build configuration (standard Laravel setup)
- `tailwind.config.js` - Tailwind CSS configuration (standard)
- `postcss.config.js` - PostCSS configuration (standard)
- `.prettierrc` - Code formatting rules (if present)
- `.eslintrc` - JavaScript linting rules (if present)

**Database:**
- MySQL 5.7+ default (configurable to PostgreSQL, SQLite, SQL Server)
- Uses Laravel migrations system
- Connection file: `config/database.php`
- Multiple connection support (MySQL shown as primary)

## Platform Requirements

**Development:**
- PHP 8.1 or higher with extensions:
  - pdo_mysql (for MySQL connections)
  - curl (for HTTP requests)
  - gd or imagick (for image manipulation)
  - ffmpeg and ffprobe binaries (for video processing)
- Composer installed
- Node.js and npm (for frontend build)
- Optional: Docker (for Laravel Sail)

**Production:**
- Linux server with PHP 8.1+ and required extensions
- MySQL 5.7+ or compatible database
- Web server (Nginx/Apache)
- Redis (optional, for caching and queues)
- Memcached (optional)
- FFmpeg and FFprobe binaries (required for video courses)
- AWS S3 or local filesystem for file storage
- SMTP server or Mail service provider (Mailgun, SendGrid, etc.)

---

*Stack analysis: 2026-01-27*
