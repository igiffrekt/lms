# Requirements: MKSZ Sportszakmai LMS

**Defined:** 2025-01-27
**Core Value:** A licenc-kreditpont rendszer működjön hibátlanul

## v1 Requirements

### Licenc és Kreditpont (LIC)

- [ ] **LIC-01**: Felhasználó több licenccel rendelkezhet (pl. edző + kapusedző)
- [ ] **LIC-02**: Minden licencnek van érvényességi dátuma
- [ ] **LIC-03**: Minden licencnek van kreditpont követelménye
- [ ] **LIC-04**: Felhasználó látja licencei állapotát dashboardon (érvényesség, pontok)
- [ ] **LIC-05**: Tananyag megnézése után automatikus kreditpont jóváírás
- [ ] **LIC-06**: Admin manuálisan tud kreditpontot jóváírni (külső elismerések)
- [ ] **LIC-07**: Sikeres kreditpont teljesítés után licenc automatikusan megújul
- [ ] **LIC-08**: Felhasználó látja mennyi pontot kell még szereznie

### Vizsgarendszer (VIZ)

- [ ] **VIZ-01**: Vizsgák előre időzíthetők (kezdés-vége időpont)
- [ ] **VIZ-02**: Vizsga típusok: rendes, pótvizsga, gyakorló
- [ ] **VIZ-03**: Vizsga státuszok: Inaktív, Nyitott, Lezárt, Törölt
- [ ] **VIZ-04**: Kérdésbank kezelése (szöveges és videós kérdések)
- [ ] **VIZ-05**: Kérdések importálása Excel-ből
- [ ] **VIZ-06**: Kérdések nehézségi foka beállítható (1-x skála)
- [ ] **VIZ-07**: Kérdések kategorizálása (szabálypontok, témák szerint)
- [ ] **VIZ-08**: Kérdések publikus/nem publikus jelölése
- [ ] **VIZ-09**: Véletlenszerű kérdés kiválasztás szűrők alapján
- [ ] **VIZ-10**: Válaszlehetőségek véletlenszerű sorrendje vizsgázónként
- [ ] **VIZ-11**: Vizsga időkorlát és visszaszámláló
- [ ] **VIZ-12**: Haladás jelző (pl. 15/30 kérdés)
- [ ] **VIZ-13**: Azonnali eredmény vizsga végén
- [ ] **VIZ-14**: Megoldások megjelenítése (paraméterezhető: azonnal/később)
- [ ] **VIZ-15**: Magyarázó videó csatolható válaszokhoz
- [ ] **VIZ-16**: Vizsgázó comment írhat kérdésekhez (hibák jelzése)
- [ ] **VIZ-17**: Befejezés előtt megerősítő kérdés
- [ ] **VIZ-18**: Vizsga eredmények exportálása Excel-be
- [ ] **VIZ-19**: Eltérő megfelelőségi kritériumok (alaptanfolyamos vs aktív)
- [ ] **VIZ-20**: Eltérő pontszámok vizsgatípusonként
- [ ] **VIZ-21**: Gyakorló vizsga bármikor elindítható
- [ ] **VIZ-22**: Gyakorló vizsga követelmények (havi minimum)

### Tananyag Kezelés (TAN)

- [ ] **TAN-01**: Videók Vimeo-ról beágyazva, domain-korlátozással
- [ ] **TAN-02**: Dokumentumtár (PDF, stb.)
- [ ] **TAN-03**: Címkézés és keresés támogatása
- [ ] **TAN-04**: Videó megnézés ellenőrzése (80% megszakítás nélkül)
- [ ] **TAN-05**: Kötelező tananyag hozzárendelés felhasználói csoportokhoz
- [ ] **TAN-06**: Opcionális tananyag jelölés
- [ ] **TAN-07**: Időszakhoz kötött kötelezőség (pl. januárban kötelező)
- [ ] **TAN-08**: Tananyagonként kreditpont érték beállítása admin által
- [ ] **TAN-09**: Már megnézett tananyag újranézhető (pont nélkül)
- [ ] **TAN-10**: Tananyag közben kérdések (ha nem teljesíti, újrakezdi)

### Felhasználó Kezelés (FEL)

- [ ] **FEL-01**: Edző felhasználói csoport
- [ ] **FEL-02**: Játékvezető felhasználói csoport
- [ ] **FEL-03**: Játékvezető-ellenőr felhasználói csoport
- [ ] **FEL-04**: Versenybíró felhasználói csoport
- [ ] **FEL-05**: Belső sportszakember felhasználói csoport (ingyenes)
- [ ] **FEL-06**: Külső sportszakember felhasználói csoport (fizetős)
- [ ] **FEL-07**: Admin felhasználói csoport
- [ ] **FEL-08**: Keretbesorolás kezelése (NB I, NB II, stb.)
- [ ] **FEL-09**: Keretbesorolás history tárolása
- [ ] **FEL-10**: Kerethez tartozó vizsgasor és tananyag hozzárendelés
- [ ] **FEL-11**: Admin jogosultságok szakmai csoportonként (ki mit tölthet fel)
- [ ] **FEL-12**: Személyes oktatásra jelentkezés
- [ ] **FEL-13**: Személyes oktatás teljesítésének rögzítése admin által

### Fizetés (FIZ)

- [ ] **FIZ-01**: Stripe integráció
- [ ] **FIZ-02**: Google Pay támogatás
- [ ] **FIZ-03**: Apple Pay támogatás
- [ ] **FIZ-04**: Képzés díjának befizetése
- [ ] **FIZ-05**: Külső sportszakember előadásonkénti fizetés
- [ ] **FIZ-06**: Befizetés után tananyag "zöldre vált" (elérhetővé válik)

