# MKSZ Sportszakmai LMS - Funkciók Dokumentáció

Ez a dokumentum összefoglalja az MKSZ Sportszakmai LMS rendszer új funkcióit, azok elérhetőségét és tesztelési módját.

---

## Tartalomjegyzék

1. [Licenc és Kreditpont Rendszer](#1-licenc-és-kreditpont-rendszer)
2. [Felhasználói Csoportok és Keretbesorolás](#2-felhasználói-csoportok-és-keretbesorolás)
3. [Személyes Képzések](#3-személyes-képzések)
4. [Kötelező Tananyagok](#4-kötelező-tananyagok)
5. [Videó Megtekintés Ellenőrzés](#5-videó-megtekintés-ellenőrzés)
6. [Stripe Fizetés](#6-stripe-fizetés)
7. [Vizsgarendszer](#7-vizsgarendszer)
8. [Oklevél/Igazolás Generálás](#8-oklevéligazolás-generálás)
9. [SSO Bejelentkezés](#9-sso-bejelentkezés)
10. [Felhasználói Útmutató](#10-felhasználói-útmutató)

---

## 1. Licenc és Kreditpont Rendszer

### Leírás
A rendszer lehetővé teszi, hogy egy felhasználó több licencet is birtokoljon (pl. edző + kapusedző). Minden licencnek van érvényességi ideje és kreditpont követelménye. A kreditpontok automatikusan jóváíródnak tananyag elvégzésekor, és a licenc automatikusan megújul, ha teljesülnek a követelmények.

### Hol érhető el

| Felület | Útvonal | Leírás |
|---------|---------|--------|
| **Hallgató Dashboard** | `/dashboard` | Licencek áttekintése, státusz, pontok |
| **Licenc részletek** | `/my-license/{id}` | Egy konkrét licenc részletei |
| **Admin - Licenc típusok** | `/admin/license-types` | Licenc kategóriák kezelése |
| **Admin - Felhasználó licencek** | `/admin/user-licenses` | Licencek hozzárendelése |
| **Admin - Kézi jóváírás** | `/admin/user-licenses/{id}/manual-credit` | Külső elismerés jóváírása |

### Tesztelés

#### 1.1 Dashboard megtekintése
1. Jelentkezz be hallgatóként
2. Navigálj a `/dashboard` oldalra
3. **Elvárt:** Látod a licenceidet kártyás formában:
   - Licenc neve
   - Érvényesség (dátumok)
   - Szükséges pontok / Megszerzett pontok
   - Státusz badge (aktív/lejáróban/lejárt)
   - Progress bar a pontokhoz

#### 1.2 Automatikus kreditpont jóváírás
1. Jelentkezz be hallgatóként
2. Kezdj el egy kurzust
3. Nézd végig az összes videót (80% felett)
4. **Elvárt:** A kurzus befejezése után a kreditpont automatikusan jóváíródik a licenceden

#### 1.3 Automatikus licenc megújítás
1. Szerezz elegendő kreditpontot a licenc követelményéhez
2. **Elvárt:** A licenc érvényessége automatikusan meghosszabbodik

#### 1.4 Admin: Kézi jóváírás
1. Jelentkezz be adminként
2. Navigálj: Admin → Felhasználó Licencek
3. Válassz ki egy licencet, kattints "Kézi jóváírás"
4. Add meg a pontot és az indoklást
5. **Elvárt:** A pont megjelenik a felhasználó egyenlegén

---

## 2. Felhasználói Csoportok és Keretbesorolás

### Leírás
A felhasználók 7 csoportba sorolhatók (edzők, játékvezetők, versenybírók, stb.). A játékvezetők és versenybírók keretbesorolást is kaphatnak, ami történeti nyilvántartással működik.

### Hol érhető el

| Felület | Útvonal | Leírás |
|---------|---------|--------|
| **Admin - Csoportok** | `/admin/user-groups` | Felhasználói csoportok kezelése |
| **Admin - Hallgató szerkesztés** | `/admin/students/{id}/edit` | Csoport hozzárendelés dropdown |
| **Admin - Keretbesorolás** | `/admin/tier-assignments` | Keret hozzárendelések kezelése |
| **Admin - Kerettípusok** | `/admin/license-tiers` | Keret szintek definiálása |

### Felhasználói csoportok (alapértelmezett)

| Csoport | Slug | Leírás |
|---------|------|--------|
| Edzők | `edzok` | Kézilabda edzők |
| Játékvezetők | `jatekvezetok` | Mérkőzés játékvezetők |
| Játékvezető-ellenőrök | `jatekvezetoi-ellenorok` | JV ellenőrök |
| Versenybírók | `versenybirok` | Verseny hivatalos személyek |
| Sportszakemberek (belső) | `sportszakemberek-belso` | MKSZ alkalmazottak |
| Sportszakemberek (külső) | `sportszakemberek-kulso` | Külső szakemberek |
| Adminisztrátorok | `adminisztratorok` | Rendszer adminok |

### Tesztelés

#### 2.1 Csoport hozzárendelés
1. Jelentkezz be adminként
2. Navigálj: Admin → Hallgatók → válassz egyet → Szerkesztés
3. Az "Alapadatok" fülön válassz egy csoportot a legördülőből
4. Mentsd el
5. **Elvárt:** A felhasználó csoportja frissül

#### 2.2 Keretbesorolás
1. Navigálj: Admin → Keretbesorolások
2. Adj hozzá új besorolást egy felhasználóhoz
3. **Elvárt:** A besorolás aktívként jelenik meg, a korábbi besorolások history-ban látszanak

---

## 3. Személyes Képzések

### Leírás
A rendszer támogatja a személyes (offline) képzések kezelését. A felhasználók jelentkezhetnek képzésekre, az adminok rögzíthetik a teljesítést.

### Hol érhető el

| Felület | Útvonal | Leírás |
|---------|---------|--------|
| **Hallgató - Képzések** | `/in-person-trainings` | Elérhető képzések listája |
| **Hallgató - Jelentkezéseim** | `/my-training-registrations` | Saját jelentkezések |
| **Admin - Képzések** | `/admin/in-person-trainings` | Képzések kezelése |
| **Admin - Résztvevők** | `/admin/in-person-trainings/{id}/registrations` | Jelentkezők kezelése |

### Tesztelés

#### 3.1 Képzésre jelentkezés
1. Jelentkezz be hallgatóként
2. Navigálj: `/in-person-trainings`
3. Válassz egy elérhető képzést
4. Kattints "Jelentkezés"
5. **Elvárt:** A jelentkezés rögzítésre kerül, megjelenik a "Jelentkezéseim" oldalon

#### 3.2 Teljesítés rögzítése (admin)
1. Jelentkezz be adminként
2. Navigálj: Admin → Személyes Képzések → válassz egyet → Résztvevők
3. Jelöld meg a részt vett személyeket
4. Állítsd a státuszt "Teljesített"-re
5. **Elvárt:** A kreditpontok automatikusan jóváíródnak a résztvevőknek

---

## 4. Kötelező Tananyagok

### Leírás
A rendszer lehetővé teszi, hogy bizonyos tananyagok kötelezőek legyenek meghatározott felhasználói csoportoknak, időszakhoz kötötten.

### Hol érhető el

| Felület | Útvonal | Leírás |
|---------|---------|--------|
| **Hallgató - Kötelező kurzusok** | `/my-courses/mandatory` | A bejelentkezett felhasználó kötelező tananyagai |
| **Admin - Kötelező kurzusok** | `/admin/mandatory-courses` | Kötelező tananyagok beállítása |

### Tesztelés

#### 4.1 Kötelező tananyag megjelenítése
1. Adminként állíts be egy kurzust kötelezőként egy csoportnak
2. Jelentkezz be egy felhasználóval, aki abban a csoportban van
3. Navigálj: `/my-courses/mandatory`
4. **Elvárt:** A kötelező kurzus megjelenik a listában határidővel

---

## 5. Videó Megtekintés Ellenőrzés

### Leírás
A rendszer ellenőrzi, hogy a felhasználó valóban megnézte-e a videó legalább 80%-át megszakítás nélkül. Ez biztosítja, hogy a kreditpontok csak valódi tanulásért járjanak.

### Működés
- A lejátszó nyomon követi a megtekintett részt
- 15 másodpercnél nagyobb ugrás esetén a rendszer ezt észleli
- 30 másodpercnél hosszabb szünet esetén újra kell nézni
- Csak 80% feletti megtekintés után jár a kredit

### Tesztelés

#### 5.1 Normál megtekintés
1. Kezdj el egy videót
2. Nézd végig megszakítás nélkül
3. **Elvárt:** A videó "Megtekintett" státuszba kerül, kredit jóváíródik

#### 5.2 Megszakított megtekintés
1. Kezdj el egy videót
2. Ugorj előre 30 másodpercet
3. **Elvárt:** A rendszer nem számolja el teljesítettnek

---

## 6. Stripe Fizetés

### Leírás
A rendszer támogatja a Stripe fizetést Google Pay és Apple Pay opcióval. A fizetés után a kurzus azonnal elérhetővé válik.

### Hol érhető el

| Felület | Útvonal | Leírás |
|---------|---------|--------|
| **Kurzus vásárlás** | `/purchase/course/{id}` | Fizetési folyamat indítása |
| **Admin - Fizetési beállítások** | `/admin/settings` → Payment | Stripe konfiguráció |

### Konfiguráció
A `.env` fájlban:
```
STRIPE_KEY=pk_test_...
STRIPE_SECRET=sk_test_...
```

### Tesztelés

#### 6.1 Teszt fizetés
1. Állítsd be a Stripe teszt kulcsokat
2. Válassz egy fizetős kurzust
3. Kattints "Vásárlás"
4. Használd a teszt kártya számot: `4242 4242 4242 4242`
5. **Elvárt:** A fizetés sikeres, a kurzus elérhető

---

## 7. Vizsgarendszer

### Leírás
Sport-specifikus vizsgarendszer kérdésbankkal, időzítéssel, és speciális értékeléssel. Támogatja a szöveges és videós kérdéseket, Excel importot, és azonnali eredményt.

### Hol érhető el

| Felület | Útvonal | Leírás |
|---------|---------|--------|
| **Hallgató - Vizsgáim** | `/my-exams` | Elérhető és elvégzett vizsgák |
| **Hallgató - Vizsga indítás** | `/my-exams/{id}/take` | Vizsga kitöltése |
| **Hallgató - Eredmény** | `/my-exams/{id}/result/{attemptId}` | Vizsga eredmény |
| **Admin - Vizsgák** | `/admin/exams` | Vizsgák kezelése |
| **Admin - Kérdésbank** | `/admin/exam-questions` | Kérdések kezelése |
| **Admin - Kategóriák** | `/admin/exam-categories` | Kérdés kategóriák |
| **Admin - Import** | `/admin/exam-questions/import` | Excel import |
| **Admin - Export** | `/admin/exams/{id}/export` | Eredmények exportálása |

### Vizsga típusok

| Típus | Leírás |
|-------|--------|
| `regular` | Rendes vizsga - korlátozott próbálkozás, kredit jár |
| `retake` | Pótvizsga - megbukottak számára |
| `practice` | Gyakorló vizsga - korlátlan próbálkozás, nincs kredit |

### Vizsga státuszok

| Státusz | Leírás |
|---------|--------|
| `inactive` | Még nem látható |
| `open` | Aktív, lehet jelentkezni |
| `closed` | Lezárt |
| `deleted` | Törölt (soft delete) |

### Tesztelés

#### 7.1 Admin: Vizsga létrehozása
1. Jelentkezz be adminként
2. Navigálj: Admin → Vizsgák → Új vizsga
3. Töltsd ki:
   - Név
   - Kezdés/Befejezés időpont
   - Típus (rendes/gyakorló/pót)
   - Időkorlát (perc)
   - Kérdésszám
   - Megfelelési küszöb (%)
4. Kérdés kiválasztási kritériumok:
   - Kategória szűrő
   - Nehézség min/max
5. **Elvárt:** A vizsga létrejön és időzítve megnyílik

#### 7.2 Admin: Kérdések importálása Excel-ből
1. Navigálj: Admin → Kérdésbank → Import
2. Töltsd le a sablont
3. Töltsd ki a kérdésekkel (legalább 10)
4. Töltsd fel a fájlt
5. Tekintsd meg az előnézetet
6. Kattints "Import"
7. **Elvárt:** A kérdések bekerülnek a bankba

#### 7.3 Hallgató: Vizsga kitöltése
1. Jelentkezz be hallgatóként
2. Navigálj: `/my-exams`
3. Válassz egy nyitott vizsgát
4. Kattints "Vizsga indítása"
5. **Elvárt:**
   - Visszaszámláló óra látható
   - Haladás jelző (X/Y kérdés)
   - Kérdések között navigálhatsz
   - Válaszok automatikusan mentődnek
6. Fejezd be a vizsgát
7. **Elvárt:** Azonnali eredmény: pontszám, %, megfelelt/nem felelt meg

#### 7.4 Vizsga időtúllépés
1. Indíts el egy vizsgát
2. Hagyd lejárni az időt
3. **Elvárt:** A rendszer automatikusan lezárja és értékeli a vizsgát

#### 7.5 Kérdéshez megjegyzés
1. Vizsga közben vagy után
2. Kattints a "Megjegyzés" ikonra egy kérdésnél
3. Írd be a visszajelzést (pl. "Ez a kérdés hibás")
4. **Elvárt:** Az admin látja a megjegyzést a kérdésbanknál

---

## 8. Oklevél/Igazolás Generálás

### Leírás
A kurzus vagy vizsga sikeres teljesítése után a rendszer PDF formátumú oklevelet generál, amit a felhasználó letölthet.

### Hol érhető el

| Felület | Útvonal | Leírás |
|---------|---------|--------|
| **Oklevél letöltés** | `/certificate/download/{identifier}` | PDF letöltés |
| **Oklevél megtekintés** | `/certificate/{identifier}` | Online megtekintés (PNG) |

### Tesztelés

#### 8.1 Oklevél letöltése
1. Teljesíts sikeresen egy kurzust
2. Navigálj a kurzus oldalára vagy a dashboardra
3. Kattints az "Oklevél letöltése" gombra
4. **Elvárt:** PDF fájl letöltődik az oklevéllel

---

## 9. SSO Bejelentkezés

### Leírás
A rendszer támogatja a Google és Facebook bejelentkezést. A felhasználók egy kattintással regisztrálhatnak/bejelentkezhetnek.

### Hol érhető el

| Felület | Útvonal | Leírás |
|---------|---------|--------|
| **Bejelentkezés oldal** | `/login` | SSO gombok |
| **Regisztráció oldal** | `/register` | SSO gombok |
| **Google redirect** | `/auth/google` | Google OAuth |
| **Facebook redirect** | `/auth/facebook` | Facebook OAuth |

### Konfiguráció
A `.env` fájlban:
```
GOOGLE_CLIENT_ID=...
GOOGLE_CLIENT_SECRET=...
GOOGLE_REDIRECT_URI=https://yourdomain.com/auth/google/callback

FACEBOOK_CLIENT_ID=...
FACEBOOK_CLIENT_SECRET=...
FACEBOOK_REDIRECT_URI=https://yourdomain.com/auth/facebook/callback
```

### Tesztelés

#### 9.1 Google bejelentkezés
1. Konfiguráld a Google OAuth alkalmazást
2. Add meg a kulcsokat a `.env`-ben
3. A bejelentkezés oldalon kattints "Bejelentkezés Google-lal"
4. **Elvárt:** Átirányítás Google-ra, sikeres bejelentkezés után vissza a dashboardra

---

## 10. Felhasználói Útmutató

### Leírás
Online elérhető segítség/útmutató a felhasználók számára, kategorizált cikkekkel.

### Hol érhető el

| Felület | Útvonal | Leírás |
|---------|---------|--------|
| **Segítség főoldal** | `/help` | Kategóriák áttekintése |
| **Cikk megtekintése** | `/help/{category}/{article}` | Konkrét cikk |

### Elérhető kategóriák

| Kategória | Slug | Cikkek |
|-----------|------|--------|
| Alapok | `alapok` | Első lépések, Profil beállítások |
| Licenc és kreditpontok | `licenc` | Licenc áttekintés, Kreditpont gyűjtés, Licenc megújítás |
| Tananyagok | `tananyagok` | Kurzus indítás, Videó megtekintés |
| Vizsgák | `vizsgak` | Vizsga típusok, Vizsgázás menete |

### Tesztelés

#### 10.1 Segítség oldal elérése
1. Navigálj: `/help`
2. **Elvárt:** 4 kategória kártya jelenik meg
3. Kattints egy kategóriára vagy cikkre
4. **Elvárt:** A cikk tartalma megjelenik oldalsávval

---

## Admin Útvonalak Összefoglaló

```
/admin/dashboard              - Admin főoldal
/admin/user-groups            - Felhasználói csoportok
/admin/license-types          - Licenc típusok
/admin/user-licenses          - Felhasználó licencek
/admin/license-tiers          - Keret szintek
/admin/tier-assignments       - Keretbesorolások
/admin/in-person-trainings    - Személyes képzések
/admin/mandatory-courses      - Kötelező tananyagok
/admin/exams                  - Vizsgák
/admin/exam-categories        - Vizsga kategóriák
/admin/exam-questions         - Kérdésbank
/admin/exam-questions/import  - Kérdés import
```

## Hallgató Útvonalak Összefoglaló

```
/dashboard                    - Dashboard (licencek)
/my-license/{id}              - Licenc részletek
/my-courses                   - Kurzusaim
/my-courses/mandatory         - Kötelező tananyagok
/in-person-trainings          - Személyes képzések
/my-training-registrations    - Jelentkezéseim
/my-exams                     - Vizsgáim
/my-exams/{id}/take           - Vizsga kitöltése
/help                         - Segítség
```

---

---

## Demo Kurzusok

A rendszerhez 3 demo kurzus tartozik, amelyek szöveges tartalommal, képekkel és záróvizsgával rendelkeznek.

### Demo kurzusok telepítése

```bash
php artisan db:seed --class=DemoCourseSeeder
```

### Elérhető kurzusok

| Kurzus | Kreditpont | Kérdésszám | Szint |
|--------|------------|------------|-------|
| MKSZ Játékszabályok alapjai | 2 | 10 | Kezdő |
| Sportolói magatartás és etika | 3 | 8 | Kezdő |
| Játékvezetői jelek és kommunikáció | 2 | 8 | Haladó |

### Kurzus struktúra

Minden demo kurzus:
- **Szöveges leckék:** HTML formátumú, képekkel illusztrált tartalom
- **Szekciók:** Tematikusan csoportosított leckék
- **Záróvizsga:** Feleletválasztós kvíz a tananyag végén
- **Bizonyítvány:** Sikeres teljesítés után automatikusan generálódik
- **Kreditpont:** Sikeres teljesítés után jóváíródik a licencen

### Kurzus tesztelése

1. Futtasd a seedert: `php artisan db:seed --class=DemoCourseSeeder`
2. Jelentkezz be hallgatóként
3. Navigálj: `/courses` → "Szabályzatok és képzések" kategória
4. Válassz egy kurzust, iratkozz be
5. Végezd el a szöveges leckéket
6. Töltsd ki a záróvizsgát (minimum 70%)
7. **Elvárt:** Bizonyítvány generálódik, kreditpont jóváíródik

---

## Hibakeresés

### Gyakori problémák

| Probléma | Megoldás |
|----------|----------|
| Kreditpont nem íródik jóvá | Ellenőrizd, hogy a videó 80% felett lett megnézve |
| Vizsga nem jelenik meg | Ellenőrizd a vizsga státuszát és időzítését |
| SSO nem működik | Ellenőrizd a `.env` OAuth konfigurációt |
| PDF nem generálódik | Ellenőrizd, hogy a `storage/app/certificates` írható |

### Log fájlok
- Laravel log: `storage/logs/laravel.log`
- Kredit műveletek: keress "CreditPointService" vagy "CourseProgressObserver" bejegyzésekre

---

*Dokumentum verzió: 1.0*
*Utolsó frissítés: 2026-01-28*
*Generálta: Claude Code*
