# Codebase Structure

**Analysis Date:** 2026-01-27

## Directory Layout

```
Academy-LMS/
├── app/                       # Application code (PSR-4 autoloaded)
│   ├── Console/               # Artisan commands and scheduling
│   ├── Exceptions/            # Custom exception classes
│   ├── Helpers/               # Global helper functions (autoloaded)
│   ├── Http/
│   │   ├── Controllers/       # HTTP request handlers (108 controllers)
│   │   ├── Middleware/        # Request filtering and auth (20 middleware)
│   │   └── Requests/          # Form request validation classes
│   ├── Mail/                  # Mailable classes for email
│   ├── Models/                # Eloquent database models (84 models)
│   ├── Notifications/         # Notification classes
│   ├── Providers/             # Service providers
│   └── View/                  # View components
├── bootstrap/                 # Bootstrap cache directory
├── config/                    # Configuration files (16 config files)
├── database/
│   ├── factories/             # Model factories for testing
│   ├── migrations/            # Schema migrations
│   └── seeders/               # Database seeders
├── public/                    # Web root (served by web server)
│   ├── assets/                # Frontend assets (CSS, JS, images)
│   │   └── backend/           # Backend admin assets
│   ├── build/                 # Compiled assets
│   └── uploads/               # User uploaded files
├── resources/
│   ├── css/                   # Stylesheets
│   ├── js/                    # JavaScript files
│   └── views/                 # Blade templates
├── routes/                    # Route definitions
│   ├── web.php                # Web routes
│   └── api.php                # API routes
├── storage/                   # Application storage (logs, sessions, cache)
├── tests/                     # Test files
├── .env                       # Environment variables (local config)
├── .env.example               # Example environment file
├── composer.json              # PHP dependencies
├── composer.lock              # Dependency lock file
├── package.json               # Node dependencies
└── artisan                    # Laravel CLI tool
```

## Directory Purposes

**app/Console:**
- Purpose: Artisan commands and task scheduling
- Contains: Kernel.php (command registration), command classes
- Key files: `app/Console/Kernel.php`

**app/Exceptions:**
- Purpose: Custom exception handling
- Contains: Handler.php (exception rendering)
- Key files: `app/Exceptions/Handler.php`

**app/Helpers:**
- Purpose: Shared utility functions
- Contains: Helper files with global functions
- Key files: `app/Helpers/Common_helper.php` (55KB), `app/Helpers/Api_helper.php` (27KB)
- Autoloaded: Yes, functions available everywhere via `composer.json`

**app/Http/Controllers:**
- Purpose: HTTP request handling and business logic
- Contains: 108 controller files organized by context
  - `Admin/` - Admin dashboard controllers
  - `Auth/` - Authentication controllers
  - `frontend/` - Public-facing page controllers
  - `instructor/` - Instructor management controllers
  - `student/` - Student learning controllers
  - Root level: Shared controllers (Course, Payment, Settings, etc.)
- Key files: `app/Http/Controllers/ApiController.php` (923 lines), `app/Http/Controllers/SettingController.php` (1114 lines)

**app/Http/Middleware:**
- Purpose: Request filtering and authentication
- Contains: 20 middleware classes
  - Role checking: `Admin.php`, `Instructor.php`, `Becomeaninstructor.php`
  - Access control: `EnrollCheck.php`, `ParmissionCheckRoute.php`, `RecordVerification.php`
  - Configuration: `WebConfig.php`, `IpDetectorMiddleware.php`
- Key files: `app/Http/Middleware/Admin.php`, `app/Http/Middleware/Instructor.php`

**app/Http/Requests:**
- Purpose: Form request validation
- Contains: Request classes with validation rules
- Key files: `app/Http/Requests/Auth/` directory for authentication requests

**app/Mail:**
- Purpose: Mailable email classes
- Contains: Email notification classes
- Key files: `app/Mail/Mailer.php` and other mailable classes

**app/Models:**
- Purpose: Database abstraction layer via Eloquent ORM
- Contains: 84 model files representing database tables
  - Core: User, Course, Category, Section, Lesson, Enrollment
  - Payment: Payment_history, Coupon, payment_gateway/
  - Content: Blog, BlogCategory, Bootcamp, Article
  - Support: Chat, Message, Wishlist, CartItem, Review