### Oklevél (OKL)

- [ ] **OKL-01**: Oklevél/tanúsítvány generálás kurzus teljesítésekor
- [ ] **OKL-02**: PDF formátum

### Értesítések (ERT)

- [ ] **ERT-01**: Push értesítés böngészőben

### Alaprendszer (ALA)

- [ ] **ALA-01**: Reszponzív felület (mobil, tablet)
- [ ] **ALA-02**: Dashboard felhasználói csoportonként
- [ ] **ALA-03**: Magyar nyelvű felület
- [ ] **ALA-04**: Felhasználói útmutató (online)
- [ ] **ALA-05**: SSO előkészítés (Google, Facebook, későbbi BO)

## v2 Requirements

### Licenc Bővítés

- **LIC-V2-01**: Admin által bővíthető licenc kategóriák
- **LIC-V2-02**: BO integráció licenc szinkronizáláshoz

### Értesítések Bővítés

- **ERT-V2-01**: Email értesítés kiírt vizsgáról
- **ERT-V2-02**: Licenc lejárat figyelmeztetés email
- **ERT-V2-03**: Személyre szabott értesítési beállítások

### Igazolás

- **OKL-V2-01**: Igazolás generálás előadás teljesítésekor (külső sportszakembereknek)

### BO Integráció

- **BO-V2-01**: SSO a BO rendszerrel
- **BO-V2-02**: Felhasználó szinkronizálás BO-ból
- **BO-V2-03**: Licenc állapot szinkronizálás BO-ba
- **BO-V2-04**: Fizetés BO-n keresztül (opcionális)

### Tananyag Bővítés

- **TAN-V2-01**: Rugalmasan változtatható attribútum adminisztráció
- **TAN-V2-02**: Tananyag admin jogosultságok bővítése

### Teljesítményértékelés

- **TEL-V2-01**: Belső sportszakember teljesítményértékelés integráció

## Out of Scope

| Feature | Reason |
|---------|--------|
| Többnyelvűség | Csak magyar felhasználók, nem szükséges |
| Mobilalkalmazás | Reszponzív web elegendő |
| Élő videó streaming | Csak felvett videók kellenek |
| Valós idejű chat | Nem igény |
| BO integráció (v1) | API még nem ismert, önálló működés először |

## Traceability

| Requirement | Phase | Status |
|-------------|-------|--------|
| LIC-01 | Pending | Pending |
| LIC-02 | Pending | Pending |
| LIC-03 | Pending | Pending |
| LIC-04 | Pending | Pending |
| LIC-05 | Pending | Pending |
| LIC-06 | Pending | Pending |
| LIC-07 | Pending | Pending |
| LIC-08 | Pending | Pending |
| VIZ-01 | Pending | Pending |
| VIZ-02 | Pending | Pending |
| VIZ-03 | Pending | Pending |
| VIZ-04 | Pending | Pending |
| VIZ-05 | Pending | Pending |
| VIZ-06 | Pending | Pending |
| VIZ-07 | Pending | Pending |
| VIZ-08 | Pending | Pending |
| VIZ-09 | Pending | Pending |
| VIZ-10 | Pending | Pending |
| VIZ-11 | Pending | Pending |
| VIZ-12 | Pending | Pending |
| VIZ-13 | Pending | Pending |
| VIZ-14 | Pending | Pending |
| VIZ-15 | Pending | Pending |
| VIZ-16 | Pending | Pending |
| VIZ-17 | Pending | Pending |
| VIZ-18 | Pending | Pending |
| VIZ-19 | Pending | Pending |
| VIZ-20 | Pending | Pending |
| VIZ-21 | Pending | Pending |
| VIZ-22 | Pending | Pending |
| TAN-01 | Pending | Pending |
| TAN-02 | Pending | Pending |
| TAN-03 | Pending | Pending |
| TAN-04 | Pending | Pending |
| TAN-05 | Pending | Pending |
| TAN-06 | Pending | Pending |
| TAN-07 | Pending | Pending |
| TAN-08 | Pending | Pending |
| TAN-09 | Pending | Pending |
| TAN-10 | Pending | Pending |
| FEL-01 | Pending | Pending |
| FEL-02 | Pending | Pending |
| FEL-03 | Pending | Pending |
| FEL-04 | Pending | Pending |
| FEL-05 | Pending | Pending |
| FEL-06 | Pending | Pending |
| FEL-07 | Pending | Pending |
| FEL-08 | Pending | Pending |
| FEL-09 | Pending | Pending |
| FEL-10 | Pending | Pending |
| FEL-11 | Pending | Pending |
| FEL-12 | Pending | Pending |
| FEL-13 | Pending | Pending |
| FIZ-01 | Pending | Pending |
| FIZ-02 | Pending | Pending |
| FIZ-03 | Pending | Pending |
| FIZ-04 | Pending | Pending |
| FIZ-05 | Pending | Pending |
| FIZ-06 | Pending | Pending |
| OKL-01 | Pending | Pending |
| OKL-02 | Pending | Pending |
| ERT-01 | Pending | Pending |
| ALA-01 | Pending | Pending |
| ALA-02 | Pending | Pending |
| ALA-03 | Pending | Pending |
| ALA-04 | Pending | Pending |
| ALA-05 | Pending | Pending |

**Coverage:**
- v1 requirements: 57 total
- Mapped to phases: 0
- Unmapped: 57 ⚠️

---
*Requirements defined: 2025-01-27*
*Last updated: 2025-01-27 after initial definition*
