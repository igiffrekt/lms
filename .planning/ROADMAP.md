# Roadmap: MKSZ Sportszakmai LMS

## Overview

Transform the existing Academy LMS into a sport-specific learning platform for the Hungarian Handball Federation. The journey focuses on building a robust license-credit system (Phase 1), enabling content delivery and payment (Phase 2), implementing the specialized exam system (Phase 3), and completing with certificates and notifications (Phase 4). This is a brownfield project extending an existing Laravel codebase with sport-specific features.

## Phases

**Phase Numbering:**
- Integer phases (1, 2, 3): Planned milestone work
- Decimal phases (2.1, 2.2): Urgent insertions (marked with INSERTED)

Decimal phases appear between their surrounding integers in numeric order.

- [x] **Phase 1: License & Credit Foundation** - Core license-credit system with user groups
- [x] **Phase 2: Content & Payment** - Enhanced content management and payment integration
- [x] **Phase 3: Advanced Exam System** - Sport-specific exam features with question bank
- [ ] **Phase 4: Completion & Polish** - Certificates, notifications, and documentation

## Phase Details

### Phase 1: License & Credit Foundation
**Goal**: Users can manage multiple licenses, earn credit points, and see their license status clearly
**Depends on**: Existing Academy LMS foundation (users, courses, quizzes already built)
**Requirements**: LIC-01, LIC-02, LIC-03, LIC-04, LIC-05, LIC-06, LIC-07, LIC-08, FEL-01, FEL-02, FEL-03, FEL-04, FEL-05, FEL-06, FEL-07, FEL-08, FEL-09, FEL-10, FEL-11, FEL-12, FEL-13, ALA-02, ALA-03
**Success Criteria** (what must be TRUE):
  1. Felhasznalo latja dashboardon minden licencet (nev, ervenysseg, szukseges/megszerzett pontok)
  2. Tananyag megnezese utan automatikusan jovairasra kerul a kreditpont
  3. Sikeres kreditpont teljesites utan licenc automatikusan megujul
  4. Admin tud manualisan kreditpontot jovairni kulso elismeresekre
  5. Felhasznalo kategorizalhato 7 csoportba (edzo, jatekvezetok, versenybirok, stb.)
**Plans**: 6 plans in 4 waves

Plans:
- [x] 01-01-PLAN.md - Database foundation (license types, user licenses, credit transactions, user groups)
- [x] 01-02-PLAN.md - Seeders and admin CRUD for user groups and license types
- [x] 01-03-PLAN.md - License and credit point services + admin user license management
- [x] 01-04-PLAN.md - Student dashboard with license status + admin user group assignment
- [x] 01-05-PLAN.md - Automatic credit point award on course completion
- [x] 01-06-PLAN.md - Tier assignments (keretbesorolas) and in-person training management

### Phase 2: Content & Payment
**Goal**: Users can access specialized content with credit point tracking and pay for courses
**Depends on**: Phase 1 (licenses and user groups must exist)
**Requirements**: TAN-01, TAN-02, TAN-03, TAN-04, TAN-05, TAN-06, TAN-07, TAN-08, TAN-09, TAN-10, FIZ-01, FIZ-02, FIZ-03, FIZ-04, FIZ-05, FIZ-06
**Success Criteria** (what must be TRUE):
  1. Videok Vimeo-rol jelennek meg domain-korlatozassal
  2. Rendszer ellenorzi a video 80%-anak megszakitas nelkuli megnezeeset
  3. Kotelezo tananyagok megjelennek a felhasznalo csoportjahoz rendelve
  4. Felhasznalo tud fizetni Stripe/Google Pay/Apple Pay-jel
  5. Fizetes utan a tananyag elerhetove valik es "zoldre valt"
**Plans**: 5 plans in 2 waves

