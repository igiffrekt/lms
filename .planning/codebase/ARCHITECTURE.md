# Architecture

**Analysis Date:** 2026-01-27

## Pattern Overview

**Overall:** Traditional MVC (Model-View-Controller) with role-based access control

**Key Characteristics:**
- Monolithic application serving multiple user roles (Admin, Instructor, Student)
- RESTful API layer alongside traditional web routes
- Database-driven configuration and settings
- Heavy use of Eloquent ORM relationships
- Authentication via Laravel Sanctum for API and session-based for web
- File upload and media processing (FFmpeg integration)

## Layers

**Presentation Layer:**
- Purpose: Render views and handle user interface
- Location: `resources/views/`
- Contains: Blade templates organized by role and feature (admin, frontend, instructor, student)
- Depends on: Controllers, Helpers for data rendering
- Used by: Web routes and frontend controllers

**API Layer:**
- Purpose: Provide JSON endpoints for mobile and frontend consumption
- Location: `app/Http/Controllers/ApiController.php` (main API controller with 923 lines)
- Contains: API endpoints for authentication, courses, enrollments, wishlist, cart, progress tracking
- Depends on: Models, Helpers, Middleware (Sanctum auth)
- Used by: Mobile apps and frontend JavaScript

**Controller Layer:**
- Purpose: Handle HTTP requests and orchestrate business logic
- Location: `app/Http/Controllers/` (108 controller files)
- Contains: Controllers organized by context:
  - `Admin/` - Admin dashboard and management (BootcampController, QuizController, etc.)
  - `Auth/` - Authentication flows (LoginController, RegisterController)
  - `frontend/` - Public-facing course and user pages
  - `instructor/` - Instructor course management (CourseController, LessonController)
  - `student/` - Student dashboard and learning (MyTeamPackageController, TutorBookingController)
  - Root level: Shared controllers (CourseController, PaymentController, SettingController)
- Depends on: Models, Helpers, Services
- Used by: Routes

**Model Layer:**
- Purpose: Database abstraction and data relationships
- Location: `app/Models/` (84 model files)
- Contains: Eloquent models with relationships:
  - Core: `User.php`, `Course.php`, `Category.php`, `Lesson.php`, `Section.php`
  - Learning: `Enrollment.php`, `Enrollments.php`, `CourseProgress.php`
  - Payment: `Payment_history.php`, `Coupon.php`, `payment_gateway/`
  - Content: `Blog.php`, `BlogCategory.php`, `Bootcamp.php`, `BootcampModule.php`
  - Support: `Chat.php`, `Message.php`, `Wishlist.php`, `CartItem.php`
- Depends on: Database migrations, relationships
- Used by: Controllers, API layer

**Helper/Utility Layer:**
- Purpose: Shared functions and utilities
- Location: `app/Helpers/`
- Contains: Global helper functions (autoloaded):
  - `Common_helper.php` (55KB) - 50+ utility functions (lesson_count, get_image_by_id, timeAgo, etc.)
  - `Api_helper.php` (27KB) - API-specific helpers
- Depends on: Models, Database
- Used by: Controllers, Views, API endpoints

**Middleware Layer:**
- Purpose: Request filtering and authentication
- Location: `app/Http/Middleware/`
- Contains: 20 middleware classes:
  - `Admin.php` - Role check for admin routes
  - `Instructor.php` - Role check for instructor routes
  - `Becomeaninstructor.php` - Instructor creation workflow
  - `EnrollCheck.php` - Course enrollment verification
  - `RecordVerification.php` - Access control
  - `WebConfig.php` - Configuration loading
  - `IpDetectorMiddleware.php` - IP detection
- Depends on: Authentication facades
- Used by: Route groups

**Configuration Layer:**
- Purpose: Application configuration and settings
- Location: `config/` and database settings tables
- Contains: 16 config files (app.php, database.php, sanctum.php, filesystems.php, etc.)
- Depends on: Environment variables (.env)
- Used by: Service providers, application bootstrap

## Data Flow

**User Authentication Flow:**

1. User submits credentials via login form or API endpoint
2. `AuthenticatedSessionController.php` or `ApiController::login()` validates credentials
3. Password verified with Hash::check() against User model
4. For API: Sanctum token created and returned
5. For Web: Session established via Laravel session middleware
6. User role (admin/instructor/student) stored in User model
7. Subsequent requests filtered by role-based middleware

**Course Access Flow:**

1. Student browses courses via `frontend/CourseController`
2. `CourseController::index()` queries Course model with category/search filters
3. Enrolled courses checked against `Enrollments` table
4. Course details with sections/lessons retrieved via Eloquent relationships
5. If enrolled: Access to lesson content, quiz, progress tracking
6. If not enrolled: Show purchase/enrollment option via `PaymentController`
7. Progress tracked in course_progress table via `PlayerController::update_progress()`

