---
phase: 01-license-credit-foundation
plan: 01
subsystem: database
status: complete
tags: [laravel, eloquent, migrations, database-schema, models]
dependencies:
  requires: []
  provides:
    - license_types table and model
    - user_licenses table and model
    - credit_point_transactions table and model
    - user_groups table and model
    - User model extensions for license system
  affects:
    - 01-02 (license management service)
    - 01-03 (credit point tracking)
    - 01-04 (user group seeding)
tech-stack:
  added: []
  patterns:
    - Eloquent ORM relationships (hasMany, belongsTo)
    - Laravel migration conventions
    - Computed model attributes
key-files:
  created:
    - database/migrations/2026_01_27_000001_create_license_types_table.php
    - database/migrations/2026_01_27_000002_create_user_licenses_table.php
    - database/migrations/2026_01_27_000003_create_credit_point_transactions_table.php
    - database/migrations/2026_01_27_000004_create_user_groups_table.php
    - database/migrations/2026_01_27_000005_add_user_group_to_users_table.php
    - app/Models/LicenseType.php
    - app/Models/UserLicense.php
    - app/Models/CreditPointTransaction.php
    - app/Models/UserGroup.php
  modified:
    - app/Models/User.php
decisions:
  - context: License-user relationship
    decision: Use unique constraint on [user_id, license_type_id] to prevent duplicate licenses
    rationale: Each user should only have one active license per type at a time
    alternatives: Allow multiple licenses and filter by date (more complex queries)
  - context: Credit point tracking
    decision: Store earned_credit_points directly on user_licenses table
    rationale: Faster queries for license status without aggregating transactions
    alternatives: Calculate from transactions each time (slower but more normalized)
  - context: User group assignment
    decision: Use nullable foreign key user_group_id in users table
    rationale: Not all users need a group assignment immediately
    alternatives: Require group on registration (more restrictive)
metrics:
  duration: ~1 hour
  completed: 2026-01-27
---

# Phase 01 Plan 01: Database Foundation Summary

**One-liner:** Created database schema and Eloquent models for license types, user licenses, credit point transactions, and user groups with full relationship mapping.

## Commits

| Task | Commit | Description | Files |
|------|--------|-------------|-------|
| 1 | 7e841b8 | Create license types and user licenses migrations | 2 migrations |
| 2 | b093596 | Create credit point transactions and user groups migrations | 3 migrations |
| 3 | aa4a517 | Create Eloquent models with relationships | 5 models |

## What Was Built

### Database Tables

1. **license_types** - Stores license type definitions (Edzo, Jatekvezetok, etc.)
   - Includes credit point requirements and renewal periods
   - Active/inactive status with sort ordering

2. **user_licenses** - Links users to license types with validity tracking
   - Date range (valid_from, valid_until)
   - Earned credit points counter
   - Status enum (active, expired, suspended)
   - Unique constraint prevents duplicate licenses per user

3. **credit_point_transactions** - Audit trail for all credit point changes
   - Tracks source (course_completion, exam_passed, manual_admin, external_recognition)
   - Links to source entity via polymorphic-style source_id
   - Records who awarded points and when

4. **user_groups** - Seven predefined user groups (FEL-01 to FEL-07)
   - Distinguishes free vs. paid groups
   - Supports active/inactive status

5. **users** - Extended with user_group_id foreign key

### Eloquent Models

1. **LicenseType** - Active scope, hasMany UserLicense
2. **UserLicense** - Computed attributes:
   - `remaining_points` - Points needed for renewal
   - `is_expired` - Boolean check against valid_until
   - `progress_percentage` - Visual progress toward requirement
3. **CreditPointTransaction** - belongsTo UserLicense and User (awarded_by)
4. **UserGroup** - Active scope, hasMany User
5. **User** - Extended with:
   - `userGroup()` relationship
   - `userLicenses()` relationship
   - `licenses_with_status` attribute - Eager loaded licenses
   - `total_earned_credits` attribute - Sum across active licenses

## Technical Details

**Migration Strategy:**
- Timestamped migrations ensure correct execution order
- Foreign keys use cascade delete for licenses/transactions
- Foreign keys use set null for user groups (preserves data if group removed)

**Model Patterns:**
- Used `withDefault()` on belongsTo relationships to prevent null errors
- Computed attributes use Laravel attribute accessors
- Scopes provide reusable query filters

**Relationship Map:**
```
User
  ├─ belongsTo UserGroup
  └─ hasMany UserLicense
       ├─ belongsTo LicenseType
       └─ hasMany CreditPointTransaction
            └─ belongsTo User (awarded_by)
```

## Deviations from Plan

None - plan executed exactly as written.

## Testing Notes

**Manual Verification Steps:**
1. Migrations should run without errors: `php artisan migrate`
2. Model instantiation should work in tinker
3. Relationships should load without errors

**Not Yet Tested:**
- Actual migration execution (requires PHP in PATH)
- Model instantiation (requires PHP environment)
- Relationship queries (requires database)

These will be verified in subsequent plans when seeding data and building services.

## Next Phase Readiness

**Blockers:** None

**Prerequisites for 01-02 (License Management Service):**
- ✅ LicenseType model available
- ✅ UserLicense model with computed attributes
- ✅ Relationships defined

**Prerequisites for 01-03 (Credit Point Tracking):**
- ✅ CreditPointTransaction model available
- ✅ UserLicense relationship to transactions
- ✅ Source tracking fields in place

**Prerequisites for 01-04 (User Group Seeding):**
- ✅ UserGroup model available
- ✅ Migration for user_groups table
- Ready to populate 7 predefined groups

## Knowledge Gained

1. **Unique constraints on composite keys** - Laravel's `$table->unique(['col1', 'col2'])` syntax prevents duplicate license assignments efficiently at database level.

2. **Computed attributes for business logic** - Using Laravel accessors (get*Attribute methods) keeps business logic in models rather than controllers, making it reusable across the application.

3. **Foreign key cascade strategies** - Different deletion strategies for different relationships:
   - Cascade for licenses/transactions (cleanup)
   - Set null for user groups (preserve historical data)

4. **Audit trail pattern** - Credit transactions table follows append-only audit pattern with source tracking, enabling full history reconstruction.

## Risks & Mitigations

**Risk:** Unique constraint on user_licenses may block legitimate use cases (e.g., user wanting to pre-register next year's license)
**Mitigation:** If this becomes an issue, can add date-aware uniqueness logic in application layer and remove constraint.

**Risk:** Storing earned_credit_points in user_licenses creates data redundancy with transactions table
**Mitigation:** Add validation to ensure earned_credit_points always matches sum of transactions. Consider database triggers in production.

**Risk:** Enum status values are hardcoded in migration
**Mitigation:** If status options need to expand, will require new migration. Alternative: use lookup table for statuses.

## Files Changed

**Created (9 files):**
- 5 migration files
- 4 new model files

**Modified (1 file):**
- app/Models/User.php (added relationships and computed attributes)

**Total lines added:** ~490 lines of PHP code

---

*Completed: 2026-01-27*
*Duration: ~1 hour*
*Next: 01-02 (License Management Service)*
