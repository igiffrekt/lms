# Coding Conventions

**Analysis Date:** 2026-01-27

## Naming Patterns

**Files:**
- Controllers: PascalCase, suffix "Controller" - e.g., `CategoryController.php`, `ApiController.php`
- Models: PascalCase - e.g., `Course.php`, `User.php`, `BootcampCategory.php`
- Middleware: PascalCase - e.g., `Admin.php`, `Authenticate.php`, `Instructor.php`
- Helpers: snake_case with "_helper" suffix - e.g., `Common_helper.php`, `Api_helper.php`
- Requests: PascalCase suffix "Request" - e.g., `ProfileUpdateRequest.php`
- Exception classes: PascalCase suffix "Handler" - e.g., `Handler.php`

**Functions:**
- camelCase for method names - e.g., `login()`, `signup()`, `category()`, `sendEmailVerificationNotification()`
- snake_case for global helper functions - e.g., `get_src()`, `lesson_count()`, `get_blog_category_name()`, `timeAgo()`, `enroll_history()`, `course_data()`, `get_photo()`
- Getter functions prefixed with "get_" - e.g., `get_user_info()`, `get_image_by_id()`, `get_src()`
- Count functions suffixed with "_count" - e.g., `lesson_count()`, `section_count()`, `count_blogs_by_category()`

**Variables:**
- camelCase for local/instance variables - e.g., `$page_data`, `$validated`, `$pre_data`, `$query`, `$user_data`, `$average_rating`, `$total_enrollment`
- snake_case in arrays and data structures - e.g., `'parent_id'`, `'email_verified_at'`, `'thumbnail'`, `'category_logo'`
- All caps with underscores for constants where applicable

**Types:**
- Models use singular or plural contextually - e.g., `User`, `Course`, `Enrollment` vs `Enrollments`
- Relationship methods use singular for single results - e.g., `category()`, `creator()`
- Relationship methods use plural for collections - e.g., `sections()`, `lessons()`, `instructors()`

## Code Style

**Formatting:**
- 4-space indentation (Laravel standard)
- No automated code formatter in use (no Pint or Prettier config detected)
- Follow PSR-12 conventions implicitly
- Line breaks follow Laravel conventions with single blank lines between methods

**Linting:**
- No linting tool configured (no `.eslintrc` or similar found)
- Code style enforcement is implicit rather than automated

## Import Organization

**Order:**
1. PHP opening tag `<?php`
2. Namespace declaration
3. Use statements (facades, models, other classes)
4. Class declaration

**Pattern Examples:**
```php
<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ApiController extends Controller
{
```

**Path Aliases:**
- App namespace mapped to `app/` via autoload in `composer.json`
- Database\Factories mapped to `database/factories/`
- Database\Seeders mapped to `database/seeders/`
- Tests namespace mapped to `tests/`

## Error Handling

**Patterns:**
- Exception Handler in `app/Exceptions/Handler.php` catches all exceptions
- HTTP exceptions intercepted for custom error pages (404, 500)
- Validation exceptions use `$request->validate()` with array rules returning validated data
- Manual validation with `Validator::make()` for complex scenarios
- Response-based error handling returns JSON with message and HTTP status
- Eloquent `withDefault()` used for missing relationships

**Example:**
```php
$validated = $request->validate([
    'title' => 'required|max:255',
    'parent_id' => 'required|numeric|min:0',
]);

if (Category::where('slug', slugify($request->title))->count() > 0) {
    return redirect(route('admin.categories'))->with('error', get_phrase('...'));
}
```

## Logging

**Framework:** Laravel's built-in logging via `Illuminate\Support\Facades\Log`

**Patterns:**
- Direct Log facade usage not extensively seen in application code
- Exception Handler logs via parent exception handler framework
- API responses provide message strings for client-side error handling

## Comments

**When to Comment:**
- JSDoc-style comments used for property documentation
- Comments minimal in code (implicit style)
- Type hints preferred over comments for documentation

**JSDoc/TSDoc:**
```php
/**
 * The attributes that are mass assignable.
 *
 * @var array<int, string>
 */
protected $fillable = [
    'name',
    'email',
];

/**
 * A list of exception types with their corresponding custom log levels.
 *
 * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
 */
protected $levels = [];
```

## Function Design

**Size:** Methods vary widely; some controllers have methods 5-50 lines. No enforced maximum.

**Parameters:**
- Type hints used for models and classes: `(Request $request)`, `($id)` (untyped for primitives)
- Optional parameters after required ones
- Default values common: `function __construct($type = '')`

**Return Values:**
- Explicit return types in modern code: `public function handle(Request $request, Closure $next): Response`
- Some legacy methods lack return types: `public function test_users_can_authenticate_using_the_login_screen(): void`

## Module Design

**Exports:**
- Controllers export via class declaration in namespace
- Helpers declared with `if (!function_exists('function_name')) { }` check to prevent redeclaration

**Barrel Files:**
- Not used in this codebase
- Models imported individually or via model imports in helpers

**Example Model with Relationships:**
```php
class Course extends Model
{
    use HasFactory;

    public function category() {
        return $this->belongsTo(Category::class)->withDefault();
    }

    public function sections() {
        return $this->hasMany(Section::class);
    }
}
```

**Middleware Pattern:**
```php
public function handle(Request $request, Closure $next): Response
{
    if(Auth::check() && auth()->user()->role == 'admin'){
        return $next($request);
    }else{
        return redirect(route('login'));
    }
}
```

---

*Convention analysis: 2026-01-27*