- Key files: `app/Models/User.php`, `app/Models/Course.php`, `app/Models/Lesson.php`

**app/Notifications:**
- Purpose: Email and notification delivery
- Contains: Notification classes
- Key files: `app/Notifications/CustomEmailVerificationNotification.php`

**app/Providers:**
- Purpose: Service registration and bootstrapping
- Contains: Service provider classes
- Key files: `app/Providers/AppServiceProvider.php`

**app/View:**
- Purpose: View components and component classes
- Contains: Blade view component classes
- Key files: `app/View/Components/` directory

**config/:**
- Purpose: Application configuration files
- Contains: 16 configuration files
  - `app.php` - Application settings
  - `database.php` - Database connections
  - `auth.php` - Authentication configuration
  - `sanctum.php` - API token configuration
  - `filesystems.php` - File storage configuration
  - `laravel-ffmpeg.php` - Video processing configuration
  - Others: mail, cache, session, queue, logging, broadcasting, cors

**database/migrations:**
- Purpose: Database schema version control
- Contains: Migration files for all tables
- Naming: `YYYY_MM_DD_HHMMSS_table_name.php`
- Key tables: users, courses, sections, lessons, enrollments, payment_histories

**database/factories:**
- Purpose: Generate test data
- Contains: Factory classes for models
- Usage: Used in seeders and tests

**database/seeders:**
- Purpose: Populate database with initial data
- Contains: Seeder classes
- Key files: `database/seeders/DatabaseSeeder.php`

**public/:**
- Purpose: Web root directory
- Contains: Static assets and entry point
- Key files: `public/index.php` (entry point), `public/.htaccess` (routing)
- Subdirectories:
  - `assets/` - Frontend and backend assets
  - `uploads/` - User-uploaded files
  - `build/` - Compiled JavaScript/CSS from assets

**resources/views:**
- Purpose: Blade template files
- Contains: .blade.php files organized by role
  - `admin/` - Admin dashboard views
  - `frontend/` - Public-facing views
  - `instructor/` - Instructor views
  - `student/` - Student views
  - `layouts/` - Shared layouts
  - `auth/` - Authentication views

**resources/css** and **resources/js:**
- Purpose: Source assets before compilation
- Contains: CSS and JavaScript source files
- Compiled to: `public/build/` via Laravel asset compilation

**routes/:**
- Purpose: HTTP route definitions
- Contains: 2 route files
  - `web.php` - Web routes (74 lines, 5 route groups including installation)
  - `api.php` - API routes (50+ endpoints)

**storage/:**
- Purpose: Application storage (logs, sessions, cache)
- Contains:
  - `logs/` - Application logs
  - `sessions/` - Session files
  - `cache/` - Cache files
  - `app/` - Application uploads and temporary files

**tests/:**
- Purpose: Test files
- Contains: Feature and unit tests
- Subdirectories:
  - `Feature/` - Functional tests
  - `Unit/` - Unit tests
- Config: `phpunit.xml` defines test configuration

## Key File Locations

**Entry Points:**
- `public/index.php` - Web application entry point
- `routes/web.php` - Web route definitions
- `routes/api.php` - API endpoint definitions
- `app/Http/Controllers/InstallController.php` - Installation wizard (lines 290)

**Configuration:**
- `.env` - Environment variables (DB credentials, API keys, etc.)
- `config/app.php` - Application name, timezone, locale
- `config/database.php` - Database connection settings
- `config/filesystems.php` - File storage configuration

**Core Logic:**
- `app/Http/Controllers/CourseController.php` - Course listing and management (545 lines)
- `app/Http/Controllers/ApiController.php` - API endpoints (923 lines)
- `app/Http/Controllers/SettingController.php` - System configuration (1114 lines)
- `app/Http/Controllers/PaymentController.php` - Payment processing (445 lines)
- `app/Models/Course.php` - Course model with relationships
- `app/Models/User.php` - User model with authentication
- `app/Helpers/Common_helper.php` - 50+ utility functions (55KB)

**Testing:**
- `tests/Feature/` - Feature test files
- `tests/Unit/` - Unit test files
- `phpunit.xml` - PHPUnit configuration

