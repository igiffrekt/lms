# External Integrations

**Analysis Date:** 2026-01-27

## APIs & External Services

**Payment Processing:**
- Razorpay - Payment gateway for course purchases and transactions
  - SDK/Client: `razorpay/razorpay` 2.8
  - Auth: Environment variables `RAZORPAY_KEY`, `RAZORPAY_SECRET`
  - Implementation: `app/Models/payment_gateway/Razorpay.php`
  - API Endpoint: `https://api.razorpay.com/v1/payments/`
  - Webhook: Payment notifications received at route `payment-notification/{identifier?}` (routes/payment.php)

- Stripe - Payment gateway for course purchases
  - SDK/Client: `stripe/stripe-php` 12.5
  - Auth: API keys from `config/services.php` and database payment_gateways table
  - Implementation: `app/Models/payment_gateway/StripePay.php`
  - Supports test and live mode via database configuration
  - Webhook: Payment notifications received at route `payment-notification/{identifier?}`

- Paytm - Indian payment gateway
  - SDK/Client: `paytm/paytmchecksum` 1.1
  - Implementation: `app/Models/payment_gateway/Paytm.php`
  - Custom route: `payment/make/{identifier}/status` for payment callbacks
  - Webhook: Payment status callbacks (routes/payment.php)

**Additional Payment Gateways:**
- PayPal - Integration available at `app/Models/payment_gateway/Paypal.php`
- Paystack - Integration available at `app/Models/payment_gateway/Paystack.php`
- Flutterwave - Integration available at `app/Models/payment_gateway/Flutterwave.php`
- SSLCommerz - Integration available at `app/Models/payment_gateway/Sslcommerz.php`
- Aamarpay - Integration available at `app/Models/payment_gateway/Aamarpay.php`
- Doku - Integration available at `app/Models/payment_gateway/Doku.php`
- Maxicash - Integration available at `app/Models/payment_gateway/Maxicash.php`

**HTTP Client:**
- Guzzle HTTP 7.2 - Used for making HTTP requests to external APIs

## Data Storage

**Databases:**
- MySQL 5.7+ (primary, configured in DB_CONNECTION=mysql)
  - Connection env vars: DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
  - Client: Laravel Query Builder (Eloquent ORM)
  - Charset: utf8mb4 with unicode collation
  - SSL support available via MYSQL_ATTR_SSL_CA env var

- PostgreSQL (configurable alternative)
  - Connection env vars: DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD

- SQLite (configurable alternative)
  - File-based database option

- SQL Server (configurable alternative)
  - Connection support with encryption options

**File Storage:**
- Local filesystem: Default via `FILESYSTEM_DISK=local`
  - Root directory: `storage/app`
  - Public files: `storage/app/public` (accessible via `/storage` URL)
- AWS S3: Optional cloud storage via filesystem configuration
  - Env vars: AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, AWS_DEFAULT_REGION, AWS_BUCKET, AWS_ENDPOINT
  - Configuration: `config/filesystems.php`

**Caching:**
- File-based: Default `CACHE_DRIVER=file`
- Redis: Optional via `config/database.php`
  - Connection env vars: REDIS_HOST, REDIS_PASSWORD, REDIS_PORT, REDIS_DB
  - Separate cache database: REDIS_CACHE_DB
- Memcached: Optional via MEMCACHED_HOST env var

## Authentication & Identity

**Auth Provider:**
- Custom/Eloquent (session-based)
  - Guard: 'web' (session-based authentication)
  - Provider: Eloquent ORM using `App\Models\User` model
  - Configuration: `config/auth.php`

**API Authentication:**
- Laravel Sanctum 4.0 - Token-based API authentication
  - Stateful domains: localhost, 127.0.0.1, ::1, and configured APP_URL
  - Middleware: `auth:sanctum` guard
  - Token expiration: Configurable via SANCTUM_EXPIRATION env var (currently null = no expiration)
  - Routes: API routes at `routes/api.php` using Sanctum middleware

**Password Reset:**
- Token-based with configurable expiry (60 minutes default)
- Throttled to prevent abuse (60 seconds between reset token generation)
- Custom notification: `app/Notifications/CustomResetPasswordNotification.php`

