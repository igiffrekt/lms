# Testing Patterns

**Analysis Date:** 2026-01-27

## Test Framework

**Runner:**
- PHPUnit 10.0
- Config: `phpunit.xml`

**Assertion Library:**
- PHPUnit native assertions
- Laravel testing assertions via `Tests\TestCase`

**Run Commands:**
```bash
./vendor/bin/phpunit              # Run all tests
./vendor/bin/phpunit --filter=    # Run specific test
./vendor/bin/phpunit --coverage   # Generate coverage report
php artisan test                  # Alternative test runner
```

## Test File Organization

**Location:**
- Separate directory structure: `tests/` root directory
- Feature tests: `tests/Feature/`
- Unit tests: `tests/Unit/`

**Naming:**
- Pattern: `[TestSubject]Test.php`
- Examples: `AuthenticationTest.php`, `RegistrationTest.php`, `ExampleTest.php`, `ProfileTest.php`

**Structure:**
```
tests/
├── Unit/
│   └── ExampleTest.php
├── Feature/
│   ├── Auth/
│   │   ├── AuthenticationTest.php
│   │   ├── EmailVerificationTest.php
│   │   ├── PasswordConfirmationTest.php
│   │   ├── PasswordResetTest.php
│   │   ├── PasswordUpdateTest.php
│   │   └── RegistrationTest.php
│   ├── ExampleTest.php
│   └── ProfileTest.php
├── CreatesApplication.php
└── TestCase.php
```

## Test Structure

**Suite Organization:**
```php
<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(RouteServiceProvider::HOME);
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }
}
```

**Patterns:**
- Setup: Use traits like `RefreshDatabase` for database state management
- Database State: `RefreshDatabase` trait rolls back and migrates for each test
- Assertions: PHP Unit assertions and Laravel HTTP response assertions

## Mocking

**Framework:** Mockery (laravel/mockery `^1.4.4`)

**Patterns:**
- Not extensively used in examined feature tests
- Database mocking via `RefreshDatabase` trait instead of explicit mocking
- User creation via factories: `User::factory()->create()`

**What to Mock:**
- External API calls
- File system operations
- Complex dependencies

**What NOT to Mock:**
- Database models (use factories and `RefreshDatabase` instead)
- Simple queries (test with real data)

## Fixtures and Factories

**Test Data:**
```php
// Creating test user for authentication tests
$user = User::factory()->create();

// Using factory defaults with overrides
$user = User::factory()->create([
    'email' => 'custom@example.com',
]);
```

**Location:**
- Factories: `database/factories/` (Laravel standard location)
- Base TestCase: `tests/TestCase.php`
- Application bootstrap: `tests/CreatesApplication.php`

**Factory Pattern:**
```php
// In tests, models use HasFactory trait
class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, Notifiable;
}

// Used in tests as:
$user = User::factory()->create();
```

## Coverage

**Requirements:** Coverage tracking configured but no enforced target

**View Coverage:**
```bash
./vendor/bin/phpunit --coverage-html ./coverage
```

**Coverage Configuration in phpunit.xml:**
```xml
<coverage>
    <include>
        <directory suffix=".php">./app</directory>
    </include>
</coverage>
```

## Test Types

**Unit Tests:**
- Location: `tests/Unit/`
- Scope: Individual class/method testing
- Example: `ExampleTest.php` uses direct PHPUnit TestCase
- Pattern: No database interaction (no `RefreshDatabase` trait)

```php
<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }
}
```

**Feature Tests:**
- Location: `tests/Feature/`
- Scope: Full application flow testing (HTTP requests, database, etc.)
- Uses: `Tests\TestCase` which extends `Illuminate\Foundation\Testing\TestCase`
- Includes: HTTP response assertions, database assertions, authentication checks

```php
<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}
```

**E2E Tests:**
- Framework: Not detected in current codebase
- Note: Application has UI but no E2E test framework configured

## Common Patterns

**Async Testing:**
- Not applicable (PHP synchronous execution)
- Use Job facades for queue testing if needed

**Error Testing:**
```php
public function test_users_can_not_authenticate_with_invalid_password(): void
{
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();  // Asserts authentication failed
}
```

**HTTP Response Assertions:**
```php
// Status code assertions
$response->assertStatus(200);
$response->assertStatus(200);

// Redirect assertions
$response->assertRedirect(RouteServiceProvider::HOME);

// Authentication assertions
$this->assertAuthenticated();
$this->assertGuest();
```

**Database Assertions:**
```php
// Using RefreshDatabase to maintain fresh DB state
use Illuminate\Foundation\Testing\RefreshDatabase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        // Database was populated via registration
        $this->assertAuthenticated();
        $response->assertRedirect(RouteServiceProvider::HOME);
    }
}
```

## Test Environment Configuration

**phpunit.xml Settings:**
```xml
<php>
    <env name="APP_ENV" value="testing"/>
    <env name="BCRYPT_ROUNDS" value="4"/>
    <env name="CACHE_DRIVER" value="array"/>
    <env name="MAIL_MAILER" value="array"/>
    <env name="QUEUE_CONNECTION" value="sync"/>
    <env name="SESSION_DRIVER" value="array"/>
    <env name="TELESCOPE_ENABLED" value="false"/>
</php>
```

**Database Testing:**
- SQLite in-memory DB commented out (line 24-25 of phpunit.xml)
- Currently uses default database connection with test environment variables
- `RefreshDatabase` trait handles migration and cleanup between tests

---

*Testing analysis: 2026-01-27*