Plans:
- [x] 02-01-PLAN.md - Course requirements system (mandatory/optional, time-bound, user group targeting)
- [x] 02-02-PLAN.md - Video watch verification (80% uninterrupted tracking, credit award integration)
- [x] 02-03-PLAN.md - Stripe Checkout with Google Pay/Apple Pay support
- [x] 02-04-PLAN.md - Content access control (visual indicators, middleware, enrollment status)
- [x] 02-05-PLAN.md - Vimeo domain restriction configuration and guidance

### Phase 3: Advanced Exam System
**Goal**: Sport-specific exam system with question bank, scheduling, and specialized grading
**Depends on**: Phase 1 (credit points awarded on exam completion), Phase 2 (content for exam prep)
**Requirements**: VIZ-01, VIZ-02, VIZ-03, VIZ-04, VIZ-05, VIZ-06, VIZ-07, VIZ-08, VIZ-09, VIZ-10, VIZ-11, VIZ-12, VIZ-13, VIZ-14, VIZ-15, VIZ-16, VIZ-17, VIZ-18, VIZ-19, VIZ-20, VIZ-21, VIZ-22
**Success Criteria** (what must be TRUE):
  1. Admin tud vizsgat idoziteni (kezdes-vege idopont) es tipust beallitani
  2. Kerdesbank kezelese mukodik szoveges es videos kerdesekkel
  3. Excel-bol importalhatok a kerdesek kategorizalassal es nehezsegi fokkal
  4. Veletlenszeru kerdes kivalasztas mukodik szurokkel (kategoria, nehezseg)
  5. Vizsgazo latja az idokorlatot, haladast, es azonnali eredmenyt kap befejezekor
**Plans**: 7 plans in 4 waves

Plans:
- [x] 03-01-PLAN.md - Database foundation (exam categories, questions, exams, attempts, comments)
- [x] 03-02-PLAN.md - Question bank admin (categories CRUD, question CRUD with difficulty/video)
- [x] 03-03-PLAN.md - Excel question import with validation and preview
- [x] 03-04-PLAN.md - Exam scheduling and configuration (types, status, pass criteria)
- [x] 03-05-PLAN.md - Student exam taking (timer, progress, randomization, navigation)
- [x] 03-06-PLAN.md - Results and feedback (immediate result, solutions, explanations, comments)
- [x] 03-07-PLAN.md - Export and tracking (Excel export, practice tracking, credit integration)

### Phase 4: Completion & Polish
**Goal**: Users receive certificates, notifications, and comprehensive documentation
**Depends on**: Phase 3 (certificates awarded after exams/courses)
**Requirements**: OKL-01, OKL-02, ALA-01, ALA-04, ALA-05
**Note**: ERT-01 (push notifications) deferred - requires Level 2+ discovery (service workers, VAPID keys, user permission flows) and doesn't fit "completion & polish" scope
**Success Criteria** (what must be TRUE):
  1. Kurzus teljesitesekor oklevel generalodik PDF formatumban
  2. Rendszer mukodik reszponzivan mobilon es tableten
  3. Online felhasznaloi utmutato elerheto
**Plans**: 4 plans in 2 waves

Plans:
- [ ] 04-01-PLAN.md - PDF certificate generation (OKL-01, OKL-02)
- [ ] 04-02-PLAN.md - SSO preparation with Google/Facebook (ALA-05)
- [ ] 04-03-PLAN.md - Online user guide/help section (ALA-04)
- [ ] 04-04-PLAN.md - Responsive audit and improvements (ALA-01)

## Progress

**Execution Order:**
Phases execute in numeric order: 1 -> 2 -> 3 -> 4

| Phase | Plans Complete | Status | Completed |
|-------|----------------|--------|-----------|
| 1. License & Credit Foundation | 6/6 | Complete | 2026-01-28 |
| 2. Content & Payment | 5/5 | Complete | 2026-01-28 |
| 3. Advanced Exam System | 7/7 | Complete | 2026-01-28 |
| 4. Completion & Polish | 0/4 | Planned | - |

---
*Roadmap created: 2026-01-27*
*Last updated: 2026-01-28 (Phase 4 revised - ERT-01 deferred)*
