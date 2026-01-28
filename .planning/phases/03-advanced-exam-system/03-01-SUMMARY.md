---
phase: 03-advanced-exam-system
plan: 01
subsystem: database
tags: [eloquent, migrations, exam-system, question-bank]

# Dependency graph
requires:
  - phase: 01-license-credit-foundation
    provides: user_groups and tiers tables for exam targeting
provides:
  - exam_categories table for question organization
  - exam_questions table with difficulty, video, public flags
  - exams table with scheduling, types, and pass criteria
  - exam_attempts table for user submission tracking
  - exam_question_comments table for user feedback
  - ExamCategory, ExamQuestion, Exam, ExamAttempt, ExamQuestionComment models
affects: [03-advanced-exam-system, exam-management, exam-taking]

# Tech tracking
tech-stack:
  added: []
  patterns:
    - Hierarchical categories with parent_id self-reference
    - JSON columns for flexible question options and answers
    - Enum columns for type and status fields
    - Computed accessors for derived states (isActive, hasVideo)

key-files:
  created:
    - database/migrations/2026_01_28_100001_create_exam_categories_table.php
    - database/migrations/2026_01_28_100002_create_exam_questions_table.php
    - database/migrations/2026_01_28_100003_create_exams_table.php
    - database/migrations/2026_01_28_100004_create_exam_attempts_table.php
    - database/migrations/2026_01_28_100005_create_exam_question_comments_table.php
    - app/Models/ExamCategory.php
    - app/Models/ExamQuestion.php
    - app/Models/Exam.php
    - app/Models/ExamAttempt.php
    - app/Models/ExamQuestionComment.php
  modified: []

key-decisions:
  - "Migration timestamps use 100001+ to avoid conflict with Phase 2 migrations"
  - "Question types match existing quiz system: mcq, true_false, fill_blanks"
  - "Exam status has four states: inactive, open, closed, deleted"
  - "Exam types: regular, retake, practice for different exam purposes"
  - "Pass percentage supports beginner-specific threshold"

patterns-established:
  - "Exam models use auto-generated slugs from names/titles"
  - "Models include scopeActive for filtering active records"
  - "Boolean accessors use getXAttribute pattern for computed states"

# Metrics
duration: 8min
completed: 2026-01-28
---

# Phase 3 Plan 01: Exam Data Foundation Summary

**Database schema and Eloquent models for standalone exam system with question bank, scheduling, attempt tracking, and VIZ-01 through VIZ-22 requirement support**

## Performance

- **Duration:** 8 min
- **Started:** 2026-01-28
- **Completed:** 2026-01-28
- **Tasks:** 3
- **Files created:** 10

## Accomplishments
- Created exam_categories table with hierarchical parent-child support
- Created exam_questions table with difficulty (1-5), video URLs, public flag, and points
- Created exams table with scheduling (starts_at/ends_at), types (regular/retake/practice), and pass criteria
- Created exam_attempts table with answer tracking, scoring, and multiple attempt support
- Created exam_question_comments table for user feedback (VIZ-16)
- Built 5 Eloquent models with full relationships, scopes, and accessors

## Task Commits

Each task was committed atomically:

1. **Task 1: Create exam categories and questions migrations** - `75d95a7` (feat)
2. **Task 2: Create exams and attempts migrations** - `009877b` (feat)
3. **Task 3: Create Eloquent models with relationships** - `ada3b4d` (feat)

## Files Created

### Migrations
- `database/migrations/2026_01_28_100001_create_exam_categories_table.php` - Hierarchical question categories
- `database/migrations/2026_01_28_100002_create_exam_questions_table.php` - Question bank with difficulty and video
- `database/migrations/2026_01_28_100003_create_exams_table.php` - Exam configuration and scheduling
- `database/migrations/2026_01_28_100004_create_exam_attempts_table.php` - User attempt tracking
- `database/migrations/2026_01_28_100005_create_exam_question_comments_table.php` - User feedback system

### Models
- `app/Models/ExamCategory.php` - Category with parent/children/questions relationships
- `app/Models/ExamQuestion.php` - Question with category/creator/comments relationships
- `app/Models/Exam.php` - Exam with attempts/targetUserGroup/targetTier/creator relationships
- `app/Models/ExamAttempt.php` - Attempt with exam/user/comments relationships
- `app/Models/ExamQuestionComment.php` - Comment with question/user/attempt relationships

## VIZ Requirements Addressed

| VIZ ID | Requirement | Implementation |
|--------|-------------|----------------|
| VIZ-01 | Scheduled exams | starts_at, ends_at columns |
| VIZ-02 | Exam types | type enum: regular, retake, practice |
| VIZ-03 | Exam status | status enum: inactive, open, closed, deleted |
| VIZ-04 | Video questions | video_url column |
| VIZ-06 | Difficulty scale | difficulty column (1-5) |
| VIZ-08 | Public/private | is_public column |
| VIZ-09 | Randomize questions | randomize_questions column |
| VIZ-10 | Randomize answers | randomize_answers column |
| VIZ-11 | Time limit | duration_minutes column |
| VIZ-14 | Solution display | show_solutions enum: immediately, after_close, never |
| VIZ-15 | Explanation video | explanation_video_url column |
| VIZ-16 | User comments | exam_question_comments table |
| VIZ-19 | Pass criteria | pass_percentage, pass_percentage_beginner columns |
| VIZ-20 | Points per question | points column |
| VIZ-22 | Practice requirement | is_practice_required column |

## Decisions Made

1. **Migration timestamp offset** - Used 100001+ to clearly separate from Phase 2's 000001/000002 migrations
2. **Question types** - Matched existing quiz system types (mcq, true_false, fill_blanks) for consistency
3. **Exam status states** - Four-state model (inactive, open, closed, deleted) with soft-delete via 'deleted' status
4. **Pass percentage dual thresholds** - Separate pass_percentage and pass_percentage_beginner for different criteria
5. **JSON storage** - Used JSON columns for flexible options/answers/questions arrays

## Deviations from Plan

None - plan executed exactly as written.

## Issues Encountered

None.

## User Setup Required

None - no external service configuration required.

## Next Phase Readiness

- Database foundation complete for exam system
- Ready for admin CRUD controllers and views (03-02)
- Ready for exam-taking flow implementation (03-03+)
- Models have all relationships needed for complex queries

---
*Phase: 03-advanced-exam-system*
*Completed: 2026-01-28*
