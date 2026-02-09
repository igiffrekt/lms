# Project State

## Project Reference

See: .planning/PROJECT.md (updated 2026-01-27)

**Core value:** A licenc-kreditpont rendszer mukodjon hibatlanul
**Current focus:** Phase 4 - Completion & Polish (in progress)

## Current Position

Phase: 4 of 4 (Completion & Polish)
Plan: 4 of TBD in current phase
Status: At human verification checkpoint
Last activity: 2026-01-28 - 04-04-PLAN.md (Responsive Audit) at Task 4 checkpoint

Progress: [███████████] 90% (21 plans complete, responsive audit at checkpoint)

### Debugging Session (2026-01-28):
- Fixed: /help route returning 404
  - Root cause: Route caching in old server process (OPcache)
  - Root cause: `/` route in web.php overriding 'home' named route
- Fixed: Installation controller's `/` route changed to `/install_ended`
- Result: All routes (/help, /about-us, /) working correctly

## Performance Metrics

**Velocity:**
- Total plans completed: 18
- Average duration: ~10 minutes
- Total execution time: ~3.4 hours

**By Phase:**

| Phase | Plans | Total | Avg/Plan |
|-------|-------|-------|----------|
| 01 | 6 | 1.72h | 17min |
| 02 | 5 | 1.42h | 17min |
| 03 | 7 | 34min | 5min |
| 04 | 3 | 22min | 7min |

**Recent Trend:**
- Last 6 plans: 04-03 (6min), 04-02 (8min), 04-01 (8min), 03-07 (4min), 03-05 (6min), 03-02 (8min)
- Trend: Phase 4 in progress - certificates, SSO, and help center complete

*Updated after each plan completion*

## Accumulated Context

### Decisions

Decisions are logged in PROJECT.md Key Decisions table.
Recent decisions affecting current work:

