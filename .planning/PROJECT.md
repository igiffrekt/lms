# MKSZ Sportszakmai LMS

## What This Is

Sportspecifikus tanulásmenedzsment rendszer a Magyar Kézilabda Szövetség (MKSZ) számára. A platform kezeli az edzők, játékvezetők, versenybírók és sportszakemberek képzését, vizsgáztatását és licenc-megújítását kreditpont alapú rendszerben. A meglévő Academy LMS kódbázisra épül, de teljesen testre szabva a sportszövetségi igényekhez.

## Core Value

**A licenc-kreditpont rendszer működjön hibátlanul** — a felhasználók lássák licenceik állapotát, szerezzenek kreditpontot tananyagokból/vizsgákból, és a rendszer automatikusan kezelje a megújítást. Ha ez nem működik, semmi más nem számít.

## Requirements

### Validated

<!-- A meglévő Academy LMS-ből származó, használható funkciók -->

- ✓ Felhasználókezelés alapok (regisztráció, bejelentkezés, jogosultságok) — existing
- ✓ Kurzus struktúra (fejezetek, leckék) — existing
- ✓ Videó beágyazás — existing
- ✓ Dokumentum feltöltés és megjelenítés — existing
- ✓ Alapvető kvíz/vizsga funkciók — existing
- ✓ Reszponzív felület — existing
- ✓ Email küldés — existing

### Active

<!-- Jelenlegi scope — ezeket építjük -->

**Licenc és Kreditpont Rendszer**
- [ ] Felhasználónként több licenc kezelése (pl. edző + kapusedző)
- [ ] Licenc kategóriák admin által bővíthetők
- [ ] Licenc érvényesség nyilvántartás (meddig érvényes)
- [ ] Kreditpont követelmény licencenként
- [ ] Kreditpont gyűjtés nyomon követése
- [ ] Automatikus licenc megújítás sikeres kreditpont teljesítés után
- [ ] Manuális kreditpont jóváírás admin által (külső elismerések)

**Edzői Felület**
- [ ] Dashboard: licenc állapot, hátralevő idő, szükséges/megszerzett pontok
- [ ] Kötelező tananyagok megjelölése licenc szint szerint
- [ ] Összes tananyag elérhetősége (önképzés)
- [ ] Képzés díjának befizetése (Stripe/Google Pay/Apple Pay)
- [ ] Tananyag megnézése után automatikus kreditpont jóváírás
- [ ] Már megnézett tananyag újranézése (pont nélkül)
- [ ] Személyes oktatásra jelentkezés
- [ ] Személyes oktatás teljesítésének rögzítése (admin)

**Vizsgarendszer**
- [ ] Vizsgák előre időzítése (kezdés-vége időpont)
- [ ] Vizsga típusok: rendes vizsga, pótvizsga, gyakorló vizsga
- [ ] Vizsga státuszok: Inaktív, Nyitott, Lezárt, Törölt
- [ ] Kérdésbank kezelése (szöveges és videós kérdések)
- [ ] Kérdések importálása Excel-ből
- [ ] Kérdések nehézségi foka (1-x skála)
- [ ] Kérdések kategorizálása (szabálypontok, témák szerint)
- [ ] Kérdések publikus/nem publikus jelölése
- [ ] Véletlenszerű kérdés kiválasztás szűrőkkel
- [ ] Válaszok véletlenszerű sorrendje vizsgázónként
- [ ] Vizsga időkorlát és visszaszámláló
- [ ] Haladás jelző (15/30 kérdés)
- [ ] Azonnali eredmény vizsga végén
- [ ] Megoldások megjelenítése (paraméterezhető: azonnal/később)
- [ ] Magyarázó videó csatolása válaszokhoz
- [ ] Vizsgázói comment kérdésekhez (hibák jelzése)
- [ ] Befejezés megerősítése
- [ ] Vizsga eredmények exportálása Excel-be
- [ ] Eltérő megfelelőségi kritériumok (alaptanfolyamos vs aktív)
- [ ] Eltérő pontszámok vizsgatípusonként

**Tananyag Kezelés**
- [ ] Videók Vimeo-ról domain-korlátozással
- [ ] Dokumentumtár
- [ ] Címkézés és keresés
- [ ] Tananyag attribútumok rugalmas bővítése (admin)
- [ ] Kötelező/opcionális tananyag hozzárendelés csoportokhoz
- [ ] Időszakhoz kötött kötelezőség
- [ ] Megnézés ellenőrzése (pl. videó 80%-a megszakítás nélkül)
- [ ] Tananyag admin jogosultságok szakmai csoportonként
- [ ] Tananyagonként kreditpont érték beállítása (admin)

