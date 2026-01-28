---
phase: 04
plan: 03
subsystem: documentation
tags: [help, user-guide, hungarian, navigation]

dependency-graph:
  requires: [01-foundation, 03-exam-system]
  provides: [help-system, user-documentation]
  affects: []

tech-stack:
  added: []
  patterns:
    - Static content controller with categorized articles
    - Blade include system for article content

file-tracking:
  key-files:
    created:
      - app/Http/Controllers/HelpController.php
      - resources/views/frontend/default/help/index.blade.php
      - resources/views/frontend/default/help/article.blade.php
      - resources/views/frontend/default/help/articles/*.blade.php (9 files)
    modified:
      - routes/guest.php
      - resources/views/components/home_made_by_developer/footer.blade.php

decisions:
  - context: Help content structure
    decision: Static array in controller, not database
    reason: Simple to maintain, can migrate to database later if needed
  - context: Article storage
    decision: Blade partials in articles/ subdirectory
    reason: Easy to edit, supports Blade directives in content

metrics:
  duration: ~6 minutes
  completed: 2026-01-28
---

# Phase 4 Plan 3: Online Help/User Guide Summary

**One-liner:** Hungarian user guide with 4 categories covering basics, licenses, courses, and exams.

## What Was Built

### HelpController
Created `app/Http/Controllers/HelpController.php` with:
- Static `$helpContent` array defining categories and articles
- `index()` method for help landing page
- `show($category, $article)` method for individual articles
- 404 handling for invalid article requests

### Help Landing Page
Created `resources/views/frontend/default/help/index.blade.php`:
- Responsive grid layout (4 columns on desktop, 1 on mobile)
- Category cards with icons, titles, and article links
- Hungarian intro text: "Miben segithetunk?"
- Contact CTA for users who can't find answers

### Article Page
Created `resources/views/frontend/default/help/article.blade.php`:
- Two-column layout: sidebar + content
- Sidebar with all categories and articles for easy navigation
- Breadcrumb: Home > Segitseg > Category > Article
- Active article highlighting in sidebar
- Back link to help index

### Help Articles (9 total)
All in Hungarian, with step-by-step instructions and tips:

**Alapok (Basics):**
- `elso-lepesek.blade.php` - Registration, login, navigation
- `profil-beallitasok.blade.php` - Profile settings, password change

**Licenc (License & Credits):**
- `licenc-attekintes.blade.php` - What licenses are, viewing status
- `kreditpont-gyujtes.blade.php` - How to earn credit points
- `licenc-megujitas.blade.php` - License renewal process

**Tananyagok (Courses):**
- `kurzus-inditas.blade.php` - Finding and starting courses
- `video-megtekintes.blade.php` - Video playback, progress tracking

**Vizsgak (Exams):**
- `vizsga-tipusok.blade.php` - Practice vs live exams, question types
- `vizsgazas-menete.blade.php` - Exam flow, timer, results

### Navigation Integration
Added "Segitseg" link to footer navigation in `footer.blade.php`, alongside FAQ and other policy links.

### Routes
Added to `routes/guest.php`:
```php
Route::get('help', [HelpController::class, 'index'])->name('help.index');
Route::get('help/{category}/{article}', [HelpController::class, 'show'])->name('help.show');
```

## Verification Results

| Criterion | Status |
|-----------|--------|
| HelpController with index/show methods | PASS |
| Help routes registered in guest.php | PASS |
| Help index page shows categories | PASS |
| Article page shows content with sidebar | PASS |
| At least 3 help articles created | PASS (9 created) |
| Navigation includes Segitseg link | PASS |
| Hungarian content throughout | PASS |

## Deviations from Plan

None - plan executed exactly as written.

## Commits

| Hash | Description |
|------|-------------|
| 6281c15 | feat(04-03): add help controller and routes |
| bad3595 | feat(04-03): add help views and navigation link |

## Next Phase Readiness

**Blockers:** None

**Ready for:**
- Additional help articles can be added easily
- Can migrate to database-driven content if admin editing needed
- Content can be expanded with screenshots/images