| Date | Context | Decision | Impact |
|------|---------|----------|--------|
| 2026-01-28 | Help content structure (04-03) | Static array in controller, not database | Simple to maintain, can migrate to database later |
| 2026-01-28 | Article storage (04-03) | Blade partials in articles/ subdirectory | Easy to edit, supports Blade directives in content |
| 2026-01-28 | SSO user creation (04-02) | Create users with role=student and verified email | Social providers verify email, simplifies onboarding |
| 2026-01-28 | SSO matching (04-02) | Match existing users by email only | Simple approach, prevents duplicate accounts |
| 2026-01-28 | SSO button visibility (04-02) | Show buttons only when provider is configured | Clean UX when OAuth not yet set up |
| 2026-01-28 | Solution display (03-06) | Show solutions based on exam.show_solutions enum | immediately/after_close/never options |
| 2026-01-28 | Comment workflow (03-06) | Status flow: pending -> reviewed -> resolved | Admin can track feedback processing |
| 2026-01-28 | Exam credit award (03-07) | Award to ALL active licenses when exam passed | Matches course completion pattern from Phase 1 |
| 2026-01-28 | Practice tracking (03-07) | Query exam_attempts table - no separate tracking | Simple approach using existing data |
| 2026-01-28 | Answer randomization (03-05) | Use attempt_id * 1000 + question_id as seed | Consistent shuffling per attempt |
| 2026-01-28 | Beginner detection (03-05) | User with zero completed exam attempts | Simple eligibility check |
| 2026-01-28 | Timer auto-submit (03-05) | Redirect to confirm with auto=1, then submit | Graceful timeout handling |
| 2026-01-28 | Question form sections (03-02) | Dynamic show/hide based on question type (MCQ/TF/fill) | Clean UX with type-specific inputs only |
| 2026-01-28 | MCQ correct answer UI (03-02) | Checkboxes for multiple correct answers | Supports questions with 2+ correct answers |
| 2026-01-28 | Question criteria storage (03-04) | Store as JSON for flexible dynamic selection at exam time | Supports runtime question selection |
| 2026-01-28 | Question count validation (03-04) | Validate available questions before allowing exam save | Prevents invalid exam configuration |
| 2026-01-28 | Question import columns (03-03) | Hungarian column names with English type aliases | User-friendly for Hungarian admins |
| 2026-01-28 | Import workflow (03-03) | Session-based: upload -> preview -> execute | Safe import with validation before commit |
| 2026-01-28 | Template fallback (03-03) | CSV template until PhpSpreadsheet installed | Usable workflow without dependency |
| 2026-01-28 | Category lookup (03-03) | Lookup by name or slug with caching | Flexible input with performance optimization |
| 2026-01-28 | Exam migration timestamps (03-01) | Use 100001+ to avoid conflict with Phase 2 migrations | Clear separation between phases |
| 2026-01-28 | Exam question types (03-01) | Match existing quiz types: mcq, true_false, fill_blanks | Consistency with existing system |
| 2026-01-28 | Exam status states (03-01) | Four states: inactive, open, closed, deleted | Soft-delete via 'deleted' status |
| 2026-01-28 | Exam pass criteria (03-01) | Dual thresholds: pass_percentage and pass_percentage_beginner | Different criteria for different user levels |
| 2026-01-28 | Access status values (02-04) | Seven statuses: enrolled, free, admin, instructor, external_paid, locked, expired | Comprehensive coverage for all access scenarios including future FIZ-05 |
| 2026-01-28 | Middleware placement (02-04) | Apply course.access to play-course route only | Access check on player entry; history update allowed for enrolled users |
| 2026-01-28 | FIZ-05 per-lecture payment (02-04) | Placeholder 'external_paid' status, returns locked for now | Designed for future extensibility without current implementation |
| 2026-01-28 | Vimeo settings storage (02-05) | Store in settings table with 'vimeo_allowed_domains' key | Follows existing admin settings pattern |
| 2026-01-28 | Vimeo URL normalization (02-05) | Normalize all URLs to https://vimeo.com/VIDEO_ID format | Consistent player URL generation |
| 2026-01-28 | Private video support (02-05) | Extract and preserve video hash for private videos | Private Vimeo videos require hash parameter |
| 2026-01-28 | Null user_group_id semantics (02-01) | null means requirement applies to ALL groups | Simplifies admin workflow for federation-wide requirements |
| 2026-01-28 | Completion detection in mandatory view (02-01) | Use Watch_history.completed_date | Matches 01-05 pattern for consistent completion detection |
| 2026-01-28 | Video verification thresholds (02-02) | Gap detection 15s, pause threshold 30s | Balance between strict tracking and user-friendly tolerance |
| 2026-01-28 | Non-video lesson verification (02-02) | Auto-verify text/PDF/document lessons on course completion | Only video content requires continuous watch tracking |
| 2026-01-28 | Document-only courses (02-02) | Award credits immediately without video verification | Courses without video don't need watch verification |
| 2026-01-28 | Stripe wallet payments (02-03) | Use payment_method_types ['card', 'link'] for automatic wallet support | Google Pay/Apple Pay enabled on supported devices without extra config |
| 2026-01-28 | Stripe key management (02-03) | Config fallback: check config/services.php first, fall back to database | Supports .env based setup while maintaining backward compatibility |
| 2026-01-27 | In-person training capacity (01-06) | Calculate available spots dynamically via accessor | Always accurate, no stale data, simple implementation |
| 2026-01-27 | Multi-license credit award (01-06) | Award to all active licenses on training completion | User may have multiple licenses, all should benefit from training |
| 2026-01-27 | Training registration statuses (01-06) | Five-state model: registered/attended/completed/no_show/cancelled | Granular tracking enables accurate reporting and credit award control |
| 2026-01-27 | Tier history tracking (01-06) | Use valid_until pattern with null for current assignment | Simple query pattern, preserves full history, clear active identification |
| 2026-01-27 | Course completion detection (01-05) | Observe Watch_history.completed_date instead of Enrollments | Match existing codebase pattern, accurate completion signal |
| 2026-01-27 | Credit award timing (01-05) | Award immediately via observer pattern | Real-time user feedback, instant license renewal when eligible |
| 2026-01-27 | Target user group field (01-05) | Add now for Phase 2 content targeting | Prevents future schema changes, foreign key ensures data integrity |
| 2026-01-27 | Dashboard view path structure (01-04) | Use dynamic theme-based paths matching MyCoursesController pattern | Dashboard works with any active frontend theme |
| 2026-01-27 | User group assignment UI (01-04) | Add dropdown to Basic tab in student forms | Simple admin workflow, no separate group management screen needed |
| 2026-01-27 | Service layer architecture (01-03) | Create dedicated service classes separate from controllers | Business logic reusable across controllers, commands, jobs, and API |
| 2026-01-27 | Auto-renewal trigger (01-03) | CreditPointService auto-triggers renewal when requirements met | Seamless UX, licenses renew immediately when eligible |
| 2026-01-27 | Duplicate license prevention (01-03) | Service layer checks before assignment | User-friendly errors, supplements database constraint |
| 2026-01-27 | Admin group permissions (01-02) | Three-level hierarchy (view/edit/full) with super admin bypass | Granular access control, super admins unaffected |
| 2026-01-27 | Seeder idempotency (01-02) | Use updateOrCreate() with slug as key | Safe to re-run seeders without duplicates |
| 2026-01-27 | Slug auto-generation (01-02) | Auto-generate from names using Str::slug() | Ensures URL-safe identifiers, manual override possible |
| 2026-01-27 | License-user relationship (01-01) | Use unique constraint on [user_id, license_type_id] | Prevents duplicate licenses per user at database level |
| 2026-01-27 | Credit point tracking (01-01) | Store earned_credit_points on user_licenses table | Faster queries, denormalized but validated against transactions |
| 2026-01-27 | User group assignment (01-01) | Nullable foreign key user_group_id | Users can exist without group assignment initially |
| Initial | Meglevo Academy LMS bovitese | Extend existing system | Faster than building from scratch |
| Initial | Onallo rendszer eloszor, BO integracio kesobb | Build standalone first | API meg nem ismert |

### Pending Todos

None yet.

### Blockers/Concerns

None yet.

## Session Continuity

Last session: 2026-01-28
Stopped at: 04-04-PLAN.md Task 4 (Human Verification Checkpoint) - /help 404 debugged and fixed
Resume file: None

### To Resume:
1. Start Laravel server: `php artisan serve`
2. Run responsive tests from 04-04-PLAN.md Task 4
3. All 6 visual tests must pass at specified breakpoints
4. Type "approved" to continue or report failures

---
*STATE.md initialized: 2026-01-27*
*Last updated: 2026-01-28*