**Email Verification:**
- Custom verification notification: `app/Notifications/CustomEmailVerificationNotification.php`

## Monitoring & Observability

**Error Tracking:**
- Spatie Laravel Ignition - Error page and debugging tool
- No external error tracking service detected (Sentry, Rollbar, etc.)

**Logs:**
- Monolog-based logging via Laravel
- Drivers: Stack, Single, Daily, Slack, Syslog, ErrorLog
- Default: Stack driver (routes/channels.php)
- Log channel: Configurable via LOG_CHANNEL env var (default: 'stack')
- Log level: Configurable via LOG_LEVEL env var (default: 'debug')
- File location: `storage/logs/`

**Broadcasting/Real-time Events:**
- Pusher (optional) - WebSocket service for real-time notifications
  - Env vars: PUSHER_APP_ID, PUSHER_APP_KEY, PUSHER_APP_SECRET, PUSHER_HOST, PUSHER_PORT, PUSHER_SCHEME, PUSHER_APP_CLUSTER
  - Configuration: `config/broadcasting.php`
  - Default driver: 'null' (disabled by default in .env)
  - Channels: `routes/channels.php` - User-specific channels for notifications

## CI/CD & Deployment

**Hosting:**
- Flexible (no specific hosting binding detected)
- Supports traditional Linux servers with LEMP/LAMP stack
- Docker support via Laravel Sail

**CI Pipeline:**
- No CI/CD configuration detected (no GitHub Actions, GitLab CI, etc.)
- Laravel Pint available for code style checks
- PHPUnit for automated testing

## Environment Configuration

**Required env vars:**
- `APP_NAME` - Application name
- `APP_ENV` - Environment (local/production/testing)
- `APP_KEY` - Encryption key (generated by `artisan key:generate`)
- `APP_URL` - Application base URL
- `DB_CONNECTION` - Database driver
- `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` - Database credentials
- `MAIL_MAILER` - Mail driver (smtp, mailgun, ses, etc.)
- `MAIL_HOST`, `MAIL_PORT` - SMTP configuration

**Optional but important:**
- `RAZORPAY_KEY`, `RAZORPAY_SECRET` - Razorpay integration
- `STRIPE_SECRET_KEY`, `STRIPE_LIVE_KEY` - Stripe integration (via database)
- `AWS_*` - S3 storage integration
- `REDIS_*` - Redis caching integration
- `PUSHER_*` - Real-time events (Pusher)

**Secrets location:**
- `.env` file (development only)
- Environment variables should be set on server for production
- Payment gateway credentials stored in database `payment_gateways` table (encrypted via JSON)
- User payment keys stored in `users.paymentkeys` column (JSON format)

## Webhooks & Callbacks

**Incoming:**
- Payment notifications: `payment-notification/{identifier?}` (POST/GET)
  - Handler: `PaymentController@payment_notification`
  - Processes callbacks from Razorpay, Stripe, Paytm, and other gateways
  - Routes: `routes/payment.php`

- Paytm payment status: `payment/make/{identifier}/status` (GET)
  - Handler: `PaymentController@paytm_paymentCallback`
  - Specific callback endpoint for Paytm integration

**Outgoing:**
- Email notifications sent via configured mail driver (SMTP, Mailgun, SES, etc.)
- Log-based notifications possible (via log broadcasting driver)

## Video Processing Integration

**FFmpeg:**
- pbmedia Laravel FFmpeg 8.6 - Laravel wrapper for video processing
- php-ffmpeg 1.3 - Core FFmpeg bindings
- Configuration: `config/laravel-ffmpeg.php`
- Binary paths: FFMPEG_BINARIES, FFPROBE_BINARIES env vars
- Thread count: 12 (configurable)
- Timeout: 3600 seconds (1 hour)
- Temporary files: Stored in system temp directory or FFMPEG_TEMPORARY_FILES_ROOT
- Use case: Video course content encoding and transcoding

## Utilities

**QR Code Generation:**
- Simple QR Code 4.2 - QR code generation for certificates, course codes, etc.

**Mail Service:**
- Custom mail handler: `app/Mail/Mailer.php`
- Supports multiple mail drivers: SMTP, Mailgun, SendGrid (SES), Postmark

---

*Integration audit: 2026-01-27*
