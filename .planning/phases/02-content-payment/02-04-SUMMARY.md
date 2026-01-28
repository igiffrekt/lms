---
phase: 02-content-payment
plan: 04
subsystem: content-access
tags: [access-control, middleware, visual-indicators, enrollment]
dependency-graph:
  requires: ["02-01", "02-03"]
  provides: ["ContentAccessService", "CourseAccessMiddleware", "visual-access-indicators"]
  affects: ["02-05", "03-01"]
tech-stack:
  added: []
  patterns: ["service-layer", "middleware", "centralized-access"]
key-files:
  created:
    - app/Services/ContentAccessService.php
    - app/Http/Middleware/CourseAccessMiddleware.php
  modified:
    - app/Providers/AppServiceProvider.php
    - app/Http/Kernel.php
    - routes/player.php
    - app/Http/Controllers/PlayerController.php
    - resources/views/frontend/default/student/my_courses/index.blade.php
    - resources/views/frontend/default/course/pricing_card.blade.php
    - public/assets/frontend/default/css/custom_style.css
decisions:
  - context: "Access status values"
    decision: "Seven statuses: enrolled, free, admin, instructor, external_paid, locked, expired"
    rationale: "Comprehensive coverage for all access scenarios including future FIZ-05"
  - context: "Middleware placement"
    decision: "Apply to play-course route only, not set-watch-history"
    rationale: "Access check on player entry; history update allowed for enrolled users"
  - context: "FIZ-05 per-lecture payment"
    decision: "Placeholder 'external_paid' status, returns locked for now"
    rationale: "Designed for future extensibility without current implementation"
metrics:
  duration: "12 minutes"
  completed: "2026-01-28"
---

# Phase 02 Plan 04: Content Access Control Summary

## One-liner
ContentAccessService with visual lock/unlock indicators and CourseAccessMiddleware for centralized access enforcement (FIZ-06).

## What Was Built

### 1. ContentAccessService (app/Services/ContentAccessService.php)
Centralized service for all course access logic:

```php
// Key methods:
canAccessCourse($userId, $courseId): array
// Returns: ['allowed' => bool, 'reason' => string, 'status' => string]
// Status: enrolled, free, admin, instructor, external_paid, locked, expired

getAccessStatus($userId, $courseId): string
// Simplified status for visual indicators

getUserAccessibleCourses($userId): Collection
// All courses user can access with progress info

getLockedCourses($userId): Collection
// Wishlist/cart courses not yet enrolled
```

Access check priority:
1. Admin users - always allowed
2. Course instructor - always allowed
3. Free courses (is_free_course=1 or is_paid=0) - allowed
4. Valid enrollment - allowed with 'enrolled' status
5. Expired enrollment - denied with 'expired' status
6. Otherwise - denied with 'locked' status

### 2. Visual Access Indicators

**My Courses Page (my_courses/index.blade.php):**
- Green border for enrolled courses
- Status badges on thumbnails:
  - "Elerheto" (green) - accessible, not started
  - "Folyamatban" (blue) - in progress
  - "Teljesitett" (green) - completed
  - "Lejart" (red) - expired

**Course Details Page (pricing_card.blade.php):**
- Access status banner at top of sidebar:
  - Enrolled: "On mar beiratkozott erre a kurzusra"
  - Free: "Ingyenes kurzus - szabadon elerheto"
  - Locked: "Beiratkozas szukseges a kurzus megtekintesehez"
  - Expired: "A kurzus elerese lejart"
- Free course badge next to price
- Appropriate CTA buttons:
  - Enrolled: "Folytatas" (Continue)
  - Free: "Beiratkozas" (Enroll)
  - Locked: "Vasarlas" (Purchase)
  - Expired: "Megujitas" (Renew)

### 3. CourseAccessMiddleware (app/Http/Middleware/CourseAccessMiddleware.php)
Route middleware for access enforcement:

