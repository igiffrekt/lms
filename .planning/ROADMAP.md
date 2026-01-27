# Roadmap: MKSZ Sportszakmai LMS

## Overview

Transform the existing Academy LMS into a sport-specific learning platform for the Hungarian Handball Federation. The journey focuses on building a robust license-credit system (Phase 1), enabling content delivery and payment (Phase 2), implementing the specialized exam system (Phase 3), and completing with certificates and notifications (Phase 4). This is a brownfield project extending an existing Laravel codebase with sport-specific features.

## Phases

**Phase Numbering:**
- Integer phases (1, 2, 3): Planned milestone work
- Decimal phases (2.1, 2.2): Urgent insertions (marked with INSERTED)

Decimal phases appear between their surrounding integers in numeric order.

- [ ] **Phase 1: License & Credit Foundation** - Core license-credit system with user groups
- [ ] **Phase 2: Content & Payment** - Enhanced content management and payment integration
- [ ] **Phase 3: Advanced Exam System** - Sport-specific exam features with question bank
- [ ] **Phase 4: Completion & Polish** - Certificates, notifications, and documentation

## Phase Details

### Phase 1: License & Credit Foundation
**Goal**: Users can manage multiple licenses, earn credit points, and see their license status clearly
**Depends on**: Existing Academy LMS foundation (users, courses, quizzes already built)
**Requirements**: LIC-01, LIC-02, LIC-03, LIC-04, LIC-05, LIC-06, LIC-07, LIC-08, FEL-01, FEL-02, FEL-03, FEL-04, FEL-05, FEL-06, FEL-07, FEL-08, FEL-09, FEL-10, FEL-11, FEL-12, FEL-13, ALA-02, ALA-03
**Success Criteria** (what must be TRUE):
  1. Felhasználó látja dashboardon minden licencét (név, érvényesség, szükséges/megszerzett pontok)
  2. Tananyag megnézése után automatikusan jóváírásra kerül a kreditpont
  3. Sikeres kreditpont teljesítés után licenc automatikusan megújul
  4. Admin tud manuálisan kreditpontot jóváírni külső elismerésekre
  5. Felhasználó kategorizálható 7 csoportba (edző, játékvezető, versenybíró, stb.)
**Plans**: TBD

Plans:
- [ ] 01-01: TBD during planning
- [ ] 01-02: TBD during planning
- [ ] 01-03: TBD during planning

### Phase 2: Content & Payment
**Goal**: Users can access specialized content with credit point tracking and pay for courses
**Depends on**: Phase 1 (licenses and user groups must exist)
**Requirements**: TAN-01, TAN-02, TAN-03, TAN-04, TAN-05, TAN-06, TAN-07, TAN-08, TAN-09, TAN-10, FIZ-01, FIZ-02, FIZ-03, FIZ-04, FIZ-05, FIZ-06
**Success Criteria** (what must be TRUE):
  1. Videók Vimeo-ról jelennek meg domain-korlátozással
  2. Rendszer ellenőrzi a videó 80%-ának megszakítás nélküli megnézését
  3. Kötelező tananyagok megjelennek a felhasználó csoportjához rendelve
  4. Felhasználó tud fizetni Stripe/Google Pay/Apple Pay-jel
  5. Fizetés után a tananyag elérhetővé válik és "zöldre vált"
**Plans**: TBD

Plans:
- [ ] 02-01: TBD during planning
- [ ] 02-02: TBD during planning

### Phase 3: Advanced Exam System
**Goal**: Sport-specific exam system with question bank, scheduling, and specialized grading
**Depends on**: Phase 1 (credit points awarded on exam completion), Phase 2 (content for exam prep)
**Requirements**: VIZ-01, VIZ-02, VIZ-03, VIZ-04, VIZ-05, VIZ-06, VIZ-07, VIZ-08, VIZ-09, VIZ-10, VIZ-11, VIZ-12, VIZ-13, VIZ-14, VIZ-15, VIZ-16, VIZ-17, VIZ-18, VIZ-19, VIZ-20, VIZ-21, VIZ-22
**Success Criteria** (what must be TRUE):
  1. Admin tud vizsgát időzíteni (kezdés-vége időpont) és típust beállítani
  2. Kérdésbank kezelése működik szöveges és videós kérdésekkel
  3. Excel-ből importálhatók a kérdések kategorizálással és nehézségi fokkal
  4. Véletlenszerű kérdés kiválasztás működik szűrőkkel (kategória, nehézség)
  5. Vizsgázó látja az időkorlátot, haladást, és azonnali eredményt kap befejezéskor
**Plans**: TBD

Plans:
- [ ] 03-01: TBD during planning
- [ ] 03-02: TBD during planning
- [ ] 03-03: TBD during planning

### Phase 4: Completion & Polish
**Goal**: Users receive certificates, notifications, and comprehensive documentation
**Depends on**: Phase 3 (certificates awarded after exams/courses)
**Requirements**: OKL-01, OKL-02, ERT-01, ALA-01, ALA-04, ALA-05
**Success Criteria** (what must be TRUE):
  1. Kurzus teljesítésekor oklevél generálódik PDF formátumban
  2. Felhasználó kap push értesítést böngészőben
  3. Rendszer működik reszponzívan mobilon és tableten
  4. Online felhasználói útmutató elérhető
**Plans**: TBD

Plans:
- [ ] 04-01: TBD during planning

## Progress

**Execution Order:**
Phases execute in numeric order: 1 → 2 → 3 → 4

| Phase | Plans Complete | Status | Completed |
|-------|----------------|--------|-----------|
| 1. License & Credit Foundation | 0/TBD | Not started | - |
| 2. Content & Payment | 0/TBD | Not started | - |
| 3. Advanced Exam System | 0/TBD | Not started | - |
| 4. Completion & Polish | 0/TBD | Not started | - |

---
*Roadmap created: 2026-01-27*
*Last updated: 2026-01-27*