**Authentication:**
- `app/Http/Controllers/Auth/AuthenticatedSessionController.php` - Login
- `app/Http/Controllers/Auth/RegisteredUserController.php` - Registration
- `app/Models/User.php` - User model
- `routes/web.php` - Auth middleware groups

**Database:**
- `database/migrations/` - Schema migrations
- `database/factories/` - Model factories
- `database/seeders/` - Database seeders
- `config/database.php` - Connection configuration

## Naming Conventions

**Files:**
- Controllers: PascalCase with Controller suffix (e.g., `CourseController.php`, `AdminUserController.php`)
- Models: Singular PascalCase (e.g., `Course.php`, `User.php`, `BlogComment.php`)
- Migrations: Timestamp_snake_case_action (e.g., `2023_04_09_111506_create_courses_table.php`)
- Views: snake_case.blade.php (e.g., `course_list.blade.php`)
- Middleware: PascalCase (e.g., `Admin.php`, `EnrollCheck.php`)
- Helpers: Snake_case.php (e.g., `Common_helper.php`, `Api_helper.php`)

**Directories:**
- Controllers: Organized by role (Admin/, Auth/, frontend/, instructor/, student/)
- Models: Flat structure with subdirectories for payment-related (payment_gateway/)
- Views: Organized by role and feature (admin/dashboard/, frontend/courses/)
- Routes: Grouped by authentication state and role

## Where to Add New Code

**New Feature:**
- Primary code: Create controller in `app/Http/Controllers/` or subdirectory (e.g., `app/Http/Controllers/YourFeatureController.php`)
- Model: Create model in `app/Models/YourFeature.php` with relationships
- Migration: Create migration in `database/migrations/` for new tables
- Routes: Add route in `routes/web.php` (web) or `routes/api.php` (API)
- Views: Create view in `resources/views/yourfeature/` directory
- Tests: Add test in `tests/Feature/` for controller tests

**New Component/Module:**
- Implementation: Create directory under `app/Http/Controllers/` (e.g., `app/Http/Controllers/YourModule/`)
- Models: Add related models in `app/Models/` (flat or subdirectory if complex)
- Middleware: Add role/access middleware in `app/Http/Middleware/` if needed
- Service class: Optional - create in `app/Services/YourModuleService.php` for complex business logic

**Utilities/Helpers:**
- Shared helpers: Add global function to `app/Helpers/Common_helper.php` or create new `app/Helpers/YourHelper.php`
- Auto-registration: Add to `composer.json` autoload files section if new file
- API helpers: Add to `app/Helpers/Api_helper.php` if API-specific

**Shared Functionality:**
- Base controller: Extend `app/Http/Controllers/Controller.php`
- Middleware: Add new middleware to `app/Http/Middleware/` and register in `app/Http/Kernel.php`
- Service provider: Add service registration in `app/Providers/AppServiceProvider.php` or new provider in `app/Providers/`

## Special Directories

**public/uploads:**
- Purpose: User-generated uploads (course videos, profile pictures, attachments)
- Generated: Yes, created at runtime
- Committed: No, ignored by .gitignore
- Size management: Manual cleanup or scheduled deletion of old files

**storage/:**
- Purpose: Application cache, sessions, logs
- Generated: Yes, created and written at runtime
- Committed: No, ignored by .gitignore
- Cleanup: Clear via `php artisan cache:clear`, `php artisan config:clear`

**bootstrap/cache/:**
- Purpose: Laravel bootstrap cache (optimized config and routes)
- Generated: Yes, created via `php artisan config:cache`
- Committed: No, ignored by .gitignore
- Notes: Must clear in .env changes or config file updates

**vendor/:**
- Purpose: Composer dependencies
- Generated: Yes, via `composer install/update`
- Committed: No, ignored by .gitignore
- Installation: Run `composer install` in development, `composer install --no-dev` in production

**node_modules/:**
- Purpose: NPM dependencies for frontend build tools
- Generated: Yes, via `npm install`
- Committed: No, ignored by .gitignore
- Notes: Only if frontend asset compilation is used

**public/build/ and public/assets/backend/:**
- Purpose: Compiled frontend assets
- Generated: Yes, via `npm run build` or asset publishing
- Committed: Partially - build/ may be ignored, assets/backend/ usually committed
- Deployment: Run `npm install && npm run build` if assets changed

---

*Structure analysis: 2026-01-27*