**Content Management Flow:**

1. Instructor uploads course via `instructor/CourseController::store()`
2. Course created with status='draft' or 'pending'
3. Sections created via `instructor/LessonController` (nested under course)
4. Lessons added to sections with video/attachment via `FileUploader` model
5. Admin approves course (status changes to 'active')
6. Course visible in marketplace to students
7. Video processing via FFmpeg if uploaded (laravel-ffmpeg package)

**Payment Flow:**

1. Student adds course to cart (CartItem model)
2. Proceeds to checkout via `PaymentController`
3. Payment method selected (Stripe, Razorpay, Paytm based on config)
4. Payment gateway integration via payment_gateway models
5. On success: `Payment_history` record created, course enrollment created
6. Email notification sent via `Mail` model
7. Certificate generated via `Certificate` model after course completion

**State Management:**

- **Ephemeral State:** Session data (user preferences, cart items) via Laravel session
- **Persistent State:** Database tables (users, courses, enrollments, etc.)
- **Configuration State:** Settings table, FrontendSetting table, environment variables
- **Cache:** Laravel cache facades for frequently accessed data

## Key Abstractions

**User Roles:**
- Purpose: Separate concerns between admin, instructor, student, and guest users
- Examples: `app/Http/Middleware/Admin.php`, `app/Http/Middleware/Instructor.php`
- Pattern: Role checked via `auth()->user()->role == 'admin'` in controllers and middleware

**Course Content Hierarchy:**
- Purpose: Organize learning materials into nested structure
- Examples: `app/Models/Course.php`, `app/Models/Section.php`, `app/Models/Lesson.php`
- Pattern: Eloquent relationships (hasMany, belongsTo) for traversal

**Enrollment Management:**
- Purpose: Track which students have access to which courses
- Examples: `app/Models/Enrollments.php`, `app/Models/CourseProgress.php`
- Pattern: Query filters check enrollment before content access

**Payment Gateway Abstraction:**
- Purpose: Support multiple payment providers (Stripe, Razorpay, Paytm)
- Examples: `app/Models/payment_gateway/` directory
- Pattern: Different handler classes for each gateway, config selection

**File Upload Handling:**
- Purpose: Centralized file management with path resolution
- Examples: `app/Models/FileUploader.php`, `app/Helpers/Common_helper.php::get_image()`
- Pattern: FileUploader model stores metadata, helper resolves full paths

## Entry Points

**Web Application:**
- Location: `routes/web.php`
- Triggers: HTTP GET/POST requests to domain
- Responsibilities: Route requests to appropriate controller based on path/verb

**API Endpoints:**
- Location: `routes/api.php`
- Triggers: HTTP requests to /api/v1/* paths with Sanctum token
- Responsibilities: Return JSON responses for mobile/JS clients

**Installation Workflow:**
- Location: `app/Http/Controllers/InstallController.php`
- Triggers: GET requests to /install/* on fresh installation
- Responsibilities: Database setup, configuration validation, demo data import

**Console Commands:**
- Location: `app/Console/Kernel.php`, scheduled tasks
- Triggers: Laravel scheduler or manual artisan invocation
- Responsibilities: Background jobs, cron tasks, maintenance

## Error Handling

**Strategy:** Exception-based with response formatting

**Patterns:**
- **Validation:** `Validator::make()` with custom error messages before database operations
- **Authentication:** Redirect to login or 401 response if auth fails
- **Authorization:** Role check in middleware, redirect to home if unauthorized
- **Database:** Try-catch around complex queries with user-friendly error messages
- **HTTP Exceptions:** `abort(404)` for not found, `abort(403)` for forbidden
- **Custom Exceptions:** `app/Exceptions/Handler.php` catches and renders exceptions

## Cross-Cutting Concerns

**Logging:** Laravel logging facade, logs stored in `storage/logs/`, configured in `config/logging.php`

**Validation:**
- Form validation: `Illuminate\Support\Facades\Validator` with rule-based validation
- Database constraints: Foreign keys, unique constraints enforced at DB level
- Example: `CourseController::index()` validates category/search parameters before querying

**Authentication:**
- API: Laravel Sanctum personal access tokens in Authorization header
- Web: Session-based via Laravel middleware and routes/web.php groups
- Two factor: Not detected in current codebase

**Authorization:**
- Role-based: Check role field in User model against middleware
- Resource-based: Check user_id field in models (e.g., instructor owns course)
- Example: Instructor can only edit own courses via `instructor/CourseController`

**File Operations:**
- Upload handling: `FileUploader::upload()` helper with path sanitization
- Deletion: File cleanup on model deletion or manual admin action
- Caching: Asset URLs cached via `get_image()` helper with optimization flag
- Storage: Public disk for user-accessible files, storage disk for backups

---

*Architecture analysis: 2026-01-27*