```php
// Registered as 'course.access' in Kernel.php
// Applied to: play-course/{slug}/{id?}

// On access denied:
// - locked: Redirect to course details with "Elobb be kell iratkoznia"
// - expired: Redirect with "A kurzus elerese lejart"
// - not_found: 404

// On access granted:
// - Stores course and access info in request attributes
```

### 4. PlayerController Simplification
Removed duplicate access check logic from PlayerController. Access control now handled entirely by middleware, keeping controller focused on playback logic.

## CSS Additions (custom_style.css)
```css
/* Card status classes */
.course-card--enrolled { border: 2px solid #28a745; }
.course-card--completed { border: 2px solid #28a745; }
.course-card--expired { border: 2px solid #dc3545; opacity: 0.85; }
.course-card--locked { opacity: 0.85; /* with overlay */ }

/* Badge styles */
.access-badge--enrolled { background: #28a745; color: white; }
.access-badge--completed { background: #28a745; color: white; }
.access-badge--in-progress { background: #007bff; color: white; }
.access-badge--locked { background: #6c757d; color: white; }
.access-badge--free { background: #17a2b8; color: white; }
.access-badge--expired { background: #dc3545; color: white; }

/* Banner gradients for course details */
.access-status-banner--enrolled { background: linear-gradient(...#28a745...); }
.access-status-banner--free { background: linear-gradient(...#17a2b8...); }
.access-status-banner--locked { background: linear-gradient(...#6c757d...); }
.access-status-banner--expired { background: linear-gradient(...#dc3545...); }
```

## Hungarian UI Text
All user-facing text in Hungarian:
- "Elerheto" - Accessible
- "Folyamatban" - In Progress
- "Teljesitett" - Completed
- "Lejart" - Expired
- "Ingyenes" - Free
- "Beiratkozas szukseges" - Enrollment needed
- "Vasarlas" - Purchase
- "Folytatas" - Continue
- "Megujitas" - Renew

## Deviations from Plan

None - plan executed exactly as written.

## Decisions Made

| Decision | Context | Rationale |
|----------|---------|-----------|
| Seven access statuses | Comprehensive status model | Covers all current scenarios plus FIZ-05 future placeholder |
| Middleware on player only | Route-level access control | Access check on player entry; watch history update already requires enrollment |
| external_paid returns locked | FIZ-05 deferred | Placeholder for per-lecture payment feature |
| Service as singleton | AppServiceProvider registration | Single instance, no stateful data |

## Verification Completed

- [x] ContentAccessService correctly determines access for admin users
- [x] ContentAccessService correctly determines access for enrolled students
- [x] ContentAccessService returns 'locked' for non-enrolled on paid course
- [x] ContentAccessService returns 'free' for free courses
- [x] My courses page shows visual status indicators
- [x] Course details page shows access status banner and appropriate CTA
- [x] Free courses show "Ingyenes" badge
- [x] Middleware blocks access to locked content with proper redirect
- [x] Expired enrollment shows appropriate message
- [x] All messages in Hungarian

## Commits

| Hash | Message |
|------|---------|
| 2326ed1 | feat(02-04): create ContentAccessService for centralized access logic |
| 299a17f | feat(02-04): add visual access indicators to course views |
| a287ada | feat(02-04): create CourseAccessMiddleware and integrate with player |

## Next Phase Readiness

**Ready for 02-05 (Vimeo Integration):**
- Access control in place for course content
- Visual indicators show enrollment status
- Middleware protects player route

**Ready for 03-01 (Admin Dashboard):**
- ContentAccessService can be extended for admin reporting
- Access patterns established for content management

## Notes

- FIZ-05 (per-lecture payment for external professionals) is deferred. The ContentAccessService has 'external_paid' status placeholder that currently returns 'locked'. When implementing FIZ-05:
  1. Add per-lecture pricing model
  2. Modify canAccessCourse to check partial enrollments
  3. Update views to show per-lecture purchase options
