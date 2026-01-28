---
phase: 02-content-payment
plan: 01
subsystem: content-requirements
tags: [course-requirements, mandatory-content, user-groups, time-bound]
dependency-graph:
  requires:
    - 01-01 (UserGroup model)
    - 01-05 (Watch_history.completed_date for completion detection)
  provides:
    - CourseRequirement model with scopes
    - Admin CRUD for course requirements
    - Student mandatory courses dashboard view
  affects:
    - 02-04 (may need certificate integration)
    - Future admin reporting
tech-stack:
  added: []
  patterns:
    - Course requirement scopes (active, mandatory, forUserGroup)
    - Watch_history.completed_date completion detection
key-files:
  created:
    - database/migrations/2026_01_28_000001_create_course_requirements_table.php
    - app/Models/CourseRequirement.php
    - app/Http/Controllers/Admin/CourseRequirementController.php
    - resources/views/admin/course_requirements/index.blade.php
    - resources/views/admin/course_requirements/create.blade.php
    - resources/views/admin/course_requirements/edit.blade.php
    - resources/views/frontend/default/student/my_courses/mandatory.blade.php
  modified:
    - app/Models/Course.php
    - app/Http/Controllers/student/MyCoursesController.php
    - resources/views/frontend/default/student/left_sidebar.blade.php
    - routes/admin.php
    - routes/student.php
decisions:
  - id: completion-detection
    choice: Watch_history.completed_date
    reason: Matches existing codebase pattern established in 01-05
  - id: null-user-group
    choice: null user_group_id means all groups
    reason: Simplifies admin workflow for federation-wide requirements
metrics:
  duration: ~45min
  completed: 2026-01-28
---

# Phase 02 Plan 01: Course Requirements System Summary

Course requirement system enabling admin to assign mandatory/optional/recommended courses to user groups with time-bound periods; students see their group's mandatory courses with completion status and deadlines.

## What Was Built

### 1. Database Schema (Task 1)

**Migration: `2026_01_28_000001_create_course_requirements_table.php`**

Created `course_requirements` table with:
- `course_id` - Foreign key to courses table
- `user_group_id` - Nullable FK to user_groups (null = all groups)
- `type` - Enum: mandatory, optional, recommended (default: mandatory)
- `starts_at` / `ends_at` - Nullable datetime for time-bound periods
- `description` - Admin notes
- `created_by` - FK to users (admin who created)
- Indexes on course_id+user_group_id, starts_at+ends_at, type

**Model: `CourseRequirement.php`**

Key features:
- Relationships: `course()`, `userGroup()`, `createdBy()`
- Scopes: `scopeActive()`, `scopeMandatory()`, `scopeOptional()`, `scopeRecommended()`, `scopeForUserGroup($groupId)`
- Accessors: `is_active`, `status` (active/expired/future), `type_label` (Hungarian)

**Course Model Update:**
- Added `requirements()` hasMany relationship
- Added `getMandatoryForGroup($userGroupId)` helper method

### 2. Admin CRUD Interface (Task 2)

**Controller: `Admin\CourseRequirementController.php`**

Full CRUD with:
- `index()` - List with filters for user_group, type, status
- `create()` / `store()` - Create requirement with validation
- `edit()` / `update()` - Edit existing requirement
- `destroy()` - Delete requirement

**Views (Hungarian UI):**

`index.blade.php`:
- Table with Kurzus, Felhasznaloi csoport, Tipus, Ervenyes, Statusz columns
- Status badges: Aktiv (green), Lejart (gray), Jovoben (blue)
- Filter dropdowns for user group, type, status
- Action buttons: Szerkesztes, Torles

`create.blade.php` / `edit.blade.php`:
- Course dropdown with credit points shown
- User group dropdown with "Minden csoport" option
- Type radio buttons with descriptions
- Date pickers for starts_at/ends_at
- Description textarea

**Routes added to `routes/admin.php`:**
```php
Route::get('course-requirements', 'index')
Route::get('course-requirements/create', 'create')
Route::post('course-requirements/store', 'store')
Route::get('course-requirements/edit/{id}', 'edit')
Route::put('course-requirements/update/{id}', 'update')
Route::get('course-requirements/destroy/{id}', 'destroy')
```

### 3. Student Dashboard View (Task 3)

**Controller Update: `MyCoursesController.php`**

Added `mandatory()` method:
- Fetches active mandatory requirements for user's group
- Includes requirements where `user_group_id` is null (all groups)
- Checks completion using `Watch_history.completed_date` field
- Returns course list with completion status and deadline info

**View: `mandatory.blade.php`**

Course cards showing:
- Thumbnail with completion badge overlay
- Course title and creator
- Credit points value (if set)
- Progress bar with completion styling
- Deadline with urgency coloring (overdue red, urgent yellow, normal blue)
- Action buttons: Inditom / Folytatas / Ujra megnezem

Empty state with friendly message when no mandatory courses.

**Sidebar Update: `left_sidebar.blade.php`**

Added "Kotelezo tananyagok" menu item:
- Book icon
- Badge showing count of mandatory requirements for user's group
- Active state styling

**Route: `routes/student.php`**
```php
Route::get('my-courses/mandatory', 'mandatory')->name('my.courses.mandatory');
```

## Technical Decisions

### Completion Detection Pattern

Using `Watch_history::where('student_id', $userId)->where('course_id', $courseId)->whereNotNull('completed_date')->exists()` to check course completion. This matches the existing codebase pattern established in Phase 1 Plan 5.

### Null User Group Semantics

When `user_group_id` is null, the requirement applies to ALL user groups. The `scopeForUserGroup()` scope handles this:
```php
$query->whereNull('user_group_id')
      ->orWhere('user_group_id', $groupId);
```

### Time-bound Requirements

Active scope checks both bounds:
- `starts_at` is null OR `starts_at <= now`
- `ends_at` is null OR `ends_at >= now`

## Commits

| Hash | Description |
|------|-------------|
| aba0d41 | feat(02-01): create course requirements schema and model |
| cd19e64 | feat(02-02): integrate verification with credit award system (includes admin CRUD) |
| a8394ab | feat(02-01): display mandatory courses on student dashboard |

## Deviations from Plan

### Task 2 Commit Attribution

The admin CRUD files (controller, views, routes) were committed as part of `cd19e64` under the 02-02 plan label rather than as a separate 02-01 commit. This was due to parallel development. The functionality is complete and working.

## Verification Results

All success criteria met:
- [x] Admin can mark any course as mandatory/optional/recommended for any user group
- [x] Time-bound requirements activate and expire on specified dates
- [x] Students see only their group's mandatory courses on dashboard
- [x] Completion tracking integrates with existing Watch_history system
- [x] Hungarian UI throughout

## Next Phase Readiness

This plan provides the foundation for:
- **02-04**: Certificate requirements can reference CourseRequirement for mandatory completion verification
- **Future**: Admin can generate reports on mandatory course completion rates by user group