**Felhasználói Csoportok**
- [ ] Edzők (többféle licenc kategóriával)
- [ ] Játékvezetők
- [ ] Játékvezető-ellenőrök
- [ ] Versenybírók
- [ ] Sportszakemberek (belső — ingyenes)
- [ ] Sportszakemberek (külső — fizetős)
- [ ] Adminisztrátorok (MKSZ stáb)
- [ ] Keretbesorolás kezelése (history-val)
- [ ] Felhasználói csoportok bővíthetősége

**Játékvezető/Versenybíró Specifikus**
- [ ] Keretbesorolás nyilvántartás és history
- [ ] Kerethez tartozó vizsgasor és tananyag
- [ ] Vizsgák hozzárendelése szűrt csoportokhoz
- [ ] Egyedi módosítás a kiválasztott csoporton
- [ ] Gyakorló vizsga követelmények (havi minimum)
- [ ] Vizsgák szűrése és statisztikák

**Sportszakember Képzés**
- [ ] Külső felhasználók regisztrációja
- [ ] Előadásonkénti fizetés
- [ ] Igazolás generálás sikeres teljesítésről
- [ ] Belső sportszakemberek (fizetés nélkül)

**Oklevél/Igazolás**
- [ ] Oklevél generálás kurzus teljesítésekor
- [ ] Igazolás generálás előadás teljesítésekor
- [ ] PDF generálás

**Értesítések**
- [ ] Email értesítés kiírt vizsgáról
- [ ] Személyre szabott értesítések
- [ ] Licenc lejárat figyelmeztetés

**Alaprendszer**
- [ ] SSO előkészítés (Google, Facebook, későbbi BO)
- [ ] Dashboard felhasználói csoportonként
- [ ] Felhasználói útmutató (online)
- [ ] MKSZ stáb oktatása

### Out of Scope

- BO (BackOffice) integráció — későbbi fázis, API még nem ismert
- Többnyelvűség — csak magyar
- Mobilalkalmazás — reszponzív web elegendő
- Élő videó streaming — csak felvett videók
- Valós idejű chat — nem szükséges
- Teljesítményértékelés integráció — esetleg v2

## Context

**Meglévő kódbázis:**
Academy LMS (Laravel) — kurzuskezelés, vizsga alapok, felhasználókezelés már megvan. A sportspecifikus funkciókat (licenc, kreditpont, speciális vizsgarendszer) kell ráépíteni vagy lecserélni ahol szükséges.

**Codebase map:** `.planning/codebase/` — részletes architektúra dokumentáció elérhető.

**Ügyfél:**
Magyar Kézilabda Szövetség (MKSZ). A végfelhasználók (edzők, játékvezetők) nem feltétlenül tech-savvy, felhasználóbarát felület kritikus.

**Külső rendszerek:**
- Vimeo — videó hosting, domain-korlátozással
- Stripe / Google Pay / Apple Pay — fizetés
- BO (BackOffice) — későbbi integráció, egyelőre önálló működés

## Constraints

- **Tech stack**: Laravel (meglévő) — a meglévő kódbázist használjuk/bővítjük
- **Nyelv**: Csak magyar felület
- **Fizetés**: Stripe / Google Pay / Apple Pay integráció
- **Videó**: Vimeo, domain-korlátozással védve
- **BO integráció**: Nem most — önálló működés először, BO rákapcsolás később
- **Felhasználóbarát**: Nem minden felhasználó dolgozik napi szinten online

## Key Decisions

| Decision | Rationale | Outcome |
|----------|-----------|---------|
| Önálló rendszer először, BO később | BO API még nem ismert, ne blokkoljuk a fejlesztést | — Pending |
| Meglévő Academy LMS bővítése | Gyorsabb, mint nulláról építeni | — Pending |
| Vimeo videó hosting | Domain-korlátozás megoldható, nem kell saját streaming | — Pending |
| Stripe/GPay/APay fizetés | Standard, megbízható, nem BO-függő | — Pending |
| Licenc kategóriák admin-bővíthetők | Még nem végleges a lista, rugalmasság kell | — Pending |

---
*Last updated: 2025-01-27 after initialization*
